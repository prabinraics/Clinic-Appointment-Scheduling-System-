<?php
// Server-side validation helpers

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_phone($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

function validate_date($date) {
    return (bool)strtotime($date);
}
?>
