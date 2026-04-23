<?php

// 🍔 Lanches
$lanches = [
    ["nome" => "FZ Burger", "imagem" => "img/burger.jpg", "preco" => 18.00],
    ["nome" => "FZ Bacon", "imagem" => "img/bacon.jpg", "preco" => 22.00],
    ["nome" => "FZ Duplo Smash", "imagem" => "img/smash.jpg", "preco" => 25.00]
];

// 🍟 Acompanhamentos
$acompanhamentos = [
    ["nome" => "Batata Frita", "imagem" => "img/batata.jpg", "preco" => 12.00],
    ["nome" => "Onion Rings", "imagem" => "img/onion.jpg", "preco" => 14.00],
    ["nome" => "Nuggets", "imagem" => "img/nuggets.jpg", "preco" => 15.00]
];

// 🥤 Refrigerantes
$refrigerantes = [
    ["nome" => "Coca-Cola", "imagem" => "img/coca.jpg", "preco" => 8.00],
    ["nome" => "Guaraná", "imagem" => "img/guarana.jpg", "preco" => 7.00],
    ["nome" => "Fanta", "imagem" => "img/fanta.jpg", "preco" => 7.00]
];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>FZ Lanches</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="header-content">
        <img src="img/logo.png" alt="Logo FZ Lanches">
        <h1>FZ Lanches</h1>
    </div>
</header>

<div class="container">

    <!-- Lanches -->
    <h2>🍔 Lanches</h2>
    <div class="produtos">
        <?php foreach($lanches as $item): ?>
            <div class="card">
                <img src="<?= $item["imagem"] ?>" alt="<?= $item["nome"] ?>">
                <h3><?= $item["nome"] ?></h3>
                <p>R$ <?= number_format($item["preco"], 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Acompanhamentos -->
    <h2>🍟 Acompanhamentos</h2>
    <div class="produtos">
        <?php foreach($acompanhamentos as $item): ?>
            <div class="card">
                <img src="<?= $item["imagem"] ?>" alt="<?= $item["nome"] ?>">
                <h3><?= $item["nome"] ?></h3>
                <p>R$ <?= number_format($item["preco"], 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Refrigerantes -->
    <h2>🥤 Refrigerantes</h2>
    <div class="produtos">
        <?php foreach($refrigerantes as $item): ?>
            <div class="card">
                <img src="<?= $item["imagem"] ?>" alt="<?= $item["nome"] ?>">
                <h3><?= $item["nome"] ?></h3>
                <p>R$ <?= number_format($item["preco"], 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>