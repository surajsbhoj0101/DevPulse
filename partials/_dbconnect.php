<?php
    $server = 'localhost';
    $username = 'formuser';
    $password = 'formpass';
    $dbname = 'iDiscuss';

    $conn = mysqli_connect($server, $username, $password);

    if(!$conn){
        die("not connected to MySQL server: " . mysqli_connect_error());
        exit;
    }

    $sql = "CREATE DATABASE IF NOT EXISTS `$dbname`";
    if (mysqli_query($conn, $sql)) {
        mysqli_select_db($conn, $dbname);
    } else {
        die("Error creating database: " . mysqli_error($conn));
        exit;
    }

    // Auto-create tables if they don't exist
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `ca` (
        `category_id` INT AUTO_INCREMENT PRIMARY KEY,
        `category_name` VARCHAR(255) NOT NULL,
        `category_description` TEXT
    )");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(255) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `dt` DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `Threads` (
        `thread_id` INT AUTO_INCREMENT PRIMARY KEY,
        `thread_title` VARCHAR(255) NOT NULL,
        `thread_desc` TEXT,
        `category_id` INT,
        `thread_user_id` VARCHAR(255),
        `thread_time` DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `commments` (
        `comment_id` INT AUTO_INCREMENT PRIMARY KEY,
        `comment_content` TEXT,
        `thread_id` INT,
        `comment_by` VARCHAR(255),
        `comment_time` DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Upvotes table
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `thread_upvotes` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `thread_id` INT NOT NULL,
        `user` VARCHAR(255) NOT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY `unique_vote` (`thread_id`, `user`)
    )");

    // Seed default categories if the table is empty
    $catCheck = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM `ca`");
    $catRow = mysqli_fetch_assoc($catCheck);
    if ($catRow['cnt'] == 0) {
        mysqli_query($conn, "INSERT INTO `ca` (`category_name`, `category_description`) VALUES
            ('PHP', 'Discuss PHP programming, frameworks, and best practices.'),
            ('JavaScript', 'Talk about JavaScript, Node.js, and frontend frameworks.'),
            ('Python', 'Discuss Python programming, libraries, and projects.'),
            ('Java', 'Talk about Java development, Spring, and enterprise apps.'),
            ('CSS', 'Discuss CSS styling, layouts, animations and design.'),
            ('Database', 'Talk about MySQL, MongoDB, and database design.')
        ");
    }

    // Helper: relative time
    function timeAgo($datetime) {
        $now = new DateTime();
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);
        if ($diff->y > 0) return $diff->y . 'y ago';
        if ($diff->m > 0) return $diff->m . 'mo ago';
        if ($diff->d > 0) return $diff->d . 'd ago';
        if ($diff->h > 0) return $diff->h . 'h ago';
        if ($diff->i > 0) return $diff->i . 'm ago';
        return 'just now';
    }
?>