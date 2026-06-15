<?php
$page_title = "Contact | Numeragic";
$page_description = "Get in touch with the Numeragic team from Paraguay. We read every message and reply in English, Spanish and Portuguese.";
$page_keywords = "contact numeragic, numerology suggestions, report error";
$current_page = "contact";

require_once __DIR__ . '/../includes/send-mail.php';

$form_sent = false;
$form_error = '';
$form_values = ['nombre' => '', 'email' => '', 'mensaje' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['website'])) {
        exit;
    }

    $nombre  = trim($_POST['nombre']  ?? '');
    $email   = trim($_POST['email']   ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    $form_values = ['nombre' => $nombre, 'email' => $email, 'mensaje' => $mensaje];

    if (empty($nombre) || empty($email) || empty($mensaje)) {
        $form_error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'Please enter a valid email address.';
    } else {
        $subject = 'Numeragic Contact (EN): ' . mb_substr($nombre, 0, 50);
        $body    = "Name: $nombre\nEmail: $email\n\nMessage:\n$mensaje";
        $result  = sendContactMail($nombre, $email, $subject, $body);

        if ($result === true) {
            $form_sent = true;
        } else {
            $form_error = 'There was a problem sending your message. Please write to us directly at silvia.arzamendia@gmail.com.';
        }
    }
}

include 'includes/header.php';
?>

<div class="legal-container">
    <div class="legal-content">
        <h1>Contact</h1>

        <div class="intro-section" style="color: black;">
            <p>Found a bug, have a suggestion, or just want to say something? We're based in Paraguay and read every message. We reply in English, Spanish and Portuguese.</p>
            <p>You can also reach us directly at <strong>silvia.arzamendia@gmail.com</strong></p>
        </div>

        <div class="legal-section">
            <h2>What can you contact us about?</h2>
            <ul>
                <li>Report an error in a calculator or blog article</li>
                <li>Suggest a new feature</li>
                <li>Questions about numerology or the site</li>
                <li>Collaborations or proposals</li>
            </ul>
        </div>

        <div class="legal-section">
            <?php if ($form_sent): ?>
                <div style="background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                    <strong>✅ Message sent.</strong> We'll get back to you shortly.
                </div>
            <?php else: ?>
                <?php if ($form_error): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 14px; border-radius: 8px; margin-bottom: 20px;">
                        <?php echo htmlspecialchars($form_error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/en/contact">
                    <!-- Honeypot -->
                    <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="nombre" style="display:block; margin-bottom:6px; font-weight:600;">Name *</label>
                        <input type="text" id="nombre" name="nombre" required maxlength="100"
                               value="<?php echo htmlspecialchars($form_values['nombre']); ?>"
                               style="width:100%; padding:10px 14px; border:1px solid #ccc; border-radius:6px; font-size:1em;">
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="email" style="display:block; margin-bottom:6px; font-weight:600;">Email *</label>
                        <input type="email" id="email" name="email" required maxlength="150"
                               value="<?php echo htmlspecialchars($form_values['email']); ?>"
                               style="width:100%; padding:10px 14px; border:1px solid #ccc; border-radius:6px; font-size:1em;">
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="mensaje" style="display:block; margin-bottom:6px; font-weight:600;">Message *</label>
                        <textarea id="mensaje" name="mensaje" required rows="6" maxlength="2000"
                                  style="width:100%; padding:10px 14px; border:1px solid #ccc; border-radius:6px; font-size:1em; resize:vertical;"><?php echo htmlspecialchars($form_values['mensaje']); ?></textarea>
                    </div>

                    <button type="submit"
                            style="background:#2E86AB; color:white; padding:12px 28px; border:none; border-radius:6px; font-size:1em; font-weight:600; cursor:pointer;">
                        Send message
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="legal-section">
            <h2>Contact information</h2>
            <ul>
                <li><strong>Email:</strong> silvia.arzamendia@gmail.com</li>
                <li><strong>Website:</strong> <a href="https://silviaarzamendia.com" target="_blank" rel="noopener">silviaarzamendia.com</a></li>
                <li><strong>Country:</strong> Paraguay</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
