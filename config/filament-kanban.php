<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Authorization Mode
    |--------------------------------------------------------------------------
    |
    | Controls how record-level authorization is checked when moving a card.
    |
    | 'record' – calls canMoveRecord() on the KanbanBoard page class.
    | 'policy' – calls $policy->update($user, $record) before persisting.
    |
    */

    'authorization_mode' => env('KANBAN_AUTHORIZATION_MODE', 'record'),

    /*
    |--------------------------------------------------------------------------
    | Default attributes
    |--------------------------------------------------------------------------
    */

    'default_status_attribute' => 'status',

    'default_title_attribute' => 'title',

    /*
    |--------------------------------------------------------------------------
    | Board UI
    |--------------------------------------------------------------------------
    */

    'board_max_height' => '75vh',

    'enable_edit_modal' => true,

];
