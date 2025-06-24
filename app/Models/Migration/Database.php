<?php

namespace App\Models\Migration;

use Illuminate\Database\Eloquent\Model;

class Database extends Model
{
    protected $connection = 'MigrationMysql';

    protected $table = 'constituent';
}
