<?php

namespace Rodrifarias\BenchmarkOrmPdo\Command;

use Exception;
use Generator;
use Rodrifarias\BenchmarkOrmPdo\Persistence\Doctrine\Doctrine;
use Rodrifarias\BenchmarkOrmPdo\Persistence\Eloquent\Eloquent;
use Rodrifarias\BenchmarkOrmPdo\Persistence\Pdo\PDO;
use Symfony\Component\Console\Attribute\{Argument, AsCommand};
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'persistence:run',
    description: 'Persistence test command',
)]
class InsertCommand
{
    public function __invoke(
        OutputInterface $output,
        #[Argument('Persistence type', 'type', ['pdo'])]
        string $type,
        #[Argument('Number rows', 'rows', ['rows'])]
        int $rows,
    ): int {
        $persistence = $this->persistenType($type);
        $output->writeln(sprintf('<info>Rows: %s | Type: %s</info>', $rows , $type));
        $progressBar = new ProgressBar($output, $rows);
        $progressBar->start();
        $persistence->insert($this->generateRows($rows), $progressBar);
        $progressBar->finish();

        return Command::SUCCESS;
    }

    private function generateRows(int $rows): Generator
    {
        for ($i = 1; $i <= $rows; $i++) {
            yield ['id' => 'id-' . $i, 'name' => 'name-' . $i, 'age' => 18];
        }
    }

    private function persistenType(string $type): PDO|Eloquent|Doctrine
    {
        return match ($type) {
            'pdo' => new PDO(),
            'eloquent' => new Eloquent(),
            'doctrine' => new Doctrine(),
            default => throw new Exception('Type "' . $type . '" is not supported.'),
        };
    }
}
