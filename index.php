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
        <div class="row row-cols-2 row-cols-md-4 g-2 g-md-4">
            <?php
            //Carte catégorie plats asiatiques
            createCategoryCard("images/category/asian_food_cat.jpg", "Plats asiatiques", "Asiatiques");

            //Carte catégorie burgers
            createCategoryCard("images/category/burger_cat.jpg", "Burgers", "Burgers");

            //Carte catégorie pâtes
            createCategoryCard("images/category/pasta_cat.jpg", "Pâtes", "Pâtes");

            //Carte catégorie pizzas
            createCategoryCard("images/category/pizza_cat.jpg", "Pizzas", "Pizzas");
            ?>
        </div>

        <div class="container my-5">
            <h2 class="text-uppercase text-center">Nos plats</h2>

            <!-- Boutons -->
            <div class="buttons text-center mb-4">
                <button type="button" class="btn btn-rounded active text-uppercase m-1 px-3 py-2" data-category="asiatique">Plats asiatiques</button>
                <button type="button" class="btn btn-rounded text-uppercase" data-category="burger">Burgers</button>
                <button type="button" class="btn btn-rounded text-uppercase" data-category="pates">Pâtes</button>
                <button type="button" class="btn btn-rounded text-uppercase" data-category="pizza">Pizzas</button>
                <button type="button" class="btn btn-rounded text-uppercase" data-category="salade">Salades</button>
                <button type="button" class="btn btn-rounded text-uppercase" data-category="sandwich">Sandwich</button>
                <button type="button" class="btn btn-rounded text-uppercase" data-category="wraps">Wraps</button>
                <button type="button" class="btn btn-rounded text-uppercase" data-category="veggie">Veggie</button>
            </div>

            <!--Cards des plats générés avec JS suivant le bouton sélectionné-->
            <div class="cardDishes">
                <?php foreach ($dishes as $dish): ?>
                    <div class="card" data-category="<?= $dish['category'] ?>">
                        <div class="row g-0">
                            <div class="col-4">
                                <!--Image du plat-->
                                <img src="<?= $dish['img'] ?>" class="img-fluid" alt="<?= $dish['name'] ?>">
                            </div>
                            <div class="col-8">
                                <div class="card-body">
                                    <!--Nom du plat-->
                                    <h5 class="card-title"><?= $dish['name'] ?></h5>
                                    <!--Descripton du plat-->
                                    <p class="card-text"><?= $dish['desc'] ?></p>
                                    <!--Prix du plat-->
                                    <p class="card-text"><small class="text-body-secondary"><?= $dish['price'] ?></small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
</main>

<?php
include("footer.php");
?>