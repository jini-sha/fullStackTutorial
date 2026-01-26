<?php

require 'db.php';

//generating random token and storing it in server so attackers cannot acces this token


//CSRF TOKEN GENERATE
if ($_SESSION['csrf_token']=bin2hex(random_bytes(32)));
$message = '';

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = $_POST['email'];
        $isEmailValid=filter_var($email,FILTER_VALIDATE_EMAIL);
        if (!$isEmailValid){
            $message='Please enter a valid email.';
        }else{


        $password = $_POST['password'];
        
        $isPasswordValid=(strlen($password)<8 && empty($password));
        if ($isPasswordValid){
            $message='Password must be 8 characters long';
            
        }else{
            $hashed_password=password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (email, password) VALUES (?,?)";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([$email,$hashed_password]);

        $message = "User signed up successfully";
        header('refresh: 2; url=login.php');
    }
}}
} catch (Exception $e) {
    $message = "Something went wrong.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
</head>
<body>

<h2>Signup</h2>

<?php if ($message): ?>
    <p><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label><br>
    <input type="text" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Signup</button>
</form>

<br>
<a href="login.php">Go to Login</a>

</body>
</html>
