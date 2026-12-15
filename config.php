<?php

declare(strict_types=1);

define('SITE_NAME', 'DevDeploy');
define('SITE_DESCRIPTION', 'Learning web development and deployment.');
define('BASE_URL', '/devdeploy');

date_default_timezone_set('Africa/Nairobi');

/**
 * Escape output before displaying it in HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
