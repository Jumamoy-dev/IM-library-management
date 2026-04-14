<?php
require_once "db_connection.php";

try {

    // BOOK TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS Book (
            book_id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            author VARCHAR(100) NOT NULL,
            category VARCHAR(50),
            published_year YEAR,
            copies_available INT DEFAULT 0
        )
    ");

    // MEMBER TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS Member (
            member_id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE,
            phone VARCHAR(20),
            address TEXT,
            date_joined DATE
        )
    ");

    // BORROW RECORD TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS BorrowRecord (
            record_id INT AUTO_INCREMENT PRIMARY KEY,
            member_id INT,
            book_id INT,
            borrow_date DATE,
            due_date DATE,
            return_date DATE,

            FOREIGN KEY (member_id) REFERENCES Member(member_id)
                ON DELETE CASCADE ON UPDATE CASCADE,

            FOREIGN KEY (book_id) REFERENCES Book(book_id)
                ON DELETE CASCADE ON UPDATE CASCADE
        )
    ");

    // FINE TABLE
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS Fine (
            fine_id INT AUTO_INCREMENT PRIMARY KEY,
            record_id INT,
            amount DECIMAL(12,2) NOT NUll,
            fine_date DATE,
            status ENUM('unpaid','paid') DEFAULT 'unpaid',
            description VARCHAR(150),

            FOREIGN KEY (record_id) REFERENCES BorrowRecord(record_id)
                ON DELETE CASCADE ON UPDATE CASCADE
        )
    ");

    echo "All tables created successfully!";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
```
