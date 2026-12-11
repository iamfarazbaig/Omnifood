<?php
require __DIR__ . '/../resources/php/contact-validation.php';
function check($condition) {
    if (!$condition) { fwrite(STDERR, "Validation regression failed\n"); exit(1); }
}
$valid = ['name'=>'Example User','email'=>'person@example.com','message'=>"Hello\nWorld"];
check(validate_contact_fields($valid) === $valid);
foreach ([
    ['name'=>['Example']],
    ['email'=>['person@example.com']],
    ['message'=>['Hello']],
    ['name'=>"Example\r\nBcc: other@example.com"],
    ['email'=>"person@example.com\r\nBcc: other@example.com"],
    ['email'=>'not-an-address'],
    ['message'=>str_repeat('x',10001)],
    ['name'=>''],
    ['message'=>' '],
    ['name'=>"Example\0User"]
] as $change) {
    check(validate_contact_fields(array_replace($valid,$change)) === null);
}
check(validate_contact_fields([]) === null);
echo "12 validation cases passed; no mail sent\n";
