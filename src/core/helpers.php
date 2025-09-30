<?php
// src/core/helpers.php
function getInitials($name) {
    $words = explode(' ', trim($name));
    $initials = '';
    if (isset($words[0])) {
        $initials .= strtoupper(substr($words[0], 0, 1));
    }
    if (count($words) > 1) {
        $initials .= strtoupper(substr(end($words), 0, 1));
    } else if (isset($words[0]) && strlen($words[0]) > 1) {
        $initials .= strtoupper(substr($words[0], 1, 1));
    }
    return $initials;
}