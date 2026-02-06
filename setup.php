<?php

/**
 * ---------------------------------------------------------------------
 * Template API plugin for GLPI
 * ---------------------------------------------------------------------
 */

use Glpi\Plugin\Hooks;

function plugin_init_templateapi()
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['templateapi'] = true;

    // Register API Controller
    $PLUGIN_HOOKS['api_controllers']['templateapi'] = [
        \GlpiPlugin\Templateapi\ApiController::class
    ];

    // Register custom auth middleware
    $PLUGIN_HOOKS[Hooks::API_MIDDLEWARE]['templateapi'] = [
        [
            'middleware' => \GlpiPlugin\Templateapi\SessionAuthMiddleware::class,
            'priority'   => 10,
            'condition'  => static fn(\Glpi\Api\HL\RoutePath $route_path) => false,
        ]
    ];

    // Register autoloader for GlpiPlugin\Templateapi namespace
    spl_autoload_register(function ($class) {
        $prefix = 'GlpiPlugin\\Templateapi\\';
        $base_dir = __DIR__ . '/inc/';

        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }

        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    });
}

function plugin_templateapi_install()
{
    return true;
}

function plugin_templateapi_uninstall()
{
    return true;
}

function plugin_version_templateapi()
{
    return [
        'name'           => 'Template API',
        'version'        => '1.0.0',
        'author'         => 'GLPI Developer',
        'license'        => 'GPLv2+',
        'homepage'       => 'https://example.com',
        'minGlpiVersion' => '11.0.0'
    ];
}

function plugin_templateapi_check_prerequisites()
{
    if (version_compare(GLPI_VERSION, '11.0.0', '<')) {
        echo "This plugin requires GLPI 11.0.0 or superior";
        return false;
    }
    return true;
}

function plugin_templateapi_check_config($verbose = false)
{
    return true;
}
