<?php
    include "header.php"
?>
<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
  }

  form#recipe-form {
    max-width: min(90%, 1100px);
    margin: 0 auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  form#recipe-form input[type="text"],
  form#recipe-form textarea,
  .ts-control, select, input[type="number"], input[type="file"]{
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.3s ease;
    background: #fff;
  }

  form#recipe-form textarea {
    resize: vertical;
    min-height: 100px;
    line-height:1.6
  }

  form#recipe-form input:focus,
  form#recipe-form textarea:focus,
  .ts-control:focus-within {
    border-color: #3b82f6;
    outline: none;
  }

  form#recipe-form label {
    display: block;
    font-weight: 600;
    margin-bottom: 10px;
    color: #444;
  }

  /* Tom Select control styling */
  .ts-wrapper {
    margin-bottom: 20px;
  }
  .ts-dropdown .create {
  padding: 10px;
  background-color: #007bff;
  font-weight: bold;
  color:white;
  cursor: pointer;
}

.ts-dropdown .create:hover {
  background-color: #e6f0ff;
}
.ts-wrapper .ts-control input {
  padding: 10px;
  font-size: 14px;
  border: none;
  outline: none;
  color: #333;
  width:100%;
  background-color: lightgray;
}

/* Optional: Style the create option */
/*.ts-dropdown .create {
  padding: 10px;
  font-weight: bold;
  color: green;
  cursor: pointer;
  border-top: 1px solid #ddd;
}*/

.ts-dropdown .ts-input {
  border: 1px solid #ccc;
  margin: 5px;
  border-radius: 4px;
}

  .ts-wrapper.multi .ts-control {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    min-height: 45px;
    padding: 8px;
    border-radius: 8px;
    cursor: text;
  }

  .ts-wrapper.multi .ts-control > div {
    background: #3b82f6;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .ts-wrapper.multi .ts-control > div > a {
    color: #fff;
    text-decoration: none;
    font-weight: bold;
  }

  .ts-wrapper .ts-dropdown {
    border-radius: 8px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    font-size: 15px;
    background: #fff;
    border: 1px solid #ccc;
  }

  .ts-dropdown .option {
    padding: 12px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
  }

  .ts-dropdown .option:hover {
    background: #e0f0ff;
  }

  #ingredients-quantities {
    margin-top: 10px;
    margin-bottom: 25px;
  }

  #ingredients-quantities > div {
    margin-bottom: 18px;
    background: #f9fafb;
    padding: 12px;
    border-left: 4px solid #3b82f6;
    border-radius: 6px;
  }

  #ingredients-quantities label {
    font-weight: 500;
    margin-bottom: 6px;
    display: block;
    color: #333;
  }

  #ingredients-quantities input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #bbb;
    border-radius: 6px;
    font-size: 14px;
  }

  button {
    display: block;
    width: 100%;
    background: #3b82f6;
    color: #fff;
    padding: 14px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  button:hover {
    background: #2563eb;
  }
  .flex {
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:1rem;
  }
  .form-group {
      //background:red;
      flex:1;
  }

  @media (max-width: 600px) {
    form#recipe-form {
      padding: 20px;
    }

    .ts-wrapper.multi .ts-control > div {
      font-size: 13px;
    }
    .flex {
        flex-direction:column;
        gap:.5rem
    }
    .form-group {
      flex:1;
      width:100%;
  }
    button {
      font-size: 15px;
    }
  }
</style>

<main>
<div class="page-header">
    <h1>Edit Recipe</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="houses.php">Recipes</a> <i class="las la-angle-right"></i> <a href="add_recipe.php">Edit Recipe</a></small>
    <!-- <a href="add-product.php"><i class="las la-plus"></i> Add Product</a> -->
</div>

<div class="page-content">
    <?php
        
        $recipe_id = $_GET['auth_id'] ?? 0;

// Fetch main recipe info
$recipe = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM recipes WHERE recipe_id = $recipe_id"));
if (!$recipe) die("Recipe not found");

