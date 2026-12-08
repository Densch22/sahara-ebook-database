<?php
session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "mysql", "sahara_ebook");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// CSRF SECURITY TOKEN
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// PREPARED STATEMENT HELPER
function query($conn, $sql, $values = []) {
    $stmt = $conn->prepare($sql);

    if (!empty($values)) {
        $types = str_repeat("s", count($values));
        $refs = [];

        foreach ($values as $key => &$value) {
            $refs[$key] = &$value;
        }

        array_unshift($refs, $types);
        call_user_func_array([$stmt, 'bind_param'], $refs);
    }

    $stmt->execute();
    return $stmt;
}

// GET DATABASE TABLES
$tableResult = $conn->query("SHOW TABLES");
$tables = [];

while ($row = $tableResult->fetch_array()) {
    $tables[] = $row[0];
}


// SAVED SQL QUERIES
$savedQueries = [

    "1" => [
        "title" => "Charity Distributions",
        "sql" => "
            SELECT d.d_id, d.charity, d.amount, e.title
            FROM distribution d
            JOIN ebook e ON d.isbn = e.isbn
            WHERE d.charity IS NOT NULL
        "
    ],

    "2" => [
        "title" => "Ebooks More Expensive Than Average Audiobook",
        "sql" => "
            SELECT e.price_usd, e.title, u.name
            FROM ebook e
            JOIN ebook_files f ON f.isbn = e.isbn
            JOIN owned_ebook o ON o.e_file = f.e_file
            JOIN user_data u ON u.u_name = o.u_name
            WHERE e.price_usd > (
                SELECT AVG(price_usd)
                FROM audio_book
            )
        "
    ],

    "3" => [
        "title" => "Users Who Own More Than One Audiobook",
        "sql" => "
            SELECT u.name, e.isbn, e.title
            FROM user_data u
            JOIN owned_audio_book o ON u.u_name = o.u_name
            JOIN audio_book_files a ON o.a_file = a.a_file
            JOIN audio_book ab ON a.a_id = ab.a_id
            JOIN ebook e ON ab.isbn = e.isbn
            WHERE (
                SELECT COUNT(*)
                FROM owned_audio_book b
                WHERE b.u_name = u.u_name
            ) > 1
        "
    ],

    "4" => [
        "title" => "Compare Average Ebook and Audiobook Prices",
        "sql" => "
            SELECT
                (SELECT AVG(price_usd) FROM ebook) AS ebook_avg,
                (SELECT AVG(price_usd) FROM audio_book) AS audiobook_avg,
                CASE
                    WHEN (SELECT AVG(price_usd) FROM ebook) >
                         (SELECT AVG(price_usd) FROM audio_book)
                    THEN 'Ebooks are more expensive'
                    WHEN (SELECT AVG(price_usd) FROM ebook) <
                         (SELECT AVG(price_usd) FROM audio_book)
                    THEN 'Audiobooks are more expensive'
                    ELSE 'Both have the same average price'
                END AS result
        "
    ],

    "5" => [
        "title" => "Highest Average Ebook Reviews",
        "sql" => "
            SELECT e.title, AVG(r.rating) AS avg_rating
            FROM ebook e
            JOIN reviews r ON r.isbn = e.isbn
            WHERE r.e_book = TRUE
            GROUP BY e.isbn, e.title
            HAVING AVG(r.rating) = (
                SELECT MAX(avg_rating)
                FROM (
                    SELECT AVG(rating) AS avg_rating
                    FROM reviews
                    WHERE e_book = TRUE
                    GROUP BY isbn
                ) AS ratings
            )
        "
    ],

    "6" => [
        "title" => "Most Common Non-English Site Languages",
        "sql" => "
            SELECT site_language, COUNT(*) AS language_count
            FROM site_languages
            WHERE site_language != 'English'
            GROUP BY site_language
            HAVING COUNT(*) = (
                SELECT MAX(language_count)
                FROM (
                    SELECT COUNT(*) AS language_count
                    FROM site_languages
                    WHERE site_language != 'English'
                    GROUP BY site_language
                ) AS language_counts
            )
        "
    ],

    "7" => [
        "title" => "Users Who Own Both Formats of the Same Work",
        "sql" => "
            SELECT DISTINCT u.name, e.title, e.isbn
            FROM user_data u
            JOIN owned_ebook oe ON u.u_name = oe.u_name
            JOIN ebook_files ef ON oe.e_file = ef.e_file
            JOIN ebook e ON ef.isbn = e.isbn
            WHERE EXISTS (
                SELECT 1
                FROM owned_audio_book oa
                JOIN audio_book_files af ON oa.a_file = af.a_file
                JOIN audio_book a ON af.a_id = a.a_id
                WHERE oa.u_name = u.u_name
                AND a.isbn = e.isbn
            )
        "
    ],

    "8" => [
        "title" => "Reviews for the Lowest-Rated Work",
        "sql" => "
            SELECT e.title, COUNT(r.isbn) AS ratings
            FROM ebook e
            JOIN reviews r ON e.isbn = r.isbn
            WHERE r.isbn IN (
                SELECT isbn
                FROM reviews
                GROUP BY isbn
                HAVING AVG(rating) = (
                    SELECT MIN(avg_rating)
                    FROM (
                        SELECT AVG(rating) AS avg_rating
                        FROM reviews
                        GROUP BY isbn
                    ) AS lowest
                )
            )
            GROUP BY e.isbn, e.title
        "
    ],

    "9" => [
        "title" => "Users Who Spent the Most on Ebooks",
        "sql" => "
            SELECT u.name, SUM(e.price_usd) AS total_spent
            FROM user_data u
            JOIN owned_ebook oe ON u.u_name = oe.u_name
            JOIN ebook_files ef ON oe.e_file = ef.e_file
            JOIN ebook e ON ef.isbn = e.isbn
            GROUP BY u.u_name, u.name
            HAVING SUM(e.price_usd) = (
                SELECT MAX(user_total)
                FROM (
                    SELECT SUM(e2.price_usd) AS user_total
                    FROM owned_ebook oe2
                    JOIN ebook_files ef2 ON oe2.e_file = ef2.e_file
                    JOIN ebook e2 ON ef2.isbn = e2.isbn
                    GROUP BY oe2.u_name
                ) AS totals
            )
        "
    ],

    "10" => [
        "title" => "Users With Audiobook Language Different From Site Language",
        "sql" => "
            SELECT u.name,
                   a.language AS audio_language,
                   s.site_language
            FROM user_data u
            JOIN owned_audio_book o ON u.u_name = o.u_name
            JOIN audio_book_files a ON o.a_file = a.a_file
            JOIN site_languages s ON u.u_name = s.u_name
            WHERE a.language != s.site_language
        "
    ]

];

