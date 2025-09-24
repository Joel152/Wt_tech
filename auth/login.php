<?php
require_once '../db_connection.php';

$email = $password = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["email"]))) { $errors[] = "Please enter email."; } else { $email = trim($_POST["email"]); }
    if (empty(trim($_POST["password"]))) { $errors[] = "Please enter your password."; } else { $password = trim($_POST["password"]); }

    if (empty($errors)) {
        $sql = "SELECT id, username, password_hash FROM users WHERE email = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if (mysqli_stmt_fetch($stmt)) {
                        if (password_verify($password, $hashed_password)) {
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            header("location: ../index.php");
                            exit();
                        } else { $errors[] = "The password you entered was not valid."; }
                    }
                } else { $errors[] = "No account found with that email."; }
            } else { $errors[] = "Oops! Something went wrong."; }
            mysqli_stmt_close($stmt);
        }
    }
}
include '../includes/header.php';
?>
<main class="container form-container">
    <h2>Login</h2>
    <p>Please fill in your credentials to login.</p>
    <?php if(isset($_GET['registered'])): ?>
        <div class="success-box"><p>Registration successful! Please log in.</p></div>
    <?php endif; ?>
    <?php if(!empty($errors)): ?>
        <div class="error-box"><?php foreach($errors as $error) echo "<p>$error</p>"; ?></div>
    <?php endif; ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo $email; ?>"></div>
        <div class="form-group"><label>Password</label><input type="password" name="password"></div>
        <div class="form-group"><input type="submit" class="btn" value="Login"></div>
        <p>Don't have an account? <a href="register.php">Sign up now</a>.</p>
    </form>
</main>
<?php include '../includes/footer.php'; ?>