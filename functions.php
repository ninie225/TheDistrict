<?php
function renderCategoryCard($img, $alt, $text) {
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
?>