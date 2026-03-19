-- Create database
CREATE DATABASE swarga_swara;
USE swarga_swara;



-- Create tickets table
CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_number VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    whatsapp_number VARCHAR(20),
    number_of_tickets INT NOT NULL,
    email VARCHAR(255),
    remarks TEXT,
    issued_date DATETIME NOT NULL,
    created_at DATETIME NOT NULL
);

select * from tickets;


-- Create admins table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

select * from admins;
