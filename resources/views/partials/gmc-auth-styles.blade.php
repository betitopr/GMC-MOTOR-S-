{{-- GMC Auth — Estilos globales (#1a2f5a, split-screen, formularios) --}}
<style>
    :root {
        --gmc-navy: #1a2f5a;
        --gmc-navy-hover: #152447;
        --gmc-gray-bg: #f0f2f5;
        --gmc-text-muted: #6b7280;
        --gmc-page-bg: #e8ecf1;
    }

    *, *::before, *::after { box-sizing: border-box; }

    body.gmc-auth-body {
        margin: 0;
        min-height: 100dvh;
        font-family: 'Poppins', system-ui, sans-serif;
        color: var(--gmc-navy);
        background: linear-gradient(145deg, #f5f7fa 0%, var(--gmc-page-bg) 45%, #dfe4ea 100%);
        -webkit-font-smoothing: antialiased;
    }

    /* —— Transiciones de página —— */
    #gmc-page-root {
        min-height: 100dvh;
        will-change: transform, opacity;
    }

    #gmc-page-root.gmc-slide-in {
        animation: gmcSlideInRight 400ms cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    #gmc-page-root.gmc-slide-out {
        animation: gmcSlideOutLeft 400ms cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    @keyframes gmcSlideInRight {
        from { opacity: 0; transform: translateX(48px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    @keyframes gmcSlideOutLeft {
        from { opacity: 1; transform: translateX(0); }
        to   { opacity: 0; transform: translateX(-48px); }
    }

    /* —— Welcome: tarjeta central —— */
    .gmc-welcome-shell {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100dvh;
        padding: 1.5rem;
    }

    .gmc-welcome-card {
        position: relative;
        width: 90%;
        max-width: 1400px;
        min-height: 80dvh;
        background: #fff;
        border-radius: 2rem;
        box-shadow: 0 25px 50px -12px rgba(26, 47, 90, 0.15);
        padding: 4rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    @media (min-width: 640px) {
        .gmc-welcome-card { padding: 5rem; }
    }

    .gmc-welcome-logo {
        position: absolute;
        top: 1.5rem;
        right: 2rem;
        width: 150px;
        height: auto;
        opacity: 0.8;
    }

    .gmc-welcome-title {
        margin: 0;
        padding-top: 0.5rem;
        text-align: center;
        font-size: clamp(1.75rem, 5vw, 2.5rem);
        font-weight: 800;
        color: var(--gmc-navy);
        line-height: 1.2;
    }

    .gmc-welcome-sub {
        margin: 1.5rem auto 0;
        max-width: 40rem;
        text-align: center;
        font-size: 1.125rem;
        font-weight: 400;
        color: var(--gmc-text-muted);
        line-height: 1.6;
    }

    .gmc-role-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 3rem;
        margin-top: 4rem;
        width: 100%;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    @media (min-width: 640px) {
        .gmc-role-grid { grid-template-columns: 1fr 1fr; gap: 5rem; }
    }

    .gmc-role-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1.5rem;
        padding: 3.5rem 2rem;
        background: var(--gmc-gray-bg);
        border-radius: 1.5rem;
        border: none;
        text-decoration: none;
        color: var(--gmc-navy);
        box-shadow: 0 2px 8px rgba(26, 47, 90, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        cursor: pointer;
    }

    .gmc-role-card:hover {
        transform: scale(1.03);
        box-shadow: 0 12px 28px rgba(26, 47, 90, 0.14);
    }

    .gmc-role-card svg {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
    }

    .gmc-role-card span {
        font-size: 1rem;
        font-weight: 600;
    }

    /* —— Split-screen login —— */
    .gmc-split {
        display: flex;
        flex-direction: column;
        min-height: 100dvh;
    }

    @media (min-width: 900px) {
        .gmc-split { flex-direction: row; }
    }

    .gmc-split-left {
        flex: 0 0 100%;
        background: var(--gmc-navy);
        color: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem 2rem;
        text-align: center;
    }

    @media (min-width: 900px) {
        .gmc-split-left { flex: 0 0 40%; min-height: 100dvh; }
    }

    .gmc-split-left h2 {
        margin: 0;
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 700;
        line-height: 1.25;
    }

    .gmc-split-left .gmc-panel-icon {
        margin-top: 2.5rem;
        width: 120px;
        height: 120px;
        opacity: 0.85;
    }

    .gmc-split-right {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1.25rem;
        background: #fff;
    }

    @media (min-width: 900px) {
        .gmc-split-right {
            flex: 0 0 60%;
            background: linear-gradient(135deg, #f8f9fb 0%, #fff 60%);
        }
    }

    .gmc-login-card {
        width: 100%;
        max-width: 400px;
    }

    .gmc-login-logo {
        display: block;
        width: 192px;
        max-width: 100%;
        height: auto;
        margin: 0 auto 1.5rem;
    }

    .gmc-login-welcome {
        margin: 0 0 0.35rem;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--gmc-navy);
    }

    .gmc-login-hint {
        margin: 0 0 1.75rem;
        text-align: center;
        font-size: 0.8125rem;
        color: var(--gmc-text-muted);
    }

    .gmc-field { margin-bottom: 1.25rem; }

    .gmc-field label {
        display: block;
        margin-bottom: 0.4rem;
        font-size: 0.8125rem;
        font-weight: 400;
        color: #7c8a9a;
    }

    .gmc-input-wrap { position: relative; }

    .gmc-input {
        width: 100%;
        padding: 0.75rem 1rem;
        font-family: inherit;
        font-size: 0.9375rem;
        color: #1f2937;
        background: var(--gmc-gray-bg);
        border: 1px solid #e2e6eb;
        border-radius: 0.5rem;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .gmc-input:focus {
        border-color: var(--gmc-navy);
        box-shadow: 0 0 0 3px rgba(26, 47, 90, 0.12);
        background: #fff;
    }

    .gmc-input.has-toggle { padding-right: 2.75rem; }

    .gmc-toggle-pw {
        position: absolute;
        right: 0.65rem;
        top: 50%;
        transform: translateY(-50%);
        padding: 0.25rem;
        border: none;
        background: transparent;
        color: #94a3b8;
        cursor: pointer;
        line-height: 0;
    }

    .gmc-toggle-pw:hover { color: var(--gmc-navy); }

    .gmc-remember {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        font-size: 0.8125rem;
        color: var(--gmc-text-muted);
        cursor: pointer;
    }

    .gmc-remember input[type="checkbox"] {
        width: 1rem;
        height: 1rem;
        accent-color: var(--gmc-navy);
        cursor: pointer;
    }

    .gmc-btn-primary {
        width: 100%;
        padding: 0.85rem 1rem;
        font-family: inherit;
        font-size: 0.9375rem;
        font-weight: 600;
        color: #fff;
        background: var(--gmc-navy);
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: background 0.2s;
    }

    .gmc-btn-primary:hover { 
        background: var(--gmc-navy-hover);
        color: #fff;
    }

    .gmc-footer-link {
        margin-top: 1.75rem;
        text-align: center;
        font-size: 0.75rem;
        color: var(--gmc-text-muted);
        line-height: 1.5;
    }

    .gmc-footer-link a {
        color: #3b82c6;
        text-decoration: none;
        font-weight: 500;
    }

    .gmc-footer-link a:hover { text-decoration: underline; }

    .gmc-error {
        margin-top: 0.35rem;
        font-size: 0.8125rem;
        color: #dc2626;
    }

    .hidden { display: none !important; }

    .h-5 { height: 1.25rem; }
    .w-5 { width: 1.25rem; }

    /* —— Filament login overrides —— */
    .gmc-filament-wrap .fi-simple-layout {
        min-height: auto !important;
        background: transparent !important;
    }

    .gmc-filament-wrap .fi-simple-main-ctn,
    .gmc-filament-wrap .fi-simple-main {
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
    }

    .gmc-filament-wrap .fi-simple-page {
        padding: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .gmc-filament-wrap .fi-simple-page-content {
        gap: 0 !important;
    }

    .gmc-filament-wrap .fi-fo-field-wrp-label span,
    .gmc-filament-wrap label.fi-fo-field-wrp-label {
        font-family: 'Poppins', sans-serif !important;
        font-size: 0.8125rem !important;
        color: #7c8a9a !important;
        font-weight: 400 !important;
    }

    .gmc-filament-wrap .fi-input-wrp {
        border-radius: 0.5rem !important;
        background: var(--gmc-gray-bg) !important;
        border-color: #e2e6eb !important;
        box-shadow: none !important;
    }

    .gmc-filament-wrap .fi-input {
        font-family: 'Poppins', sans-serif !important;
    }

    .gmc-filament-wrap .fi-fo-checkbox label {
        font-family: 'Poppins', sans-serif !important;
        font-size: 0.8125rem !important;
        color: var(--gmc-text-muted) !important;
    }

    .gmc-filament-wrap .fi-color-primary.fi-btn,
    .gmc-filament-wrap button.fi-btn[type="submit"] {
        width: 100% !important;
        border-radius: 0.5rem !important;
        background: var(--gmc-navy) !important;
        color: #fff !important;
        font-family: 'Poppins', sans-serif !important;
        font-weight: 600 !important;
        padding: 0.85rem !important;
    }

    .gmc-filament-wrap .fi-color-primary.fi-btn:hover {
        background: var(--gmc-navy-hover) !important;
        color: #fff !important;
    }

    .gmc-filament-wrap .fi-form-actions {
        margin-top: 0.5rem !important;
    }

    /* ======== OVERRIDE: LOGIN TEXT COLOR - MATCH VENDOR LOGIN ======== */
    /* FASE 2: Usar EXACTAMENTE los mismos colores que login vendedor */
    
    /* Labels - Correo Electrónico*, Contraseña*, Recordarme */
    .gmc-filament-wrap .fi-fo-field-wrp-label,
    .gmc-filament-wrap .fi-fo-field-wrp-label *,
    .gmc-filament-wrap .fi-fo-field-wrp-label span,
    .gmc-filament-wrap .fi-fo-field-wrp-label label,
    .gmc-filament-wrap [data-field-wrapper] > label,
    .gmc-filament-wrap label,
    .gmc-filament-wrap .fi-label {
        color: #7c8a9a !important;  /* VENDOR: Label color */
        font-family: 'Poppins', sans-serif !important;
    }

    /* Input field text color - SAME AS VENDOR */
    .gmc-filament-wrap .fi-input,
    .gmc-filament-wrap input[type="text"],
    .gmc-filament-wrap input[type="email"],
    .gmc-filament-wrap input[type="password"],
    .gmc-filament-wrap textarea,
    .gmc-filament-wrap select {
        color: #1f2937 !important;  /* VENDOR: Input text color */
        background-color: #f0f2f5 !important;  /* VENDOR: Input background */
        border-color: #e2e6eb !important;  /* VENDOR: Border color */
    }

    /* Input focus state - SAME AS VENDOR */
    .gmc-filament-wrap .fi-input:focus,
    .gmc-filament-wrap input[type="text"]:focus,
    .gmc-filament-wrap input[type="email"]:focus,
    .gmc-filament-wrap input[type="password"]:focus {
        background-color: #fff !important;  /* VENDOR: Focus bg white */
        border-color: var(--gmc-navy) !important;  /* VENDOR: Focus border navy */
        box-shadow: 0 0 0 3px rgba(26, 47, 90, 0.12) !important;  /* VENDOR: Focus shadow */
    }

    /* Placeholder text */
    .gmc-filament-wrap input::placeholder,
    .gmc-filament-wrap textarea::placeholder {
        color: #6b7280 !important;  /* VENDOR: Muted text */
        opacity: 1 !important;
    }

    /* Checkbox labels - Recordarme */
    .gmc-filament-wrap .fi-fo-checkbox label {
        color: #6b7280 !important;  /* VENDOR: Muted text */
    }

    /* ======== END OVERRIDE - ALL COLORS MATCH VENDOR LOGIN ======== */

    .gmc-mobile-panel-label {
        display: block;
        margin-bottom: 1rem;
        text-align: center;
        font-weight: 700;
        color: var(--gmc-navy);
    }

    @media (min-width: 900px) {
        .gmc-mobile-panel-label { display: none; }
        .gmc-split-left--compact { display: none; }
    }
</style>
