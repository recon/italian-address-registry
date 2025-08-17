<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250816152713 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE INDEX ix_street_number_civic_number_exp_metric ON street_number (id, civic_number, exponent, metric)');
        $this->addSql('CREATE UNIQUE INDEX ix_street_number_unique ON street_number (street_id, civic_number, exponent, metric) NULLS NOT DISTINCT');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP INDEX ix_street_number_civic_number_exp_metric');
        $this->addSql('DROP INDEX ix_street_number_unique');
    }
}
