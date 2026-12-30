<?php
$title = 'Gallery | Arkas Elevators, Vijayawada';
$description = 'Photos of lift work by Arkas Elevators, plus cabin, door and shaft ideas for your own building.';
require __DIR__ . '/includes/header.php';
$heading = 'Our work, and ideas for yours';
$lead = 'Photos from our own jobs come first. Below them are finishes and styles worth talking about.';
$banner = 'stock/display.webp';
require __DIR__ . '/includes/page-header.php';
// Add new job photos to assets/img/work and list them here.
$work = [
    ['collapsible-gate.webp', 'Black collapsible lift gate set in a brown marble wall', 'Collapsible gate in a marble surround'],
    ['controller.webp', 'Open lift controller cabinet with wiring to the machine below', 'Controller and machine wiring'],
    ['door-operator.webp', 'Lift door operator with rollers and track above an opening', 'Door operator and track'],
];
$ideas = [
    ['cabin-wood.webp', 'Lift cabin with wood panels and steel doors', 'Wood panels with brushed steel'],
    ['cabin-blue.webp', 'Lift cabin with cool blue lighting', 'All-steel cabin'],
    ['buttons.webp', 'Round lift buttons on a dark steel panel', 'Round buttons on dark steel'],
    ['display.webp', 'Lift floor display showing an up arrow and the number two', 'Flush floor display'],
    ['lobby.webp', 'Lobby with two stainless steel passenger lifts', 'Paired lifts in a stone lobby'],
    ['atrium.webp', 'Lift shafts rising through a glass atrium', 'Open shaft in an atrium'],
];
?>
<section>
    <div class="container">
        <h2 class="mb-4">From our jobs</h2>
        <div class="row g-4">
            <?php foreach ($work as [$file, $alt, $caption]): ?>
            <figure class="col-md-4"><img class="photo r-45" src="assets/img/work/<?= e($file) ?>" alt="<?= e($alt) ?>"><figcaption><?= e($caption) ?></figcaption></figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="mist">
    <div class="container">
        <h2>Styles to consider</h2>
        <p class="lead-text mt-2 mb-4">Stock photos for inspiration, not Arkas installations. Point to one you like and we will tell you what is practical for your building.</p>
        <div class="row g-4">
            <?php foreach ($ideas as [$file, $alt, $caption]): ?>
            <figure class="col-sm-6 col-lg-4"><img class="photo r-32" src="assets/img/stock/<?= e($file) ?>" alt="<?= e($alt) ?>" loading="lazy"><figcaption><?= e($caption) ?></figcaption></figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
