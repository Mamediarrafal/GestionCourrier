<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911163553 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, couleur VARCHAR(7) DEFAULT NULL, delai_traitement INT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contact (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE courrier (id INT AUTO_INCREMENT NOT NULL, service_id INT DEFAULT NULL, categorie_id INT DEFAULT NULL, assigne_a_id INT DEFAULT NULL, dossier_id INT DEFAULT NULL, reference VARCHAR(255) NOT NULL, type_courrier VARCHAR(255) NOT NULL, priorite VARCHAR(20) NOT NULL, date DATE NOT NULL, date_arrivee DATE DEFAULT NULL, statut VARCHAR(50) NOT NULL, fichier VARCHAR(255) DEFAULT NULL, date_creation DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', date_modification DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_BEF47CAAED5CA9E6 (service_id), INDEX IDX_BEF47CAABCF5E72D (categorie_id), INDEX IDX_BEF47CAABB1B0F33 (assigne_a_id), INDEX IDX_BEF47CAA611C0C56 (dossier_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE document_joint (id INT AUTO_INCREMENT NOT NULL, upload_par_id INT DEFAULT NULL, courrier_id INT DEFAULT NULL, nom VARCHAR(255) NOT NULL, chemin VARCHAR(500) NOT NULL, type VARCHAR(100) NOT NULL, taille INT NOT NULL, date_upload DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_F4540A75CBA5D612 (upload_par_id), INDEX IDX_F4540A758BF41DC7 (courrier_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE dossier (id INT AUTO_INCREMENT NOT NULL, service_id INT DEFAULT NULL, titre VARCHAR(255) NOT NULL, date_creation DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_3D48E037ED5CA9E6 (service_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE historique (id INT AUTO_INCREMENT NOT NULL, courrier_id INT DEFAULT NULL, utilisateur_id INT DEFAULT NULL, action VARCHAR(255) NOT NULL, details LONGTEXT DEFAULT NULL, date_action DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_EDBFD5EC8BF41DC7 (courrier_id), INDEX IDX_EDBFD5ECFB88E14F (utilisateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE service (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, code VARCHAR(50) NOT NULL, email VARCHAR(255) DEFAULT NULL, is_active TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_E19D9AD277153098 (code), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tache (id INT AUTO_INCREMENT NOT NULL, assigne_a_id INT DEFAULT NULL, cree_par_id INT DEFAULT NULL, courrier_id INT DEFAULT NULL, titre VARCHAR(255) DEFAULT NULL, description LONGTEXT NOT NULL, statut VARCHAR(50) NOT NULL, date_creation DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', date_echeance DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', date_modification DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_93872075BB1B0F33 (assigne_a_id), INDEX IDX_93872075FC29C013 (cree_par_id), INDEX IDX_938720758BF41DC7 (courrier_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, service_id INT DEFAULT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, matricule VARCHAR(50) DEFAULT NULL, telephone VARCHAR(20) DEFAULT NULL, poste VARCHAR(100) DEFAULT NULL, signature VARCHAR(255) DEFAULT NULL, is_active TINYINT(1) NOT NULL, is_chef_service TINYINT(1) DEFAULT 0 NOT NULL, derniere_connexion DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), INDEX IDX_8D93D649ED5CA9E6 (service_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAAED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id)');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAABCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id)');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAABB1B0F33 FOREIGN KEY (assigne_a_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAA611C0C56 FOREIGN KEY (dossier_id) REFERENCES dossier (id)');
        $this->addSql('ALTER TABLE document_joint ADD CONSTRAINT FK_F4540A75CBA5D612 FOREIGN KEY (upload_par_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE document_joint ADD CONSTRAINT FK_F4540A758BF41DC7 FOREIGN KEY (courrier_id) REFERENCES courrier (id)');
        $this->addSql('ALTER TABLE dossier ADD CONSTRAINT FK_3D48E037ED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id)');
        $this->addSql('ALTER TABLE historique ADD CONSTRAINT FK_EDBFD5EC8BF41DC7 FOREIGN KEY (courrier_id) REFERENCES courrier (id)');
        $this->addSql('ALTER TABLE historique ADD CONSTRAINT FK_EDBFD5ECFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE tache ADD CONSTRAINT FK_93872075BB1B0F33 FOREIGN KEY (assigne_a_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE tache ADD CONSTRAINT FK_93872075FC29C013 FOREIGN KEY (cree_par_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE tache ADD CONSTRAINT FK_938720758BF41DC7 FOREIGN KEY (courrier_id) REFERENCES courrier (id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D649ED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAAED5CA9E6');
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAABCF5E72D');
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAABB1B0F33');
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAA611C0C56');
        $this->addSql('ALTER TABLE document_joint DROP FOREIGN KEY FK_F4540A75CBA5D612');
        $this->addSql('ALTER TABLE document_joint DROP FOREIGN KEY FK_F4540A758BF41DC7');
        $this->addSql('ALTER TABLE dossier DROP FOREIGN KEY FK_3D48E037ED5CA9E6');
        $this->addSql('ALTER TABLE historique DROP FOREIGN KEY FK_EDBFD5EC8BF41DC7');
        $this->addSql('ALTER TABLE historique DROP FOREIGN KEY FK_EDBFD5ECFB88E14F');
        $this->addSql('ALTER TABLE tache DROP FOREIGN KEY FK_93872075BB1B0F33');
        $this->addSql('ALTER TABLE tache DROP FOREIGN KEY FK_93872075FC29C013');
        $this->addSql('ALTER TABLE tache DROP FOREIGN KEY FK_938720758BF41DC7');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D649ED5CA9E6');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE contact');
        $this->addSql('DROP TABLE courrier');
        $this->addSql('DROP TABLE document_joint');
        $this->addSql('DROP TABLE dossier');
        $this->addSql('DROP TABLE historique');
        $this->addSql('DROP TABLE service');
        $this->addSql('DROP TABLE tache');
        $this->addSql('DROP TABLE user');
    }
}
