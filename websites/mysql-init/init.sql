-- Recreates the as1 database and its user so the schema matches the PHP application.
-- Runs automatically when the MariaDB container is first created.

DROP DATABASE IF EXISTS as1;

-- Create the database again
CREATE DATABASE as1;

-- Remove the existing student users to avoid conflicts
DROP USER IF EXISTS 'student'@'%';
DROP USER IF EXISTS 'student'@'localhost';

-- Create the student database user again
CREATE USER 'student'@'%' IDENTIFIED BY 'student';
CREATE USER 'student'@'localhost' IDENTIFIED BY 'student';

-- Give the student user full access to the database
-- This fixed issues where updates and deletes were not allowed which have made the first schema unuseable 
GRANT ALL PRIVILEGES ON as1.* TO 'student'@'%';
GRANT ALL PRIVILEGES ON as1.* TO 'student'@'localhost';

-- Apply the permission changes
FLUSH PRIVILEGES;
