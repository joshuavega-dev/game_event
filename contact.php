<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"] ?? "");
    $email = htmlspecialchars($_POST["email"] ?? "");
    $message = htmlspecialchars($_POST["message"] ?? "");

    if (empty($name) || empty($email) || empty($message)) {
        echo "Error: All fields are required.";
        exit;
    }

    echo "<h1>Thank you, $name!</h1>";
    echo "<p>Your message has been received.</p>";
    echo "<p>Email: $email</p>";
    echo "<p>Message: $message</p>";

} else {
    echo "Invalid request.";
}
?>