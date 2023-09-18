<?php declare(strict_types=1);

namespace MyPlugin\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1695046657 extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1695046657;
    }

    public function update(Connection $connection): void
    {
        $query = <<<SQL
 CREATE TABLE IF NOT EXISTS `mpx_color_product_data` (
              `color` BINARY(16) NOT NULL,
              `product_id` BINARY(16) NOT NULL,
              `created_at` DATETIME(3) NOT NULL,
              PRIMARY KEY (`color`, `product_id`),
              CONSTRAINT `fk.color` FOREIGN KEY (`color`)
                REFERENCES `mpx_inspiration_data` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;
        $connection->executeStatement($query);
    }

    public function updateDestructive(Connection $connection): void
    {
        // implement update destructive
    }
}
