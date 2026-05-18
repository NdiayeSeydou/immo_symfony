<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Immo : annonces enrichies (titre, description, prix/nuit, ville, statut) + statut réservation.
 */
final class Version20260514232210 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Annonces (titre, description, ville, caractéristiques, publication, prix/nuit) + statut réservation.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE booking ADD status VARCHAR(32) DEFAULT 'pending' NOT NULL");
        $this->addSql("UPDATE booking SET status = 'confirmed'");

        $this->addSql('ALTER TABLE property ADD titre VARCHAR(180) DEFAULT NULL');
        $this->addSql('ALTER TABLE property ADD description TEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE property ADD ville VARCHAR(120) DEFAULT NULL');
        $this->addSql('ALTER TABLE property ADD caracteristiques TEXT DEFAULT NULL');
        $this->addSql("ALTER TABLE property ADD publication_status VARCHAR(32) DEFAULT 'pending' NOT NULL");

        $this->addSql("UPDATE property SET titre = LEFT(COALESCE(NULLIF(TRIM(adresse), ''), 'Annonce'), 180) WHERE titre IS NULL");
        $this->addSql("UPDATE property SET description = 'Description à compléter depuis le compte membre.' WHERE description IS NULL OR TRIM(description) = ''");
        $this->addSql("UPDATE property SET ville = 'Ville à préciser' WHERE ville IS NULL OR TRIM(ville) = ''");
        $this->addSql("UPDATE property SET publication_status = 'published'");

        $this->addSql('ALTER TABLE property ALTER COLUMN titre SET NOT NULL');
        $this->addSql('ALTER TABLE property ALTER COLUMN description SET NOT NULL');
        $this->addSql('ALTER TABLE property ALTER COLUMN ville SET NOT NULL');
        $this->addSql('ALTER TABLE property ALTER COLUMN titre DROP DEFAULT');
        $this->addSql('ALTER TABLE property ALTER COLUMN description DROP DEFAULT');
        $this->addSql('ALTER TABLE property ALTER COLUMN ville DROP DEFAULT');

        $this->addSql('ALTER TABLE property RENAME COLUMN loyer TO prix_par_nuit');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE property RENAME COLUMN prix_par_nuit TO loyer');
        $this->addSql('ALTER TABLE property DROP publication_status');
        $this->addSql('ALTER TABLE property DROP caracteristiques');
        $this->addSql('ALTER TABLE property DROP ville');
        $this->addSql('ALTER TABLE property DROP description');
        $this->addSql('ALTER TABLE property DROP titre');
        $this->addSql('ALTER TABLE booking DROP status');
    }
}
