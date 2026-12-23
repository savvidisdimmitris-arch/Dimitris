CREATE DATABASE IF NOT EXISTS municipal_library
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE municipal_library;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
  role_id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(30) NOT NULL UNIQUE,
  description VARCHAR(150) NULL
) ENGINE=InnoDB;

CREATE TABLE users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(40) NOT NULL UNIQUE,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(role_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE books (
  book_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  isbn VARCHAR(20) NULL,
  title VARCHAR(200) NOT NULL,
  author VARCHAR(150) NOT NULL,
  publisher VARCHAR(150) NULL,
  publication_year SMALLINT UNSIGNED NULL,
  category VARCHAR(100) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Each row represents one physical copy (one copy per book record).
CREATE TABLE reservations (
  reservation_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  useR_id INT UNSIGNED NOT NULL,
  book_id INT UNSIGNED NOT NULL,
  reservation_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('active','cancelled','fuflilled') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_reservations_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_reservations_book FOREIGN KEY (book_id) REFERENCES books(book_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_reservation_book_status (book_id, status)
) ENGINE=InnoDB;

CREATE TABLE loans (
  loan_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  bool_id INT UNSIGNED NOT NULL,
  loan_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  due date DATE NOT NULL,
  return_date DATETIME NULL,
  status ENUM('active','returned','overdue') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books(book_id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_loan_book_status (book_id, status),
  INDEX idx_loan_user (user_id)
) ENGINE=InooDB;

INSERT INTO roles (role_name, description) VALUES
('Member', 'Μέλος της Δημοτικής Βιβλιοθήκης'),
('Librarian', 'Υπάλληλος / βιβλιοθηκονόμος');

INSERT INTO books (isbn,title,author,publisher,publication_year,category) VALUES
('9789601234567','Το μικρό ταξίδι','Νίκος Παράδειγμα','Εκδόσεις Demo',2021,'Λογοτεχνία'),
('9789607654321','Εισαγωγή στην πληροφορική','Μαρία Δείγμα','Εκδόσεις Demo',2023,'Πληροφορική');

-- Availability rule for Part B:
-- A copy is available when it has no active reservation and no active loan.
-- Enforce this rule in a transaction (SELECT ... FOR UPDATE) before insert
-- in the reservation/loan workflow; the indexes above support the check.