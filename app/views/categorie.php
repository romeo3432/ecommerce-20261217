<section style="max-width:1280px;margin:0 auto;padding:48px 40px">
    <h1><?= htmlspecialchars($fiche['nom']) ?></h1>
    <p><?= htmlspecialchars($fiche['description']) ?></p>
    <img src="/assets/images/<?= htmlspecialchars($fiche['image']) ?>"
         alt="<?= htmlspecialchars($fiche['nom']) ?>" style="max-width:100%">
</section>