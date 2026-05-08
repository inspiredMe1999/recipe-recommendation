<?php 
    include "includes/autoload.php"; 
    
    if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Initialize empty preferences
$ingredients = $cuisine = $diet = $allergies = "";

// Fetch existing preferences
$prefs = mysqli_query($conn, "SELECT preference_type, preference_value FROM user_preferences WHERE user_id = $user_id");

$ingredientArr = $allergyArr = [];

while ($row = mysqli_fetch_assoc($prefs)) {
    switch ($row['preference_type']) {
        case 'ingredient':
            $ingredientArr[] = $row['preference_value'];
            break;
        case 'cuisine':
            $cuisine = ucfirst($row['preference_value']);
            break;
        case 'diet':
            $diet = strtolower($row['preference_value']);
            break;
        case 'allergy':
            $allergyArr[] = $row['preference_value'];
            break;
    }
}

// Convert arrays back to comma-separated strings
$ingredients = implode(", ", $ingredientArr);
$allergies = implode(", ", $allergyArr);

    
    include "includes/header.php";
?>
    <style>
        .preference-section {
    display: flex;
    justify-content: space-between;
    align-items: stretch;
    gap: 2rem;
    padding: 2rem;
    /* max-width: 1100px; */
    margin: 0 auto;
    box-sizing: border-box;
    flex-wrap: wrap;
    min-height:100dvh;
  
}

.preference-image, #preference-form {
    /* flex: 1 1 49%; */
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    background: var(--black);
    padding: 2rem;
    border-radius: 10px;
    box-sizing: border-box;
}
.preference-image {
  /* flex: 1 1 40%; */
}

#preference-form {
  /* flex: 1 1 55%; */
}
.preference-image {
  flex: 1;
  /*min-width: 25rem;
  max-width: 40rem;*/
  display: flex;
  justify-content: center;
  align-items: center;
  padding:1rem;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
}

.preference-image img {
  width: 100%;
  height: 100%;
  border-radius: 10px;
  object-fit: cover;
  
}

#preference-form {
  flex: 2;
  background-color: var(--black);
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
  display: flex;
  flex-direction: column;
  gap: 1.2rem;
  color: var(--text);
}

#preference-form input,
#preference-form select {
  padding: 1.6rem;
  //border: 1px solid #444;
  border-radius: 8px;
  background-color: var(--black);
  box-shadow: -3px -3px 7px rgba(0,0,0,.3), 3px 3px 7px rgba(0,0,0,.02);
  color: var(--text);
  font-size: 1.6rem;
  width: 100%;
  transition: border-color 0.3s;
}

/*--clr-white:#f7f7f7;
		--clr-black:#1e1e1e;
		--clr-shadow:rgba(0,0,0,.3);
		--clr-lightshadow:rgba(0,0,0,0.02);
		--clr-darkshadow:rgba(0,0,0,0.7);*/
		
		

#preference-form input:focus,
#preference-form select:focus {
  border-color: var(--theme);
  outline: none;
}
#preference-form label {
    font-size:1.6rem;
    color:var(--text);
    letter-spacing:1px;
}

#preference-form h3 {
    font-size:2rem;
}
#preference-form p {
    font-size:1.6rem;
    color:var(--theme);
}
#preference-form button {
  padding: 1.5rem;
  background-color: var(--theme);
  color: #fff;
  font-weight: bold;
  font-size: 1.6rem;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.3s;
  
}

#preference-form button:hover {
  background-color: var(--theme);
}
.note {
    font-size:1.3rem;
    margin-bottom:1rem;
}

/* Responsive stacking on small screens */
/*@media (max-width: 768px) {
  .preference-section {
    flex-direction: column;
    text-align: center;
  }

  .preference-image,
  #preference-form {
    max-width: 100%;
  }

  #preference-form {
    padding: 1.5rem 1rem;
  }
}*/

@media (max-width: 768px) {
    .preference-section {
        flex-direction: column;
        padding: 2rem;
    }

    .preference-image,
  #preference-form {
        flex: 1 1 100%;
    }

      .preference-image {
        order: 1;
        margin-bottom: ;
    }

    #preference-form  {
        order: 2;
    }
}
    </style>
    
  <div class="preference-section">
  <div class="preference-image">
    <img src="uploads/img/image.png" alt="User Preferences">
  </div>

  <form id="preference-form">
  <h3>Set Preferences</h3>
  <p>Get recipe recommendations based on your preferences</p>
  <span class="note">
      <strong>Note:</strong> Help us recommend recipes you'll love by setting your food preferences!
Select your favorite ingredients, cuisines, and diet type and let us filter out recipes with ingredients you’re allergic to. Once you set your preferences, you'll start seeing personalized recommendations tailored just for you. It only takes a minute, and you can update them anytime!
  </span>

  <label>Ingredients:</label>
  <input type="text" name="ingredients" placeholder="Ingredients e.g. rice, beans, vegetable oil..." value="<?= htmlspecialchars($ingredients) ?>">

  <label>Cuisine:</label>
  <select name="cuisine">
    <option disabled>Select Cuisine</option>
    <option value="Nigerian" <?= $cuisine == "Nigerian" ? "selected" : "" ?>>Nigerian</option>
  </select>

  <label>Diet Type:</label>
  <select name="diet">
    <option disabled>Select Diet</option>
    <option value="vegetarian" <?= $diet == "vegetarian" ? "selected" : "" ?>>Vegetarian</option>
        <option value="non-vegetarian" <?= $diet == "non-vegetarian" ? "selected" : "" ?>>Non-Vegetarian</option>
    <option value="low carb" <?= $diet == "low carb" ? "selected" : "" ?>>Low Carb</option>
  </select>

  <label>Allergies:</label>
  <input type="text" name="allergies" placeholder="Allergies e.g. fish, nuts" value="<?= htmlspecialchars($allergies) ?>">

  <button type="submit">Save Preferences</button>
</form>
</div>

  <script>
    document.getElementById("preference-form").addEventListener("submit", function(e) {
      e.preventDefault();
      let formData = new FormData(this);

      fetch("ajax/save_preferences.php", {
        method: "POST",
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        Swal.fire({
          icon: data.status === 'success' ? 'success' : 'error',
          title: data.status === 'success' ? 'Preferences Saved' : 'Error',
          text: data.message
        });
      })
      .catch(error => {
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: 'Something went wrong!'
        });
      });
    });
  </script>

<?php 
    include "includes/footer.php";
?>