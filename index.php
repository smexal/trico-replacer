<!doctype html>

<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trico Replacer</title>
    <meta name="description" content="Trico Replacer">
    <meta name="author" content="Silas Mächler">
    <meta property="og:title" content="Trico Replacer">
    <meta property="og:type" content="webapp">
    <meta property="og:url" content="https://trico-replacer.smexal.ch/">
    <meta property="og:description" content="Trico Replacer">
    <link rel="apple-touch-icon" sizes="180x180" href="./assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="./assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="./assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="./assets/favicon/site.webmanifest">
    <link rel="mask-icon" href="./assets/favicon/safari-pinned-tab.svg" color="#3d5a80">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#3d5a80">
    <link rel="stylesheet" href="./css/reset.css?v=1.0">
    <link rel="stylesheet" href="./css/styles.css?v=1.0">
</head>

<body>
    
<div class="logo">
    <img src="./assets/trico-logo.png" alt="Trico Logo" width="180" />
</div>
<div class="container">
    <?php
        require_once('./components/upload_form.php');
        require_once('./components/upload_replace.php');


        upload_form();
        upload_replace();
    ?>
    </div>
</body>
</html>

<?php



?>