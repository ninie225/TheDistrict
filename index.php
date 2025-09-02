<?php
$pageTitle = "Accueil";
include("header.php");
include("functions.php");
?>

<!--Contenu principal-->
<main>
    <div class="container my-5">
        <h2 class="text-uppercase">Nos catégories</h2>
        <p class="fs-6">Découvrez toutes nos catégories de plats ci-dessous..</p>

        <!--Cartes des catégories-->
        <div class="row row-cols-2 row-cols-md-4 mx-5 g-2 g-md-4">
            <?php
            //Carte catégorie plats asiatiques
            renderCategoryCard("images/category/asian_food_cat.jpg", "Plats asiatiques", "Asiatiques");

            //Carte catégorie burgers
            renderCategoryCard("images/category/burger_cat.jpg", "Burgers", "Burgers");

            //Carte catégorie pâtes
            renderCategoryCard("images/category/pasta_cat.jpg", "Pâtes", "Pâtes");

            //Carte catégorie pizzas
            renderCategoryCard("images/category/pizza_cat.jpg", "Pizzas", "Pizzas");
            ?>
        </div>

        <div class="container my-5">
            <h2 class="text-uppercase text-center">Nos plats</h2>

        </div>


    </div>

</main>

<?php
include("footer.php");
?>