INSERT INTO user_data VALUES
('jsmith', 'John Smith', 'jsmith@email.com', '9895551001', '123 Main St', 'M'),
('mjones', 'Mary Jones', 'mjones@email.com', '9895551002', '456 Oak St', 'F'),
('bwilliams', 'Brian Williams', 'bwilliams@email.com', '9895551003', '789 Pine St', 'M'),
('slee', 'Sarah Lee', 'slee@email.com', '9895551004', '321 St', 'F'),
('dclark', 'David Clark', 'dclark@email.com', '9895551005', '654 St', 'M'),
('agarcia', 'Amanda Garcia', 'agarcia@email.com', '9895551006', '987 RD', 'F'),
('rjohnson', 'Robert Johnson', 'rjohnson@email.com', '9895551007', '147 RD', 'M'),
('emartin', 'Emily Martin', 'emartin@email.com', '9895551008', '258 West LN', 'F'),
('tthomas', 'Thomas Brown', 'tthomas@email.com', '9895551009', '369 North St', 'M'),
('kwilson', 'Karen Wilson', 'kwilson@email.com', '9895551010', '741 Lake Ave', 'F'),
('admin', 'Admin', 'admin@email.com', NULL, '771 West Tech Ave', NULL);


INSERT INTO ebook VALUES
('9780131103627', 'The C Programming Language', 'Brian Kernighan', 39.99, 0, '02-22-1978', 272),
('9780134685991', 'Effective Java', 'Joshua Bloch', 44.99, 0, '12-27-2017', 416),
('9780596007126', 'Head First Design Patterns', 'Eric Freeman', 49.99, 0, '10-25-2004', 694),
('9780132350884', 'Clean Code', 'Robert Martin', 42.50, 0, '08-01-2008', 464),
('9780262033848', 'Introduction to Algorithms', 'Thomas Cormen', 59.99, 0, '07-31-2009', 1312),
('9780134757599', 'Java Programming', 'Daniel Liang', 54.99, 0, '02-14-2018', 1248),
('9781491950296', 'Learning Python', 'Mark Lutz', 39.99, 0, '06-12-2013', 1648),
('9780135166307', 'Database System Concepts', 'Abraham Silberschatz', 64.99, 0, '06-01-2019', 1376),
('9781118026472', 'Operating System Concepts', 'Abraham Silberschatz', 49.99, 0, '03-15-2012', 944),
('9780321573513', 'Computer Networking', 'James Kurose', 45.99, 0, '07-01-2009', 864);


INSERT INTO audio_book VALUES
(1, 'Mike Green', 19.99, 420, '9780131103627'),
(2, 'Bob Wilson', 21.99, 510, '9780134685991'),
(3, 'Joe Ford', 24.99, 600, '9780596007126'),
(4, 'Daniel Smith', 18.99, 480, '9780132350884'),
(5, 'William Brown', 29.99, 900, '9780262033848'),
(6, 'Steve Roberts', 22.99, 720, '9780134757599'),
(7, 'Jane Doe', 20.99, 840, '9781491950296'),
(8, 'John Doe', 26.99, 780, '9780135166307'),
(9, 'David Davidson', 23.99, 650, '9781118026472'),
(10, 'Thomas White', 19.99, 590, '9780321573513');


INSERT INTO ebook_files VALUES
('C_Programming_EN.pdf', 'English', '9780131103627'),
('Effective_Java_EN.pdf', 'English', '9780134685991'),
('Design_Patterns_EN.pdf', 'English', '9780596007126'),
('Clean_Code_EN.pdf', 'English', '9780132350884'),
('Algorithms_EN.pdf', 'English', '9780262033848'),
('Java_Programming_EN.pdf', 'English', '9780134757599'),
('Learning_Python_EN.pdf', 'English', '9781491950296'),
('Database_Concepts_EN.pdf', 'English', '9780135166307'),
('Operating_Systems_EN.pdf', 'English', '9781118026472'),
('Computer_Networking_EN.pdf', 'English', '9780321573513');


INSERT INTO audio_book_files VALUES
('C_Programming_EN.mp3', 'English', 1),
('Effective_Java_EN.mp3', 'English', 2),
('Design_Patterns_EN.mp3', 'English', 3),
('Clean_Code_EN.mp3', 'English', 4),
('Algorithms_EN.mp3', 'English', 5),
('Java_Programming_EN.mp3', 'English', 6),
('Learning_Python_EN.mp3', 'English', 7),
('Database_Concepts_EN.mp3', 'English', 8),
('Operating_Systems_EN.mp3', 'English', 9),
('Computer_Networking_EN.mp3', 'English', 10);


INSERT INTO access_control VALUES
(1, 'jsmith', '12345', 'Standard User'),
(2, 'mjones', 'password123', 'Standard User'),
(3, 'bwilliams', '12345678', 'Standard User'),
(4, 'slee', 'qwertyuiop', 'Premium User'),
(5, 'dclark', 'PassworD', 'Standard User'),
(6, 'agarcia', 'this1Ssecur3', 'Premium User'),
(7, 'rjohnson', 'abcdefg123', 'Standard User'),
(8, 'emartin', 'martin321', 'Standard User'),
(9, 'tthomas', 'three3', 'Premium User'),
(10, 'kwilson', 'I10vEdog3', 'Standard User'),
(11, 'admin', 'admin', 'Administrator');


