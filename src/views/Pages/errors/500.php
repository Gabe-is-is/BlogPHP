<?php
if (!headers_sent()) {
    http_response_code(500);
}

$errorCode = $errorCode ?? 500;
$errorTitle = $errorTitle ?? 'Erro interno do servidor';
$errorMessage = $errorMessage ?? 'Ocorreu um problema inesperado ao processar sua solicitação. Tente novamente em alguns instantes.';

$pageTitle = 'MetaBlog - Erro ' . $errorCode;
$extraCss = ['error.css'];
require_once __DIR__ . '/../../Layouts/Visitor/header.php';
?>

<section class="error-section" aria-labelledby="error-title">
    <div class="error-card">
        <span class="error-badge error-badge--danger">Erro <?= htmlspecialchars((string) $errorCode) ?></span>
        <p class="error-code" aria-hidden="true"><?= htmlspecialchars((string) $errorCode) ?></p>

        <div class="error-content">
            <h1 class="error-title" id="error-title"><?= htmlspecialchars($errorTitle) ?></h1>
            <p class="error-message"><?= htmlspecialchars($errorMessage) ?></p>
        </div>

        <div class="error-actions">
            <button class="error-btn error-btn--primary" type="button" onclick="location.reload()">Tentar novamente</button>
            <a class="error-btn error-btn--secondary" href="/">Voltar para o início</a>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/../../Layouts/Visitor/footer.php';
?>
