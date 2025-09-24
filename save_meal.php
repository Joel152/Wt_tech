<?php
require_once 'db_connection.php';
// Must be logged in to save meals
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    echo json_encode(['status' => 'error', 'message' => 'Not authorized']);
    exit;
}

header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

$user_id = $_SESSION['id'];
$day = $data['day'];
$meal_time = $data['meal_time'];
$recipe_id = $data['recipe_id'];

// Use INSERT ... ON DUPLICATE KEY UPDATE to add or change a meal in a slot
$sql = "INSERT INTO meal_plan (user_id, day, meal_time, recipe_id) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE recipe_id = ?";
if($stmt = mysqli_prepare($conn, $sql)){
    mysqli_stmt_bind_param($stmt, "issii", $user_id, $day, $meal_time, $recipe_id, $recipe_id);
    if(mysqli_stmt_execute($stmt)){
        // Get recipe name to send back to the client
        $recipe_name_sql = "SELECT name FROM recipes WHERE id = ?";
        $name_stmt = mysqli_prepare($conn, $recipe_name_sql);
        mysqli_stmt_bind_param($name_stmt, "i", $recipe_id);
        mysqli_stmt_execute($name_stmt);
        $result = mysqli_stmt_get_result($name_stmt);
        $recipe = mysqli_fetch_assoc($result);
        
        echo json_encode(['status' => 'success', 'recipe_name' => $recipe['name']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Could not save meal plan.']);
    }
}
?>