// RUN SELECTED QUERY
$selectedQuery = $_GET['query'] ?? '';
$queryResult = null;
$queryError = '';

if (isset($savedQueries[$selectedQuery])) {
    try {
        $queryResult = $conn->query($savedQueries[$selectedQuery]['sql']);
    } catch (mysqli_sql_exception $e) {
        $queryError = $e->getMessage();
    }
}


// SELECT TABLE
$table = $_GET['table'] ?? ($tables[0] ?? '');

if (!in_array($table, $tables, true)) {
    die("Invalid table.");
}

// GET TABLE COLUMNS
$columnsResult = $conn->query("SHOW COLUMNS FROM `$table`");
$columns = [];

while ($column = $columnsResult->fetch_assoc()) {
    $columns[] = $column;
}

// IDENTIFY PRIMARY KEY
$primaryKeys = array_values(array_filter(
    $columns,
    fn($c) => $c['Key'] === 'PRI'
));

$primaryKey = count($primaryKeys) === 1
    ? $primaryKeys[0]['Field']
    : null;

// DISPLAY MESSAGES
$message = "";

// HANDLE CRUD OPERATIONS
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals(
        $_SESSION['token'],
        $_POST['token'] ?? ''
    )) {
        die("Invalid security token.");
    }

    $action = $_POST['action'] ?? '';

    try {

        // CREATE
        if ($action === "create") {

            $fields = [];
            $values = [];

            foreach ($columns as $column) {
                $name = $column['Field'];

                if (str_contains($column['Extra'], 'auto_increment')) {
                    continue;
                }

                $fields[] = "`$name`";
                $values[] = $_POST['data'][$name] ?? '';
            }

            if (count($fields) > 0) {
                $placeholders = implode(
                    ", ",
                    array_fill(0, count($fields), "?")
                );

                $sql = "INSERT INTO `$table` (" .
                    implode(", ", $fields) .
                    ") VALUES ($placeholders)";

                query($conn, $sql, $values);
            }

            $message = "Record added successfully!";
        }

        // UPDATE
        elseif ($action === "update" && $primaryKey !== null) {

            $sets = [];
            $values = [];

            foreach ($columns as $column) {
                $name = $column['Field'];

                if ($name === $primaryKey) {
                    continue;
                }

                $sets[] = "`$name` = ?";
                $values[] = $_POST['data'][$name] ?? '';
            }

            if (count($sets) > 0) {
                $values[] = $_POST['pk'];

                $sql = "UPDATE `$table` SET " .
                    implode(", ", $sets) .
                    " WHERE `$primaryKey` = ?";

                query($conn, $sql, $values);
            }

            $message = "Record updated successfully!";
        }

        // DELETE
        elseif ($action === "delete" && $primaryKey !== null) {

            $sql = "DELETE FROM `$table` WHERE `$primaryKey` = ?";

            query($conn, $sql, [$_POST['pk']]);

            $message = "Record deleted successfully!";
        }

    } catch (mysqli_sql_exception $e) {
        $message = "Database error: " . $e->getMessage();
    }
}

