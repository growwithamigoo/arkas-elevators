<?php /** Inner page banner. Expects $heading, $lead, $banner (file in assets/img). */ ?>
<section class="page-header">
    <img class="page-header-img" src="assets/img/<?= e($banner) ?>" alt="">
    <div class="container">
        <h1><?= e($heading) ?></h1>
        <p><?= e($lead) ?></p>
    </div>
</section>
