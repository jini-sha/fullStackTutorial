<?php

require 'session.php';

// Generating Random token and storing it in server so that attackers cannot access this token

// random_bytes () creates random bytes of length 32 bit then bin2hex converts it to hexadecimal format for secure storage

if(!isset($_SESSION['csrf_token'])){

$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

}

require 'db.php';

$error = '';

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Checking if CSRF TOKEN is Valid or not

        $isCSRFTokenValid = isset($_SESSION['csrf_token']) && isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'],$_POST['csrf_token']);

        if(!$isCSRFTokenValid){
            $error ="Some error occurred!";
        }else{

        $email = $_POST['email'];
        $password = $_POST['password'];

        if(empty($email)||empty($password)){
            $error = "Password and Email are required";
        }else{

        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = "Invalid Credentials!";
            }
    }
}
    }
} catch (Exception $e) {
    $error = "Something went wrong.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label><br>
    <input type="text" name="email"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

<!--  Passing randomly generated token as a hidden input field while sending post request. In every request both sessionID (sent via cookie) and csrf token is sent. If the form is sent by attacker, it doesn't have csrf token embedded in it. -->

    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'])?>">

    <button type="submit">Login</button>
</form>
<br>
<a href="signup.php">Go to Signup</a>
</body>
</html>