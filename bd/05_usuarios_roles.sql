USE biblioapp;
DROP ROLE IF EXISTS admin;
DROP USER IF EXISTS 'admin'@'localhost';

CREATE ROLE admin;
GRANT SELECT, INSERT, UPDATE, DELETE, EXECUTE
ON biblioapp.*
TO admin;

CREATE USER 'admin'@'localhost' IDENTIFIED BY 'admin';
GRANT admin TO 'admin'@'localhost';
SET DEFAULT ROLE admin TO 'admin'@'localhost';