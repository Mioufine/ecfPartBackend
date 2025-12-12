<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251202152429 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE carshare ADD departure_city_id INT NOT NULL, ADD arrival_city_id INT NOT NULL');
        $this->addSql('ALTER TABLE carshare ADD CONSTRAINT FK_7949F9ED918B251E FOREIGN KEY (departure_city_id) REFERENCES place (id)');
        $this->addSql('ALTER TABLE carshare ADD CONSTRAINT FK_7949F9ED4067ACA7 FOREIGN KEY (arrival_city_id) REFERENCES place (id)');
        $this->addSql('CREATE INDEX IDX_7949F9ED918B251E ON carshare (departure_city_id)');
        $this->addSql('CREATE INDEX IDX_7949F9ED4067ACA7 ON carshare (arrival_city_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE carshare DROP FOREIGN KEY FK_7949F9ED918B251E');
        $this->addSql('ALTER TABLE carshare DROP FOREIGN KEY FK_7949F9ED4067ACA7');
        $this->addSql('DROP INDEX IDX_7949F9ED918B251E ON carshare');
        $this->addSql('DROP INDEX IDX_7949F9ED4067ACA7 ON carshare');
        $this->addSql('ALTER TABLE carshare DROP departure_city_id, DROP arrival_city_id');
    }
}
