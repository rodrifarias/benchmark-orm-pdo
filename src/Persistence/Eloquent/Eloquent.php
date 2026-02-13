<?php

namespace Rodrifarias\BenchmarkOrmPdo\Persistence\Eloquent;

use Generator;
use Illuminate\Database\Capsule\Manager as Capsule;
use Rodrifarias\BenchmarkOrmPdo\Persistence\Eloquent\Model\User;
use Symfony\Component\Console\Helper\ProgressBar;

class Eloquent
{
    public function __construct()
    {
        $capsule = new Capsule();

        $capsule->addConnection([
            'driver' => 'sqlite',
            'host' => '',
            'database' => ':memory:',
            'username' => '',
            'password' => '',
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
        ]);

        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        Capsule::connection()->unprepared('CREATE TABLE users (id VARCHAR(255), name VARCHAR(255), age INTEGER)');
    }

    public function insert(Generator $rows, ProgressBar $progress): void
    {
        foreach ($rows as $data) {
            User::insert($data);
            $progress->advance();
        }
    }
}
