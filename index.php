<?php require 'db.php'?>
<?php
$name = $email = $preference = $requirements =  "";
$nameErr = $emailErr = $preferenceErr = $requirementsErr = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	
$name = $email = $preference = $requirements =  "";
  if (strlen($_POST["name"])<=5) {
    $nameErr = "Name is required";
  } else {
    $name = test_input($_POST["name"]);
    // check if name only contains letters and whitespace
    if (!preg_match("/^[a-zA-Z-' ]*$/",$name)) {
      $nameErr = "Only letters and white space allowed";
    }
  }
  
  if (empty($_POST["email"])) {
    $emailErr = "Email is required";
  } else {
    $email = test_input($_POST["email"]);
    // check if e-mail address is well-formed
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Invalid email format";
    }
    
  }
  if (empty($_POST["preference"])) {
    $preferenceErr = "Session Preference is required";
  } else {
    $preference = test_input($_POST["preference"]);
  }
  $stmt = $pdo->prepare("INSERT INTO registrations(full_name, email, session_type,comments) VALUES (?, ?, ?,?)");

        $stmt->execute([$name, $email, $preference,$requirements]);
        $successMessage = "Registration Successful!";
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>TechConf 2026 Registration</title>
</head>
<link rel='stylesheet' href='style.css'>

<body>
	
<main>
	
	<form method="post" action="<?php echo $_SERVER["PHP_SELF"];?>">
		<p><span class="error">* required field</span></p>
	<span class="form-group">
  <label for="name">First name:</label>
  <input type="text" maxlength="100" id="name" name="name" required></div>
  <span class="error">* <?php echo $nameErr;?></span>
  <div class="form-group">
  <label for="email">Email:</label>
  <input type="text"  id="email" name="email" required>
  <span class="error">* <?php echo $emailErr;?></span>
</div>
  <div class="form-group">
  Session Preference:
 <select name="preference" id="preference">
  <option value="Keynote">Keynote</option>
  <option value="Workshop">Workshop</option>
  <option value="Seminar">Seminar</option>
</select>
<span class="error">* <?php echo $preferenceErr;?></span>
</div>
<div class="form-group">
Special Requirements: 
<textarea id="requirements" name="requirements" rows="4" cols="50">
</textarea>
<span class="error">* <?php echo $requirementsErr;?></span>
</div>
<input type="submit" id='submit' name="submit" value="Confirm Registration">
        <?php if (!empty($successMessage)): ?>
            <p style="color: green; font-weight: 500;">
                <?= $successMessage ?>
            </p>
        <?php endif; ?>
</form>

<section id='read'>

	<h1>Recent Registrations</h1><?php
$sql = "SELECT * FROM registrations  LIMIT 5";

$stmt = $pdo->query($sql);
$registrations = $stmt->fetchAll();
?>
<table>
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Session Preference</th>
        <th>Special Requirements</th>

    </tr>
    <?php foreach ($registrations as $registration): ?>
        <tr>
            <td><?= $registration['id'] ?></td>
            <td><?= $registration['full_name'] ?></td>
            <td><?= $registration['email'] ?></td>
            <td><?= $registration['session_type'] ?></td>
            <td><?= $registration['comments'] ?></td>
            
           
        </tr>
    <?php endforeach ?>
</table>
</main>
<footer>
	2462003, Jinisha Shrestha
</footer>
</body>
</html>