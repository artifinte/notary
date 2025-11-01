<?php
$to = "info@ldeednotary.com, ldnootary@gmail.com"; // ← Твой email
$subject = "New Contact Form Message";

$name = strip_tags($_POST["name"]);
$email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
$message = strip_tags($_POST["message"]);

$body = "Name: $name\nEmail: $email\n\nMessage:\n$message";

// Важно: From = твой доменный ящик, а Reply-To = email отправителя
$headers = "From: info@ldeednotary.com\r\n"; 
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (mail($to, $subject, $body, $headers)) {
  header("Location: thank-you.html");
  exit();
} else {
  echo "Sorry, something went wrong.";
}
?>