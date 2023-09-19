<?php declare(strict_types=1);

namespace MyPlugin\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1695164395 extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1695164395;
    }

    public function update(Connection $connection): void
    {
        $query = <<<SQL
 CREATE TABLE IF NOT EXISTS `mpx_color_product_data` (
              `color_id` BINARY(16) NOT NULL,
              `product_id` BINARY(16) NOT NULL,
              `created_at` DATETIME(3) NOT NULL,
              PRIMARY KEY (`color_id`, `product_id`),
              CONSTRAINT `fk.color_id` FOREIGN KEY (`color_id`)
                REFERENCES `mpx_inspiration_data` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
              CONSTRAINT `fk.product_id` FOREIGN KEY (`product_id`)
                REFERENCES `product` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;
        $connection->executeStatement($query);
    }

    public function updateDestructive(Connection $connection): void
    {
        // implement update destructive
    }
}
