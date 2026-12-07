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
