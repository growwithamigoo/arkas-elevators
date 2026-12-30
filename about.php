<?php
$title = 'About Arkas Elevators | Poranki, Vijayawada';
$description = 'Arkas Elevators is a lift manufacturer based in Sri Nagar Colony, Poranki, Vijayawada, known for good servicing and friendly staff.';
require __DIR__ . '/includes/header.php';
$heading = 'A local lift company';
$lead = 'We make, install and service lifts from Sri Nagar Colony in Poranki, on the edge of Vijayawada.';
$banner = 'stock/atrium.webp';
require __DIR__ . '/includes/page-header.php';
?>
<section>
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5 align-items-center">
            <div class="col-lg-6">
                <h2>Close enough to come and look</h2>
                <p class="lead-text mt-3">A lift is a long relationship. It is installed once, then used every day and serviced for years.</p>
                <p>That is easier when the company behind it is nearby. We work from Indusland Bank Road in Poranki, and we would sooner stand in your building with a tape measure than guess from a drawing.</p>
                <p>Our customers mention two things most often in their Google reviews: the servicing, and staff who are friendly to deal with.</p>
            </div>
            <div class="col-lg-6">
                <figure><img class="photo r-43" src="assets/img/work/door-operator.webp" alt="Lift door operator with rollers and track above an opening" loading="lazy"><figcaption>Door operator above a landing, from one of our jobs</figcaption></figure>
            </div>
        </div>
    </div>
</section>
<section class="mist">
    <div class="container">
        <h2 class="mb-5">How we like to work</h2>
        <div class="row g-4 g-lg-5">
            <div class="col-md-4"><h3>Look first</h3><p>The shaft, the pit and the power supply decide what is possible. We check them before talking about finishes.</p></div>
            <div class="col-md-4"><h3>Say it plainly</h3><p>You get the options in everyday language, with what each one means for space, use and upkeep.</p></div>
            <div class="col-md-4"><h3>Stay in touch</h3><p>Handover is the start of the servicing, not the end of the job. You will have a number to call.</p></div>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5 align-items-center">
            <div class="col-lg-7"><iframe class="map" src="<?= e($site['map_embed']) ?>" title="Map showing Arkas Elevators in Poranki" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
            <div class="col-lg-5">
                <h2>Find us in Poranki</h2>
                <address class="lead-text mt-3"><?= implode('<br>', array_map('e', $site['address'])) ?></address>
                <p><?= e($site['hours']) ?>.<br><?= e($site['hours_closed']) ?>.</p>
                <a class="btn btn-brand" href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener">Get directions</a>
            </div>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
