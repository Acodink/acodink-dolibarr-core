<?php
/**
 * ACODINK Business Suite
 * Smart Installer v2.0
 *
 * Company information form.
 * GPL-3.0-or-later.
 */
?>

<section class="acodink-wizard"
         aria-labelledby="acodink-company-title">

    <h3 id="acodink-company-title">
        Datos empresariales
    </h3>

    <p class="acodink-muted">
        Configura la información principal de tu empresa.
    </p>

    <div class="acodink-fields">

        <label>
    Razón social
    <span class="acodink-required">*</span>

    <input type="text"
           name="acodink_company_name"
           maxlength="255"
           data-uppercase
           required>
</label>

        <label>
            Nombre comercial
            <input type="text"
                   name="acodink_trade_name"
                   maxlength="255">
        </label>

        <label>
    RFC <small class="acodink-muted">(Opcional)</small>

    <input type="text"
           name="acodink_rfc"
           maxlength="13"
           data-uppercase
           autocapitalize="characters"
           spellcheck="false">
</label>

        <label>
            Dirección
            <input type="text"
                   name="acodink_address"
                   maxlength="255">
        </label>

        <label>
            Código postal
            <input type="text"
                   name="acodink_zip"
                   maxlength="5"
                   inputmode="numeric"
                   pattern="[0-9]{5}">
        </label>

        <label>
            Ciudad
            <input type="text"
                   name="acodink_city"
                   maxlength="100">
        </label>

        <label>
            Teléfono
            <input type="tel"
                   name="acodink_phone"
                   maxlength="50">
        </label>

        <label>
            Correo electrónico
            <input type="email"
                   name="acodink_email"
                   maxlength="255">
        </label>

        <label>
            Sitio web
            <input type="url"
                   name="acodink_website"
                   maxlength="255"
                   placeholder="https://">
        </label>

        <label>
            País
            <input type="text"
                   value="México"
                   readonly>
        </label>

        <label>
            Moneda
            <input type="text"
                   value="MXN — Peso mexicano"
                   readonly>
        </label>

        <label>
            Idioma
            <input type="text"
                   value="Español de México"
                   readonly>
        </label>

    </div>

</section>
