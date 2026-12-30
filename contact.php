<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

$_SESSION['token'] = $_SESSION['token'] ?? bin2hex(random_bytes(16));
$errors = [];

/** Read a submitted text field safely, trimmed and length-limited. */
function field($source, $key, $max)
{
    $value = isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : '';
    return preg_match('/^.{0,' . $max . '}/us', $value, $m) ? $m[0] : '';
}

$lift = field($_GET, 'lift', 20);
$floors = (int) field($_GET, 'floors', 2);
$old = [
    'name' => '', 'phone' => '', 'email' => '',
    'lift' => isset($lifts[$lift]) ? $lift : '',
    'message' => $floors > 0 ? "The building is G+$floors." : '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['name' => 80, 'phone' => 20, 'email' => 120, 'lift' => 20, 'message' => 2000] as $key => $max) {
        $old[$key] = field($_POST, $key, $max);
    }
    if (!hash_equals($_SESSION['token'], field($_POST, 'token', 64))) {
        $errors['form'] = 'This page was open for too long. Please send the form again.';
    }
    if ($old['name'] === '') {
        $errors['name'] = 'Enter your name.';
    }
    if (!preg_match('/^\+?[\d\s()-]+$/', $old['phone']) || strlen(preg_replace('/\D/', '', $old['phone'])) < 10) {
        $errors['phone'] = 'Enter a phone number with at least 10 digits.';
    }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Check the email address, or leave it empty.';
    }
    if (!$errors) {
        $isBot = field($_POST, 'website', 100) !== '';
        $type = isset($lifts[$old['lift']]) ? $lifts[$old['lift']]['name'] : 'Not sure yet';
        $saved = $isBot;
        if (!$isBot) {
            // The first line stops the file from being readable in a browser.
            $file = __DIR__ . '/storage/enquiries.php';
            $line = json_encode(['date' => date('c'), 'lift_type' => $type] + $old, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . "\n";
            $prefix = is_file($file) ? '' : "<?php http_response_code(404); exit; ?>\n";
            $saved = @file_put_contents($file, $prefix . $line, FILE_APPEND | LOCK_EX) !== false;
            if ($site['email'] !== '') {
                $body = "Name: {$old['name']}\nPhone: {$old['phone']}\nEmail: {$old['email']}\nLift: $type\n\n{$old['message']}";
                $headers = 'Content-Type: text/plain; charset=UTF-8' . ($old['email'] !== '' ? "\r\nReply-To: {$old['email']}" : '');
                $saved = @mail($site['email'], 'New website enquiry', $body, $headers) || $saved;
            }
        }
        if ($saved) {
            $_SESSION['sent'] = true;
            header('Location: contact.php#enquiry', true, 303);
            exit;
        }
        $errors['form'] = 'We could not send your enquiry. Please call ' . $site['phone'] . ' instead.';
    }
}
$sent = !empty($_SESSION['sent']);
unset($_SESSION['sent']);

/** Class and ARIA attributes for a form control, based on its error state. */
function state($key)
{
    global $errors;
    return isset($errors[$key]) ? 'class="form-control is-invalid" aria-invalid="true" aria-describedby="' . $key . '-error"' : 'class="form-control"';
}
function error_text($key)
{
    global $errors;
    return isset($errors[$key]) ? '<div class="invalid-feedback" id="' . $key . '-error">' . e($errors[$key]) . '</div>' : '';
}

$title = 'Contact Arkas Elevators | Poranki, Vijayawada';
$description = 'Call +91 91116 81999 or send an enquiry to Arkas Elevators, Sri Nagar Colony, Poranki, Vijayawada 521137.';
require __DIR__ . '/includes/header.php';
$heading = 'Talk to us about your lift';
$lead = 'Call during working hours, or send the details and we will ring you back.';
$banner = 'stock/buttons.webp';
require __DIR__ . '/includes/page-header.php';
$wa = whatsapp_link('Hello Arkas Elevators, I would like to know more about a lift.');
?>
<section id="enquiry">
    <div class="container">
        <div class="row gx-4 gx-lg-5 gy-5">
            <div class="col-lg-7">
                <h2 class="mb-4">Request a quote</h2>
                <?php if ($sent): ?>
                <div class="alert alert-success p-4" role="status"><strong>Enquiry sent.</strong> Thank you. We will call you back during working hours. If it is urgent, ring <a class="alert-link" href="tel:<?= e($site['phone_link']) ?>"><?= e($site['phone']) ?></a>.</div>
                <?php else: ?>
                <?php if ($errors): ?><div class="alert alert-danger" role="alert"><?= e($errors['form'] ?? 'Please check the marked fields.') ?></div><?php endif; ?>
                <form method="post" action="contact.php#enquiry" novalidate>
                    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                    <div class="trap" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div class="row g-4">
                        <div class="col-md-6"><label class="form-label" for="name">Name</label><input <?= state('name') ?> type="text" id="name" name="name" value="<?= e($old['name']) ?>" autocomplete="name" maxlength="80" required><?= error_text('name') ?></div>
                        <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input <?= state('phone') ?> type="tel" id="phone" name="phone" value="<?= e($old['phone']) ?>" autocomplete="tel" maxlength="20" required><?= error_text('phone') ?></div>
                        <div class="col-md-6"><label class="form-label" for="email">Email (optional)</label><input <?= state('email') ?> type="email" id="email" name="email" value="<?= e($old['email']) ?>" autocomplete="email" maxlength="120"><?= error_text('email') ?></div>
                        <div class="col-md-6"><label class="form-label" for="lift">Type of lift</label>
                            <select class="form-select" id="lift" name="lift">
                                <option value="">Not sure yet</option>
                                <?php foreach ($lifts as $key => $item): ?><option value="<?= $key ?>"<?= $old['lift'] === $key ? ' selected' : '' ?>><?= e($item['name']) ?></option><?php endforeach; ?>
                            </select></div>
                        <div class="col-12"><label class="form-label" for="message">About the building</label><textarea class="form-control" id="message" name="message" rows="5" maxlength="2000" placeholder="Number of floors, area, new or existing building"><?= e($old['message']) ?></textarea></div>
                        <div class="col-12"><button class="btn btn-brand btn-lg" type="submit">Send enquiry</button></div>
                    </div>
                </form>
                <?php endif; ?>
            </div>
            <div class="col-lg-4 offset-lg-1">
                <h2 class="h3">Reach us directly</h2>
                <ul class="contact-list">
                    <li><i class="bi bi-telephone" aria-hidden="true"></i><div><strong>Phone</strong><a href="tel:<?= e($site['phone_link']) ?>"><?= e($site['phone']) ?></a></div></li>
                    <?php if ($wa): ?><li><i class="bi bi-whatsapp" aria-hidden="true"></i><div><strong>WhatsApp</strong><a href="<?= e($wa) ?>" target="_blank" rel="noopener">Start a chat</a></div></li><?php endif; ?>
                    <?php if ($site['email']): ?><li><i class="bi bi-envelope" aria-hidden="true"></i><div><strong>Email</strong><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></div></li><?php endif; ?>
                    <li><i class="bi bi-geo-alt" aria-hidden="true"></i><div><strong>Address</strong><?= implode('<br>', array_map('e', $site['address'])) ?><br><a href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener">Get directions</a></div></li>
                    <li><i class="bi bi-clock" aria-hidden="true"></i><div><strong>Hours</strong><?= e($site['hours']) ?><br><?= e($site['hours_closed']) ?></div></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<iframe class="map" src="<?= e($site['map_embed']) ?>" title="Map showing Arkas Elevators in Poranki" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
<?php require __DIR__ . '/includes/footer.php';
