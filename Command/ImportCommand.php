<?php
// src/Command/ImportCommand.php
namespace App\Command;

use App\Service\Database;
use App\Service\CsvReader;
use App\Service\CustomerImporter;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'csv:import', description: 'Import customers CSV into MySQL')]
class ImportCommand extends Command
{
    protected function configure(): void
    {
        $this->addArgument('file', InputArgument::REQUIRED, 'CSV file path');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $start = microtime(true);

        try {
            $pdo = Database::getConnection();
            $records = CsvReader::read($input->getArgument('file'));

            // Logger PSR-3
            $logger = new Logger('import');
            $logger->pushHandler(new StreamHandler(__DIR__ . '/../import.log'));

            $importer = new CustomerImporter($pdo, $logger);
            [$imported, $skipped] = $importer->import($records);

        } catch (\Throwable $e) {
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }

        $time = round(microtime(true) - $start, 3);
        $output->writeln("<info>Imported: $imported</info>");
        $output->writeln("<comment>Skipped: $skipped</comment>");
        $output->writeln("<comment>Execution time: {$time}s</comment>");

        return Command::SUCCESS;
    }
}