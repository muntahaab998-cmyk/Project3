<?php

require "config.php";

$sql = "CREATE TABLE IF NOT EXISTS chat_users (
    username VARCHAR(50) PRIMARY KEY,
    user_password VARCHAR(255) NOT NULL,
    chat_message TEXT
)";

if (!$conn->query($sql)) {
    exit("Unable to create database table.");
}

$sql = "INSERT IGNORE INTO chat_users
(username, user_password, chat_message)
VALUES
('joe', SHA2('007', 256), ''),
('moe', SHA2('008', 256), ''),
('sarah', SHA2('009', 256), '')";

if ($conn->query($sql)) {
    echo "Database setup successful!";
} else {
    echo "Unable to create users.";
}

$conn->close();

?>