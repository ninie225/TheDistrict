<?php
function createCategoryCard($img, $alt, $text) {
    echo "
    <div class='col'>
        <div class='card px-md-4'>
            <img src='$img' class='card-img-top rounded-circle' alt='$alt'>
            <div class='card-body'>
                <p class='card-text'>$text</p>
            </div>
        </div>
    </div>";
}

$dishes = [
    // Plats asiatiques
    [
        "name" => "Sushis saumon",
        "desc" => "Riz vinaigré enveloppé d’une fine tranche de saumon",
        "price" => "4,90€",
        "img" => "images/food/sushiSaumon.jpg",
        "category" => "asiatique"
    ],
    [
        "name" => "Gyozas",
        "desc" => "Raviolis de poulet et légumes servis avec leur sauce soja",
        "price" => "5,50€",
        "img" => "images/food/gyozas.jpg",
        "category" => "asiatique"
    ],

    // Burgers
    [
        "name" => "Cheeseburger",
        "desc" => "Pain brioché, steak haché, fromage fondant, sauce maison",
        "price" => "8,90€",
        "img" => "images/food/cheeseburger.jpg",
        "category" => "burger"
    ],

    [
        "name" => "Burger crispy chicken",
        "desc" => "Pain tendre, poulet mariné, basilic, salade romaine, cornichons",
        "price" => "6,80€",
        "img" => "images/food/burger-chicken.jpg",
        "category" => "burger"
    ],

    // Pâtes
    [
        "name" => "Spaghetti",
        "desc" => "Spaghetti à la bolognaise maison",
        "price" => "7,20€",
        "img" => "images/food/spaghetti.jpg",
        "category" => "pates"
    ],

    [
        "name" => "Tagliatelles au saumon",
        "desc" => "Tagliatelles au saumon mariné avec sa sauce crémeuse au citron et parmesan",
        "price" => "7,80€",
        "img" => "images/food/tagliatelles-saumon.webp",
        "category" => "pates"
    ],


    // Pizza
    [
        "name" => "Margherita",
        "desc" => "Tomate, mozzarella, basilic frais",
        "price" => "8,50€",
        "img" => "images/food/pizza-margherita.jpg",
        "category" => "pizza"
    ],

    [
        "name" => "Salmone",
        "desc" => "Crème, mozzarella, saumon fumé, pousses d'épinard, coulis de basilic",
        "price" => "8,50€",
        "img" => "images/food/pizza-salmon.png",
        "category" => "pizza"
    ],

    // Salade
    [
        "name" => "Salade César",
        "desc" => "Laitue croquante, poulet grillé, parmesan, croûtons",
        "price" => "6,80€",
        "img" => "images/food/cesar_salad.jpg",
        "category" => "salade"
    ],

    //Sandwich
    [
        "name" => "Sandwich italien",
        "desc" => "Pain ciabatta garni de jambon cru, mozzarella fondante, tomates fraîches et roquette",
        "price" => "5,80€",
        "img" => "images/food/sandwich-italien.jpg",
        "category" => "sandwich"
    ],

    [
        "name" => "Sandwich jambon beurre",
        "desc" => "Baguette au jambon cuit lentement et à la mayonnaise au miel",
        "price" => "6,80€",
        "img" => "images/food/sandwich-jambonbeurre.jpg",
        "category" => "sandwich"
    ],


    //Wraps
    [
        "name" => "Wraps",
        "desc" => "Tortilla de blé roulée garnie de poulet grillé, crudités croquantes et sauce légère au yaourt",
        "price" => "5,50€",
        "img" => "images/food/wraps.jpg",
        "category" => "wraps"
    ],

    //Veggie
    [
        "name" => "Veggie Burger",
        "desc" => "Pain complet, galette de légumes, crudités fraîches",
        "price" => "9,50€",
        "img" => "images/food/veggie_burger.jpg",
        "category" => "veggie"
    ],

    [
        "name" => "Sauté aigre-doux",
        "desc" => "Tofu aigre-doux, riz, mangues et poivrons",
        "price" => "10,50€",
        "img" => "images/food/tofu.jpg",
        "category" => "veggie"
    ],
];

?>