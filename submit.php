<?php
// submit.php
// Simple processing and display

// Get POST data safely (basic)
$name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
$email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
$address = isset($_POST['address']) ? htmlspecialchars(trim($_POST['address'])) : '';

if (!$name || !$email || !$phone || !$address) {
  echo "<h2>Error: Please fill all the fields.</h2>";
  exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application Success</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;}
    .result { background: #fff; border:1px solid #ddd; max-width:600px; margin:auto; padding:20px; border-radius:4px; }
    .result h1 { color:#333; text-align:center; }
    .result p { margin:10px 0; }
    .label { font-weight:bold; }
  </style>
</head>
<body>
  <div class="result">
    <h1>Thank you, your application has been submitted!</h1>
    <p><span class="label">Name:</span> <?php echo $name; ?></p>
    <p><span class="label">Email:</span> <?php echo $email; ?></p>
    <p><span class="label">Phone Number:</span> <?php echo $phone; ?></p>
    <p><span class="label">Address:</span> <?php echo nl2br($address); ?></p>
  </div>
</body>
</html>
