<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260312200547 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE artwork_discovery (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(50) NOT NULL, attemps INT NOT NULL, user_id INT NOT NULL, atwork_id INT NOT NULL, INDEX IDX_EC199F8A76ED395 (user_id), INDEX IDX_EC199F8A3539286 (atwork_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE artwork_discovery ADD CONSTRAINT FK_EC199F8A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE artwork_discovery ADD CONSTRAINT FK_EC199F8A3539286 FOREIGN KEY (atwork_id) REFERENCES artwork (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE artwork_discovery DROP FOREIGN KEY FK_EC199F8A76ED395');
        $this->addSql('ALTER TABLE artwork_discovery DROP FOREIGN KEY FK_EC199F8A3539286');
        $this->addSql('DROP TABLE artwork_discovery');
    }
}
