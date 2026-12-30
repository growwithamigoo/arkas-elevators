<?php
$title = 'Arkas Elevators | Lift manufacturer in Poranki, Vijayawada';
$description = 'Arkas Elevators makes, installs and services lifts from Poranki, Vijayawada. Home, passenger, hospital, goods and glass lifts. Call +91 91116 81999.';
require __DIR__ . '/includes/header.php';

$slides = [
    [
        'img'       => 'assets/img/stock/lobby.webp',
        'alt'       => 'Stainless steel passenger lifts in a modern stone lobby',
        'eyebrow'   => 'Poranki, Vijayawada',
        'heading'   => 'Lifts made and looked after in Vijayawada',
        'text'      => 'Arkas Elevators builds, installs and services lifts for homes, apartments and businesses from our local base in Poranki.',
        'cta_label' => 'Request a quote',
        'cta_href'  => 'contact.php',
        'sec_label' => 'See our lifts',
        'sec_href'  => 'lifts.php',
    ],
    [
        'img'       => 'assets/img/stock/cabin-wood.webp',
        'alt'       => 'Lift cabin with warm wood panels and brushed steel doors',
        'eyebrow'   => 'Home & Villa Lifts',
        'heading'   => 'Compact, quiet lifts tailored to your house',
        'text'      => 'Sized around your shaft space, floor count and interior finish—whether you are planning a new home or adding a lift to an existing one.',
        'cta_label' => 'Explore home lifts',
        'cta_href'  => 'lifts.php#home',
        'sec_label' => 'Try the lift planner',
        'sec_href'  => '#planner',
    ],
    [
        'img'       => 'assets/img/stock/atrium.webp',
        'alt'       => 'Panoramic glass lift shafts rising through a bright atrium',
        'eyebrow'   => 'Commercial, Hospital & Glass Lifts',
        'heading'   => 'Built for steady daily traffic and lasting safety',
        'text'      => 'From stretcher-ready hospital cabins and heavy-duty goods lifts to panoramic glass shafts designed alongside your architect.',
        'cta_label' => 'View all lift types',
        'cta_href'  => 'lifts.php',
        'sec_label' => 'Browse our gallery',
        'sec_href'  => 'gallery.php',
    ],
    [
        'img'       => 'assets/img/stock/structure.webp',
        'alt'       => 'Elevator shaft structure and precision mechanical assembly',
        'eyebrow'   => 'Installation, AMC & Modernisation',
        'heading'   => 'One local team from first measurement to servicing',
        'text'      => 'Because we manufacture lifts as well as maintain them, the technicians servicing your building understand every wire and door track.',
        'cta_label' => 'Explore our services',
        'cta_href'  => 'services.php',
        'sec_label' => 'Call ' . $site['phone'],
        'sec_href'  => 'tel:' . $site['phone_link'],
    ],
];

$highlights = [
    ['bi-geo-alt-fill', 'Local to Vijayawada', 'Workshop & team in Poranki'],
    ['bi-star-fill', $site['rating'] . ' on Google', $site['rating_count'] . ' five-star local reviews'],
    ['bi-tools', 'Build & Service', 'Manufacturing, fitting & AMC'],
    ['bi-clock-fill', 'Mon to Sat', '9:00 am – 6:00 pm site visits'],
];

$service_cards = [
    ['bi-building-gear', 'Manufacturing', 'Cabins, gates and doors built to suit your exact shaft dimensions and building layout.'],
    ['bi-wrench-adjustable-circle', 'Installation', 'Guide rails, traction machinery, controllers, wiring and door gear fitted and tested on site.'],
    ['bi-shield-check', 'Servicing & Repair', 'Scheduled maintenance visits and responsive troubleshooting to keep rides smooth and safe.'],
    ['bi-arrow-repeat', 'Modernisation', 'Upgrade older lifts with a new controller, smoother doors or refreshed cabin interior in the existing shaft.'],
];

$process_steps = [
    ['Enquiry & chat', 'Share your building type, number of floors and location in or around Vijayawada.'],
    ['On-site measurement', 'We inspect the shaft space, pit depth, headroom and power supply with a tape measure.'],
    ['Clear drawings & quote', 'Review practical options, door types and total cost in plain language before work starts.'],
    ['Fitting, testing & service', 'Installed around your build schedule, safety-tested at handover and backed by ongoing servicing.'],
];

