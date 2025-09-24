document.addEventListener('DOMContentLoaded', function() {

    // --- Live Search Functionality ---
    const searchInput = document.getElementById('searchInput');
    const recipeGrid = document.getElementById('recipeGrid');

    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const query = searchInput.value;
            
            // Use Fetch API to send search query to the backend
            fetch('/recipe-planner/search.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'query=' + encodeURIComponent(query)
            })
            .then(response => response.text())
            .then(data => {
                recipeGrid.innerHTML = data;
            })
            .catch(error => console.error('Error:', error));
        });
    }

    // --- Meal Planner Functionality ---
    const addMealButtons = document.querySelectorAll('.btn-add-meal');

    addMealButtons.forEach(button => {
        button.addEventListener('click', function() {
            const slot = this.closest('.planner-slot');
            const day = slot.dataset.day;
            const mealTime = slot.dataset.mealTime;
            const recipeSelect = slot.querySelector('.recipe-select');
            const recipeId = recipeSelect.value;

            if (!recipeId) {
                alert('Please select a recipe.');
                return;
            }

            const data = {
                day: day,
                meal_time: mealTime,
                recipe_id: recipeId
            };

            // Use Fetch API to save the meal plan choice
            fetch('/recipe-planner/save_meal.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    // Update the UI without reloading the page
                    const mealContent = slot.querySelector('.meal-content');
                    mealContent.textContent = result.recipe_name;
                    recipeSelect.value = ''; // Reset dropdown
                } else {
                    alert('Error: ' + result.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
}); 