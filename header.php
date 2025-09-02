<!DOCTYPE html>
<html lang="fr">

    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Page d'accueil The District">
    <meta name="author" content="Marine RUNAVOT">
    <title><?= $pageTitle ?? "The District"; ?></title>

    <!--Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

    <!--Polices-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Domine&family=Roboto&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>


<!--Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">


    <!--Polices-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Domine&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!--Navbar-->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid d-flex justify-content-between align-items-center">

            <!--Logo The District-->
            <a class="navbar-brand" href="index.php">
                <img src="images/the_district_brand/logo_transparent.png" alt="Logo The District" width="100"
                    height="100" class="img-fluid">
            </a>

            <!--Bouton burger-->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNavDropdown">
                <ul class="navbar-nav" style="gap: 2rem;">
                    <!--Accueil-->
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Accueil</a>
                    </li>
                    <!--Catégorie-->
                    <li class="nav-item">
                        <a class="nav-link" href="categorie.php">Catégorie</a>
                    </li>
                    <!--Plats-->
                    <li class="nav-item">
                        <a class="nav-link" href="plats.php">Plats</a>
                    </li>
                    <!--Contact-->
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>

            <!--Zone pour recentrer les liens-->
            <div class="d-none d-lg-block" style="width:100px;"></div>
        </div>
    </nav>

    <!--Section entête-->
    <header class="hero-section d-flex align-items-center justify-content-start text-start">
        <div class="container hero-text text-white">
            <h1 class="display-4 mb-4">THE DISTRICT</h1>
            <p class="fs-6 mb-4">UN MENU QUI NE SE REFUSE PAS..</p>

            <!--Barre de recherche-->
            <div class="search-container opacity-50 mb-4">
                <input type="text" class="form-control search-input" placeholder="Recherche..">
            </div>
        </div>
    </header>