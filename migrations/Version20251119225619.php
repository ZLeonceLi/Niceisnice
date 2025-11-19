<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251119225619 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__carnet AS SELECT id, titre, description, is_public, auteur_id FROM carnet');
        $this->addSql('DROP TABLE carnet');
        $this->addSql('CREATE TABLE carnet (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, auteur_id INTEGER NOT NULL, titre VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, is_public BOOLEAN NOT NULL, CONSTRAINT FK_576D265060BB6FE6 FOREIGN KEY (auteur_id) REFERENCES member (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO carnet (id, titre, description, is_public, auteur_id) SELECT id, titre, description, is_public, auteur_id FROM __temp__carnet');
        $this->addSql('DROP TABLE __temp__carnet');
        $this->addSql('CREATE INDEX IDX_576D265060BB6FE6 ON carnet (auteur_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__lieu AS SELECT id, catalogue_id, nom, type, description FROM lieu');
        $this->addSql('DROP TABLE lieu');
        $this->addSql('CREATE TABLE lieu (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, catalogue_id INTEGER NOT NULL, nom VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, image_name VARCHAR(255) DEFAULT NULL, image_size INTEGER DEFAULT NULL, updated_at DATETIME DEFAULT NULL --(DC2Type:datetime_immutable)
        , CONSTRAINT FK_2F577D594A7843DC FOREIGN KEY (catalogue_id) REFERENCES catalogue (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO lieu (id, catalogue_id, nom, type, image_name) SELECT id, catalogue_id, nom, type, description FROM __temp__lieu');
        $this->addSql('DROP TABLE __temp__lieu');
        $this->addSql('CREATE INDEX IDX_2F577D594A7843DC ON lieu (catalogue_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__carnet AS SELECT id, auteur_id, titre, description, is_public FROM carnet');
        $this->addSql('DROP TABLE carnet');
        $this->addSql('CREATE TABLE carnet (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, auteur_id INTEGER NOT NULL, titre VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, is_public BOOLEAN NOT NULL)');
        $this->addSql('INSERT INTO carnet (id, auteur_id, titre, description, is_public) SELECT id, auteur_id, titre, description, is_public FROM __temp__carnet');
        $this->addSql('DROP TABLE __temp__carnet');
        $this->addSql('CREATE TEMPORARY TABLE __temp__lieu AS SELECT id, catalogue_id, nom, type, image_name FROM lieu');
        $this->addSql('DROP TABLE lieu');
        $this->addSql('CREATE TABLE lieu (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, catalogue_id INTEGER NOT NULL, nom VARCHAR(255) NOT NULL, type VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, CONSTRAINT FK_2F577D594A7843DC FOREIGN KEY (catalogue_id) REFERENCES catalogue (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO lieu (id, catalogue_id, nom, type, description) SELECT id, catalogue_id, nom, type, image_name FROM __temp__lieu');
        $this->addSql('DROP TABLE __temp__lieu');
        $this->addSql('CREATE INDEX IDX_2F577D594A7843DC ON lieu (catalogue_id)');
    }
}