INSERT INTO site_languages VALUES
(1, 'jsmith', 'English', 'english.lang'),
(2, 'mjones', 'Spanish', 'spanish.lang'),
(3, 'bwilliams', 'French', 'french.lang'),
(4, 'slee', 'English', 'english.lang'),
(5, 'dclark', 'German', 'german.lang'),
(6, 'agarcia', 'Spanish', 'spanish.lang'),
(7, 'rjohnson', 'Italian', 'italian.lang'),
(8, 'emartin', 'English', 'english.lang'),
(9, 'tthomas', 'Japanese', 'japanese.lang'),
(10, 'kwilson', 'French', 'french.lang');


INSERT INTO owned_ebook VALUES
('jsmith', 'C_Programming_EN.pdf', '01-15-2026'),
('mjones', 'Effective_Java_EN.pdf', '01-20-2026'),
('bwilliams', 'Design_Patterns_EN.pdf', '02-01-2026'),
('slee', 'Clean_Code_EN.pdf', '02-05-2026'),
('dclark', 'Algorithms_EN.pdf', '02-10-2026'),
('agarcia', 'Java_Programming_EN.pdf', '02-15-2026'),
('rjohnson', 'Learning_Python_EN.pdf', '03-01-2026'),
('emartin', 'Database_Concepts_EN.pdf', '03-05-2026'),
('tthomas', 'Operating_Systems_EN.pdf', '03-10-2026'),
('tthomas', 'Design_Patterns_EN.pdf', '03-10-2026'),
('kwilson', 'Computer_Networking_EN.pdf', '03-15-2026');


INSERT INTO owned_audio_book VALUES
('jsmith', 'C_Programming_EN.mp3', '01-16-2026'),
('mjones', 'Effective_Java_EN.mp3', '01-21-2026'),
('bwilliams', 'Design_Patterns_EN.mp3', '02-02-2026'),
('slee', 'Clean_Code_EN.mp3', '02-06-2026'),
('dclark', 'Design_Patterns_EN.mp3', '11-11-2023'),
('dclark', 'Algorithms_EN.mp3', '02-11-2026'),
('agarcia', 'Effective_Java_EN.mp3', '02-16-2026'),
('rjohnson', 'Learning_Python_EN.mp3', '03-02-2026'),
('emartin', 'Database_Concepts_EN.mp3', '03-06-2026'),
('tthomas', 'Operating_Systems_EN.mp3', '03-11-2026'),
('kwilson', 'Design_Patterns_EN.mp3', '08-16-2025');


INSERT INTO reviews VALUES
(1, 'jsmith', '9780131103627', 1, 0, 5, 'Excellent introduction to programming.'),
(2, 'mjones', '9780134685991', 1, 0, 4, 'Very useful Java programming resource.'),
(3, 'bwilliams', '9780596007126', 1, 0, 5, 'Great explanations of design patterns.'),
(4, 'slee', '9780132350884', 0, 1, 4, 'The audiobook was easy to follow.'),
(5, 'dclark', '9780262033848', 1, 0, 5, 'Detailed and informative textbook.'),
(6, 'agarcia', '9780134685991', 0, 1, 3, 'Good content but somewhat lengthy.'),
(7, 'rjohnson', '9781491950296', 1, 0, 5, 'Excellent Python learning resource.'),
(8, 'emartin', '9780135166307', 0, 1, 4, 'Very helpful explanations.'),
(9, 'tthomas', '9781118026472', 1, 0, 4, 'Good overview of operating systems.'),
(10, 'kwilson', '9780596007126', 0, 1, 5, 'Great audiobook for networking students.');


INSERT INTO free_trial_a_files VALUES
('Trial_C_Programming.mp3', '9780131103627', 'English'),
('Trial_Effective_Java.mp3', '9780134685991', 'English'),
('Trial_Design_Patterns.mp3', '9780596007126', 'English'),
('Trial_Clean_Code.mp3', '9780132350884', 'English'),
('Trial_Algorithms.mp3', '9780262033848', 'English'),
('Trial_Java_Programming.mp3', '9780134757599', 'English'),
('Trial_Learning_Python.mp3', '9781491950296', 'English'),
('Trial_Database_Concepts.mp3', '9780135166307', 'English'),
('Trial_Operating_Systems.mp3', '9781118026472', 'English'),
('Trial_Computer_Networking.mp3', '9780321573513', 'English');


INSERT INTO free_trial_e_files VALUES
('Trial_C_Programming.pdf', '9780131103627', 'English'),
('Trial_Effective_Java.pdf', '9780134685991', 'English'),
('Trial_Design_Patterns.pdf', '9780596007126', 'English'),
('Trial_Clean_Code.pdf', '9780132350884', 'English'),
('Trial_Algorithms.pdf', '9780262033848', 'English'),
('Trial_Java_Programming.pdf', '9780134757599', 'English'),
('Trial_Learning_Python.pdf', '9781491950296', 'English'),
('Trial_Database_Concepts.pdf', '9780135166307', 'English'),
('Trial_Operating_Systems.pdf', '9781118026472', 'English'),
('Trial_Computer_Networking.pdf', '9780321573513', 'English');


INSERT INTO distribution VALUES
(1, '9780131103627', 'Saginaw City Library', 'Local Education Fund', 50),
(2, '9780134685991', 'Bay City Library', NULL, 35),
(3, '9780596007126', 'Midland Community Center', 'Youth Learning Fund', 40),
(4, '9780132350884', 'Detroit Public Schools', NULL, 600),
(5, '9780262033848', 'Florida State University', NULL, 25),
(6, '9780134757599', '987 RD', NULL, 1),
(7, '9781491950296', 'Grand Rapids Library', 'Technology Education', 55),
(8, '9780135166307', 'Delta College', NULL, 30),
(9, '9781118026472', '369 North St', NULL, 1),
(10, '9780321573513', 'Saginaw City Library', 'Local Education Fund', 50);


