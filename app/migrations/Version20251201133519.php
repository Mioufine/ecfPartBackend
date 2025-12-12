<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251201133519 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user ADD email VARCHAR(255) NOT NULL, ADD firstname VARCHAR(255) NOT NULL, ADD pseudo VARCHAR(255) NOT NULL, ADD phone VARCHAR(12) NOT NULL, ADD city VARCHAR(100) NOT NULL, ADD district VARCHAR(255) DEFAULT NULL, ADD borndate DATE NOT NULL, ADD create_at DATETIME NOT NULL, ADD picture LONGBLOB DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user DROP email, DROP firstname, DROP pseudo, DROP phone, DROP city, DROP district, DROP borndate, DROP create_at, DROP picture');
    }
}