// GET RECORD FOR EDITING
$editRecord = null;

if (isset($_GET['edit']) && $primaryKey !== null) {

    $stmt = query(
        $conn,
        "SELECT * FROM `$table` WHERE `$primaryKey` = ?",
        [$_GET['edit']]
    );

    $editRecord = $stmt->get_result()->fetch_assoc();
}

// GET ALL RECORDS
$records = $conn->query("SELECT * FROM `$table`");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Sahara Ebook Database Manager</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        h1, h2 {
            color: #333;
        }

        .container {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        input {
            display: block;
            padding: 8px;
            margin: 5px 0 15px;
            width: 95%;
        }

        button, .button {
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            color: white;
            background: #333;
            border-radius: 4px;
        }

        .add {
            background: #198754;
        }

        .edit {
            background: #0d6efd;
    	    margin-right: 12px;
        }

        .delete {
            background: #dc3545;
 	    margin-left: 12px;
        }

        .tables a {
            display: inline-block;
            padding: 8px;
            margin: 4px;
            background: #ddd;
            color: black;
            text-decoration: none;
        }

        .message {
            padding: 10px;
            background: #d4edda;
            margin-bottom: 15px;
        }

        select {
            padding: 10px;
            width: 350px;
            max-width: 100%;
            margin: 10px 10px 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .container table {
            margin-top: 15px;
        }
    </style>
</head>

<body>

<h1>Sahara Ebook Database Manager</h1>


<div class="container">

    <h2>Saved SQL Queries</h2>

    <form method="GET">
        <label for="saved-query">Select a Query:</label>

        <select id="saved-query" name="query" required>
            <option value="">-- Select a Query --</option>

            <?php foreach ($savedQueries as $id => $q): ?>
                <option value="<?= h($id) ?>"
                    <?= $selectedQuery === (string)$id ? 'selected' : '' ?>>
                    <?= h($id . ". " . $q['title']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Run Query</button>
    </form>

</div>

<?php if ($selectedQuery !== ''): ?>
<div class="container">

    <h2>Query Results: <?= h($savedQueries[$selectedQuery]['title'] ?? '') ?></h2>

    <?php if ($queryError): ?>
        <p style="color:red;">Error: <?= h($queryError) ?></p>

    <?php elseif ($queryResult && $queryResult->num_rows > 0): ?>
        <table>
            <tr>
                <?php foreach ($queryResult->fetch_fields() as $field): ?>
                    <th><?= h($field->name) ?></th>
                <?php endforeach; ?>
            </tr>

            <?php while ($row = $queryResult->fetch_assoc()): ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?= h($value ?? 'NULL') ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endwhile; ?>
        </table>

    <?php elseif ($queryResult): ?>
        <p>No results found.</p>
    <?php endif; ?>

</div>
<?php endif; ?>



<div class="container">

    <h2>Select a Database Table</h2>

    <div class="tables">
        <?php foreach ($tables as $t): ?>

            <a href="?table=<?= urlencode($t) ?>">
                <?= h($t) ?>
            </a>

        <?php endforeach; ?>
    </div>

</div>

<div class="container">

    <h2>Table: <?= h($table) ?></h2>

    <?php if ($message): ?>
        <p class="message"><?= h($message) ?></p>
    <?php endif; ?>

    <h3><?= $editRecord ? "Edit Record" : "Add New Record" ?></h3>

    <form method="POST">

        <input type="hidden" name="token"
               value="<?= h($_SESSION['token']) ?>">

        <input type="hidden" name="action"
               value="<?= $editRecord ? 'update' : 'create' ?>">

        <?php if ($editRecord): ?>
            <input type="hidden" name="pk"
                   value="<?= h($editRecord[$primaryKey]) ?>">
        <?php endif; ?>

        <?php foreach ($columns as $column):

            $name = $column['Field'];

            if ($editRecord && $name === $primaryKey) {
                continue;
            }

            if (str_contains($column['Extra'], 'auto_increment')) {
                continue;
            }

            $value = $editRecord[$name] ?? '';
        ?>

            <label>
                <?= h($name) ?>
            </label>

            <input
                type="text"
                name="data[<?= h($name) ?>]"
                value="<?= h($value) ?>"
                <?= (!$editRecord &&
                     $column['Null'] === 'NO' &&
                     $column['Default'] === null)
                    ? 'required' : '' ?>
            >

        <?php endforeach; ?>

        <button type="submit" class="add">
            <?= $editRecord ? "Save Changes" : "Add Record" ?>
        </button>

        <?php if ($editRecord): ?>
            <a class="button"
               href="?table=<?= urlencode($table) ?>">
                Cancel
            </a>
        <?php endif; ?>

    </form>

</div>

<div class="container">

    <h2>Database Records</h2>

    <table>

        <tr>
            <?php foreach ($columns as $column): ?>
                <th><?= h($column['Field']) ?></th>
            <?php endforeach; ?>

            <?php if ($primaryKey !== null): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>

        <?php while ($row = $records->fetch_assoc()): ?>

            <tr>

                <?php foreach ($columns as $column): ?>

                    <td>
                        <?= h($row[$column['Field']] ?? 'NULL') ?>
                    </td>

                <?php endforeach; ?>

                <?php if ($primaryKey !== null): ?>

                    <td>

                        <a class="button edit"
                           href="?table=<?= urlencode($table) ?>&edit=<?= urlencode($row[$primaryKey]) ?>">
                            Edit
                        </a>

                        <form method="POST" style="display:inline;">

                            <input type="hidden" name="token"
                                   value="<?= h($_SESSION['token']) ?>">

                            <input type="hidden" name="action"
                                   value="delete">

                            <input type="hidden" name="pk"
                                   value="<?= h($row[$primaryKey]) ?>">

                            <button type="submit" class="delete">
                                Delete
                            </button>

                        </form>

                    </td>

                <?php endif; ?>

            </tr>

        <?php endwhile; ?>
	
	
    </table>

</div>

</body>
</html>

<?php
$conn->close();
?>