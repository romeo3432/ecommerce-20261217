<?php

$dossier = __DIR__ . '/data';
$dos = __DIR__ . '/sql';
$fichier = $dossier . '/shop.sqlite';

if (file_exists($fichier)) {
    unlink($fichier);   // on repart d'une base vide
}

try {
    $pdo = new PDO('sqlite:' . $fichier);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec(file_get_contents($dos . '/schema.sql'));

    echo "Base créée : $fichier\n";
    foreach (['categorie'] as $table) {
        $n = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo str_pad($table, 20) . $n . " ligne(s)\n";
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
    exit(1);
}