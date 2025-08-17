<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250811064212 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE street_number (id SERIAL NOT NULL, street_id INT NOT NULL, civic_number VARCHAR(63) DEFAULT NULL, exponent VARCHAR(63) DEFAULT NULL, metric VARCHAR(63) DEFAULT NULL, progressive_number VARCHAR(20) NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_72A7B46D87CF8EB ON street_number (street_id)');
        $this->addSql('ALTER TABLE street_number ADD CONSTRAINT FK_72A7B46D87CF8EB FOREIGN KEY (street_id) REFERENCES street (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE street_number DROP CONSTRAINT FK_72A7B46D87CF8EB');
        $this->addSql('DROP TABLE street_number');
    }
}
