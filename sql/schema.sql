CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS library_settings;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role ENUM('librarian','member') NOT NULL DEFAULT 'member',
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NULL,
  address VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(160) NOT NULL,
  isbn VARCHAR(20) NULL UNIQUE,
  category VARCHAR(80) NOT NULL,
  publisher VARCHAR(160) NULL,
  published_year SMALLINT NULL,
  shelf_location VARCHAR(60) NULL,
  total_copies INT NOT NULL CHECK (total_copies >= 1),
  available_copies INT NOT NULL CHECK (available_copies >= 0),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_avail CHECK (available_copies <= total_copies)
);

CREATE TABLE loans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  book_id INT NOT NULL,
  member_id INT NOT NULL,
  issued_by INT NOT NULL,
  borrowed_at DATE NOT NULL,
  due_at DATE NOT NULL,
  returned_at DATE NULL,
  fine_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  FOREIGN KEY (book_id) REFERENCES books(id),
  FOREIGN KEY (member_id) REFERENCES users(id),
  FOREIGN KEY (issued_by) REFERENCES users(id),
  INDEX idx_loans_member (member_id),
  INDEX idx_loans_due (due_at)
);

CREATE TABLE library_settings (
  id INT PRIMARY KEY,
  library_name VARCHAR(160) NOT NULL DEFAULT 'My Library',
  loan_days INT NOT NULL DEFAULT 14,
  fine_per_day DECIMAL(10,2) NOT NULL DEFAULT 0.00
);
INSERT INTO library_settings VALUES (1,'My Library',14,0.00);

INSERT INTO users (role,full_name,email,password_hash)
VALUES ('librarian','Head Librarian','librarian@library.local','$2y$10$qXue9.48FUcbQuz1b47Hy.7Qxo6EYLrk1WDhxI7U7HKs5QXamKoZS');
