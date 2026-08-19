<?php
require_once __DIR__ . '/includes/card-categoria.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Webmaster.pt - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/nav.php'; ?>
<div class="page-wrapper">

    <main class="main-content">
    <section class="card card-destaque">
    <h2 class="card-header">Destaques</h2>
    <div class="card-body destaque-body">
        <div class="destaque-imagem"></div>
        <div class="destaque-texto">
            <h3>Montando layout com CSS</h3>
            <p>
                Class aptent taciti sociosqu ad litora torquent per conubia nostra,
                per inceptos himenaeos. Praesent rutrum malesuada urna.
                Aliquam sollicitudin. Pellentesque id nisi. Duis in mi. Pellentesque
                habitant morbi tristique senectus et netus et malesuada fames ac
                turpis egestas. Donec ac elit. Etiam posuere venenatis ante. Nunc
                ullamcorper neque ac justo. Donec id purus. Aenean non enim.
            </p>
            <a class="btn-leia-mais" href="artigo.php">Leia Mais</a>
        </div>
    </div>
    <?php include __DIR__ . '/includes/footer.php'; ?>
</section>
<div class="cards-duplas">
    <?php
    renderCardCategoria(
        'Programação',
        'Donec ac elit. Etiam posuere venenatis ante. Nun ullamcorper neque ac justo. Donec id alor purus. Aenean non enim eget diam aliquam tristique. Mauris pellentesque pulvinar dui.',
        'artigo.php'
    );
    ?>
    <?php
renderCardCategoria(
    'WebDesign',
    'Donec ac elit. Etiam posuere venenatis ante. Nun ullamcorper neque ac justo. Donec id alor purus. Aenean non enim eget diam aliquam tristique. Mauris pellentesque pulvinar dui.',
    'artigo.php'
);
?>
 
</div>

    </main>

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

</div>
</body>
</html>