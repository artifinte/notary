<?php
// === Кому отправлять (несколько адресов через массив) ===
$recipients = [
    "info@ldeednotary.com",
    "ldnootary@gmail.com"
];

$subject = "New Contact Form Message";

// ----------------------
// 1. ANTI-SPAM: Honeypot
// ----------------------
if (!empty($_POST['company'])) {
    // Бот заполнил скрытое поле — прекращаем
    exit;
}

// ----------------------
// 2. Получаем данные
// ----------------------
$name    = isset($_POST["name"]) ? trim(strip_tags($_POST["name"])) : '';
$email   = isset($_POST["email"]) ? trim($_POST["email"]) : '';
$message = isset($_POST["message"]) ? trim(strip_tags($_POST["message"])) : '';

$email = filter_var($email, FILTER_SANITIZE_EMAIL);

// ----------------------
// 3. Валидация данных
// ----------------------
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 10) {
    // Не показываем ошибку (чтобы не подсказывать ботам)
    exit;
}

// ----------------------
// 4. Формируем письмо
// ----------------------
$body = "Name: $name\nEmail: $email\n\nMessage:\n$message";

$headers  = "From: info@ldeednotary.com\r\n"; // доменный ящик
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// ----------------------
// 5. Отправка письма
// ----------------------
foreach ($recipients as $address) {
    mail($address, $subject, $body, $headers);
}

// ----------------------
// 6. Редирект после успеха
// ----------------------
header("Location: /thank-you.html", true, 303);
exit;
?>
