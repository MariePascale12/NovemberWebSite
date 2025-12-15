<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- TITRE F3 -->
    <title>November</title>

    <!-- Vendor CSS -->

    <link rel="stylesheet" href="/assets/css/theme.css" />
    <link rel="stylesheet" href="/assets/css/media.css" />
    <link rel="stylesheet" href="/assets/css/font-awesome.min.css" />

    <!-- Ton CSS personnalisé  en dernier -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,600italic,400italic,800,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Oswald:400,700,300" rel="stylesheet">
</head>

<body class="index-page">
<div id="page-wrapper">

    <!-- HEADER GLOBAL -->
    <?php echo $this->render('partials/header.html',NULL,get_defined_vars(),0); ?>

    <!-- CONTENU DE CHAQUE PAGE -->
    <main class="main">
        <?= ($this->raw($content))."
" ?>
    </main>

    <!-- FOOTER GLOBAL -->
    <?php echo $this->render('partials/footer.html',NULL,get_defined_vars(),0); ?>

</div>

<!-- Bouton scroll top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a>

<div id="preloader"></div>

<!-- Vendor JS -->
<script src="<?= ($BASE) ?>/assets/js/jquery-1.11.0.min.js"></script>
<script src="<?= ($BASE) ?>/assets/js/jquery.sudoSlider.min.js"></script>
<script src="<?= ($BASE) ?>/assets/js/global.js"></script>
<script src="<?= ($BASE) ?>/assets/js/modernizr.js"></script>
<!-- Main JS -->
<script src="<?= ($BASE) ?>/assets/js/main.js"></script>

</body>
</html>
