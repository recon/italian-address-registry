<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250810120744 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE street (id SERIAL NOT NULL, city_id INT NOT NULL, qualifier_id INT NOT NULL, progressive_number VARCHAR(9) NOT NULL, name_fully_qualified VARCHAR(127) NOT NULL, name VARCHAR(127) NOT NULL, code_in_city VARCHAR(9) DEFAULT NULL, code_istat VARCHAR(9) NOT NULL, count_entrances INT DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_F0EED3D88BAC62AF ON street (city_id)');
        $this->addSql('CREATE INDEX IDX_F0EED3D8CEE0F86E ON street (qualifier_id)');
        $this->addSql('CREATE TABLE street_qualifier (id SERIAL NOT NULL, name VARCHAR(63) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE street ADD CONSTRAINT FK_F0EED3D88BAC62AF FOREIGN KEY (city_id) REFERENCES city (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE street ADD CONSTRAINT FK_F0EED3D8CEE0F86E FOREIGN KEY (qualifier_id) REFERENCES street_qualifier (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE street DROP CONSTRAINT FK_F0EED3D88BAC62AF');
        $this->addSql('ALTER TABLE street DROP CONSTRAINT FK_F0EED3D8CEE0F86E');
        $this->addSql('DROP TABLE street');
        $this->addSql('DROP TABLE street_qualifier');
    }
}
