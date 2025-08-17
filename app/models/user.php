<?php

namespace models;
class user extends \DB\Cortex
{
    protected $db = 'DB',
        $table = 'User';
    protected $fieldConf = [
        'email' => [
            'type' => 'VARCHAR256',
            'required' => true,
            'unique' => true,
        ],
        'jmeno' => [
            'type' => 'VARCHAR256',
            'required' => true,
        ],
        'prijmeni' => [
            'type' => 'VARCHAR256',
            'required' => true,
        ],
        'telefon' => [
            'type' => 'VARCHAR128',
        ],
        'datum_narozeni' => [
            'type' => 'DATE',
        ],
        'vaha' => [
            'type' => 'DOUBLE',
        ],
        'postizeni' => [
            'type' => 'TEXT',
        ],
        'dieta' => [
            'type' => 'TEXT',
        ],
        'alergie' => [
            'type' => 'TEXT',
        ],
        'password' => [
            'type' => 'TEXT',
            'required' => true,
        ],
        'is_admin' => [
            'type' => 'BOOLEAN',
            'default' => false,
        ],
        'created_at' => [
            'type'=>'TIMESTAMP',
            'default'=>\DB\SQL\Schema::DF_CURRENT_TIMESTAMP
        ],
        'login' => [
            'has-many' => 'models\login'
        ],
        'diary_entries' => [
            'has-many' => 'models\diary'
        ],
        'reviews' => [
            'has-many' => 'models\review'
        ],
    ];

    public function set_password($value)
    {
        return password_hash($value, PASSWORD_DEFAULT);
    }

    public function beforeinsert()
    {
        if (!$this->created_at) {
            $this->created_at = date('Y-m-d H:i:s');
        }
    }

    public function get_lastlogin()
    {
        $login = new login();
        $lastLogin = $login->findone(['user=?', $this->id], ['order' => 'id DESC']);
        return $lastLogin ? $lastLogin->dry() ? null : $lastLogin->last_login : null;
    }

    public function get_full_name()
    {
        return $this->jmeno . ' ' . $this->prijmeni;
    }

    public function get_age()
    {
        if (!$this->datum_narozeni) return null;
        $birthDate = new \DateTime($this->datum_narozeni);
        $today = new \DateTime();
        return $birthDate->diff($today)->y;
    }
}