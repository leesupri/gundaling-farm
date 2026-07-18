<?php
// contact.php — Simple mail handler for Rumahweb FTP hosting
// No framework, no dependencies — works on any PHP 7.4+ host

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

// Parse JSON body
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

// Validate required fields
$name    = trim($data['name']    ?? '');
$email   = trim($data['email']   ?? '');
$subject = trim($data['subject'] ?? 'General Enquiry');
$message = trim($data['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid email']);
    exit;
}

// Sanitize
$name    = htmlspecialchars($name,    ENT_QUOTES, 'UTF-8');
$subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Send
$to      = 'info@gundalingfarm.com';
$subLine = "Gundaling Farm Enquiry: {$subject} — from {$name}";
$body    = "Name: {$name}\nEmail: {$email}\nSubject: {$subject}\n\n{$message}";
$headers = implode("\r\n", [
    "From: noreply@gundalingfarm.com",
    "Reply-To: {$email}",
    "X-Mailer: PHP/" . phpversion(),
    "Content-Type: text/plain; charset=UTF-8",
]);

$sent = mail($to, $subLine, $body, $headers);

echo json_encode(['ok' => $sent]);
?>
