CREATE DATABASE book_exchangedatabase;
USE   book_exchangedatabase;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    author VARCHAR(100),
    price DECIMAL(10,2)
);

ALTER TABLE books ADD COLUMN status VARCHAR(20) DEFAULT 'Available';

ALTER TABLE books
ADD COLUMN owner_name VARCHAR(100),
ADD COLUMN owner_contact VARCHAR(100);

ALTER TABLE books ADD COLUMN image VARCHAR(255);

ALTER TABLE books 
ADD COLUMN borrower_name VARCHAR(100),
ADD COLUMN borrower_contact VARCHAR(100);


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL
);

ALTER TABLE users
  ADD COLUMN full_name VARCHAR(100) NULL,
  ADD COLUMN email VARCHAR(120) NULL;

-- Add a default admin
INSERT INTO users (username, password, role) 
VALUES ('admin', MD5('admin123'), 'admin');

-- Add a default user
INSERT INTO users (username, password, role) 
VALUES ('user1', MD5('user123'), 'user');

-- Books: track owner and category
ALTER TABLE books
  ADD COLUMN user_id INT NULL,
  ADD COLUMN category VARCHAR(50) DEFAULT 'General';

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE borrowed_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    borrower_name VARCHAR(255) NOT NULL,
    borrower_contact VARCHAR(100) NOT NULL,
    borrow_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    return_date DATETIME NULL,
    status ENUM('Borrowed','Returned') DEFAULT 'Borrowed',
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);
ALTER TABLE borrowed_books 
ADD COLUMN borrowed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
ADD COLUMN returned_at TIMESTAMP NULL;

CREATE TABLE IF NOT EXISTS exchanges (
  id INT AUTO_INCREMENT PRIMARY KEY,
  requester_username VARCHAR(100) NOT NULL,
  owner_username VARCHAR(100) NOT NULL,
  requested_book_id INT NOT NULL,
  offered_book_id INT NOT NULL,
  status ENUM('Pending','Accepted','Rejected','Cancelled') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (requested_book_id) REFERENCES books(id) ON DELETE CASCADE,
  FOREIGN KEY (offered_book_id) REFERENCES books(id) ON DELETE CASCADE
);



USE  book_exchangedatabase;

SHOW TABLES;

SELECT * FROM  users;

SELECT * FROM books;

SELECT * FROM  contact_messages;

SELECT * FROM  borrowed_books;

SELECT * FROM  exchanges;

DESCRIBE borrowed_books;