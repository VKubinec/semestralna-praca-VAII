<?php

namespace App\Models;

use Framework\Core\Model;

class Pouzivatel extends Model
{
    protected static ?string $tableName = 'pouzivatelia';

    public ?int $id = null;
    public string $login = '';
    public string $meno = '';
    public string $heslo_hash = '';
    public string $rola = 'USER';
    public int $aktivny = 1;
}
