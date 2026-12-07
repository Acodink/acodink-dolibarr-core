/**
 * ACODINK Business Suite
 * Smart Installer v2.0
 *
 * Business profile selector.
 * GPL-3.0-or-later.
 */

'use strict';

document.addEventListener('DOMContentLoaded', () => {

    // 01. Interface elements
    const output = document.getElementById(
        'acodink-module-count'
    );

    const profiles = document.querySelectorAll(
        'input[name="acodink_business_profile"]'
    );

    if (!output || !profiles.length) return;


    // 02. Update module counter
    const updateModuleCount = () => {

        const selected = Array.from(profiles).find(
            profile => profile.checked
        );

        if (!selected) return;

        output.textContent = selected.dataset.count || '0';
    };


    // 03. Register profile events
    profiles.forEach(profile => {
        profile.addEventListener(
            'change',
            updateModuleCount
        );
    });


    // 04. Initialize interface
    updateModuleCount();

});

// ==========================================================
// ACODINK - Smart Installer
// Validación interactiva del formulario
// ==========================================================

document.addEventListener('DOMContentLoaded', () => {

    // Aplicar únicamente al instalador empresarial.
    const wizard = document.querySelector(
        '#acodink-company-title'
    );

    if (!wizard) return;

    // 01. Conversión automática a mayúsculas.
    document.querySelectorAll('[data-uppercase]')
        .forEach(field => {

            field.addEventListener('input', event => {

                if (event.isComposing) return;

                const start = field.selectionStart;
                const end = field.selectionEnd;

                field.value = field.value.toUpperCase();

                field.setSelectionRange(start, end);
            });

            field.addEventListener('compositionend', () => {
                field.value = field.value.toUpperCase();
            });

        });

    // 02. Validación de contraseñas.
    const password = document.getElementById('pass');
    const confirmation = document.getElementById('pass_verif');

    if (!password || !confirmation) return;
    if (password.disabled || confirmation.disabled) return;

    password.required = true;
    confirmation.required = true;

    const feedback = document.createElement('div');

    feedback.id = 'acodink-password-feedback';
    feedback.className = 'acodink-password-feedback';
    feedback.setAttribute('aria-live', 'polite');

    confirmation.insertAdjacentElement('afterend', feedback);

    confirmation.setAttribute(
        'aria-describedby',
        feedback.id
    );

    function validatePasswords() {

        confirmation.setCustomValidity('');
        confirmation.removeAttribute('aria-invalid');

        feedback.className = 'acodink-password-feedback';

        if (!password.value || !confirmation.value) {

            feedback.textContent =
                'Introduce y confirma tu contraseña.';

            return;
        }

        if (password.value !== confirmation.value) {

            const message = 'Las contraseñas no coinciden.';

            confirmation.setCustomValidity(message);
            confirmation.setAttribute('aria-invalid', 'true');

            feedback.textContent = message;
            feedback.classList.add('is-error');

            return;
        }

        if (password.value.length < 8) {

            const message = 'Utiliza al menos 8 caracteres.';

            confirmation.setCustomValidity(message);

            feedback.textContent = message;
            feedback.classList.add('is-error');

            return;
        }

        feedback.textContent = 'Las contraseñas coinciden.';
        feedback.classList.add('is-success');
    }

    password.addEventListener('input', validatePasswords);
    confirmation.addEventListener('input', validatePasswords);

    password.addEventListener('change', validatePasswords);
    confirmation.addEventListener('change', validatePasswords);

    validatePasswords();

});
