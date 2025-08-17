<?php

namespace models;
class diary extends \DB\Cortex
{
    protected $db = 'DB',
        $table = 'Diary';
    protected $fieldConf = [
        'user_id' => [
            'belongs-to-one' => 'models\user',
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
        'created_at' => [
            'type'=>'TIMESTAMP',
            'default'=>\DB\SQL\Schema::DF_CURRENT_TIMESTAMP
        ],
        'updated_at' => [
            'type'=>'TIMESTAMP',
            'default'=>\DB\SQL\Schema::DF_CURRENT_TIMESTAMP
        ],
    ];
}