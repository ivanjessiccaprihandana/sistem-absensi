<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Panel roles
    |--------------------------------------------------------------------------
    |
    | Only users that have at least one of these roles may sign in to the
    | Filament admin panel and download attendance reports. Users without any
    | of these roles are rejected with HTTP 403.
    |
    */

    'panel_roles' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('PANEL_ROLES', 'super_admin,admin'))
    ))),

];
