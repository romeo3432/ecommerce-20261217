<div
    style="background:#1F1B16;color:#F5EFE6;text-align:center;font-size:13px;letter-spacing:.08em;text-transform:uppercase;padding:12px 24px">
    Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>

<header class="entete">
    <a href="/" class="logo">Hexa<em>shop</em></a>

<nav class="menu">
    <a href="/">Accueil</a>
    <a href="/produits">Produits</a>
    <?php foreach ($categories as $categorie): ?>
        <a href="/categorie/<?= (int) $categorie['id'] ?>"><?= htmlspecialchars($categorie['nom']) ?></a>
    <?php endforeach; ?>
    <a href="#contact">Contact</a>
</nav>

    <a href="#" class="bouton">Panier</a>
</header>