<?php

namespace GlpiPlugin\Templateapi;

use Glpi\Api\HL\Controller\AbstractController;
use Glpi\Api\HL\Route;
use Glpi\Api\HL\RouteVersion;
use Glpi\Http\JSONResponse;
use Glpi\Http\Request;
use Glpi\Http\Response;

/**
 * ApiController for templateapi.
 */
class ApiController extends AbstractController
{
    /**
     * Public version endpoint (no auth required)
     */
    #[Route(path: '/templateapi/version', methods: ['GET'], security_level: Route::SECURITY_NONE)]
    #[RouteVersion(introduced: '1.0')]
    public function version(Request $request): Response
    {
        return new JSONResponse([
            'plugin'  => 'Template API',
            'version' => '1.0.0',
            'glpi'    => GLPI_VERSION,
        ]);
    }

    /**
     * Authenticated sample endpoint
     */
    #[Route(path: '/templateapi/sampleData', methods: ['GET'], security_level: Route::SECURITY_NONE, middlewares: [SessionAuthMiddleware::class])]
    #[RouteVersion(introduced: '1.0')]
    public function sampleData(Request $request): Response
    {
        $data = PluginApi::getSampleData();
        return new JSONResponse($data);
    }
}
