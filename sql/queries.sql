
SELECT r.Title AS ResourceTitle, c.Title AS CourseTitle, rc.CategoryName
FROM Resource r
INNER JOIN Course c ON r.CourseID = c.CourseID
INNER JOIN ResourceCategory rc ON r.CategoryID = rc.CategoryID;


SELECT c.Title AS CourseTitle, r.Title AS ResourceTitle
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID;


CREATE VIEW course_resources AS
SELECT r.Title AS ResourceTitle,
       c.Title AS CourseTitle,
       rc.CategoryName
FROM Resource r
INNER JOIN Course c ON r.CourseID = c.CourseID
INNER JOIN ResourceCategory rc ON r.CategoryID = rc.CategoryID;

SELECT * FROM course_resources;
SELECT * FROM course_resources WHERE CourseTitle = 'Web Development';


SELECT c.Title AS CourseTitle,
       COUNT(r.ResourceID) AS ResourceCount
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.Title;


WITH ResourceCounts AS (
  SELECT CourseID, COUNT(*) AS ResourceCount
  FROM Resource
  GROUP BY CourseID
)
SELECT c.Title AS CourseTitle,
       l.LevelName,
       rcnt.ResourceCount
FROM ResourceCounts rcnt
INNER JOIN Course c ON rcnt.CourseID = c.CourseID
INNER JOIN Level l ON c.LevelID = l.LevelID
WHERE rcnt.ResourceCount > 1;