<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260312200019 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE mission_progress (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(50) NOT NULL, user_id INT NOT NULL, mission_id INT NOT NULL, INDEX IDX_2AFDF3FFA76ED395 (user_id), INDEX IDX_2AFDF3FFBE6CAE90 (mission_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE mission_progress ADD CONSTRAINT FK_2AFDF3FFA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE mission_progress ADD CONSTRAINT FK_2AFDF3FFBE6CAE90 FOREIGN KEY (mission_id) REFERENCES mission (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE mission_progress DROP FOREIGN KEY FK_2AFDF3FFA76ED395');
        $this->addSql('ALTER TABLE mission_progress DROP FOREIGN KEY FK_2AFDF3FFBE6CAE90');
        $this->addSql('DROP TABLE mission_progress');
    }
}
