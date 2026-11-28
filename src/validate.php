<?php
declare(strict_types=1);

// ITCS333 A4: validation functions for public/index.php
// no $_POST in here so the unit tests can call them directly

function validate_required(string $v): bool
{
    // spaces only counts as empty
    return trim($v) !== '';
}

function validate_email(string $v): bool
{
    // php's built in email check, easier than writing a regex
    return filter_var($v, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_length(string $v, int $min, int $max): bool
{
    // mb_strlen and not strlen, otherwise arabic letters count as 2 bytes each
    $len = mb_strlen($v);
    return $len >= $min && $len <= $max;
}
