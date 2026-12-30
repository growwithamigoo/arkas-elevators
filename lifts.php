<?php
$title = 'Lifts for homes, apartments, hospitals and warehouses | Arkas Elevators';
$description = 'Compare home, passenger, hospital, goods and glass lifts from Arkas Elevators in Vijayawada, and see what to decide before you order.';
require __DIR__ . '/includes/header.php';
$heading = 'Lifts for every kind of building';
$lead = 'Start with who or what the lift will carry. The size, doors and finish follow from that.';
$banner = 'stock/cabin-wood.webp';
require __DIR__ . '/includes/page-header.php';
?>
<div class="container">
    <?php $i = 0; foreach ($lifts as $key => $lift): $flip = $i++ % 2; ?>
    <section class="lift-type" id="<?= $key ?>">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6<?= $flip ? ' order-lg-2' : '' ?>">
                <img class="photo r-43" src="assets/img/stock/<?= e($lift['img']) ?>" alt="<?= e($lift['alt']) ?>"<?= $i > 1 ? ' loading="lazy"' : '' ?>>
            </div>
            <div class="col-lg-6">
                <h2><?= e($lift['name']) ?></h2>
                <p class="mt-3"><?= e($lift['text']) ?></p>
                <dl class="spec">
                    <dt>Suits</dt><dd><?= e($lift['for']) ?></dd>
                    <dt>What we'll settle with you</dt>
                    <dd><ul><?php foreach ($lift['decide'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul></dd>
                </dl>
                <a class="btn btn-brand" href="contact.php?lift=<?= $key ?>">Ask about <?= e(strtolower($lift['name'])) ?></a>
            </div>
        </div>
    </section>
    <?php endforeach; ?>
    <p class="text-secondary small pb-4">Photos on this page show typical lifts of each type. See the <a href="gallery.php">gallery</a> for photos of our own work.</p>
</div>
<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
