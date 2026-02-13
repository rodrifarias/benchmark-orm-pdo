<?php

namespace Rodrifarias\BenchmarkOrmPdo\Persistence\Doctrine;

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\ORM\ORMSetup;
use Generator;
use Rodrifarias\BenchmarkOrmPdo\Persistence\Doctrine\Entity\User;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Console\Helper\ProgressBar;

class Doctrine
{
    private EntityManager $em;

    public function __construct()
    {
        $params = [
            'driver' => 'pdo_sqlite',
            'user' => '',
            'password' => '',
            'dbname' => ':memory:',
        ];
        $pathEntities = __DIR__ . './Entity';
        $config = ORMSetup::createAttributeMetadataConfiguration(paths: [$pathEntities], cache: new ArrayAdapter());
        $conn = DriverManager::getConnection($params, $config);
        $config->setMetadataDriverImpl(new AttributeDriver([$pathEntities]));
        $conn->executeStatement('CREATE TABLE users (id VARCHAR(255), name VARCHAR(255), age INTEGER)');
        $this->em = new EntityManager($conn, $config);
    }

    public function insert(Generator $rows, ProgressBar $progress): void
    {
        $id = 1;

        foreach ($rows as $data) {
            $user = new User();
            $user->setId($data['id']);
            $user->setName($data['name']);
            $user->setAge($data['age']);
            $this->em->persist($user);
            $progress->advance();
            $id++;

            if ($id % 10000 === 0) {
                $this->em->flush();
                $this->em->clear();
            }
        }

        if ($id < 10000) {
            $this->em->flush();
            $this->em->clear();
        }
    }
}
