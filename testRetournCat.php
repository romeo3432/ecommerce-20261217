<?php
require __DIR__ . '/vendor/autoload.php';

$avant = get_declared_classes();
require __DIR__ . '/app/models/CategorieModel.php';
$nouvelles = array_diff(get_declared_classes(), $avant);
$classe = end($nouvelles);   
$db = require __DIR__ . '/app/config/database.php';
$model = new $classe($db);

print_r($model->liste_categories());