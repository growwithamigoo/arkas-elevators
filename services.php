<?php
$title = 'Lift installation, servicing and repair in Vijayawada | Arkas Elevators';
$description = 'Lift manufacturing, installation, servicing, repair and modernisation from Arkas Elevators in Poranki, Vijayawada.';
require __DIR__ . '/includes/header.php';
$heading = 'From first measurement to every service after';
$lead = 'Making the lift is one part of the job. Fitting it well and keeping it running is the rest.';
$banner = 'stock/structure.webp';
require __DIR__ . '/includes/page-header.php';
$services = [
    ['Manufacturing', 'Cabins, gates and doors made to suit your shaft, so the lift is sized for the building.'],
    ['Installation', 'Guide rails, machine, controller, wiring and door gear fitted, adjusted and tested on site.'],
    ['Servicing', 'Regular visits to clean, lubricate, adjust and check the lift, including the doors and safety gear.'],
    ['Repair', 'If the lift stops, jerks, misses its level or the doors misbehave, call us and describe what it is doing.'],
    ['Modernisation', 'An older lift can often be brought up to date with a new controller, doors or cabin interior while the shaft stays.'],
];
$steps = [
    ['Call or send an enquiry', 'Tell us the type of building, the number of floors and where it is.'],
    ['Site visit', 'We measure the shaft or the space for one, and check the pit, headroom and power supply.'],
    ['Quote and drawings', 'You see what we propose and what it costs before any work starts.'],
    ['Making and fitting', 'The lift is made, delivered and installed around your building schedule.'],
    ['Testing and handover', 'We test it, show you how to use it safely, and agree how it will be serviced.'],
];
$faqs = [
    ['Can a lift be added to a house that is already built?', 'Often, yes. It depends on the space available, the slab and where a shaft can go. A site visit is the only reliable way to tell.'],
    ['When should I involve you in a new building?', 'As early as you can, ideally before the shaft is cast. Changing the pit depth or the opening on paper costs nothing. Changing it in concrete does.'],
    ['Collapsible gate or automatic doors?', 'Collapsible gates are simpler and need less space. Automatic doors are easier to use and suit busy buildings. We will talk you through both.'],
    ['How often should a lift be serviced?', 'It depends on how heavily it is used. We will suggest an interval after seeing the lift. Do not wait for it to stop.'],
    ['Someone is stuck in a lift. What should I do?', 'Keep them calm, and do not force the doors or let them climb out. Switch off the lift supply if it is safe to do so, call your lift service company, and call 112 if anyone is unwell or in danger.'],
];
?>
<section>
    <div class="container">
        <?php foreach ($services as [$name, $text]): ?>
        <div class="service-row"><div class="row g-2"><h2 class="col-md-5 h3 mb-0"><?= e($name) ?></h2><p class="col-md-7"><?= e($text) ?></p></div></div>
        <?php endforeach; ?>
    </div>
</section>
<section class="mist">
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5">
            <div class="col-lg-6">
                <h2 class="mb-5">How a new lift happens</h2>
                <ol class="steps"><?php foreach ($steps as [$name, $text]): ?><li><h3><?= e($name) ?></h3><p><?= e($text) ?></p></li><?php endforeach; ?></ol>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <figure><img class="photo r-45" src="assets/img/work/controller.webp" alt="Open lift controller cabinet with wiring to the machine below" loading="lazy"><figcaption>Controller being wired on one of our jobs</figcaption></figure>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5">
            <div class="col-lg-4"><h2>Common questions</h2></div>
            <div class="col-lg-8">
                <div class="accordion accordion-flush" id="faq">
                    <?php foreach ($faqs as $i => [$q, $a]): ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header"><button class="accordion-button<?= $i ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>" aria-expanded="<?= $i ? 'false' : 'true' ?>" aria-controls="faq<?= $i ?>"><?= e($q) ?></button></h3>
                        <div id="faq<?= $i ?>" class="accordion-collapse collapse<?= $i ? '' : ' show' ?>" data-bs-parent="#faq"><div class="accordion-body pt-0"><p><?= e($a) ?></p></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
