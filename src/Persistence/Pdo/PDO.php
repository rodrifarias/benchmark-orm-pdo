<?php

namespace Rodrifarias\BenchmarkOrmPdo\Persistence\Pdo;

use Generator;
use PDO as PDODB;
use Symfony\Component\Console\Helper\ProgressBar;

class PDO
{
    private PDODB $pdo;

    public function __construct()
    {
        $this->pdo = new PDODB('sqlite::memory:');
        $this->pdo->exec('CREATE TABLE users (id VARCHAR(64), name VARCHAR(64), age INTEGER)');
    }

    public function insert(Generator $rows, ProgressBar $progress): void
    {
        foreach ($rows as $data) {
            $statement = $this->pdo->prepare('INSERT INTO users (id, name, age) VALUES (:id, :name, :age)');
            $statement->execute($data);
            $progress->advance();
        }
    }
}