$finishes = [
    ['cabin-wood.webp', 'Lift cabin with wood panels and steel doors', 'Warm wood & brushed steel', 'A welcoming interior well suited to independent homes, villas and boutique residences.'],
    ['cabin-blue.webp', 'All-steel lift cabin with cool overhead lighting', 'Brushed stainless steel', 'Hard-wearing, easy to wipe down and ideal for busy apartments, offices and clinics.'],
    ['buttons.webp', 'Round lift buttons on a dark steel control panel', 'Controls & floor indicators', 'Clear, tactile call buttons and bright floor displays designed for effortless everyday use.'],
];

$plans = [
    'home'      => ['House or villa', 'A compact cabin that keeps the shaft small and the ride quiet enough for a home.'],
    'passenger' => ['Apartment or office', 'Built for steady daily use, with capacity set by how many people use the building.'],
    'hospital'  => ['Hospital or clinic', 'A deep cabin and wide doors, so a stretcher and attendants fit together.'],
    'goods'     => ['Warehouse or factory', 'Sized by your heaviest and largest load, with doors that open wide enough for it.'],
    'glass'     => ['Hotel or showroom', 'A panoramic cabin that becomes part of the front of house.'],
];

$home_faqs = [
    ['Can a lift be added to a house that is already built?', 'Often, yes. It depends on the available space, slab layout and where a shaft can be positioned. A quick site visit in or around Vijayawada is the most reliable way to tell.'],
    ['When should I involve Arkas in a new building?', 'As early as possible—ideally before the shaft is cast. Adjusting pit depth, headroom or landing openings on paper costs nothing; changing them in concrete later is expensive.'],
    ['Should I choose a collapsible gate or automatic doors?', 'Collapsible gates are simpler and need less shaft depth, making them common in tight spaces. Automatic sliding doors are easier for families and busy buildings. We walk you through both.'],
    ['How often should a lift be serviced?', 'Service intervals depend on daily usage and building type. We recommend a practical schedule after inspecting your lift—regular check-ups prevent breakdowns before they happen.'],
];
?>

<section class="hero-slider" id="top" aria-label="Featured Arkas Elevators highlights">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5500" data-bs-pause="hover">
        <div class="carousel-indicators">
            <?php foreach ($slides as $i => $slide): ?>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>"<?= $i === 0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Slide <?= $i + 1 ?>: <?= e($slide['eyebrow']) ?>"></button>
            <?php endforeach; ?>
        </div>

        <div class="carousel-inner">
            <?php foreach ($slides as $i => $slide): ?>
            <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
                <img class="hero-slide-img" src="<?= e($slide['img']) ?>" alt="<?= e($slide['alt']) ?>"<?= $i === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
                <div class="hero-slide-overlay" aria-hidden="true"></div>
                <div class="hero-slide-content">
                    <div class="container">
                        <div class="hero-slide-box">
                            <span class="hero-eyebrow"><?= e($slide['eyebrow']) ?></span>
                            <?php if ($i === 0): ?>
                            <h1 class="hero-title"><?= e($slide['heading']) ?></h1>
                            <?php else: ?>
                            <h2 class="hero-title"><?= e($slide['heading']) ?></h2>
                            <?php endif; ?>
                            <p class="hero-subtitle"><?= e($slide['text']) ?></p>
                            <div class="d-flex flex-wrap gap-3 mt-4">
                                <a class="btn btn-lit btn-lg" href="<?= e($slide['cta_href']) ?>"><?= e($slide['cta_label']) ?></a>
                                <a class="btn btn-line btn-lg" href="<?= e($slide['sec_href']) ?>"><?= e($slide['sec_label']) ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous slide">
            <span class="hero-control-icon" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next slide">
            <span class="hero-control-icon" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
        </button>
    </div>
</section>

<div class="highlights-strip" aria-label="Key facts about Arkas Elevators">
    <div class="container">
        <div class="row g-3 g-lg-4">
            <?php foreach ($highlights as [$icon, $heading, $detail]): ?>
            <div class="col-6 col-lg-3">
                <div class="highlight-item">
                    <i class="bi <?= e($icon) ?>" aria-hidden="true"></i>
                    <div>
                        <strong><?= e($heading) ?></strong>
                        <span><?= e($detail) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<nav class="floor-panel" aria-label="Sections on this page">
    <a href="#location">7<span>Find us</span></a>
    <a href="#faq">6<span>FAQ</span></a>
    <a href="#reviews">5<span>Reviews</span></a>
    <a href="#planner">4<span>Lift planner</span></a>
    <a href="#process">3<span>How it works</span></a>
    <a href="#work">2<span>Our work</span></a>
    <a href="#lifts">1<span>Lift types</span></a>
    <a href="#top" class="active">G<span>Top</span></a>
