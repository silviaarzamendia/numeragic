<?php
ini_set('display_errors', 1); error_reporting(E_ALL); // TEMPORAL - quitar después de diagnosticar
$page_title = "Contacto | Numeragic";
$page_description = "Contactá al equipo de Numeragic desde Paraguay. Respondemos sugerencias, errores reportados y consultas generales sobre el sitio.";
$page_keywords = "contacto numeragic, sugerencias numerología, reportar error";
$current_page = "contacto";

require_once __DIR__ . '/includes/send-mail.php';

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
        $form_error = 'Por favor completá todos los campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'El email no tiene un formato válido.';
    } else {
        $subject = 'Contacto Numeragic: ' . mb_substr($nombre, 0, 50);
        $body    = "Nombre: $nombre\nEmail: $email\n\nMensaje:\n$mensaje";
        $result  = sendContactMail($nombre, $email, $subject, $body);

        if ($result === true) {
            $form_sent = true;
        } else {
            $form_error = 'Error SMTP: ' . $result; // TEMPORAL - reemplazar por mensaje amigable después
        }
    }
}

include 'includes/header.php';
?>

<div class="legal-container">
    <div class="legal-content">
        <h1>Contacto</h1>

        <div class="intro-section" style="color: black;">
            <p>¿Encontraste un error, tenés una sugerencia, o simplemente querés decirnos algo? Estamos en Paraguay y leemos todos los mensajes. Respondemos en español, inglés y portugués.</p>
            <p>También podés escribirnos directamente a <strong>silvia.arzamendia@gmail.com</strong></p>
        </div>

        <div class="legal-section">
            <h2>¿Para qué podés contactarnos?</h2>
            <ul>
                <li>Reportar un error en alguna calculadora o artículo del blog</li>
                <li>Sugerir una funcionalidad nueva</li>
                <li>Consultas sobre numerología o sobre el sitio</li>
                <li>Colaboraciones o propuestas</li>
            </ul>
        </div>

        <div class="legal-section">
            <?php if ($form_sent): ?>
                <div style="background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                    <strong>✅ Mensaje enviado.</strong> Te respondemos a la brevedad.
                </div>
            <?php else: ?>
                <?php if ($form_error): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 14px; border-radius: 8px; margin-bottom: 20px;">
                        <?php echo htmlspecialchars($form_error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/contacto">
                    <!-- Honeypot -->
                    <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="nombre" style="display:block; margin-bottom:6px; font-weight:600;">Nombre *</label>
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
                        <label for="mensaje" style="display:block; margin-bottom:6px; font-weight:600;">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" required rows="6" maxlength="2000"
                                  style="width:100%; padding:10px 14px; border:1px solid #ccc; border-radius:6px; font-size:1em; resize:vertical;"><?php echo htmlspecialchars($form_values['mensaje']); ?></textarea>
                    </div>

                    <button type="submit"
                            style="background:#2E86AB; color:white; padding:12px 28px; border:none; border-radius:6px; font-size:1em; font-weight:600; cursor:pointer;">
                        Enviar mensaje
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="legal-section">
            <h2>Información de contacto</h2>
            <ul>
                <li><strong>Email:</strong> silvia.arzamendia@gmail.com</li>
                <li><strong>Web:</strong> <a href="https://silviaarzamendia.com" target="_blank" rel="noopener">silviaarzamendia.com</a></li>
                <li><strong>País:</strong> Paraguay</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
