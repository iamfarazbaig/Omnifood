<?php
function validate_contact_fields($input) {
    foreach (['name', 'email', 'message'] as $field) {
        if (!isset($input[$field]) || !is_string($input[$field])) {
            return null;
        }
    }
    $name = trim(strip_tags($input['name']));
    $email = trim($input['email']);
    $message = trim($input['message']);
    if ($name === '' || strlen($name) > 200 ||
        preg_match('/[\x00-\x1f\x7f]/', $input['name']) ||
        strlen($email) > 254 || preg_match('/[\x00-\x1f\x7f]/', $input['email']) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $message === '' || strlen($message) > 10000) {
        return null;
    }
    return ['name' => $name, 'email' => $email, 'message' => $message];
}
