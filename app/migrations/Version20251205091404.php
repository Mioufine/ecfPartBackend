<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251205091404 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_carshare (user_id INT NOT NULL, carshare_id INT NOT NULL, INDEX IDX_99C41DEDA76ED395 (user_id), INDEX IDX_99C41DEDD05257A (carshare_id), PRIMARY KEY (user_id, carshare_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE user_carshare ADD CONSTRAINT FK_99C41DEDA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_carshare ADD CONSTRAINT FK_99C41DEDD05257A FOREIGN KEY (carshare_id) REFERENCES carshare (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE carshare ADD car_id INT NOT NULL');
        $this->addSql('ALTER TABLE carshare ADD CONSTRAINT FK_7949F9EDC3C6F69F FOREIGN KEY (car_id) REFERENCES car (id)');
        $this->addSql('CREATE INDEX IDX_7949F9EDC3C6F69F ON carshare (car_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user_carshare DROP FOREIGN KEY FK_99C41DEDA76ED395');
        $this->addSql('ALTER TABLE user_carshare DROP FOREIGN KEY FK_99C41DEDD05257A');
        $this->addSql('DROP TABLE user_carshare');
        $this->addSql('ALTER TABLE carshare DROP FOREIGN KEY FK_7949F9EDC3C6F69F');
        $this->addSql('DROP INDEX IDX_7949F9EDC3C6F69F ON carshare');
        $this->addSql('ALTER TABLE carshare DROP car_id');
    }
}
