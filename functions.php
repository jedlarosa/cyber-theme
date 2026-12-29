<?php
/**
 * Cyber Theme bootstrap.
 *
 * Official companion FSE Block Theme for the Cyber Builder visual website builder.
 *
 * @package CyberTheme
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

define('CYBER_THEME_VERSION', '1.0.0');
define('CYBER_THEME_DIR', trailingslashit(get_template_directory()));
define('CYBER_THEME_URI', trailingslashit(get_template_directory_uri()));

require_once CYBER_THEME_DIR . 'inc/setup.php';
require_once CYBER_THEME_DIR . 'inc/assets.php';
require_once CYBER_THEME_DIR . 'inc/cyber-builder-compat.php';
