<?php
$pageTitle = 'MetaBlog - Login';
$extraCss = ['auth.css'];
require_once __DIR__ . '/../../Layouts/Visitor/header.php';
?>

<section class="auth-section">
    <div class="auth-card">
        <div class="auth-header">
            <span class="auth-badge">Área do Autor</span>
            <h1 class="auth-title">Entrar no MetaBlog</h1>
            <p class="auth-subtitle">Acesse sua conta para escrever, editar e gerenciar seus artigos.</p>
        </div>

        <form class="auth-form" action="/dashboard" method="POST" novalidate data-auth-form>
            <div class="auth-field">
                <label class="auth-label" for="login-email">E-mail</label>
                <input
                    class="auth-input"
                    id="login-email"
                    name="email"
                    type="email"
                    placeholder="voce@exemplo.com"
                    autocomplete="email"
                    required
                >
                <span class="auth-error" id="login-email-error" aria-live="polite"></span>
            </div>

            <div class="auth-field">
                <label class="auth-label" for="login-password">Senha</label>
                <div class="auth-input-wrap">
                    <input
                        class="auth-input auth-input--with-toggle"
                        id="login-password"
                        name="password"
                        type="password"
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        minlength="6"
                        required
                    >
                    <button
                        type="button"
                        class="auth-toggle-pw"
                        data-toggle-password="login-password"
                        aria-pressed="false"
                    >Mostrar</button>
                </div>
                <span class="auth-error" id="login-password-error" aria-live="polite"></span>
            </div>

            <div class="auth-options">
                <label class="auth-checkbox">
                    <input type="checkbox" name="remember" value="1">
                    <span>Lembrar de mim</span>
                </label>
                <a class="auth-link" href="#">Esqueceu a senha?</a>
            </div>

            <button class="auth-submit" type="submit">Entrar</button>
        </form>

        <div class="auth-footer">
            Ainda não tem conta? <a class="auth-link" href="/register">Criar conta de autor</a>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.togglePassword);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.textContent = isPassword ? 'Ocultar' : 'Mostrar';
        btn.setAttribute('aria-pressed', String(isPassword));
    });
});

document.querySelectorAll('[data-auth-form]').forEach((form) => {
    const validateField = (input) => {
        const errorEl = document.getElementById(`${input.id}-error`);
        if (!errorEl) return true;
        if (input.validity.valueMissing) {
            errorEl.textContent = 'Este campo é obrigatório.';
        } else if (input.validity.typeMismatch) {
            errorEl.textContent = 'Informe um endereço de e-mail válido.';
        } else if (input.validity.tooShort) {
            errorEl.textContent = `Use pelo menos ${input.minLength} caracteres.`;
        } else {
            errorEl.textContent = '';
        }
        errorEl.classList.toggle('is-visible', errorEl.textContent !== '');
        return errorEl.textContent === '';
    };

    form.querySelectorAll('input[required]').forEach((input) => {
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', (event) => {
        let valid = true;
        form.querySelectorAll('input[required]').forEach((input) => {
            if (!validateField(input)) valid = false;
        });
        if (!valid) event.preventDefault();
    });
});
</script>

<?php
require_once __DIR__ . '/../../Layouts/Visitor/footer.php';
?>
