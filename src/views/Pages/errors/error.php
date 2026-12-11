<?php
$errorCode = $errorCode ?? 404;
$errorTitle = $errorTitle ?? 'Página não encontrada';
$errorMessage = $errorMessage ?? 'A página que você está procurando pode ter sido removida, renomeada ou está temporariamente indisponível.';

$pageTitle = 'MetaBlog - Erro ' . $errorCode;
$extraCss = ['error.css'];
require_once __DIR__ . '/../../Layouts/Visitor/header.php';
?>

<section class="error-section" aria-labelledby="error-title">
    <div class="error-card">
        <span class="error-badge">Erro <?= htmlspecialchars((string) $errorCode) ?></span>
        <p class="error-code" aria-hidden="true"><?= htmlspecialchars((string) $errorCode) ?></p>

        <div class="error-content">
            <h1 class="error-title" id="error-title"><?= htmlspecialchars($errorTitle) ?></h1>
            <p class="error-message"><?= htmlspecialchars($errorMessage) ?></p>
        </div>

        <div class="error-actions">
            <a class="error-btn error-btn--primary" href="/">Voltar para o início</a>
            <button class="error-btn error-btn--secondary" type="button" onclick="history.back()">Página anterior</button>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/../../Layouts/Visitor/footer.php';
?>
