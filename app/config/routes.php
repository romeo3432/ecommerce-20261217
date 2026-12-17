<?php
use App\Models\CategorieModel;

require_once __DIR__ . '/../models/CategorieModel.php';
//Flight::render('partials/header', ['categories' => $cats], 'header');
//Flight::render('partials/footer', [], 'footer');
//Flight::render('home', [], 'contenu');
//Flight::render('layout', ['titre' => 'Accueil']);
function page($vue, $donnees = []) {
    $model = new CategorieModel(Flight::db());
    $categories = $model->liste_categories();

    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, [], 'contenu');
    Flight::render('layout', $donnees);
}
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $model = new CategorieModel(Flight::db());
    $fiche = $model->trouver_categorie((int) $id);

    if (!$fiche) {
        Flight::notFound();
        return;
    }
    Flight::view()->set('fiche', $fiche);
    page('categorie', ['titre' => $fiche['nom']]);
});

Flight::route('/', function () {
    //Flight::render('home', ['titre' => 'Accueil']);
    page('home', ['titre' => 'Accueil']);
});
