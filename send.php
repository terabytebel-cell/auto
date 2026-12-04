<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Метод не разрешен']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$name   = trim($data['name'] ?? '');
$phone  = trim($data['phone'] ?? '');
$course = trim($data['course'] ?? '');

if (empty($name) || empty($phone)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Заполните имя и телефон']);
    exit;
}

$to = 'grom6078@yandex.ru';
$subject = 'Новая заявка с сайта Авто+ (' . $course . ')';

$message = "Новая заявка на обучение в автошколе «Авто+»:\n\n"
         . "Курс и оплата: " . $course . "\n"
         . "Имя ученика: " . $name . "\n"
         . "Телефон: " . $phone . "\n"
         . "Дата и время: " . date('d.m.Y H:i');

// Отправитель должен быть с твоего домена, чтобы Яндекс не заблокировал письмо
$headers = "From: Автошкола Авто+ <noreply@terabytebel.ru>\r\n"
         . "Reply-To: grom6078@yandex.ru\r\n"
         . "Content-Type: text/plain; charset=utf-8\r\n";

if (mail($to, $subject, $message, $headers)) {
    echo json_encode(['status' => 'ok']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Ошибка отправки почты на сервере']);
}
