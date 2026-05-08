-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 08, 2026 at 08:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `recipe_recommendation`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'adminuser123', '$2y$10$ShS9w6jSqFQmG3VRgN2xneg2rP4YE5LiNMKmxqepAUBTVGejM/lWW');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `description`) VALUES
(1, 'Rice Dishes', 'Rice-based meals like Jollof, Fried Rice, etc.'),
(2, 'Soups & Stews', 'Nigerian traditional soups eaten with swallows'),
(4, 'Snacks & Small Chops', 'Light finger foods and snacks'),
(5, 'Protein Dishes', 'Meat and fish-based delicacies'),
(6, 'One-Pot Traditional Meals', 'Complete meals cooked in one pot'),
(7, 'Salads & Sides', 'Sides like plantains, yam, and salad'),
(8, 'Beverages', 'Nigerian drinks like Zobo, Kunu, etc.');

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--

CREATE TABLE `ingredients` (
  `ingredient_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`ingredient_id`, `name`) VALUES
(96, 'assorted meats'),
(87, 'baking powder'),
(97, 'banga spice mix'),
(12, 'beans'),
(90, 'beef'),
(98, 'beletete leaves'),
(14, 'bell pepper'),
(78, 'bitterleaf'),
(88, 'butter'),
(81, 'calabash nutmeg (ehuru)'),
(92, 'carrot'),
(72, 'chicken'),
(93, 'coconut milk'),
(61, 'Cow foot'),
(57, 'Crayfish'),
(69, 'curry powder'),
(89, 'eggs'),
(8, 'egusi'),
(86, 'flour'),
(17, 'garlic'),
(18, 'ginger'),
(80, 'goat head'),
(67, 'green pepper'),
(13, 'ground crayfish'),
(100, 'ground ogiri'),
(75, 'ground pepper'),
(65, 'liver'),
(82, 'locust beans (ugba)'),
(16, 'mackerel'),
(11, 'meat'),
(66, 'mixed vegetables(carrots, green beans, peas, sweet corn)'),
(73, 'mixed vegetables(carrots,green beans, peas,sweet corn)'),
(76, 'ogbono seeds'),
(56, 'Okra'),
(3, 'onion'),
(68, 'onions'),
(95, 'palm nuts'),
(9, 'palm oil'),
(79, 'peanuts'),
(64, 'Pepper'),
(99, 'periwinkle'),
(62, 'Potash'),
(91, 'potato'),
(94, 'prawns'),
(4, 'red pepper'),
(1, 'rice'),
(6, 'salt'),
(84, 'scent leaves'),
(15, 'scotch bonnet'),
(83, 'scotch bonnet peppers'),
(7, 'seasoning cube'),
(74, 'seasoning cubes'),
(71, 'soy sauce'),
(10, 'spinach'),
(58, 'Stock fish'),
(70, 'thyme'),
(2, 'tomato'),
(59, 'Ugu'),
(63, 'Utazi leaves'),
(5, 'vegetable oil'),
(77, 'vegetable stock'),
(60, 'Water'),
(85, 'yam tuber');

-- --------------------------------------------------------

--
-- Table structure for table `nutrition_facts`
--

CREATE TABLE `nutrition_facts` (
  `nutrition_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `calories` decimal(10,2) NOT NULL,
  `protein` decimal(10,2) NOT NULL,
  `carbohydrates` decimal(10,2) NOT NULL,
  `fat` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `nutrition_facts`
--

INSERT INTO `nutrition_facts` (`nutrition_id`, `recipe_id`, `calories`, `protein`, `carbohydrates`, `fat`, `created_at`) VALUES
(1, 6, 350.00, 12.00, 40.00, 15.00, '2025-06-07 15:22:50'),
(2, 7, 350.00, 15.00, 45.00, 12.00, '2025-06-08 17:07:15'),
(3, 8, 350.00, 25.00, 7.00, 25.00, '2025-06-08 18:15:08'),
(4, 9, 450.00, 25.00, 12.00, 35.00, '2025-06-09 11:24:33'),
(6, 11, 623.00, 37.00, 7.00, 42.00, '2025-06-09 15:01:01'),
(7, 12, 375.00, 7.00, 65.00, 18.00, '2025-06-09 18:37:27'),
(8, 13, 300.00, 10.00, 30.00, 18.00, '2025-06-09 19:05:44'),
(9, 14, 460.00, 7.00, 55.00, 12.00, '2025-06-09 19:35:16'),
(10, 15, 570.00, 28.00, 18.00, 35.00, '2025-06-09 19:54:37'),
(11, 16, 470.00, 15.00, 21.00, 37.00, '2025-06-09 21:44:37');

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `recipe_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `instructions` longtext DEFAULT NULL,
  `diet_type` varchar(100) NOT NULL,
  `cuisine` varchar(100) NOT NULL,
  `prep_time` int(11) DEFAULT NULL,
  `cooking_time` int(11) DEFAULT NULL,
  `servings` int(11) DEFAULT NULL,
  `accompaniments` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`recipe_id`, `category_id`, `name`, `description`, `instructions`, `diet_type`, `cuisine`, `prep_time`, `cooking_time`, `servings`, `accompaniments`, `image_path`, `created_at`) VALUES
(1, 1, 'Jollof Rice', 'A classic Nigerian rice dish cooked in a rich tomato and pepper sauce.', 'Blend tomatoes, peppers and onions\r\nFry the mixture in oil with spices\r\nAdd tomato paste and stir\r\nAdd stock (seasoning) and parboiled rice\r\nCover and cook until done\r\nGarnish with vegetables or proteins', 'non-vegetarian', 'Nigerian', 45, 35, 4, 'Fried Chicken, Salad, Moi Moi, Peppered Snail or Gizzard', 'jollof_rice.jpg', '2025-06-05 18:03:00'),
(2, 2, 'Egusi Soup', 'A thick soup made from ground melon seeds, vegetables, and meats.', 'Season and cook meat\r\nFry grounded egusi in palm oil\r\nAdd blended peppers and onions\r\nPour in stock and simmer\r\nAdd meat and stir in vegetables\r\nCook until thick and rich', 'non-vegetarian', 'Nigerian', 15, 15, 5, 'Pounded Yam, Eba, Amala, Fufu, Semovita', 'egusi_soup.jpg', '2025-06-05 18:03:00'),
(3, 4, 'Moi Moi', 'A steamed pudding made from blended beans, oil, and spices.', 'Soak and peel beans\r\nBlend with onions and peppers\r\nAdd oil, seasoning and optional proteins\r\nPour into containers or wraps\r\nSteam until solid and cooked', 'vegetarian', 'Nigerian', 30, 30, 6, 'Pap, Custard, Fried rice, Jollof rice, White rice', 'moi_moi.jpg', '2025-06-05 18:03:00'),
(4, 2, 'Okra Soup', 'Slimy, healthy soup made with okra and assorted meats.', 'Wash the meat thoroughly and place it in a pot.\r\nAdd salt and seasoning to taste.\r\nPour in one cup of water and boil the meat until tender.\r\nWash the stock fish and add it to the meat halfway through cooking.\r\nBlend the scotch bonnet and crayfish together into a smooth paste.\r\nAdd the blended mixture to the pot and stir.\r\nPour in the palm oil and allow it to simmer for 5 minutes.\r\nAdd the chopped okra and stir to combine.\r\nPour in the remaining one cup of water and cook for 5 - 7 minutes while stirring continuously.\r\nAdd the shredded ugu leaves and stir\r\nLet it simmer for another 2 minutes to retain the green color of the vegetables.\r\nTaste the soup and adjust salt or seasoning if needed.\r\nTurn off the heat and allow it to sit for a few minutes before serving', 'non-vegetarian', 'Nigerian', 15, 15, 4, 'Pounded Yam, Eba, Amala, Fufu, Semovita', 'okra.jpeg', '2025-06-06 05:17:23'),
(5, 5, 'Nkwobi', 'A spicy delicacy made with cow foot and rich palm oil sauce.', 'Wash and boil cow foot with onions and seasoning until soft.\r\nDissolve potash in water and strain.\r\nMix palm oil and potash water until it thickens (ncha).\r\nAdd ground crayfish, pepper, and seasoning.\r\nAdd the cooked cow foot and stir until coated.\r\nGarnish with sliced onions and utazi leaves', 'non-vegetarian', 'Nigerian', 30, 30, 4, 'Palm Wine, White porridge yam', 'nkwobi.jpeg', '2025-06-06 05:17:23'),
(6, 1, 'Fried rice', 'This is a vibrant and savory Nigerian party dish made by stir-frying cooked rice with vegetables like carrots, green peas, and sweetcorn, often seasoned with curry, thyme, and onions.', 'Wash and parboil the rice for about 10 minutes\r\nDrain and rinse with cold water to stop cooking and set rice aside in a pan\r\nHeat oil and sautÃ© onions and garlic until fragrant\r\nAdd diced liver or cooked meat and stir-fry for 2 to 3 minutes\r\nAdd mixed vegetables and green pepper, stir and cook for another 3 to 5 minutes\r\nSeason with curry powder, thyme, seasoning cube, salt and soy sauce (if using)\r\nAdd the stock and bring to a boil\r\nAdd the parboiled rice into the boiling stock and mix well\r\nCover and cook on medium heat until the rice absorbs the liquid and becomes soft\r\nStir occasionally to avoid burning and ensure even cooking\r\nOnce cooked and dry, fluff the rice and allow it to sit covered for 5 minutes before serving.', 'vegetarian', 'Nigerian', 20, 30, 4, 'Fried Plantains, Moi Moi, Fried Chicken, Salad', 'recipe_1749309769.jpeg', '2025-06-07 15:22:50'),
(7, 6, 'Beans Porridge (Ewa riro)', 'Beans Porridge (or Porridge Beans) is a hearty, protein-packed Nigerian dish made by simmering brown or black-eyed beans with onions, palm oil, pepper, and sometimes ripe plantains or yam.', 'Pick the beans to remove stones and dirt.\r\nRinse and place in a pot with enough water to cover the beans by about 2 inches.\r\nBoil for 5â€“10 minutes, then discard the water to reduce flatulence (optional but recommended).\r\nAdd fresh water and cook the beans until soft. This can take 45â€“60 minutes (or use a pressure cooker for ~15 minutes).\r\nIn a separate pan, heat palm oil.\r\nAdd chopped onions and sautÃ© until translucent.\r\nAdd blended tomatoes and peppers.\r\nCook until the sauce thickens and the oil begins to separate (~10â€“15 minutes).\r\nAdd salt, seasoning cube, and optional crayfish.\r\nMix well and add water if it\'s too thick.\r\nSimmer on low heat for 10â€“15 minutes to allow the flavors to blend.', 'vegetarian', 'Nigerian', 20, 60, 4, 'Fried plantains, Yam or Potato, Pap (Ogi), Garri (soaked or dry), Bread', 'recipe_1749402546.jpeg', '2025-06-08 17:07:15'),
(8, 2, 'Ogbono Soup (Draw Soup)', 'Ogbono Soup is a rich, slippery Nigerian soup made from ground ogbono seeds (wild African bush mango).', 'In a small bowl, mix the ground ogbono with a few tablespoons of warm water to form a paste. This helps prevent clumping when cooking.\r\nIn a pot, heat the palm oil over medium heat.\r\nAdd chopped onions and saute for 2 to 3 minutes.\r\nAdd blended or chopped peppers and saute until fragrant (about 5 minutes).\r\nReduce heat to low and gently stir the ogbono paste into the oil and pepper mix.\r\nStir continuously to avoid lumps. You\'ll notice the soup begin to thicken and draw (become stretchy).\r\nSlowly add water or vegetable stock, stirring as you go, until it reaches your desired consistency.\r\nAdd salt and crayfish (if using).\r\nLet it simmer gently on low heat for 10â€“15 minutes, stirring occasionally so it does not burn or stick.', 'low carb', 'Nigerian', 15, 45, 3, 'Pounded yam, Eba, Amala, Fufu, Semovita', 'recipe_1749406507.jpeg', '2025-06-08 18:15:08'),
(9, 2, 'Groundnut Soup', 'Groundnut soup is a rich, nutty, and flavorful West African soup made from blended roasted peanuts.', 'Roast raw peanuts in a dry pan until golden and aromatic.\r\nLet them cool, then blend into a smooth paste using a little warm water, or use a food processor. (Alternatively, use unsweetened peanut butter.)\r\nWash and season your meat with onions, salt, seasoning cubes, and pepper and boil until tender.\r\nAdd stockfish or dry fish halfway through and reserve the meat stock.\r\nIn a separate pot, heat palm oil (if using), then add chopped onions. Saute for 2 to 3 minutes.\r\nAdd crayfish and ground pepper. Stir well.\r\nAdd the blended peanut paste and stir continuously to prevent lumps.\r\nPour in the meat stock gradually while stirring to loosen the thickness.\r\nSimmer for 10 to 15 minutes until oil begins to separate and the soup thickens.\r\nAdd the cooked meat, fish, and any other proteins.\r\nSimmer for another 10 to15 minutes to absorb flavors.\r\nStir occasionally to prevent burning.\r\nAdd ugu, spinach, or bitterleaf and stir.\r\nCook for another 5 minutes. Adjust salt and seasoning if needed.', 'non-vegetarian', 'Nigerian', 20, 45, 3, 'Pounded yam,Fufu, Eba, Semovita, Amala', 'recipe_1749479538.jpeg', '2025-06-09 11:24:33'),
(11, 5, 'Isi Ewu', 'Isi Ewu is a flavorful Eastern Nigerian delicacy made from goat head, slow-cooked until tender, and coated in a richly spiced palm oil and ugba (oil bean) sauce.', 'Thoroughly wash goat head parts with hot water and salt.\r\nPlace in a large pot, season with salt, onions, seasoning cubes, and boil until meat is tender and easy to chew. This may take 45 to 60 minutes.\r\nIn a bowl, mix palm oil with a small amount of dissolved potash water. Stir continuously until the mixture thickens and turns yellowish (this is called ncha or oil curdling).\r\nAdd ground crayfish, ehuru (calabash nutmeg), and blended pepper. Mix well.\r\nOnce the goat head is cooked, remove from heat and mix into the palm oil sauce.\r\nAdd ugba if using, and stir to coat all pieces thoroughly.\r\nAdjust seasoning (salt and cubes) as needed.\r\nReturn the mixture to low heat and stir gently for 5–10 minutes to allow flavors to blend.\r\nGarnish with sliced onions, scent leaves, and utazi if desired.\r\nTraditionally served in a clay pot, Isi Ewu is best eaten hot and enjoyed with a cold drink.', 'non-vegetarian', 'Nigerian', 22, 55, 3, 'Palm wine, chilled beer, soft drinks, boiled yam', 'recipe_1749486150.jpg', '2025-06-09 15:01:01'),
(12, 6, 'Yam Porridge', 'Yam Porridge (Asaro) is a thick, comforting one-pot dish made with boiled yam chunks simmered in a rich pepper and palm oil sauce.', 'Peel and cube the yam. Blend the pepper, tomato, and half the onion together.\r\nIn a large pot, add yam cubes, blended pepper mix, sliced onions, palm oil, crayfish, seasoning cubes, and water or stock.\r\nStir and bring to a boil. Cover and cook on medium heat for 20 to 25 minutes or until yam becomes soft.\r\nUse a spoon or potato masher to mash some yam chunks in the pot to help thicken the porridge.\r\nAdd more water or oil if needed to adjust consistency.\r\nIf using smoked fish or vegetables, stir them in and simmer for another 5 to10 minutes.\r\nTaste and adjust seasoning.\r\nGarnish with scent leaves, ugu, or sliced onions.\r\nServe alone or with fried plantain, eggs, or vegetables.', 'non-vegetarian', 'Nigerian', 15, 30, 5, 'Fried plantain, steamed vegetables, boiled egg (optional)', 'recipe_1749494327.jpg', '2025-06-09 18:37:27'),
(13, 4, 'Meat Pie', 'A savory pastry snack, typically filled with minced beef, diced potatoes, carrots, and onions, all simmered in a lightly seasoned gravy and enclosed in a buttery, flaky dough.', 'Heat oil in a pan, add chopped onions and sauté for 2 minutes.\r\nAdd minced beef and cook until browned.\r\nStir in potatoes, carrots, seasoning, and a little water or stock. Simmer for 5 to 8 minutes.\r\nMix flour with a tablespoon of water and stir into the filling to thicken.\r\nLet it cook until vegetables are soft and mixture is thick but not watery. Cool before using.\r\nIn a bowl, combine flour, salt, and baking powder.\r\nRub in butter/margarine until crumbly.\r\nAdd cold water gradually and mix into a soft, non-sticky dough.\r\nWrap in cling film and chill for 20 to 30 minutes.\r\nPreheat oven to 180°C (350°F).\r\nRoll out the dough on a floured surface and cut into circles (use a bowl or cutter).\r\nSpoon cooled filling onto one side of each circle.\r\nFold over to form a semicircle, seal edges with a fork.\r\nBrush tops with beaten egg.\r\nArrange pies on a lined baking tray.\r\nBake for 30–35 minutes or until golden brown.', 'non-vegetarian', 'Nigerian', 30, 30, 6, 'Tea, soft drinks, fruit juice, yogurt', 'recipe_1749496056.webp', '2025-06-09 19:05:44'),
(14, 1, 'Coconut Rice', 'A creamy and aromatic rice dish cooked in rich coconut milk and seasoned with spices, onions, and sometimes blended peppers.', 'Heat oil in a pot, saute onions and pepper until fragrant (about 3 minutes).\r\nPour in coconut milk and stock or water.\r\nStir in curry, thyme, seasoning cubes, and salt.\r\nLet it come to a gentle boil.\r\nAdd washed rice to the pot. Stir, cover, and reduce heat to low.\r\nAllow it to cook for 25 to 30 minutes, checking occasionally and adding a bit more water if necessary.\r\nStir gently to prevent burning or sticking.\r\nIf using vegetables or proteins, add them once rice is almost done and allow to steam for the last 5 minutes.\r\nOnce rice is tender and moisture is absorbed, fluff with a fork.\r\nLet rest for 5 minutes before serving.', 'vegetarian', 'Nigerian', 15, 35, 3, 'Fried plantains, grilled chicken, fried fish, coleslaw, salad', 'recipe_1749497716.png', '2025-06-09 19:35:16'),
(15, 2, 'Banga Soup (Palm Nut Soup)', 'A traditional Nigerian soup made from palm nut fruit extract. It\'s deeply flavorful, with signature native spices such as obeletientien (Banga spice), beletete leaves, and often includes smoked fish, dried fish, and assorted meats.', 'Boil the palm fruits until soft, pound gently to extract the oil.\r\nAdd water and strain to get palm fruit juice. (Skip this if using canned extract.)\r\nSeason and boil assorted meats with onions, seasoning cubes, and salt until tender.\r\nAdd dried fish and stockfish to the same pot.\r\nPour palm nut extract into the pot with meats. Add blended pepper and crayfish.\r\nStir and cook uncovered for 15 to 20 minutes to reduce and thicken slightly.\r\nAdd Banga spices and adjust salt and seasoning to taste.\r\nSimmer gently for another 15 to 20 minutes.\r\nAdd scent leaves or beletete.\r\nSimmer for another 5 to 7 minutes and turn off heat.', 'non-vegetarian', 'Nigerian', 20, 42, 5, 'Starch (Usi), pounded yam, fufu, semovita, rice', 'recipe_1749498877.jpg', '2025-06-09 19:54:37'),
(16, 2, 'Bitterleaf Soup (Ofe Onugbu)', 'A deeply savory soup made with bitterleaf (Vernonia amygdalina), assorted meats, palm oil, and traditional seasonings.', 'If using fresh bitterleaf, wash repeatedly with water (and a little salt or potash if desired) until the bitterness is reduced to your preference.\r\nIf using dried bitterleaf, soak in hot water and rinse well.\r\nSeason and boil assorted meats with onions, salt, and seasoning cubes until tender.\r\nAdd stockfish and cook until soft.\r\nIf using cocoyam: Boil, peel, and pound into a smooth paste. Add to pot.\r\nIf using egusi: Mix with water into a paste and drop in small lumps or stir in directly.\r\nPour in palm oil and crayfish. Let the mixture simmer for 10 to 15 minutes.\r\nStir in bitterleaf and ogiri (if using).\r\nAdjust salt, seasoning, and pepper.\r\nSimmer for another 15–20 minutes until soup thickens and flavors blend.\r\nStir occasionally to prevent burning. Soup should be rich and flavorful with a slightly bitter undertone.', 'non-vegetarian', 'Nigerian', 30, 45, 5, 'Pounded yam, fufu, semovita, wheat, rice', 'recipe_1749505556.jpeg', '2025-06-09 21:44:37');

-- --------------------------------------------------------

--
-- Table structure for table `recipe_ingredients`
--

CREATE TABLE `recipe_ingredients` (
  `id` int(11) NOT NULL,
  `recipe_id` int(11) DEFAULT NULL,
  `ingredient_id` int(11) DEFAULT NULL,
  `quantity` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `recipe_ingredients`
--

INSERT INTO `recipe_ingredients` (`id`, `recipe_id`, `ingredient_id`, `quantity`) VALUES
(316, 4, 56, '3 cups chopped'),
(317, 4, 9, '1/4 cup'),
(318, 4, 15, '1'),
(319, 4, 11, '400g'),
(320, 4, 6, 'to taste'),
(321, 4, 57, '2 tbsp'),
(322, 4, 58, '1 cup'),
(323, 4, 59, '1 cup shredded'),
(324, 4, 60, '2 cups'),
(325, 2, 8, '1 cup'),
(326, 2, 9, '1/2 cup'),
(327, 2, 3, '1 large'),
(328, 2, 10, '1 cup'),
(329, 2, 11, '500g'),
(330, 2, 7, '2 cubes'),
(331, 2, 6, 'to taste'),
(352, 1, 1, '2 cups'),
(353, 1, 2, '4 medium'),
(354, 1, 3, '1 large'),
(355, 1, 4, '2 large'),
(356, 1, 5, '1/4 cup'),
(357, 1, 6, 'to taste'),
(358, 1, 7, '2 cubes'),
(359, 5, 61, '1.2 kg'),
(360, 5, 9, '1/2 cup'),
(361, 5, 62, '1 tsp'),
(362, 5, 57, '2 tbsp'),
(363, 5, 3, '1 sliced'),
(364, 5, 63, '1 tbsp sliced'),
(365, 5, 6, 'to taste'),
(366, 5, 64, '1 tsp'),
(367, 5, 60, '2 cups'),
(368, 3, 12, '2 cups'),
(369, 3, 2, '2 medium'),
(370, 3, 3, '1 large'),
(371, 3, 13, '1 large'),
(372, 3, 5, '1/4 cup'),
(373, 3, 7, '1 cube'),
(374, 3, 6, 'to taste'),
(471, 8, 76, '1 cup ground'),
(472, 8, 9, '1/2 cup'),
(473, 8, 3, '1 small chopped'),
(474, 8, 75, '1 tbsp'),
(475, 8, 77, '1 cup'),
(476, 8, 6, 'to taste'),
(477, 8, 78, 'A handfull'),
(478, 8, 13, '1 tbsp'),
(479, 8, 59, 'A handfull'),
(480, 6, 1, '2 cups'),
(481, 6, 65, '1/2 cup diced'),
(482, 6, 73, '1 cup'),
(483, 6, 67, '1/4 chopped'),
(484, 6, 68, '1/4 chopped'),
(485, 6, 17, '2 gloves minced'),
(486, 6, 69, '1/2 tbsp'),
(487, 6, 70, '1/2 tbsp'),
(488, 6, 71, '2 tbsp'),
(489, 6, 5, '1/4 cup'),
(490, 6, 6, 'to taste'),
(491, 6, 72, '2kg'),
(492, 6, 7, 'to taste'),
(493, 7, 12, '2 cups'),
(494, 7, 3, '1 small chopped'),
(495, 7, 9, '3 tbsp'),
(496, 7, 2, '2 medium blended'),
(497, 7, 75, '1 tbsp'),
(498, 7, 6, 'to taste'),
(499, 7, 7, 'to taste'),
(500, 9, 79, '2 cups ground'),
(501, 9, 9, '3 tablespoons'),
(502, 9, 3, '1 medium chopped'),
(503, 9, 13, '2 teaspoons'),
(504, 9, 75, '2 tablespoons'),
(505, 9, 7, '2'),
(506, 9, 6, 'to taste'),
(507, 9, 11, '500g'),
(508, 9, 58, '1 cup'),
(509, 9, 59, '2 cups'),
(541, 11, 80, '1 chopped'),
(542, 11, 9, '1 cup'),
(543, 11, 81, '1 tablespoon'),
(544, 11, 13, '1 to 2 teaspoons'),
(545, 11, 82, '1 small cup'),
(546, 11, 83, '2 to 3 blended or pounded'),
(547, 11, 3, '1 large half chopped half for garnish'),
(548, 11, 7, '2 to 3'),
(549, 11, 6, 'to taste'),
(550, 11, 84, 'A few'),
(585, 12, 85, '1/2 medium'),
(586, 12, 9, '1 cup'),
(587, 12, 83, '2 blended'),
(588, 12, 2, '1 large'),
(589, 12, 3, '1 medium half blended half sliced'),
(590, 12, 13, '2 tablespoons'),
(591, 12, 7, '2'),
(592, 12, 6, 'to taste'),
(593, 12, 60, '1 cup'),
(639, 13, 86, '4 cups'),
(640, 13, 87, '1 teaspoon'),
(641, 13, 6, '1/2 teaspoon'),
(642, 13, 88, '200g'),
(643, 13, 89, '1'),
(644, 13, 90, '250g'),
(645, 13, 91, '1 medium diced'),
(646, 13, 92, '1 medium diced'),
(647, 13, 3, '1/2 medium chopped'),
(648, 13, 5, '1 tablespoon'),
(649, 13, 7, '1'),
(650, 13, 60, '1/2 cup cold'),
(651, 14, 1, '2 cups'),
(652, 14, 93, '1 can (400ml)'),
(653, 14, 77, '1 and half cups'),
(654, 14, 5, '2 tablespoon'),
(655, 14, 3, '1 small chopped'),
(656, 14, 83, '2 blended'),
(657, 14, 70, '1 teaspoon'),
(658, 14, 69, '1 teaspoon'),
(659, 14, 7, '2'),
(660, 14, 6, 'to taste'),
(661, 14, 94, 'A handful'),
(662, 15, 95, '800g'),
(663, 15, 96, '500g'),
(664, 15, 58, '2 pieces'),
(665, 15, 64, '1 cup blended'),
(666, 15, 3, '1 medium chopped'),
(667, 15, 13, '2 tablespoons'),
(668, 15, 7, '2'),
(669, 15, 6, 'to taste'),
(670, 15, 97, '1 teaspoon'),
(671, 15, 98, 'A handful'),
(672, 15, 99, 'A handful'),
(699, 16, 78, '2 cups washed'),
(700, 16, 96, '500g'),
(701, 16, 13, '1/2 cup'),
(702, 16, 100, '2 tablespoons'),
(703, 16, 7, '2'),
(704, 16, 6, 'to taste'),
(705, 16, 83, '2 blended'),
(706, 16, 9, '1/2 cup');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `recipe_id`, `rating`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, 'So good', '2025-06-06 22:26:30', '2025-06-06 22:55:28'),
(2, 1, 2, 4, 'Not bad', '2025-06-07 01:43:14', '2025-06-07 02:43:14'),
(3, 2, 2, 3, 'it\'s decent', '2025-06-09 19:48:21', '2025-06-09 18:48:21'),
(4, 1, 14, 4, 'So good', '2025-06-12 09:00:34', '2025-06-12 08:00:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`) VALUES
(1, 'Clement Samuel', 'clemzysammy210@gmail.com', '$2y$10$gJcQqNr7WdhkNfiY.RWZ1eSmDORKggbuOGXaN9njGPMtr76Ts0ble'),
(2, 'Isaac Samuel', 'lisam@gmail.com', '$2y$10$2aZx1FGFsRrWwELHLKSZHOOAQtCMrY5jaARtkEePwk2aXYc1LP/j.');

