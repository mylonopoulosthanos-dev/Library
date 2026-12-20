-- Βάση δεδομένων Δημοτικής Βιβλιοθήκης
CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE library_db;

-- Πίνακας ρόλων
CREATE TABLE roles (
    role_id INT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL
);

INSERT INTO roles (role_id, role_name) VALUES
(1, 'Μέλος'),
(2, 'Βιβλιοθηκονόμος');

-- Πίνακας χρηστών
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(role_id)
);

-- Πίνακας βιβλίων (κάθε γραμμή είναι ένα αντίτυπο)
CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    year INT
);

-- Πίνακας κρατήσεων
CREATE TABLE reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    reservation_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'active',   -- active, completed, cancelled
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id)
);

-- Πίνακας δανεισμών
CREATE TABLE loans (
    loan_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    loan_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,                 -- NULL = δεν έχει επιστραφεί ακόμα
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id)
);

-- Μερικά βιβλία για δοκιμή
INSERT INTO books (title, author, category, year) VALUES
('Βίος και Πολιτεία του Αλέξη Ζορμπά', 'Νίκος Καζαντζάκης', 'Λογοτεχνία', 1946),
('Βίος και Πολιτεία του Αλέξη Ζορμπά', 'Νίκος Καζαντζάκης', 'Λογοτεχνία', 1946),
('Η Φόνισσα', 'Αλέξανδρος Παπαδιαμάντης', 'Λογοτεχνία', 1903),
('1984', 'George Orwell', 'Λογοτεχνία', 1949),
('Ο Μικρός Πρίγκιπας', 'Antoine de Saint-Exupéry', 'Παιδικά', 1943);
