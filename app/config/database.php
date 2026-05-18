<?php

class Database
{
    private $host = 'localhost';
    private $db_name = 'webbanhang';
    private $username = 'root';
    private $password = '';
    private static $initialized = false;

    public function getConnection()
    {
        try {
            if (!self::$initialized) {
                $this->initializeDatabase();
                self::$initialized = true;
            }

            $conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $conn;
        } catch (PDOException $e) {
            die(
                'Lỗi kết nối database: ' . $e->getMessage() .
                '<br><br>Hãy kiểm tra:<br>' .
                '1. MySQL đã bật trong XAMPP chưa?<br>' .
                '2. User/password trong file app/config/database.php có đúng không?'
            );
        }
    }

    private function initializeDatabase()
    {
        $pdo = new PDO(
            "mysql:host={$this->host};charset=utf8mb4",
            $this->username,
            $this->password
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->exec(
            "CREATE DATABASE IF NOT EXISTS `{$this->db_name}` 
             CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
        $pdo->exec("USE `{$this->db_name}`");

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS category (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL
            )"
        );

        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS product (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                description TEXT,
                price DECIMAL(10, 2) NOT NULL,
                category_id INT DEFAULT NULL,
                image VARCHAR(255) DEFAULT NULL,
                FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE SET NULL
            )"
        );

        $categoryCount = (int) $pdo->query('SELECT COUNT(*) FROM category')->fetchColumn();
        if ($categoryCount === 0) {
            $pdo->exec("INSERT INTO category (name) VALUES ('Electronics'), ('Clothing')");
            $pdo->exec(
                "INSERT INTO product (name, description, price, category_id, image) VALUES
                ('Laptop Pro X1', 'A high-performance laptop for work and gaming', 999.99, 1, NULL),
                ('Smartphone Ultra', 'A latest model smartphone with great camera', 699.99, 1, NULL)"
            );
        }
    }
}
