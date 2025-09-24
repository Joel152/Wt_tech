<?php
require_once 'db_connection.php';
// If user not logged in, redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: auth/login.php");
    exit;
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $user_id = $_SESSION['id'];
    $image_url = 'default.jpg'; // Default image

    // Image upload handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "assets/images/";
        $image_name = basename($_FILES["image"]["name"]);
        $image_file_type = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $unique_name = uniqid() . '.' . $image_file_type;
        $target_file = $target_dir . $unique_name;
        
        // Allow certain file formats
        if (in_array($image_file_type, ['jpg', 'png', 'jpeg', 'gif'])) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = $unique_name;
            } else { $errors[] = "Sorry, there was an error uploading your file."; }
        } else { $errors[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed."; }
    }

    if (empty($errors)) {
        $sql = "INSERT INTO recipes (name, ingredients, instructions, image_url, user_id) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssi", $name, $ingredients, $instructions, $image_url, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                header("location: index.php?submitted=true");
                exit();
            } else { $errors[] = "Something went wrong. Please try again later."; }
            mysqli_stmt_close($stmt);
        }
    }
}
include 'includes/header.php';
?>
<main class="container form-container">
    <h2>Submit a New Recipe</h2>
    <?php if(!empty($errors)): ?>
        <div class="error-box"><?php foreach($errors as $error) echo "<p>$error</p>"; ?></div>
    <?php endif; ?>
    <form action="submit_recipe.php" method="post" enctype="multipart/form-data">
        <div class="form-group"><label>Recipe Name</label><input type="text" name="name" required></div>
        <div class="form-group"><label>Ingredients (one per line)</label><textarea name="ingredients" rows="8" required></textarea></div>
        <div class="form-group"><label>Instructions</label><textarea name="instructions" rows="10" required></textarea></div>
        <div class="form-group"><label>Image</label><input type="file" name="image"></div>
        <div class="form-group"><input type="submit" class="btn" value="Submit Recipe"></div>
    </form>
</main>
<?php include 'includes/footer.php'; ?>