<?php
require_once __DIR__ . '/contact-validation.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed');
}
$fields = validate_contact_fields($_POST);
if ($fields === null) {
    http_response_code(400);
    exit('Invalid contact form data');
}

$recipient = "hello@webdesigncourse.co";
$subject = 'New contact from ' . $fields['name'];
$content = "Name: " . $fields['name'] . "\nEmail: " . $fields['email'] . "\n\nMessage:\n" . $fields['message'] . "\n";

// The server's mail transport supplies the From address. Do not impersonate
// the visitor or include the visitor's display name in an email header.
$headers = 'Reply-To: ' . $fields['email'];
if (!mail($recipient, $subject, $content, $headers)) {
    http_response_code(502);
    exit('Message could not be sent');
}

header('Location: ../../index.html?success=1#form', true, 303);
exit;
