<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250814172411 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE INDEX ix_city_cadastral_code ON city (cadastral_code)');
        $this->addSql('CREATE INDEX ix_city_cadastral_istat_progressive_number ON city (istat_progressive_number)');
        $this->addSql('CREATE INDEX ix_city_cadastral_istat_code_alphanumeric ON city (code_alphanumeric)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP INDEX ix_city_cadastral_code');
        $this->addSql('DROP INDEX ix_city_cadastral_istat_progressive_number');
        $this->addSql('DROP INDEX ix_city_cadastral_istat_code_alphanumeric');
    }
}
