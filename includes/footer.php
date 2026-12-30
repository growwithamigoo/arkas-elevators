</main>
<footer class="site-footer">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-4">
                <img src="assets/img/logo-white.png" alt="Arkas Elevators" width="120" height="154" loading="lazy">
            </div>
            <div class="col-6 col-lg-2">
                <h2>Pages</h2>
                <ul class="list-unstyled">
                    <?php foreach ($nav as $file => $label): ?><li><a href="<?= $file ?>"><?= $label ?></a></li><?php endforeach; ?>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h2>Lifts</h2>
                <ul class="list-unstyled">
                    <?php foreach ($lifts as $key => $lift): ?><li><a href="lifts.php#<?= $key ?>"><?= e($lift['name']) ?></a></li><?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-4">
                <h2>Visit or call</h2>
                <address><?= implode('<br>', array_map('e', $site['address'])) ?></address>
                <p><a class="footer-phone" href="tel:<?= e($site['phone_link']) ?>"><?= e($site['phone']) ?></a></p>
                <?php if ($site['email']): ?><p><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></p><?php endif; ?>
                <p><?= e($site['hours']) ?><br><?= e($site['hours_closed']) ?></p>
            </div>
        </div>
        <p class="copyright">&copy; <?= date('Y') ?> <?= e($site['name']) ?></p>
    </div>
</footer>
<?php $float_wa = whatsapp_link('Hello Arkas Elevators, I would like to know more about a lift.'); ?>
<div class="floating-contact" aria-label="Quick contact actions">
    <?php if ($float_wa): ?>
    <a class="floating-btn floating-wa" href="<?= e($float_wa) ?>" target="_blank" rel="noopener" aria-label="Chat with Arkas Elevators on WhatsApp">
        <span class="floating-label">WhatsApp us</span>
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
    </a>
    <?php endif; ?>
    <a class="floating-btn floating-call" href="tel:<?= e($site['phone_link']) ?>" aria-label="Call Arkas Elevators at <?= e($site['phone']) ?>">
        <span class="floating-label">Call <?= e($site['phone']) ?></span>
        <i class="bi bi-telephone-fill" aria-hidden="true"></i>
    </a>
</div>
<script src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
</body>
</html>
