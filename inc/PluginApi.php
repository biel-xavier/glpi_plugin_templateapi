<?php

namespace GlpiPlugin\Templateapi;

use Session;

/**
 * PluginApi for templateapi - handles business logic.
 */
class PluginApi
{
    /**
     * Returns sample data for the authenticated user.
     */
    public static function getSampleData()
    {
        return [
            'message' => 'Hello from templateapi!',
            'user_id' => Session::getLoginUserID(),
            'timestamp' => date('Y-m-d H:i:s'),
        ];
    }
}
