INSERT INTO Level (LevelID, LevelName) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

INSERT INTO ResourceCategory (CategoryID, CategoryName) VALUES
(1, 'Documentation'),
(2, 'Guide'),
(3, 'Practice');

INSERT INTO Course (CourseID, Title, Description, ImagePath, ImageAlt, LengthWeeks, LevelID) VALUES
(1, 'Web Development', 'HTML, CSS and JavaScript basics.', 'images/web.jpg', 'Browser window showing a web page layout', 6, 1),
(2, 'Databases', 'Tables, queries and joins in MySQL.', 'images/database.jpg', 'Database cylinders next to a table of student marks', 5, 2),
(3, 'Programming', 'Variables, loops and functions.', 'images/code.jpg', 'Lines of colourful program code in an editor', 4, 1),
(4, 'Mathematics', 'Algebra, statistics and numerical methods.', 'images/math.jpg', 'Maths equations written on a chalkboard', 4, 3);

INSERT INTO Resource (ResourceID, Title, Description, Url, CourseID, CategoryID) VALUES
(1, 'HTML Reference', 'Every HTML element explained with examples.', 'https://developer.mozilla.org/en-US/docs/Web/HTML', 1, 1),
(2, 'CSS Layout Guide', 'Flexbox and Grid, explained step by step.', 'https://www.w3schools.com/css', 1, 2),
(3, 'Flexbox Froggy', 'Learn Flexbox properties by solving puzzles.', 'https://flexboxfroggy.com', 1, 3),
(4, 'CSS Grid Garden', 'Learn CSS Grid by growing a garden.', 'https://cssgridgarden.com', 1, 3),
(5, 'MySQL Reference Manual', 'The official guide to MySQL.', 'https://dev.mysql.com/doc/', 2, 1),
(6, 'SQL Tutorial', 'Learn SQL queries from the basics.', 'https://www.w3schools.com/sql', 2, 2),
(7, 'PHP Manual', 'The official PHP documentation.', 'https://www.php.net/manual/en/', 3, 1);