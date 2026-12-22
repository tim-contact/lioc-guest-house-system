<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/** Adds a separate utility and property services expenditure register. */
final class Version20261221090100 extends AbstractMigration
{
    public function getDescription(): string { return 'Add utility expenditure register'; }
    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE utility_expenses (id INT AUTO_INCREMENT NOT NULL, subsidiary_id INT NOT NULL, recorded_by_id INT DEFAULT NULL, expense_date DATE NOT NULL, category VARCHAR(80) NOT NULL, description VARCHAR(255) NOT NULL, amount_minor BIGINT NOT NULL, currency VARCHAR(3) NOT NULL, payee VARCHAR(120) DEFAULT NULL, reference VARCHAR(120) DEFAULT NULL, INDEX IDX_UTILITY_PROPERTY_DATE (subsidiary_id, expense_date), INDEX IDX_6E65F276D05A957B (recorded_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE utility_expenses ADD CONSTRAINT FK_UTILITY_PROPERTY FOREIGN KEY (subsidiary_id) REFERENCES objects (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE utility_expenses ADD CONSTRAINT FK_UTILITY_USER FOREIGN KEY (recorded_by_id) REFERENCES users (id) ON DELETE SET NULL');
    }
    public function down(Schema $schema): void
    {
        $this->abortIf((int) $this->connection->fetchOne('SELECT COUNT(*) FROM utility_expenses') > 0, 'Cannot remove recorded expenditures.');
        $this->addSql('DROP TABLE utility_expenses');
    }
}
