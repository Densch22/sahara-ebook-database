# Sahara Ebook Database Management Application

## Project Description
This application is designed to manage and analyze the Sahara Ebook database using PHP, MySQL, and HTML.

The application reads information from the database, displays database records, and allows users to add, edit, and delete records.

## Database
Database Name: `sahara_ebook`

Database Management System: MySQL

Programming Language: PHP

## Application Features
- Displays database tables and records.
- Allows users to select database tables.
- Supports adding new records.
- Supports editing existing records.
- Supports deleting records.
- Includes 10 different SQL data analysis queries.
- Displays query results in tables.

## Data Analysis Queries
1. Charity Distributions
2. Ebooks More Expensive Than Average Audiobook
3. Users Who Own More Than One Audiobook
4. Compare Average Ebook and Audiobook Prices
5. Highest Average Ebook Reviews
6. Most Common Non-English Site Languages
7. Users Who Own Both Formats of the Same Work
8. Reviews for the Lowest-Rated Work
9. Users Who Spent the Most on Ebooks
10. Users With Audiobook Language Different From Site Language

## Files
- `index.php` - Main application code.
- `tables.sql` - Database creation.
-  `data.sql` - Sample data.
- `ER Diagram & Site Examples.pdf` - Entity Relationship Diagram and Site Images.

## Setup
1. Install a local PHP and MySQL environment (AMPPS Recommended).
2. Import `tables.sql` and `data.sql` into MySQL.
3. Configure the database connection in `index.php` (change the connection "localhost" if needed as well as the username and password (currently AMPPS default)).
4. Place the PHP application in your web server directory.
5. Open the application through your local web server.
