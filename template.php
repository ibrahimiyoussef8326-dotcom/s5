<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Pawly — Boutique Chats & Chiens</title>
</head>
<body>
    <h1>Bienvenue chez Pawly</h1>

    <h2>Catégories</h2>
    <ul>
        <?php foreach ($produits as $produit): ?>
            <li>
                <?= htmlspecialchars($produit['nom'])?>-<?=htmlspecialchars($produit['prix'])?>
            </li>
        <?php endforeach;?>
    </ul>
</body>
</html>