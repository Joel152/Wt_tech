<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe & Meal Planner</title>
    <link rel="stylesheet" href="\recipe-planner\assests\css\style.css">
</head>
<body>
    <header>
        <div class="container nav-container">
            <a href="/recipe-planner/index.php" class="logo">RecipeApp</a>
            <nav>
                <ul>
                    <li><a href="/recipe-planner/index.php">Home</a></li>
                    <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                        <li><a href="/recipe-planner/submit_recipe.php">Submit Recipe</a></li>
                        <li><a href="/recipe-planner/meal_planner.php">Meal Planner</a></li>
                        <li><a href="/recipe-planner/auth/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="/recipe-planner/auth/login.php">Login</a></li>
                        <li><a href="/recipe-planner/auth/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>