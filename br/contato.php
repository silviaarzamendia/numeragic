<?php
$page_title = "Contato | Numeragic";
$page_description = "Entre em contato com a equipe do Numeragic no Paraguai. Lemos todas as mensagens e respondemos em português, espanhol e inglês.";
$page_keywords = "contato numeragic, sugestões numerologia, reportar erro";
$current_page = "contato";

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
        $form_error = 'Por favor preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'Por favor insira um endereço de e-mail válido.';
    } else {
        $subject = 'Contato Numeragic (BR): ' . mb_substr($nombre, 0, 50);
        $body    = "Nome: $nombre\nEmail: $email\n\nMensagem:\n$mensaje";
        $result  = sendContactMail($nombre, $email, $subject, $body);

        if ($result === true) {
            $form_sent = true;
        } else {
            $form_error = 'Houve um problema ao enviar sua mensagem. Por favor escreva diretamente para silvia.arzamendia@gmail.com.';
        }
    }
}

include 'includes/header.php';
?>

<div class="legal-container">
    <div class="legal-content">
        <h1>Contato</h1>

        <div class="intro-section" style="color: black;">
            <p>Encontrou um erro, tem uma sugestão ou simplesmente quer nos dizer algo? Estamos no Paraguai e lemos todas as mensagens. Respondemos em português, espanhol e inglês.</p>
            <p>Você também pode nos escrever diretamente para <strong>silvia.arzamendia@gmail.com</strong></p>
        </div>

        <div class="legal-section">
            <h2>Para que você pode nos contatar?</h2>
            <ul>
                <li>Reportar um erro em uma calculadora ou artigo do blog</li>
                <li>Sugerir uma nova funcionalidade</li>
                <li>Dúvidas sobre numerologia ou sobre o site</li>
                <li>Colaborações ou propostas</li>
            </ul>
        </div>

        <div class="legal-section">
            <?php if ($form_sent): ?>
                <div style="background: #d4edda; color: #155724; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                    <strong>✅ Mensagem enviada.</strong> Responderemos em breve.
                </div>
            <?php else: ?>
                <?php if ($form_error): ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 14px; border-radius: 8px; margin-bottom: 20px;">
                        <?php echo htmlspecialchars($form_error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/br/contato">
                    <!-- Honeypot -->
                    <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="nombre" style="display:block; margin-bottom:6px; font-weight:600;">Nome *</label>
                        <input type="text" id="nombre" name="nombre" required maxlength="100"
                               value="<?php echo htmlspecialchars($form_values['nombre']); ?>"
                               style="width:100%; padding:10px 14px; border:1px solid #ccc; border-radius:6px; font-size:1em;">
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label for="email" style="display:block; margin-bottom:6px; font-weight:600;">E-mail *</label>
                        <input type="email" id="email" name="email" required maxlength="150"
                               value="<?php echo htmlspecialchars($form_values['email']); ?>"
                               style="width:100%; padding:10px 14px; border:1px solid #ccc; border-radius:6px; font-size:1em;">
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label for="mensaje" style="display:block; margin-bottom:6px; font-weight:600;">Mensagem *</label>
                        <textarea id="mensaje" name="mensaje" required rows="6" maxlength="2000"
                                  style="width:100%; padding:10px 14px; border:1px solid #ccc; border-radius:6px; font-size:1em; resize:vertical;"><?php echo htmlspecialchars($form_values['mensaje']); ?></textarea>
                    </div>

                    <button type="submit"
                            style="background:#2E86AB; color:white; padding:12px 28px; border:none; border-radius:6px; font-size:1em; font-weight:600; cursor:pointer;">
                        Enviar mensagem
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="legal-section">
            <h2>Informações de contato</h2>
            <ul>
                <li><strong>E-mail:</strong> silvia.arzamendia@gmail.com</li>
                <li><strong>Site:</strong> <a href="https://silviaarzamendia.com" target="_blank" rel="noopener">silviaarzamendia.com</a></li>
                <li><strong>País:</strong> Paraguai</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