-- --------------------------------------------------------

--
-- Table structure for table `user_favorites`
--

CREATE TABLE `user_favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_favorites`
--

INSERT INTO `user_favorites` (`id`, `user_id`, `recipe_id`, `created_at`) VALUES
(6, 1, 9, '2025-06-09 17:24:48'),
(7, 1, 8, '2025-06-09 17:24:51'),
(12, 2, 8, '2025-06-28 16:45:25'),
(13, 2, 9, '2025-06-28 16:45:33'),
(14, 1, 11, '2025-09-21 16:10:40');

-- --------------------------------------------------------

--
-- Table structure for table `user_preferences`
--

CREATE TABLE `user_preferences` (
  `preference_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `preference_type` varchar(50) DEFAULT NULL,
  `preference_value` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_preferences`
--

INSERT INTO `user_preferences` (`preference_id`, `user_id`, `preference_type`, `preference_value`) VALUES
(111, 1, 'ingredient', 'egusi'),
(112, 1, 'ingredient', 'palm oil'),
(113, 1, 'ingredient', 'spinach'),
(114, 1, 'ingredient', 'rice'),
(115, 1, 'ingredient', 'tomato'),
(116, 1, 'ingredient', 'chicken'),
(117, 1, 'ingredient', 'vegetable oil'),
(118, 1, 'cuisine', 'nigerian'),
(119, 1, 'diet', 'non-vegetarian');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`ingredient_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `nutrition_facts`
--
ALTER TABLE `nutrition_facts`
  ADD PRIMARY KEY (`nutrition_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`recipe_id`);

