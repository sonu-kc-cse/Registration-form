
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: apply.html'); exit; }

$fields = ['name'=>'Full name','email'=>'Email','phone'=>'Mobile','dob'=>'Date of birth',
           'gender'=>'Gender','course'=>'Course','address'=>'Address'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Application Details</title>
  <link rel="stylesheet" href="form.css">
</head>
<body>
<div class="box">
  <h1>Application received</h1>
  <table>
  <?php foreach ($fields as $key => $label): ?>
    <tr><th><?= $label ?></th><td><?= htmlspecialchars(trim($_POST[$key] ?? '')) ?></td></tr>
  <?php endforeach; ?>
  </table>
  <p><a href="apply.html">Back to form</a></p>
</div>
</body>
</html>