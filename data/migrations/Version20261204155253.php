<?php

declare(strict_types=1);

namespace Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261204155253 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE PassportRole (userId INT NOT NULL, entityId INT DEFAULT NULL, approvedById INT DEFAULT NULL, id INT AUTO_INCREMENT NOT NULL, createdAt DATETIME NOT NULL, role_id INT DEFAULT NULL, INDEX IDX_4FADA901D60322AC (role_id), PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE Role (roleName VARCHAR(50) NOT NULL, class VARCHAR(75) NOT NULL, id INT AUTO_INCREMENT NOT NULL, parentRole_id INT DEFAULT NULL, INDEX IDX_F75B2554AF9E3F75 (parentRole_id), UNIQUE INDEX roleName_idx (roleName), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE PassportRole ADD CONSTRAINT FK_4FADA901D60322AC FOREIGN KEY (role_id) REFERENCES Role (id)');
        $this->addSql('ALTER TABLE Role ADD CONSTRAINT FK_F75B2554AF9E3F75 FOREIGN KEY (parentRole_id) REFERENCES Role (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE PassportRole DROP FOREIGN KEY FK_4FADA901D60322AC');
        $this->addSql('ALTER TABLE Role DROP FOREIGN KEY FK_F75B2554AF9E3F75');
        $this->addSql('DROP TABLE PassportRole');
        $this->addSql('DROP TABLE Role');
    }
}
