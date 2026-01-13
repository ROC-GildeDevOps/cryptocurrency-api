<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260113082413 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Added a alias and sort order to the crypto table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE crypto ADD alias VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE crypto ADD sort INT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE crypto DROP alias');
        $this->addSql('ALTER TABLE crypto DROP sort');
    }
}
