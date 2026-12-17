<?php

//Flight::render('partials/header', ['categories' => $cats], 'header');
//Flight::render('partials/footer', [], 'footer');
//Flight::render('home', [], 'contenu');
//Flight::render('layout', ['titre' => 'Accueil']);
function page($vue, $donnees = []) {
    Flight::render('partials/header', [/*'categories' => $cats*/], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, [], 'contenu');
    Flight::render('layout', $donnees);
}
Flight::route('/', function () {
    //Flight::render('home', ['titre' => 'Accueil']);
    page('home', ['titre' => 'Accueil']);
});