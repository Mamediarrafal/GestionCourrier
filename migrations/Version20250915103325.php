<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250915103325 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE courrier_user (courrier_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_343667B8BF41DC7 (courrier_id), INDEX IDX_343667BA76ED395 (user_id), PRIMARY KEY(courrier_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE priorite (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, delai INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE type_courrier (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, delai_traitement INT NOT NULL, plan_classement VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE courrier_user ADD CONSTRAINT FK_343667B8BF41DC7 FOREIGN KEY (courrier_id) REFERENCES courrier (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE courrier_user ADD CONSTRAINT FK_343667BA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE contact ADD nom VARCHAR(255) NOT NULL, ADD email VARCHAR(255) DEFAULT NULL, ADD telephone VARCHAR(20) DEFAULT NULL');
        $this->addSql('ALTER TABLE courrier ADD type_id INT DEFAULT NULL, ADD expediteur_id INT DEFAULT NULL, ADD destinataire_user_id INT DEFAULT NULL, ADD destinataire_service_id INT DEFAULT NULL, ADD priorite_id INT DEFAULT NULL, DROP priorite, CHANGE type_courrier objet VARCHAR(255) NOT NULL, CHANGE fichier fichier_pdf VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAAC54C8C93 FOREIGN KEY (type_id) REFERENCES type_courrier (id)');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAA10335F61 FOREIGN KEY (expediteur_id) REFERENCES contact (id)');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAAE5A2654E FOREIGN KEY (destinataire_user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAA4CCDF4D0 FOREIGN KEY (destinataire_service_id) REFERENCES service (id)');
        $this->addSql('ALTER TABLE courrier ADD CONSTRAINT FK_BEF47CAA53B4F1DE FOREIGN KEY (priorite_id) REFERENCES priorite (id)');
        $this->addSql('CREATE INDEX IDX_BEF47CAAC54C8C93 ON courrier (type_id)');
        $this->addSql('CREATE INDEX IDX_BEF47CAA10335F61 ON courrier (expediteur_id)');
        $this->addSql('CREATE INDEX IDX_BEF47CAAE5A2654E ON courrier (destinataire_user_id)');
        $this->addSql('CREATE INDEX IDX_BEF47CAA4CCDF4D0 ON courrier (destinataire_service_id)');
        $this->addSql('CREATE INDEX IDX_BEF47CAA53B4F1DE ON courrier (priorite_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAA53B4F1DE');
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAAC54C8C93');
        $this->addSql('ALTER TABLE courrier_user DROP FOREIGN KEY FK_343667B8BF41DC7');
        $this->addSql('ALTER TABLE courrier_user DROP FOREIGN KEY FK_343667BA76ED395');
        $this->addSql('DROP TABLE courrier_user');
        $this->addSql('DROP TABLE priorite');
        $this->addSql('DROP TABLE type_courrier');
        $this->addSql('ALTER TABLE contact DROP nom, DROP email, DROP telephone');
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAA10335F61');
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAAE5A2654E');
        $this->addSql('ALTER TABLE courrier DROP FOREIGN KEY FK_BEF47CAA4CCDF4D0');
        $this->addSql('DROP INDEX IDX_BEF47CAAC54C8C93 ON courrier');
        $this->addSql('DROP INDEX IDX_BEF47CAA10335F61 ON courrier');
        $this->addSql('DROP INDEX IDX_BEF47CAAE5A2654E ON courrier');
        $this->addSql('DROP INDEX IDX_BEF47CAA4CCDF4D0 ON courrier');
        $this->addSql('DROP INDEX IDX_BEF47CAA53B4F1DE ON courrier');
        $this->addSql('ALTER TABLE courrier ADD priorite VARCHAR(20) NOT NULL, DROP type_id, DROP expediteur_id, DROP destinataire_user_id, DROP destinataire_service_id, DROP priorite_id, CHANGE objet type_courrier VARCHAR(255) NOT NULL, CHANGE fichier_pdf fichier VARCHAR(255) DEFAULT NULL');
    }
}
