<?php
require("config.php");

function encryptor($action, $string)
{
    $output = false;
    $encrypt_method = "AES-256-CBC";

    $secret_key = "D.king Tobiloba";
    $secret_iv = "d.kingTobilobaIsaiah_0987654321@";
    $key = hash("sha256", $secret_key);
    $iv = substr(hash("sha256", $secret_iv), 0, 16);

    if ($action == "encrypt") {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } elseif ($action == "decrypt") {
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }

    return $output;
}

// Function to sanitize input data
function sanitizeInput($data) {
    return htmlspecialchars(trim($data));
}

function truncateString($string, $length){
    if(strlen($string) > $length) {
        return substr($string, 0, $length).'...';
    }
    return $string;
}


function getHouseRating($rating) {
	if($rating == 1.00){
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>';
                    
    } elseif($rating == 1.50){ 
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star-half-o"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>';
                    
    } elseif($rating == 2.00){ 
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>';
                    
    } elseif($rating == 2.50){ 
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star-half-o"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>';
                    
    } elseif($rating == 3.00){ 
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star-o"></i>
            <i class="fa fa-star-o"></i>';
                    
    } elseif($rating == 3.50){ 
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star-half-o"></i>
            <i class="fa fa-star-o"></i>';
                    
    } elseif($rating == 4.00){ 
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star-o"></i>';
                    
    } elseif($rating == 4.50){ 
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star-half-o"></i>';
                    
    } elseif($rating == 5.00){ 
            
            $rate = '<i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>';
    }
    return $rate;
}


function get_recommendations($conn, $user_id) {
    // Step 1: Fetch user preferences
    $preferences = [];
    $result = mysqli_query($conn, "SELECT preference_type, preference_value FROM user_preferences WHERE user_id = $user_id");
    while ($row = mysqli_fetch_assoc($result)) {
        $type = $row['preference_type'];
        $value = strtolower(trim($row['preference_value']));
        $preferences[$type][] = $value;
    }

    // ✅ Return no results if no preferences
    if (empty($preferences)) return [];

    // Start SQL components
    $where = "1";
    $scoreJoin = "";

    // ✅ INGREDIENT PREFERENCES
    if (!empty($preferences['ingredient'])) {
        $ing = implode("','", array_map(function($i) use ($conn) {
            return mysqli_real_escape_string($conn, $i);
        }, $preferences['ingredient']));

        // Join to calculate match count
        $scoreJoin .= "
            LEFT JOIN (
                SELECT ri.recipe_id, COUNT(*) AS match_score
                FROM recipe_ingredients ri
                JOIN ingredients i ON ri.ingredient_id = i.ingredient_id
                WHERE LOWER(i.name) IN ('$ing')
                GROUP BY ri.recipe_id
                HAVING COUNT(*) >= 3
            ) AS ingredient_scores ON r.recipe_id = ingredient_scores.recipe_id
        ";

        // Only keep recipes with at least 3 matching ingredients
        $where .= " AND ingredient_scores.recipe_id IS NOT NULL";
    }

    // ✅ CUISINE PREFERENCES
    if (!empty($preferences['cuisine'])) {
        $cuisines = implode("','", array_map(function($c) use ($conn) {
            return mysqli_real_escape_string($conn, $c);
        }, $preferences['cuisine']));
        $where .= " AND LOWER(r.cuisine) IN ('$cuisines')";
    }

    // ✅ DIET PREFERENCES
    if (!empty($preferences['diet'])) {
        $diets = implode("','", array_map(function($d) use ($conn) {
            return mysqli_real_escape_string($conn, $d);
        }, $preferences['diet']));
        $where .= " AND LOWER(r.diet_type) IN ('$diets')";
    }

    // ✅ ALLERGY EXCLUSION
    if (!empty($preferences['allergy'])) {
        $allergens = implode("','", array_map(function($a) use ($conn) {
            return mysqli_real_escape_string($conn, $a);
        }, $preferences['allergy']));

        $where .= " AND r.recipe_id NOT IN (
            SELECT recipe_id FROM recipe_ingredients
            WHERE ingredient_id IN (
                SELECT ingredient_id FROM ingredients
                WHERE LOWER(name) IN ('$allergens')
            )
        )";
    }

    // ✅ Final Query
    $query = "
        SELECT r.*, COALESCE(ingredient_scores.match_score, 0) AS match_score
        FROM recipes r
        $scoreJoin
        WHERE $where
        ORDER BY match_score DESC, r.recipe_id DESC
    ";

    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Query Error: " . mysqli_error($conn) . "<br>Query: " . $query);
    }

    $recipes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $recipes[] = $row;
    }

    return $recipes;
}
