<?php
require "config.php";
$result = $conn->query("SELECT username FROM chat_users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Project 3 - AJAX Chat</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Simple Chat Application</h1>

    <div class="section">

        <h2>Available Users</h2>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <span class="user">
                <?php echo htmlspecialchars($row["username"]); ?>
            </span>
        <?php } ?>

    </div>

    <div class="section">

        <h2>Send Chat Message</h2>

        <form id="chatForm" onsubmit="return false;">

            <label>Your Username</label>

            <input type="text" name="username"
                   id="username" required>

            <label>Your Password</label>

            <input type="password" name="password"
                   id="password" required>

            <label>Content Transmitted As Typed</label>

            <textarea name="message" id="message"
                placeholder="Type your message here..."></textarea>

            <span id="status"></span>

        </form>

    </div>

    <div class="section">

        <h2>Receive Chat Message</h2>

        <label>Enter the username you want to chat with</label>

        <input type="text" id="receiver"
               placeholder="Enter username">

        <label>Received Message</label>

        <textarea id="receivedMessage" readonly
            placeholder="Messages will appear automatically..."></textarea>

        <span id="listenStatus"></span>

    </div>

    <footer>
        IT 202 - Project 3 | AJAX Chat Application
    </footer>

</div>

<script>

let sending = false;
let pending = false;
let lastSent = null;

function sendMessage() {

    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;
    let message = document.getElementById("message").value;
    let status = document.getElementById("status");

    if (username.trim() === "" || password === "") {

        status.textContent =
            "Please enter your username and password.";

        status.style.color = "red";
        return;
    }

    if (sending) {
        pending = true;
        return;
    }

    let current = JSON.stringify([username, password, message]);

    if (current === lastSent) {
        return;
    }

    sending = true;

    let http1 = new XMLHttpRequest();

    http1.open("POST", "send.php", true);

    http1.timeout = 5000;

    http1.onloadend = function() {

        sending = false;

        status.textContent = http1.responseText ||
            "Unable to connect to the server.";

        status.style.color =
            http1.status === 200 ? "green" : "red";

        if (http1.status === 200) {
            lastSent = current;
        }

        if (pending) {
            pending = false;
            sendMessage();
        }
    };

    http1.send(
        new FormData(document.getElementById("chatForm"))
    );
}

document.getElementById("message")
    .addEventListener("keyup", sendMessage);

document.getElementById("message")
    .addEventListener("input", sendMessage);

let receiving = false;

function receiveMessage() {

    let receiver =
        document.getElementById("receiver").value.trim();

    if (receiver === "") {

        document.getElementById("receivedMessage").value = "";
        document.getElementById("listenStatus").textContent = "";

        return;
    }

    if (receiving) {
        return;
    }

    receiving = true;

    let http2 = new XMLHttpRequest();

    http2.open(
        "GET",
        "receive.php?username=" +
        encodeURIComponent(receiver) +
        "&time=" + Date.now(),
        true
    );

    http2.timeout = 5000;

    http2.onloadend = function() {

        receiving = false;

        if (document.getElementById("receiver").value.trim()
            !== receiver) {
            return;
        }

        if (http2.status === 200) {

            document.getElementById("receivedMessage").value =
                http2.responseText;

            document.getElementById("listenStatus").textContent =
                "Listening to " + receiver;

        } else {

            document.getElementById("receivedMessage").value = "";

            document.getElementById("listenStatus").textContent =
                http2.responseText ||
                "Unable to retrieve message.";
        }
    };

    http2.send();
}

function automaticListening() {

    receiveMessage();

    setTimeout(automaticListening, 1000);
}

automaticListening();

</script>

</body>
</html>