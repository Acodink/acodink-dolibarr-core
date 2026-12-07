<?php
/* Copyright (C) 2002-2007 Rodolphe Quiedeville <rodolphe@quiedeville.org>
 * Copyright (C) 2003      Xavier Dutoit        <doli@sydesy.com>
 * Copyright (C) 2004-2025 Laurent Destailleur  <eldy@users.sourceforge.net>
 * Copyright (C) 2004      Sebastien Di Cintio  <sdicintio@ressource-toi.org>
 * Copyright (C) 2004      Benoit Mortier       <benoit.mortier@opensides.be>
 * Copyright (C) 2005-2011 Regis Houssin        <regis.houssin@inodbox.com>
 * Copyright (C) 2005 	   Simon Tosser         <simon@kornog-computing.com>
 * Copyright (C) 2006 	   Andre Cianfarani     <andre.cianfarani@acdeveloppement.net>
 * Copyright (C) 2010      Juanjo Menent        <jmenent@2byte.es>
 * Copyright (C) 2015      Bahfir Abbes         <bafbes@gmail.com>
 * Copyright (C) 2024-2025 MDW					<mdeweerd@users.noreply.github.com>
 * Copyright (C) 2024      Frédéric France      <frederic.france@free.fr>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */

/**
 *	\file       htdocs/version.inc.php
 * 	\ingroup	core
 *  \brief      File with the public/commercial version of Dolibarr.
 */

/**
 * \file       htdocs/version.inc.php
 * \ingroup    core
 * \brief      ACODINK Business Suite - Product identity
 *             and ERP engine version.
 *
 * Corporate customization by ACODINK - 2026.
 */

// ============================================================
// 01. ACODINK BUSINESS SUITE - PRODUCT IDENTITY
// ============================================================

/**
 * \file       htdocs/version.inc.php
 * \ingroup    core
 * \brief      ACODINK Business Suite - Corporate identity,
 *             product configuration and ERP engine version.
 *
 * Corporate customization by ACODINK - 2026.
 */

// ============================================================
// 01. ACODINK BUSINESS SUITE - PRODUCT IDENTITY
// ============================================================

if (!defined('ACODINK_APPLICATION_TITLE')) {
    define('ACODINK_APPLICATION_TITLE', 'ACODINK Business Suite');
}

if (!defined('ACODINK_APPLICATION_SHORTNAME')) {
    define('ACODINK_APPLICATION_SHORTNAME', 'ACODINK');
}

if (!defined('ACODINK_APPLICATION_VERSION')) {
    define('ACODINK_APPLICATION_VERSION', '1.8.0');
}


// ============================================================
// 02. ACODINK - CORPORATE SERVICES
// ============================================================

// Official corporate website.
if (!defined('ACODINK_WEBSITE_URL')) {
    define('ACODINK_WEBSITE_URL', 'https://acodink.com/');
}

// Official documentation and help center.
if (!defined('ACODINK_DOCUMENTATION_URL')) {
    define(
        'ACODINK_DOCUMENTATION_URL',
        'https://docs.acodink.com/business-suite/'
    );
}


// ============================================================
// 03. APPLICATION TITLE - ENGINE COMPATIBILITY
// ============================================================

if (!defined('DOL_APPLICATION_TITLE')) {
    define('DOL_APPLICATION_TITLE', ACODINK_APPLICATION_TITLE);
}


// ============================================================
// 04. ERP ENGINE VERSION - DO NOT MODIFY
// ============================================================

// Original Dolibarr engine version.
define('DOL_MAJOR_VERSION', '24');
define('DOL_MINOR_VERSION', '0.4');

define(
    'DOL_VERSION',
    constant('DOL_MAJOR_VERSION').'.'.constant('DOL_MINOR_VERSION')
);

// DOL_VERSION format:
// a.b.c-alpha, a.b.c-beta, a.b.c-rcX or a.b.c.


// ============================================================
// END - ACODINK BUSINESS SUITE
// ============================================================
