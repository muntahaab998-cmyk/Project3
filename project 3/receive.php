<?php

require "config.php";

header("Content-Type: text/plain; charset=UTF-8");
header("Cache-Control: no-store");

$username = trim($_GET["username"] ?? "");

if ($username === "") {

    http_response_code(400);
    exit("Please enter a username.");
}

$stmt = $conn->prepare(
    "SELECT chat_message
     FROM chat_users
     WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($message);

if ($stmt->fetch()) {

    echo $message;

} else {

    http_response_code(404);
    echo "Warning: Username not found.";
}

$stmt->close();
$conn->close();

?>