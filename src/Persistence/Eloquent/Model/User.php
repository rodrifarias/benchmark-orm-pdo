<?php

namespace Rodrifarias\BenchmarkOrmPdo\Persistence\Eloquent\Model;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';
    protected $keyType = 'string';
    protected $fillable = ['id', 'name', 'age'];
    public $timestamps = false;
}
