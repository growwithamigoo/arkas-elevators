<?php $wa = whatsapp_link('Hello Arkas Elevators, I would like to know more about a lift.'); ?>
<section class="cta-band">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2>Planning a lift? Tell us about the building.</h2>
                <p>The number of floors and a rough idea of the space is enough to start.</p>
            </div>
            <div class="col-lg-6 d-flex flex-wrap gap-3 justify-content-lg-end">
                <a class="btn btn-lit btn-lg" href="contact.php">Request a quote</a>
                <?php if ($wa): ?><a class="btn btn-line btn-lg" href="<?= e($wa) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp us</a><?php endif; ?>
            </div>
        </div>
    </div>
</section>
