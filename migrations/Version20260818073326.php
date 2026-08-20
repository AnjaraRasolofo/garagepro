<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260818073326 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE employee ADD created_at DATETIME NOT NULL, ADD archived_at DATETIME DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5D9F75A1444F97DD ON employee (phone)');
        $this->addSql('ALTER TABLE purchase_order DROP FOREIGN KEY `FK_PURCHASE_EMPLOYEE`');
        $this->addSql('DROP INDEX IDX_21E210B2B03A8386 ON purchase_order');
        $this->addSql('ALTER TABLE purchase_order ADD notes LONGTEXT DEFAULT NULL, ADD created_at DATETIME NOT NULL, DROP created_by_id, CHANGE status status VARCHAR(30) NOT NULL, CHANGE ordered_at ordered_at DATE NOT NULL, CHANGE total total DOUBLE PRECISION NOT NULL, CHANGE expected_at archived_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE supplier ADD created_at DATETIME NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9B2A6C7E1D4E64E8 ON supplier (company_name)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_5D9F75A1444F97DD ON employee');
        $this->addSql('ALTER TABLE employee DROP created_at, DROP archived_at');
        $this->addSql('ALTER TABLE purchase_order ADD created_by_id INT DEFAULT NULL, DROP notes, DROP created_at, CHANGE ordered_at ordered_at DATETIME NOT NULL, CHANGE total total NUMERIC(15, 2) NOT NULL, CHANGE status status VARCHAR(255) NOT NULL, CHANGE archived_at expected_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE purchase_order ADD CONSTRAINT `FK_PURCHASE_EMPLOYEE` FOREIGN KEY (created_by_id) REFERENCES employee (id)');
        $this->addSql('CREATE INDEX IDX_21E210B2B03A8386 ON purchase_order (created_by_id)');
        $this->addSql('DROP INDEX UNIQ_9B2A6C7E1D4E64E8 ON supplier');
        $this->addSql('ALTER TABLE supplier DROP created_at');
    }
}
