<?php
require_once '../db_connection.php';

$username = $email = $password = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate inputs
    if (empty(trim($_POST["username"]))) { $errors[] = "Please enter a username."; } else { $username = trim($_POST["username"]); }
    if (empty(trim($_POST["email"]))) { $errors[] = "Please enter an email."; } else { $email = trim($_POST["email"]); }
    if (empty(trim($_POST["password"]))) { $errors[] = "Please enter a password."; } elseif (strlen(trim($_POST["password"])) < 6) { $errors[] = "Password must have at least 6 characters."; } else { $password = trim($_POST["password"]); }

    // If no errors, insert into database
    if (empty($errors)) {
        $sql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Hash password for security
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "sss", $username, $email, $password_hash);

            if (mysqli_stmt_execute($stmt)) {
                header("location: login.php?registered=true");
                exit();
            } else {
                $errors[] = "This email is already registered.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
include '../includes/header.php';
?>
<main class="container form-container">
    <h2>Register</h2>
    <p>Please fill this form to create an account.</p>
    <?php if(!empty($errors)): ?>
        <div class="error-box"><?php foreach($errors as $error) echo "<p>$error</p>"; ?></div>
    <?php endif; ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="form-group"><label>Username</label><input type="text" name="username" value="<?php echo $username; ?>"></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo $email; ?>"></div>
        <div class="form-group"><label>Password</label><input type="password" name="password"></div>
        <div class="form-group"><input type="submit" class="btn" value="Submit"></div>
        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </form>
</main>
<?php include '../includes/footer.php'; ?>