// Fetch ingredients + quantity
$ingredientData = [];
$q = mysqli_query($conn, "
  SELECT i.name, ri.quantity
  FROM recipe_ingredients ri
  JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
  WHERE ri.recipe_id = $recipe_id
");
while ($row = mysqli_fetch_assoc($q)) {
  $ingredientData[$row['name']] = $row['quantity'];
}

// Fetch nutrition facts
$nutrition = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM nutrition_facts WHERE recipe_id = $recipe_id"));

?>
<form id="recipe-form" enctype="multipart/form-data">
  <input type="hidden" name="recipe_id" value="<?= $recipe['recipe_id'] ?>">
  <input type="hidden" name="old_image" value="<?= $recipe['image_path'] ?>">
      <label>Recipe Name:</label>
  <input type="text" name="name" value="<?= htmlspecialchars($recipe['name']); ?>" required>
  
<div class="nutrition-group">
    <div class="flex">
    <div class="form-group">
        <label>Calories:</label>
  <input type="number" name="calories" value="<?= isset($nutrition['calories']) ? (float)$nutrition['calories'] : 0 ?>" step="0.01" required>
  </div>
  
    <div class="form-group">
  <label>Protein (g):</label>
  <input type="number" name="protein" step="0.01" value="<?= isset($nutrition['protein']) ? (float)$nutrition['protein'] : 0 ?>" required>
    </div>
   </div>
   
   <div class="flex">
   <div class="form-group">
       <label>Carbohydrates (g):</label>
  <input type="number" name="carbohydrates" step="0.01" value="<?= isset($nutrition['carbohydrates']) ? (float)$nutrition['carbohydrates'] : 0 ?>" required>
  </div>
  <div class="form-group">
  <label>Fat (g):</label>
  <input type="number" name="fat" step="0.01" value="<?= isset($nutrition['fat']) ? (float)$nutrition['fat'] : 0 ?>" required>
  </div>
</div>
</div>

  <label>Description:</label>
  <textarea name="description" required><?= htmlspecialchars($recipe['description']); ?></textarea>
  
  <label>Instructions:</label>
  <textarea name="instructions" rows="10" required><?= $recipe['instructions']; ?></textarea>
    
    <div class="flex">
    <div class="form-group">
  <label>Category:</label>
  <select name="category_id" required>
  <?php
  $result = mysqli_query($conn, "SELECT * FROM categories");
  while ($cat = mysqli_fetch_assoc($result)) {
    $selected = ($cat['category_id'] == $recipe['category_id']) ? 'selected' : '';
    echo "<option value='{$cat['category_id']}' $selected>{$cat['name']}</option>";
  }
  ?>
</select>
  </div>

    <div class="form-group">
  <label>Diet Type:</label>
<select name="diet_type" required>
  <option value="" disabled <?= $recipe['diet_type'] == '' ? 'selected' : '' ?>>Diet Type</option>
  <option value="vegetarian" <?= strtolower($recipe['diet_type']) == 'vegetarian' ? 'selected' : '' ?>>Vegetarian</option>
  <option value="non-vegetarian" <?= strtolower($recipe['diet_type']) == 'non-vegetarian' ? 'selected' : '' ?>>Non-Vegetarian</option>
  <option value="low carb" <?= strtolower($recipe['diet_type']) == 'low carb' ? 'selected' : '' ?>>Low Carb</option>
</select>
  </div>
  </div>
    
    <div class='flex'>
      <div class="form-group">
  <label>Prep Time (mins):</label>
  <input type="number" value="<?= htmlspecialchars($recipe['prep_time']); ?>" name="prep_time" required>
  </div>
  <div class="form-group">
  <label>Cooking Time (mins):</label>
  <input type="number" value="<?= htmlspecialchars($recipe['cooking_time']); ?>" name="cooking_time" required>
  </div>
  </div>
  
  <div class="flex">
      <div class="form-group">
  <label>Cuisine:</label>
  <select name="cuisine">
      <option value="" disabled <?= $recipe['cuisine'] == '' ? 'selected' : '' ?>>Cuisine</option>
  <option value="Nigerian" <?= strtolower($recipe['cuisine']) == 'nigerian' ? 'selected' : '' ?>>Nigerian</option>
  </select>
  </div>
  
  <div class="form-group">
      <label>Accompaniments:</label>
  <textarea name="accompaniments"><?= htmlspecialchars($recipe['accompaniments']); ?></textarea>
  
  </div>
  </div>
  
  <div class="flex">
      <div class="form-group">
  <label>Servings:</label>
  <input type="number" value="<?= htmlspecialchars($recipe['servings']); ?>" name="servings" required>
  </div>
    
    <div class="form-group">
  <label>Recipe Image:</label>
  <input type="file" name="image">
  </div>
  </div>

  <label>Ingredients:</label>
  <select id="ingredients" multiple placeholder="Add ingredients..." name="ingredients[]" required></select>

  <div id="ingredients-quantities">
    <!-- JS will populate quantity fields here -->
  </div>

<button type="button" id="submit-btn">Update Recipe</button>
</form>

</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
const existingIngredients = <?= json_encode($ingredientData) ?>;

function addQuantityInput(ingredient, quantity = "") {
  const safeId = safeIdFromName(ingredient);

  if (document.getElementById(safeId)) return;

  const div = document.createElement('div');
  div.id = safeId;
  div.innerHTML = `
    <label>Quantity for ${ingredient}:</label>
    <input type="text" name="quantities[${ingredient.trim().toLowerCase()}]" value="${quantity}" required>
  `;
  document.getElementById('ingredients-quantities').appendChild(div);
}

function safeIdFromName(str) {
  return 'qty-' + str.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '');
}

// Remove the quantity input for a given ingredient
function removeQuantityInput(ingredient) {
  const id = safeId(ingredient);
  const el = document.getElementById(id);
  if (el) el.remove();
}

document.addEventListener("DOMContentLoaded", () => {
  const tom = new TomSelect("#ingredients", {
    create: true,
    valueField: "value",
    labelField: "text",
    searchField: "text",

    // AJAX search
    load: function(query, callback) {
      if (!query.length) return callback();
      fetch("../ajax/search-ingredients.php?q=" + encodeURIComponent(query))
        .then(res => res.json())
        .then(json => {
          callback(json.map(name => ({
            value: name,
            text: name
          })));
        })
        .catch(() => callback());
    },

    onItemAdd: function(value) {
      addQuantityInput(value, existingIngredients[value] || "");
    },
    onItemRemove: function(value) {
      removeQuantityInput(value);
    }
  });

  // Preload existing ingredients (for edit mode)
  Object.keys(existingIngredients).forEach(name => {
    tom.addOption({ value: name, text: name });
    tom.addItem(name);
    addQuantityInput(name, existingIngredients[name]);
  });
});


document.getElementById("submit-btn").addEventListener("click", function () {
  const form = document.getElementById("recipe-form");
  const formData = new FormData(form);

  fetch("../ajax/update_recipe.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      Swal.fire({
        icon: "success",
        title: "Recipe Updated!",
        text: data.message,
        confirmButtonColor: "#3b82f6"
      }).then(() => {
        window.location.href = "recipes.php"; // or wherever you want
      });
    } else {
      Swal.fire({
        icon: "error",
        title: "Update Failed",
        text: data.message || "Something went wrong."
      });
    }
  })
  .catch(() => {
    Swal.fire({
      icon: "error",
      title: "Network Error",
      text: "Please try again later."
    });
  });
});
</script>


<?php 
    include "footer.php";
?> 