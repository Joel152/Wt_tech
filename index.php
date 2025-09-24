<?php
require_once 'db_connection.php';
include 'includes/header.php';
?>

<main class="container">
    <section class="hero">
        <h1>Find Your Next Favorite Meal</h1>
        <p>Search through delicious recipes from our community.</p>
        <div class="search-container">
            <input type="text" id="searchInput" placeholder="Search for recipes by name or ingredient...">
        </div>
    </section>

    <section class="recipe-grid">
        <h2>All Recipes</h2>
        <div class="grid-container" id="recipeGrid">
            <?php
            // Initial load of all recipes
            $sql = "SELECT id, name, image_url FROM recipes ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="recipe-card">';
                    echo '<img src="/recipe-planner/assets/images/' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['name']) . '">';
                    echo '<div class="card-content">';
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<a href="/recipe-planner/recipes/recipe_detail.php?id=' . $row['id'] . '" class="btn">View Recipe</a>';
                    echo '</div></div>';
                }
            } else {
                echo "<p>No recipes found.</p>";
            }
            ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>