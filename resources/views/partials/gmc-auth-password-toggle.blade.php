{{-- GMC Auth — Toggle visibilidad contraseña (Heroicons) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-gmc-toggle-password]').forEach(function (btn) {
        var targetId = btn.getAttribute('data-gmc-toggle-password');
        var input = document.getElementById(targetId);
        if (!input) return;

        var eye = btn.querySelector('[data-gmc-pw-icon="eye"]');
        var eyeSlash = btn.querySelector('[data-gmc-pw-icon="eye-slash"]');
        if (!eye || !eyeSlash) return;

        btn.addEventListener('click', function () {
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-label', isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
            eye.classList.toggle('hidden', isPassword);
            eyeSlash.classList.toggle('hidden', !isPassword);
        });
    });
});
</script>
