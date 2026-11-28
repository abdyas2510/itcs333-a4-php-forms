<?php
declare(strict_types=1);

// ITCS333 A4: contact form
// same page shows the form and handles the POST, goes to success.php when everything is valid

error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

// short name for htmlspecialchars, everything that gets echoed goes through this
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// no warning if a field is missing, and name[]=x (array) just counts as empty
function post_field(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

$name = '';
$email = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post_field('name');
    $email = post_field('email');
    $message = post_field('message');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if (!$errors) {
        // 303 makes the browser open success.php with a GET,
        // so refreshing the thank you page doesn't send the form again
        header('Location: success.php', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
  <style>
    .error { color: red; }
  </style>
</head>
<body>
  <h1>Contact Us</h1>

  <?php if ($errors): ?>
    <p class="error">Please fix the errors below.</p>
  <?php endif; ?>

  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?= e($name) ?>"></label>
    <?php if (isset($errors['name'])): ?>
      <span class="error"><?= e($errors['name']) ?></span>
    <?php endif; ?>
    <br>

    <label>Email <input type="email" name="email" value="<?= e($email) ?>"></label>
    <?php if (isset($errors['email'])): ?>
      <span class="error"><?= e($errors['email']) ?></span>
    <?php endif; ?>
    <br>

    <label>Message <textarea name="message"><?= e($message) ?></textarea></label>
    <?php if (isset($errors['message'])): ?>
      <span class="error"><?= e($errors['message']) ?></span>
    <?php endif; ?>
    <br>

    <button type="submit">Send</button>
  </form>
</body>
</html>