--
-- Indexes for table `recipe_ingredients`
--
ALTER TABLE `recipe_ingredients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recipe_id` (`recipe_id`),
  ADD KEY `ingredient_id` (`ingredient_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_favorites`
--
ALTER TABLE `user_favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`recipe_id`),
  ADD KEY `recipe_id` (`recipe_id`);

--
-- Indexes for table `user_preferences`
--
ALTER TABLE `user_preferences`
  ADD PRIMARY KEY (`preference_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `ingredient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `nutrition_facts`
--
ALTER TABLE `nutrition_facts`
  MODIFY `nutrition_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `recipe_ingredients`
--
ALTER TABLE `recipe_ingredients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=707;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_favorites`
--
ALTER TABLE `user_favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_preferences`
--
ALTER TABLE `user_preferences`
  MODIFY `preference_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `nutrition_facts`
--
ALTER TABLE `nutrition_facts`
  ADD CONSTRAINT `nutrition_facts_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE;

--
-- Constraints for table `recipe_ingredients`
--
ALTER TABLE `recipe_ingredients`
  ADD CONSTRAINT `recipe_ingredients_ibfk_1` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`),
  ADD CONSTRAINT `recipe_ingredients_ibfk_2` FOREIGN KEY (`ingredient_id`) REFERENCES `ingredients` (`ingredient_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_favorites`
--
ALTER TABLE `user_favorites`
  ADD CONSTRAINT `user_favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `user_favorites_ibfk_2` FOREIGN KEY (`recipe_id`) REFERENCES `recipes` (`recipe_id`);

--
-- Constraints for table `user_preferences`
--
ALTER TABLE `user_preferences`
  ADD CONSTRAINT `user_preferences_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
