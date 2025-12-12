<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251202151409 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE brand (id INT AUTO_INCREMENT NOT NULL, brand VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE car ADD model_brand_id INT NOT NULL');
        $this->addSql('ALTER TABLE car ADD CONSTRAINT FK_773DE69D8E2F81EB FOREIGN KEY (model_brand_id) REFERENCES brand (id)');
        $this->addSql('CREATE INDEX IDX_773DE69D8E2F81EB ON car (model_brand_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE brand');
        $this->addSql('ALTER TABLE car DROP FOREIGN KEY FK_773DE69D8E2F81EB');
        $this->addSql('DROP INDEX IDX_773DE69D8E2F81EB ON car');
        $this->addSql('ALTER TABLE car DROP model_brand_id');
    }
}
