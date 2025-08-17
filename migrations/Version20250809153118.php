<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250809153118 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE area (id SERIAL NOT NULL, code SMALLINT NOT NULL, name VARCHAR(127) NOT NULL, friendly_name VARCHAR(127) NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE city (id SERIAL NOT NULL, province_id INT NOT NULL, istat_progressive_number VARCHAR(3) NOT NULL, code_alphanumeric VARCHAR(6) NOT NULL, name_universal VARCHAR(127) NOT NULL, name_foreign VARCHAR(127) NOT NULL, friendly_name VARCHAR(127) NOT NULL, is_province_capital BOOLEAN NOT NULL, code_numeric VARCHAR(6) NOT NULL, code_numeric20102016 VARCHAR(6) DEFAULT NULL, code_numeric20062009 VARCHAR(6) DEFAULT NULL, code_numeric19952005 VARCHAR(6) DEFAULT NULL, cadastral_code VARCHAR(4) NOT NULL, nuts12021 VARCHAR(4) NOT NULL, nuts22021 VARCHAR(4) DEFAULT NULL, nuts32021 VARCHAR(5) DEFAULT NULL, nuts12024 VARCHAR(5) NOT NULL, nuts22024 VARCHAR(5) NOT NULL, nuts32024 VARCHAR(5) NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_2D5B0234E946114A ON city (province_id)');
        $this->addSql('CREATE TABLE province (id SERIAL NOT NULL, region_id INT NOT NULL, code VARCHAR(3) NOT NULL, code_historic VARCHAR(3) DEFAULT NULL, name VARCHAR(127) NOT NULL, friendly_name VARCHAR(127) NOT NULL, type SMALLINT NOT NULL, automotive_acronym VARCHAR(2) NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_4ADAD40B98260155 ON province (region_id)');
        $this->addSql('CREATE TABLE region (id SERIAL NOT NULL, area_id INT NOT NULL, code VARCHAR(2) NOT NULL, name VARCHAR(127) NOT NULL, friendly_name VARCHAR(127) NOT NULL, is_active BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_F62F176BD0F409C ON region (area_id)');
        $this->addSql('ALTER TABLE city ADD CONSTRAINT FK_2D5B0234E946114A FOREIGN KEY (province_id) REFERENCES province (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE province ADD CONSTRAINT FK_4ADAD40B98260155 FOREIGN KEY (region_id) REFERENCES region (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE region ADD CONSTRAINT FK_F62F176BD0F409C FOREIGN KEY (area_id) REFERENCES area (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE city DROP CONSTRAINT FK_2D5B0234E946114A');
        $this->addSql('ALTER TABLE province DROP CONSTRAINT FK_4ADAD40B98260155');
        $this->addSql('ALTER TABLE region DROP CONSTRAINT FK_F62F176BD0F409C');
        $this->addSql('DROP TABLE area');
        $this->addSql('DROP TABLE city');
        $this->addSql('DROP TABLE province');
        $this->addSql('DROP TABLE region');
    }
}
