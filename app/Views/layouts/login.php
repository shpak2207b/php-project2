<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $this->e($title ?? '') ?></title>

    <link id="vendorsbundle" rel="stylesheet" media="screen, print" href="/css/vendors.bundle.css">
    <link id="appbundle" rel="stylesheet" media="screen, print" href="/css/app.bundle.css">
    <link id="myskin" rel="stylesheet" media="screen, print" href="/css/skins/skin-master.css">
    <link rel="stylesheet" href="/css/page-login-alt.css">
</head>

<body>

<div class="blankpage-form-field">
    <div class="page-logo m-0 w-100 align-items-center justify-content-center rounded border-bottom-left-radius-0 border-bottom-right-radius-0 px-4">
        <a href="/" class="page-logo-link press-scale-down d-flex align-items-center">
            <img src="/img/logo.png" alt="">
            <span class="page-logo-text mr-1">Учебный проект</span>
        </a>
    </div>

    <?= $this->section('body') ?>

</div>

<video poster="/img/backgrounds/clouds.png" id="bgvid" playsinline autoplay muted loop>
    <source src="/media/video/cc.webm" type="video/webm">
    <source src="/media/video/cc.mp4" type="video/mp4">
</video>

<script src="/js/vendors.bundle.js"></script>
</body>
</html>