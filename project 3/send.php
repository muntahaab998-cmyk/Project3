<?php

require "config.php";

header("Content-Type: text/plain; charset=UTF-8");

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$message = $_POST["message"] ?? "";

if ($username === "" || $password === "") {

    http_response_code(400);

    exit("Please enter your username and password.");
}

$check = $conn->prepare(
    "SELECT user_password
     FROM chat_users
     WHERE username = ?"
);

if (!$check) {

    http_response_code(500);

    exit("Warning: Database error.");
}

$check->bind_param("s", $username);
$check->execute();
$check->bind_result($storedPassword);

$valid = $check->fetch() &&
    hash_equals($storedPassword, hash("sha256", $password));

$check->close();

if (!$valid) {

    http_response_code(401);

    exit("Warning: Incorrect username or password.");
}

$stmt = $conn->prepare(
    "UPDATE chat_users
     SET chat_message = ?
     WHERE username = ?
     AND user_password = SHA2(?, 256)"
);

if (!$stmt) {

    http_response_code(500);

    exit("Warning: Database update error.");
}

$stmt->bind_param(
    "sss",
    $message,
    $username,
    $password
);

if (!$stmt->execute()) {

    http_response_code(500);

    echo "Warning: Message could not be updated.";

} elseif ($stmt->affected_rows > 0) {

    echo "Message transmitted successfully.";

} else {

    echo "Warning: No changes made to the chat entry.";
}

$stmt->close();
$conn->close();

?>