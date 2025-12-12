<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251208083010 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE carshare ADD user_creator_id INT NOT NULL');
        $this->addSql('ALTER TABLE carshare ADD CONSTRAINT FK_7949F9EDC645C84A FOREIGN KEY (user_creator_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_7949F9EDC645C84A ON carshare (user_creator_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE carshare DROP FOREIGN KEY FK_7949F9EDC645C84A');
        $this->addSql('DROP INDEX IDX_7949F9EDC645C84A ON carshare');
        $this->addSql('ALTER TABLE carshare DROP user_creator_id');
    }
}
