<?php
// index.php — simple contract/contact form
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contract Form</title>
</head>
<body>
  <h1>Contract Form</h1>
  <form method="post" action="submit.php">
    <label>Name: <input type="text" name="name" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Message:<br><textarea name="message" rows="5" required></textarea></label><br><br>
    <button type="submit">Submit</button>
  </form>
</body>
</html>
