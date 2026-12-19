<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $plan = htmlspecialchars(trim($_POST['plan'] ?? 'General'));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if ($name === '' || $phone === '') {
        header('Location: index.php?status=error');
        exit;
    }

    $row = date('Y-m-d H:i:s') . " | $name | $phone | $plan | $message" . PHP_EOL;
    file_put_contents('inquiries.txt', $row, FILE_APPEND | LOCK_EX);

    @mail('aradesignstvm@gmail.com', "ARA Inquiry: $name ($plan)", "Name: $name\nPhone: $phone\nPlan: $plan\nMessage: $message", "From: noreply@ara-designstvm.com");
    header('Location: index.php?status=success');
    exit;
}
header('Location: index.php');
