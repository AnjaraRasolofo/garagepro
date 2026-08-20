<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260817220926 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE category ADD archived_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE part ADD archived_at DATETIME DEFAULT NULL, CHANGE reference reference VARCHAR(100) NOT NULL, CHANGE category_id category_id INT NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_490F70C6AEA34913 ON part (reference)');
        $this->addSql('ALTER TABLE stock_movement ADD destination_warehouse_id INT DEFAULT NULL, DROP created_at, CHANGE movement_date movement_date DATETIME NOT NULL, CHANGE warehouse_id warehouse_id INT NOT NULL');
        $this->addSql('ALTER TABLE stock_movement ADD CONSTRAINT FK_BB1BC1B5E1AE3711 FOREIGN KEY (destination_warehouse_id) REFERENCES warehouse (id)');
        $this->addSql('CREATE INDEX IDX_BB1BC1B5E1AE3711 ON stock_movement (destination_warehouse_id)');
        $this->addSql('ALTER TABLE vehicle DROP FOREIGN KEY `FK_1B80E4869395C3F3`');
        $this->addSql('ALTER TABLE vehicle CHANGE status status VARCHAR(50) NOT NULL');
        $this->addSql('ALTER TABLE vehicle ADD CONSTRAINT FK_1B80E4869395C3F3 FOREIGN KEY (customer_id) REFERENCES customer (id)');
        $this->addSql('ALTER TABLE warehouse ADD archived_at DATETIME DEFAULT NULL, DROP active, CHANGE name name VARCHAR(120) NOT NULL, CHANGE location address VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE category DROP archived_at');
        $this->addSql('DROP INDEX UNIQ_490F70C6AEA34913 ON part');
        $this->addSql('ALTER TABLE part DROP archived_at, CHANGE reference reference VARCHAR(255) DEFAULT NULL, CHANGE category_id category_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE stock_movement DROP FOREIGN KEY FK_BB1BC1B5E1AE3711');
        $this->addSql('DROP INDEX IDX_BB1BC1B5E1AE3711 ON stock_movement');
        $this->addSql('ALTER TABLE stock_movement ADD created_at DATETIME NOT NULL, DROP destination_warehouse_id, CHANGE movement_date movement_date DATE DEFAULT NULL, CHANGE warehouse_id warehouse_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE vehicle DROP FOREIGN KEY FK_1B80E4869395C3F3');
        $this->addSql('ALTER TABLE vehicle CHANGE status status VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE vehicle ADD CONSTRAINT `FK_1B80E4869395C3F3` FOREIGN KEY (customer_id) REFERENCES customer (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE warehouse ADD active TINYINT NOT NULL, DROP archived_at, CHANGE name name VARCHAR(150) NOT NULL, CHANGE address location VARCHAR(255) DEFAULT NULL');
    }
}
