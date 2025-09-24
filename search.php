<?php
require_once 'db_connection.php';

$output = '';
if (isset($_POST["query"])) {
    $search = mysqli_real_escape_string($conn, $_POST["query"]);
    // Search by name or ingredients
    $query = "SELECT id, name, image_url FROM recipes WHERE name LIKE '%".$search."%' OR ingredients LIKE '%".$search."%'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            $output .= '
            <div class="recipe-card">
                <img src="/recipe-planner/assets/images/' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['name']) . '">
                <div class="card-content">
                    <h3>' . htmlspecialchars($row['name']) . '</h3>
                    <a href="/recipe-planner/recipes/recipe_detail.php?id=' . $row['id'] . '" class="btn">View Recipe</a>
                </div>
            </div>';
        }
    } else {
        $output = '<p>No recipes found matching your search.</p>';
    }
    echo $output;
}
?>