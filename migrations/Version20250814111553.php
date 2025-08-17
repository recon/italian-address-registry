<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250814111553 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE city_zip_code (city_id INT NOT NULL, zip_code_id INT NOT NULL, PRIMARY KEY(city_id, zip_code_id))');
        $this->addSql('CREATE INDEX IDX_2474993E8BAC62AF ON city_zip_code (city_id)');
        $this->addSql('CREATE INDEX IDX_2474993E9CEB97F7 ON city_zip_code (zip_code_id)');
        $this->addSql('CREATE TABLE zip_code (id SERIAL NOT NULL, zipcode VARCHAR(5) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('ALTER TABLE city_zip_code ADD CONSTRAINT FK_2474993E8BAC62AF FOREIGN KEY (city_id) REFERENCES city (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE city_zip_code ADD CONSTRAINT FK_2474993E9CEB97F7 FOREIGN KEY (zip_code_id) REFERENCES zip_code (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE city_zip_code DROP CONSTRAINT FK_2474993E8BAC62AF');
        $this->addSql('ALTER TABLE city_zip_code DROP CONSTRAINT FK_2474993E9CEB97F7');
        $this->addSql('DROP TABLE city_zip_code');
        $this->addSql('DROP TABLE zip_code');
    }
}