</nav>

<section id="lifts">
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5">
            <div class="col-lg-7">
                <p class="section-kicker">Lift types</p>
                <h2 class="mb-4">A lift for the building you have</h2>
                <ul class="lift-list">
                    <?php $first = true; foreach ($lifts as $key => $lift): ?>
                    <li><a href="lifts.php#<?= $key ?>" data-lift="<?= $key ?>"<?= $first ? ' class="on"' : '' ?>>
                        <strong><?= e($lift['name']) ?></strong><span><?= e($lift['short']) ?></span><i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a></li>
                    <?php $first = false; endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="lift-preview" aria-hidden="true">
                    <?php $first = true; foreach ($lifts as $key => $lift): ?>
                    <img src="assets/img/stock/<?= e($lift['img']) ?>" alt="" data-preview="<?= $key ?>"<?= $first ? ' class="on"' : ' loading="lazy"' ?>>
                    <?php $first = false; endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mist" id="services">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
            <div>
                <p class="section-kicker">What we do</p>
                <h2 class="mb-0">From workshop build to years of upkeep</h2>
            </div>
            <a class="text-link" href="services.php">Explore all services</a>
        </div>
        <div class="row g-4">
            <?php foreach ($service_cards as [$icon, $name, $text]): ?>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" aria-hidden="true"><i class="bi <?= e($icon) ?>"></i></div>
                    <h3><?= e($name) ?></h3>
                    <p class="mb-0"><?= e($text) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="work">
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5 align-items-center">
            <div class="col-lg-5">
                <p class="section-kicker">Real installations</p>
                <h2>The parts you see, and the parts you don't</h2>
                <p class="lead-text mt-3">A smooth ride depends on what sits behind the wall: the controller, the wiring and the door gear. These photos are from our own jobs.</p>
                <p>Because we make lifts as well as service them, the people who look after yours understand how it goes together.</p>
                <div class="d-flex flex-wrap gap-4 mt-4">
                    <a class="text-link" href="gallery.php">View full gallery</a>
                    <a class="text-link" href="about.php">About our company</a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <figure class="col-6"><img class="photo r-45" src="assets/img/work/controller.webp" alt="Open lift controller cabinet with wiring to the machine below" loading="lazy"><figcaption>Controller and machine wiring</figcaption></figure>
                    <figure class="col-6"><img class="photo r-45" src="assets/img/work/collapsible-gate.webp" alt="Black collapsible lift gate set in a brown marble wall" loading="lazy"><figcaption>Collapsible gate in a marble surround</figcaption></figure>
                    <figure class="col-12 mt-3"><img class="photo r-21" src="assets/img/work/door-operator.webp" alt="Lift door operator with rollers and track above an opening" loading="lazy"><figcaption>Door operator and precision track fitted above a landing</figcaption></figure>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mist" id="process">
    <div class="container">
        <div class="row align-items-end justify-content-between g-3 mb-5">
            <div class="col-lg-7">
                <p class="section-kicker">Simple process</p>
                <h2 class="mb-0">How a new lift happens</h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <p class="mb-0 text-muted">We would rather stand in your building with a tape measure than guess from a rough drawing.</p>
            </div>
        </div>
        <ol class="process-grid">
            <?php foreach ($process_steps as $i => [$name, $text]): ?>
            <li class="process-card">
                <span class="process-num" aria-hidden="true"><?= $i + 1 ?></span>
                <h3><?= e($name) ?></h3>
                <p class="mb-0"><?= e($text) ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section id="finishes">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
            <div>
                <p class="section-kicker">Cabin design ideas</p>
                <h2 class="mb-0">Finishes and panels to match your building</h2>
            </div>
            <a class="text-link" href="gallery.php">See more styles in gallery</a>
        </div>
        <div class="row g-4">
            <?php foreach ($finishes as [$img, $alt, $heading, $text]): ?>
            <div class="col-md-4">
                <article class="finish-card">
                    <img class="photo r-32" src="assets/img/stock/<?= e($img) ?>" alt="<?= e($alt) ?>" loading="lazy">
                    <div class="finish-card-body">
                        <h3><?= e($heading) ?></h3>
                        <p class="mb-0"><?= e($text) ?></p>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="mist" id="planner">
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5 align-items-center">
            <div class="col-lg-5">
                <p class="section-kicker">Quick guide</p>
                <h2>Not sure which lift you need?</h2>
                <p class="lead-text mt-3">Pick your building and the number of floors. We'll point you to a starting place and carry the details into your enquiry.</p>
            </div>
            <div class="col-lg-7">
                <form class="planner" data-planner action="contact.php" method="get">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label" for="p-building">Building</label>
                            <select class="form-select" id="p-building" name="lift">
                                <?php foreach ($plans as $key => [$label, $why]): ?>
                                <option value="<?= $key ?>" data-name="<?= e($lifts[$key]['name']) ?>" data-why="<?= e($why) ?>"><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label d-flex justify-content-between" for="p-floors">Floors <span class="floor-value" data-floors>G+2</span></label>
                            <input class="form-range" type="range" id="p-floors" name="floors" min="1" max="15" value="2">
                        </div>
                    </div>
                    <div class="planner-result" aria-live="polite">
                        <strong data-result-name>Home lifts</strong>
                        <p data-result-why><?= e($plans['home'][1]) ?></p>
                        <a class="btn btn-brand" data-quote href="contact.php">Ask for a quote on this</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section id="reviews">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
            <div>
                <p class="section-kicker">Customer feedback</p>
                <h2 class="mb-0">What customers say on Google</h2>
            </div>
            <a class="text-link" href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener">Read them on Google Maps</a>
        </div>
        <div class="row g-4">
            <?php foreach ($site['reviews'] as $review): ?>
            <div class="col-md-4">
                <blockquote class="review mb-0">
                    <div class="stars" role="img" aria-label="5 out of 5 stars">★★★★★</div>
                    <p class="mt-2">“<?= e($review['text']) ?>”</p>
                    <footer><?= e($review['name']) ?></footer>
                </blockquote>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="mist" id="faq">
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5">
            <div class="col-lg-4">
                <p class="section-kicker">Questions</p>
                <h2>Common questions before you start</h2>
                <p class="mt-3 text-muted">Planning a lift for a new construction or an existing building? Here are the answers people ask us most.</p>
                <a class="text-link" href="services.php">More FAQs &amp; service details</a>
            </div>
            <div class="col-lg-8">
                <div class="accordion accordion-flush home-faq" id="homeFaq">
                    <?php foreach ($home_faqs as $i => [$q, $a]): ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button<?= $i ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#hfaq<?= $i ?>" aria-expanded="<?= $i ? 'false' : 'true' ?>" aria-controls="hfaq<?= $i ?>"><?= e($q) ?></button>
                        </h3>
                        <div id="hfaq<?= $i ?>" class="accordion-collapse collapse<?= $i ? '' : ' show' ?>" data-bs-parent="#homeFaq">
                            <div class="accordion-body pt-0"><p class="mb-0"><?= e($a) ?></p></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="location">
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5 align-items-center">
            <div class="col-lg-7">
                <iframe class="map rounded" src="<?= e($site['map_embed']) ?>" title="Map showing Arkas Elevators in Poranki, Vijayawada" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="col-lg-5">
                <p class="section-kicker">Visit or call</p>
                <h2>Find us in Poranki, Vijayawada</h2>
                <ul class="contact-list mt-3 mb-4">
                    <li>
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        <div>
                            <strong>Address</strong>
                            <span><?= implode('<br>', array_map('e', $site['address'])) ?></span>
                        </div>
                    </li>
                    <li>
                        <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                        <div>
                            <strong>Phone</strong>
                            <a href="tel:<?= e($site['phone_link']) ?>"><?= e($site['phone']) ?></a>
                        </div>
                    </li>
                    <li>
                        <i class="bi bi-clock-fill" aria-hidden="true"></i>
                        <div>
                            <strong>Working hours</strong>
                            <span><?= e($site['hours']) ?><br><?= e($site['hours_closed']) ?></span>
                        </div>
                    </li>
                </ul>
                <div class="d-flex flex-wrap gap-3">
                    <a class="btn btn-brand" href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener">Get directions</a>
                    <a class="btn btn-outline-dark" href="contact.php">Send an enquiry</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
