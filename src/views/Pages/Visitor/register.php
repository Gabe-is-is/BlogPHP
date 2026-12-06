<?php
$pageTitle = 'MetaBlog - Criar Conta';
$extraCss = ['auth.css'];
require_once __DIR__ . '/../../Layouts/Visitor/header.php';
?>

<section class="auth-section">
    <div class="auth-card">
        <div class="auth-header">
            <span class="auth-badge">Cadastro de Autor</span>
            <h1 class="auth-title">Criar conta</h1>
            <p class="auth-subtitle">Junte-se ao MetaBlog para publicar suas histórias e ideias.</p>
        </div>

        <form class="auth-form" action="/register" method="POST" novalidate data-register-form>
            <div class="auth-field">
                <label class="auth-label" for="register-name">Nome completo</label>
                <input
                    class="auth-input"
                    id="register-name"
                    name="name"
                    type="text"
                    placeholder="Jonathan Doe"
                    autocomplete="name"
                    minlength="3"
                    required
                >
                <span class="auth-error" id="register-name-error" aria-live="polite"></span>
            </div>

            <div class="auth-field">
                <label class="auth-label" for="register-email">E-mail</label>
                <input
                    class="auth-input"
                    id="register-email"
                    name="email"
                    type="email"
                    placeholder="voce@exemplo.com"
                    autocomplete="email"
                    required
                >
                <span class="auth-error" id="register-email-error" aria-live="polite"></span>
            </div>

            <div class="auth-field">
                <label class="auth-label" for="register-password">Senha</label>
                <div class="auth-input-wrap">
                    <input
                        class="auth-input auth-input--with-toggle"
                        id="register-password"
                        name="password"
                        type="password"
                        placeholder="Mínimo de 8 caracteres"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                    <button
                        type="button"
                        class="auth-toggle-pw"
                        data-toggle-password="register-password"
                        aria-pressed="false"
                    >Mostrar</button>
                </div>
                <span class="auth-hint">Use pelo menos 8 caracteres.</span>
                <span class="auth-error" id="register-password-error" aria-live="polite"></span>
            </div>

            <div class="auth-field">
                <label class="auth-label" for="register-password-confirm">Confirmar senha</label>
                <div class="auth-input-wrap">
                    <input
                        class="auth-input auth-input--with-toggle"
                        id="register-password-confirm"
                        name="password_confirmation"
                        type="password"
                        placeholder="Repita a senha"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                    <button
                        type="button"
                        class="auth-toggle-pw"
                        data-toggle-password="register-password-confirm"
                        aria-pressed="false"
                    >Mostrar</button>
                </div>
                <span class="auth-error" id="register-password-confirm-error" aria-live="polite"></span>
            </div>

            <label class="auth-checkbox">
                <input type="checkbox" name="terms" value="1" required>
                <span>Concordo com os Termos de Uso e Política de Privacidade</span>
            </label>

            <button class="auth-submit" type="submit">Criar conta</button>
        </form>

        <div class="auth-footer">
            Já possui uma conta? <a class="auth-link" href="/login">Entrar</a>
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

(() => {
    const form = document.querySelector('[data-register-form]');
    if (!form) return;

    const password = document.getElementById('register-password');
    const confirmPassword = document.getElementById('register-password-confirm');

    const validateField = (input) => {
        const errorEl = document.getElementById(`${input.id}-error`);
        if (!errorEl) return input.checkValidity();

        let message = '';
        if (input.validity.valueMissing) {
            message = 'Este campo é obrigatório.';
        } else if (input.validity.typeMismatch) {
            message = 'Informe um endereço de e-mail válido.';
        } else if (input.validity.tooShort) {
            message = `Use pelo menos ${input.minLength} caracteres.`;
        } else if (input === confirmPassword && confirmPassword.value !== password.value) {
            message = 'As senhas não coincidem.';
        }

        errorEl.textContent = message;
        errorEl.classList.toggle('is-visible', message !== '');
        return message === '';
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
})();
</script>

<?php
require_once __DIR__ . '/../../Layouts/Visitor/footer.php';
?>
