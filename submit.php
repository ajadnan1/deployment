<?php
// submit.php — process form submission safely
function clean($v) {
  return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$message = clean($_POST['message'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Submission Result</title>
</head>
<body>
  <h2>Form Submitted Successfully</h2>
  <p><strong>Name:</strong> <?= $name ?></p>
  <p><strong>Email:</strong> <?= $email ?></p>
  <p><strong>Message:</strong> <?= nl2br($message) ?></p>
  <p><a href="index.php">Back to form</a></p>
</body>
</html>
