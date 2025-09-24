<?php
require_once 'db_connection.php';
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: auth/login.php");
    exit;
}
include 'includes/header.php';

$user_id = $_SESSION['id'];
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$meal_times = ['Breakfast', 'Lunch', 'Dinner'];

// Fetch all recipes for dropdown
$recipes_sql = "SELECT id, name FROM recipes ORDER BY name ASC";
$recipes_result = mysqli_query($conn, $recipes_sql);
$recipes_options = [];
while($row = mysqli_fetch_assoc($recipes_result)){
    $recipes_options[] = $row;
}

// Fetch planned meals
$plan_sql = "SELECT mp.day, mp.meal_time, r.name FROM meal_plan mp JOIN recipes r ON mp.recipe_id = r.id WHERE mp.user_id = ?";
$planned_meals = [];
if($stmt = mysqli_prepare($conn, $plan_sql)){
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while($row = mysqli_fetch_assoc($result)){
        $planned_meals[$row['day']][$row['meal_time']] = $row['name'];
    }
}
?>
<main class="container">
    <h1>Your Weekly Meal Planner</h1>
    <p>Select a recipe and click on a slot to add it to your plan.</p>

    <div class="planner-table-container">
        <table class="meal-planner-table">
            <thead>
                <tr>
                    <th></th>
                    <?php foreach ($days as $day) echo "<th>$day</th>"; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($meal_times as $meal_time): ?>
                <tr>
                    <td><strong><?php echo $meal_time; ?></strong></td>
                    <?php foreach ($days as $day): ?>
                        <td class="planner-slot" data-day="<?php echo $day; ?>" data-meal-time="<?php echo $meal_time; ?>">
                            <div class="meal-content">
                                <?php echo $planned_meals[$day][$meal_time] ?? 'Empty'; ?>
                            </div>
                            <div class="meal-actions">
                                <select class="recipe-select">
                                    <option value="">-- Select Recipe --</option>
                                    <?php foreach ($recipes_options as $recipe): ?>
                                        <option value="<?php echo $recipe['id']; ?>"><?php echo htmlspecialchars($recipe['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn-add-meal">Add</button>
                            </div>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php include 'includes/footer.php'; ?>