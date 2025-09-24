<?php
require_once '../db_connection.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT r.name, r.ingredients, r.instructions, r.image_url, u.username 
        FROM recipes r 
        JOIN users u ON r.user_id = u.id 
        WHERE r.id = ?";
        
$recipe = null;
if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $recipe = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

if (!$recipe) {
    echo "Recipe not found.";
    exit();
}
include '../includes/header.php';
?>
<main class="container recipe-detail">
    <article>
        <h1><?php echo htmlspecialchars($recipe['name']); ?></h1>
        <p class="submitted-by">Submitted by: <?php echo htmlspecialchars($recipe['username']); ?></p>
        <img src="/recipe-planner/assets/images/<?php echo htmlspecialchars($recipe['image_url']); ?>" alt="<?php echo htmlspecialchars($recipe['name']); ?>" class="recipe-image-large">
        
        <div class="recipe-body">
            <div class="ingredients">
                <h2>Ingredients</h2>
                <p><?php echo nl2br(htmlspecialchars($recipe['ingredients'])); ?></p>
            </div>
            <div class="instructions">
                <h2>Instructions</h2>
                <p><?php echo nl2br(htmlspecialchars($recipe['instructions'])); ?></p>
            </div>
        </div>
    </article>
</main>
<?php include '../includes/footer.php'; ?>