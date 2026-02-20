<?php
// src/Service/CustomerImporter.php
namespace App\Service;

use PDO;
use Psr\Log\LoggerInterface;

class CustomerImporter
{
    private const BATCH_SIZE = 500;

    public function __construct(
        private PDO $pdo,
        private LoggerInterface $logger
    ) {}

    public function import(iterable $records): array
    {
        $imported = 0;
        $skipped = 0;
        $batch = [];

        foreach ($records as $index => $record) {
            if (!$this->isValid($record)) {
                $skipped++;
                $this->logger->warning('Invalid row skipped', [
                    'row' => $index + 1,
                    'email' => $record['Email'] ?? null
                ]);
                continue;
            }

            $batch[] = $this->mapRow($record);

            if (count($batch) === self::BATCH_SIZE) {
                $imported += $this->flushBatch($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            $imported += $this->flushBatch($batch);
        }

        return [$imported, $skipped];
    }

    private function isValid(array $row): bool
    {
        if (empty($row['Customer Id']) || empty($row['Email'])) {
            return false;
        }

        if (!filter_var($row['Email'], FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        return true;
    }

    private function mapRow(array $r): array
    {
        return [
            $r['Customer Id'],
            $r['First Name'],
            $r['Last Name'],
            $r['Company'],
            $r['City'],
            $r['Country'],
            $r['Phone 1'],
            $r['Phone 2'],
            $r['Email'],
            $r['Subscription Date'],
            $r['Website'],
        ];
    }

    private function flushBatch(array $rows): int
    {
        try {
            $placeholders = [];
            $values = [];

            foreach ($rows as $row) {
                $placeholders[] = '(' . rtrim(str_repeat('?,', count($row)), ',') . ')';
                $values = array_merge($values, $row);
            }

            $sql = "
                INSERT INTO customers
                (customer_id, first_name, last_name, company, city, country,
                 phone1, phone2, email, subscription_date, website)
                VALUES " . implode(',', $placeholders);

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($values);

            return count($rows);

        } catch (\Throwable $e) {
            $this->logger->error('Batch insert failed', [
                'error' => $e->getMessage(),
            ]);

            return 0; // continue import malgré l'erreur
        }
    }
}