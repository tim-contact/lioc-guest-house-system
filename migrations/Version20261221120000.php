<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/** Distinguishes opening balances from purchases and supports unknown historical costs. */
final class Version20261221120000 extends AbstractMigration
{
    public function getDescription(): string { return 'Add inventory opening balances and optional lot costs'; }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE inventory_lots ADD opening_balance TINYINT(1) DEFAULT 0 NOT NULL, CHANGE unit_cost_minor unit_cost_minor BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE inventory_items ADD category VARCHAR(80) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf((int) $this->connection->fetchOne('SELECT COUNT(*) FROM inventory_lots WHERE opening_balance = 1 OR unit_cost_minor IS NULL') > 0 || (int) $this->connection->fetchOne('SELECT COUNT(*) FROM inventory_items WHERE category IS NOT NULL') > 0, 'Cannot remove opening balances, unknown costs or item categories.');
        $this->addSql('ALTER TABLE inventory_items DROP category');
        $this->addSql('ALTER TABLE inventory_lots DROP opening_balance, CHANGE unit_cost_minor unit_cost_minor BIGINT NOT NULL');
    }
}
