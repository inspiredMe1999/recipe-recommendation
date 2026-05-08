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
    background: var(--main-color);
    color: #fff;
    padding: 14px;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  button:hover {
    background: var(--main-color);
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
    <h1>Add Recipe</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="houses.php">Recipes</a> <i class="las la-angle-right"></i> <a href="add_recipe.php">Add Recipe</a></small>
    <!-- <a href="add-product.php"><i class="las la-plus"></i> Add Product</a> -->
</div>

<div class="page-content">
<form id="recipe-form" enctype="multipart/form-data">
      <label>Recipe Name:</label>
  <input type="text" name="name" placeholder="Recipe name..." required>
  
<div class="nutrition-group">
    <div class="flex">
    <div class="form-group">
        <label>Calories:</label>
  <input type="number" name="calories" step="0.01" placeholder="Calories... e.g 350, 400" required>
  </div>
  
    <div class="form-group">
  <label>Protein (g):</label>
  <input type="number" name="protein" step="0.01" placeholder="Protein... e.g 16, 18" required>
    </div>
   </div>
   
   <div class="flex">
   <div class="form-group">
       <label>Carbohydrates (g):</label>
  <input type="number" name="carbohydrates" placeholder="Carbohydrates... e.g 20, 30" step="0.01" required>
  </div>
  <div class="form-group">
  <label>Fat (g):</label>
  <input type="number" name="fat" placeholder="fat... e.g 12, 15" step="0.01" required>
  </div>
</div>
</div>

  <label>Description:</label>
  <textarea name="description" placeholder="Description..." required></textarea>
  
  <label>Instructions:</label>
  <textarea name="instructions" placeholder="Note: Press enter key after each instruction..." required></textarea>
    
    <div class="flex">
    <div class="form-group">
  <label>Category:</label>
  <select name="category_id" required>
    <option value='' disabled selected>Select Category</option>
    <!-- Dynamically populate from categories table using PHP -->
    <?php
    $result = mysqli_query($conn, "SELECT * FROM categories");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<option value='{$row['category_id']}'>{$row['name']}</option>";
    }
    ?>
  </select>
  </div>

    <div class="form-group">
  <label>Diet Type:</label>
  <select name="diet_type">
      <option value='' disabled selected>Select Diet Type</option>
      <option value="vegetarian">Vegetarian</option>
      <option value="non-vegetarian">Non-Vegetarian</option>
      <option value="low carb">Low Carb</option>
  </select>
  </div>
  </div>
    
    <div class='flex'>
      <div class="form-group">
  <label>Prep Time (mins):</label>
  <input type="number" placeholder="Prep time ...eg 60, 90" name="prep_time" required>
  </div>
  
  <div class="form-group">
  <label>Cooking Time (mins):</label>
  <input type="number" placeholder="Cooking time ...eg 60, 90" name="cooking_time" required>
  </div>
  </div>
  
  <div class="flex">
  <div class="form-group">
  <label>Cuisine:</label>
  <select name="cuisine">
      <option value='' disabled selected>Cuisine</option>
      <option value="Nigerian">Nigerian</option>
  </select>
  </div>
  
  <div class="form-group">
      <label>Accompaniments (optional):</label>
<textarea name="accompaniments" placeholder="e.g., Fried Plantain, Moi Moi, Pap"></textarea>
  </div>
  </div>
  
  <div class="flex">
      <div class="form-group">
  <label>Servings:</label>
  <input type="number" placeholder="Servings... e.g 5,6" name="servings" required>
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

<button type="button" id="submit-btn">Save Recipe</button>
</form>

</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

<script>
  const ingredientsSelect = new TomSelect("#ingredients", {
    create: true,
    onItemAdd: function(value) {
      addQuantityInput(value);
    },
    onItemRemove: function(value) {
      removeQuantityInput(value);
    },
    load: function(query, callback) {
      if (!query.length) return callback();
      fetch("../ajax/search-ingredients.php?q=" + encodeURIComponent(query))
        .then(res => res.json())
        .then(json => callback(json.map(i => ({ value: i, text: i }))))
        .catch(() => callback());
    }
  });

  const quantitiesDiv = document.getElementById('ingredients-quantities');

  function addQuantityInput(ingredient) {
  // Use a safe version of the ingredient name for ID only
  const safeId = 'qty-' + ingredient.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '');

  if (document.getElementById(safeId)) return;

  const wrapper = document.createElement('div');
  wrapper.id = safeId;
  wrapper.style.marginBottom = '10px';

  const label = document.createElement('label');
  label.innerText = `Quantity for ${ingredient}: `;
  label.htmlFor = `quantity-${safeId}`;

  const input = document.createElement('input');
  input.type = 'text';
  input.name = `quantities[${ingredient.trim().toLowerCase()}]`; // keep original name for PHP match
  input.id = `quantity-${safeId}`; // ID-safe version
  input.placeholder = 'e.g. 2 cups';
  input.required = true;
  input.style.marginLeft = '8px';

  wrapper.appendChild(label);
  wrapper.appendChild(input);
  quantitiesDiv.appendChild(wrapper);
}

  function removeQuantityInput(ingredient) {
    const safeId = 'qty-' + ingredient.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '');
    const wrapper = document.getElementById(safeId);
    if (wrapper) wrapper.remove();
  }
  
  
document.getElementById("submit-btn").addEventListener("click", function () {
  const form = document.getElementById("recipe-form");
  const formData = new FormData(form);

  fetch("../ajax/save_recipe.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      Swal.fire({
        icon: "success",
        title: "Recipe Added!",
        text: data.message || "Your recipe was successfully saved.",
        confirmButtonColor: "#3b82f6"
      }).then(() => {
        form.reset();
        location.reload(); // or redirect if needed
      });
    } else {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: data.message || "Something went wrong."
      });
    }
  })
  .catch(() => {
    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Failed to submit the form. Please try again."
    });
  });
});
  
</script>


<?php 
    include "footer.php";
?> 