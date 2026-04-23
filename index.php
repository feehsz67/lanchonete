<?php

class Produto {
    public $nome;
    public $imagem;
    public $preco;

    public function __construct($nome, $imagem, $preco) {
        $this->nome = $nome;
        $this->imagem = $imagem;
        $this->preco = $preco;
    }
}

// 🍔 Lanches
$lanches = [
    new Produto("FZ Burger", "img/burger.jpg", 18.00),
    new Produto("FZ Bacon", "img/bacon.jpg", 22.00),
    new Produto("FZ Duplo Smash", "img/smash.jpg", 25.00)
];

// 🍟 Acompanhamentos
$acompanhamentos = [
    new Produto("Batata Frita Crocante", "img/batata.jpg", 12.00),
    new Produto("Onion Rings", "img/onion.jpg", 14.00),
    new Produto("Nuggets", "img/nuggets.jpg", 15.00)
];

// 🥤 Refrigerantes
$refrigerantes = [
    new Produto("Coca-Cola", "img/coca.jpg", 8.00),
    new Produto("Guaraná", "img/guarana.jpg", 7.00),
    new Produto("Fanta", "img/fanta.jpg", 7.00)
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
                <img src="<?= $item->imagem ?>" alt="<?= $item->nome ?>">
                <h3><?= $item->nome ?></h3>
                <p>R$ <?= number_format($item->preco, 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Acompanhamentos -->
    <h2>🍟 Acompanhamentos</h2>
    <div class="produtos">
        <?php foreach($acompanhamentos as $item): ?>
            <div class="card">
                <img src="<?= $item->imagem ?>" alt="<?= $item->nome ?>">
                <h3><?= $item->nome ?></h3>
                <p>R$ <?= number_format($item->preco, 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Refrigerantes -->
    <h2>🥤 Refrigerantes</h2>
    <div class="produtos">
        <?php foreach($refrigerantes as $item): ?>
            <div class="card">
                <img src="<?= $item->imagem ?>" alt="<?= $item->nome ?>">
                <h3><?= $item->nome ?></h3>
                <p>R$ <?= number_format($item->preco, 2, ',', '.') ?></p>
                <button>Comprar</button>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>