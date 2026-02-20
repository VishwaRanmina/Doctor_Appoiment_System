
CREATE DATABASE hospital_system;
USE hospital_system;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(100),password VARCHAR(255),role VARCHAR(20));
CREATE TABLE doctors(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,specialization VARCHAR(100),phone VARCHAR(20));
CREATE TABLE appointments(id INT AUTO_INCREMENT PRIMARY KEY,patient_id INT,doctor_id INT,date DATE,time TIME,status VARCHAR(20));
