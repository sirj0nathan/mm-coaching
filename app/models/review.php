<?php

namespace models;
class review extends \DB\Cortex
{
    protected $db = 'DB',
        $table = 'Review';
    protected $fieldConf = [
        'user_id' => [
            'belongs-to-one' => 'models\user',
            'required' => true,
        ],
        'rating' => [
            'type' => 'INT4',
            'required' => true,
        ],
        'title' => [
            'type' => 'VARCHAR256',
            'required' => true,
        ],
        'content' => [
            'type' => 'TEXT',
            'required' => true,
        ],
        'is_approved' => [
            'type' => 'BOOLEAN',
            'default' => false,
        ],
        'created_at' => [
            'type' => 'TIMESTAMP',
            'default'=>\DB\SQL\Schema::DF_CURRENT_TIMESTAMP
        ],
    ];
}