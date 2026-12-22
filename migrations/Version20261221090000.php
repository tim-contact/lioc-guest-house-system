<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/** Adds reusable item classification and room-level issue and return records. */
final class Version20261221090000 extends AbstractMigration
{
    public function getDescription(): string { return 'Add reusable inventory and room issues'; }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE inventory_items ADD reusable TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE inventory_issues ADD room_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE inventory_issues ADD CONSTRAINT FK_INV_ISSUE_ROOM FOREIGN KEY (room_id) REFERENCES appartments (id) ON DELETE RESTRICT');
        $this->addSql('CREATE INDEX IDX_DAA1E32854177093 ON inventory_issues (room_id)');
        $this->addSql('CREATE TABLE inventory_returns (id INT AUTO_INCREMENT NOT NULL, issue_id INT NOT NULL, recorded_by_id INT DEFAULT NULL, quantity INT NOT NULL, returned_at DATE NOT NULL, INDEX IDX_CA12EA595E7AA58C (issue_id), INDEX IDX_CA12EA59D05A957B (recorded_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE inventory_returns ADD CONSTRAINT FK_INV_RETURN_ISSUE FOREIGN KEY (issue_id) REFERENCES inventory_issues (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE inventory_returns ADD CONSTRAINT FK_INV_RETURN_USER FOREIGN KEY (recorded_by_id) REFERENCES users (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        $this->abortIf((int) $this->connection->fetchOne('SELECT COUNT(*) FROM inventory_returns') > 0 || (int) $this->connection->fetchOne('SELECT COUNT(*) FROM inventory_issues WHERE room_id IS NOT NULL') > 0 || (int) $this->connection->fetchOne('SELECT COUNT(*) FROM inventory_items WHERE reusable = 1') > 0, 'Cannot remove inventory room, return or reusable item data.');
        $this->addSql('DROP TABLE inventory_returns');
        $this->addSql('ALTER TABLE inventory_issues DROP FOREIGN KEY FK_INV_ISSUE_ROOM');
        $this->addSql('DROP INDEX IDX_DAA1E32854177093 ON inventory_issues');
        $this->addSql('ALTER TABLE inventory_issues DROP room_id');
        $this->addSql('ALTER TABLE inventory_items DROP reusable');
    }
}
