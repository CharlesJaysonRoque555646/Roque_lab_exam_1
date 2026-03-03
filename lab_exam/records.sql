CREATE DATABASE IF NOT EXISTS student_records;
USE student_records;
 
CREATE TABLE IF NOT EXISTS students (
  student_id INT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  course VARCHAR(50) NOT NULL
);