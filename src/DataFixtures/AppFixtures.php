<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Booking;
use App\Entity\Favorite;
use App\Entity\Image;
use App\Entity\Property;
use App\Entity\User;
use App\Enum\BookingStatus;
use App\Enum\PropertyPublicationStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Jeu de données cohérent pour démos / QA : comptes figés + annonces publiées + réservation confirmée.
 */
final class AppFixtures extends Fixture
{
    private const DEMO_PASSWORD = 'pass123';

    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = (new User())
            ->setEmail('admin@test.com')
            ->setNom('Admin Master')
            ->setTelephone('+33 1 23 45 67 89')
            ->setAdresse('10 rue de la Paix, Paris')
            ->setRoles([User::ROLE_ADMIN]);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, self::DEMO_PASSWORD));

        $member = (new User())
            ->setEmail('proprio@test.com')
            ->setNom('Jean Propriétaire')
            ->setTelephone('+33 6 11 22 33 44')
            ->setAdresse('42 avenue Victor Hugo, Lyon')
            ->setRoles([User::ROLE_MEMBER]);
        $member->setPassword($this->passwordHasher->hashPassword($member, self::DEMO_PASSWORD));

        $client = (new User())
            ->setEmail('client@test.com')
            ->setNom('Alice Locataire')
            ->setTelephone('+33 6 99 88 77 66')
            ->setAdresse('5 rue des Lilas, Bordeaux')
            ->setRoles([User::ROLE_CLIENT]);
        $client->setPassword($this->passwordHasher->hashPassword($client, self::DEMO_PASSWORD));

        $manager->persist($admin);
        $manager->persist($member);
        $manager->persist($client);

        $img1 = (new Image())->setPhoto('https://picsum.photos/seed/immo-paris/800/500');
        $img2 = (new Image())->setPhoto('https://picsum.photos/seed/immo-cadaujac/800/500');
        $img3 = (new Image())->setPhoto('https://picsum.photos/seed/immo-bdx/800/500');
        $manager->persist($img1);
        $manager->persist($img2);
        $manager->persist($img3);

        $p1 = (new Property())
            ->setTitre('T2 lumineux Oberkampf')
            ->setDescription('Appartement refait à neuf, parquet, cuisine équipée, proche métro. Idéal télétravail.')
            ->setPrixParNuit(95)
            ->setVille('Paris')
            ->setAdresse('18 rue Oberkampf, 75011 Paris')
            ->setSurface(45.5)
            ->setCaution(500)
            ->setType('Appartement')
            ->setCaracteristiques("Wi-Fi fibre\nBalcon filant\nInterphone\nProche commerces")
            ->setPublicationStatus(PropertyPublicationStatus::Published)
            ->setOwner($member)
            ->setImage($img1);

        $p2 = (new Property())
            ->setTitre('Maison avec jardin')
            ->setDescription('Grande pièce de vie, 3 chambres, garage double. Quartier calme.')
            ->setPrixParNuit(140)
            ->setVille('Cadaujac')
            ->setAdresse('Chemin des Vignes, 33140 Cadaujac')
            ->setSurface(110.0)
            ->setCaution(800)
            ->setType('Maison')
            ->setCaracteristiques("Jardin 400 m²\nGarage\nPoêle à bois\nArrosage automatique")
            ->setPublicationStatus(PropertyPublicationStatus::Published)
            ->setOwner($member)
            ->setImage($img2);

        $p3 = (new Property())
            ->setTitre('Studio hypercentre Bordeaux')
            ->setDescription('Vue dégagée, kitchenette équipée, proche tram et quais.')
            ->setPrixParNuit(62)
            ->setVille('Bordeaux')
            ->setAdresse('2 cours du Maréchal Juin, 33000 Bordeaux')
            ->setSurface(28.0)
            ->setCaution(300)
            ->setType('Studio')
            ->setCaracteristiques("Vue ville\nClimatisation\nLit queen\nAscenseur")
            ->setPublicationStatus(PropertyPublicationStatus::Published)
            ->setOwner($member)
            ->setImage($img3);

        $manager->persist($p1);
        $manager->persist($p2);
        $manager->persist($p3);

        $booking = (new Booking())
            ->setTenant($client)
            ->setProperty($p1)
            ->setDateDebut(new \DateTimeImmutable('2026-07-01'))
            ->setDateFin(new \DateTimeImmutable('2026-07-07'))
            ->setStatus(BookingStatus::Confirmed);
        $manager->persist($booking);

        $fav = (new Favorite())->setUser($client)->setProperty($p2);
        $manager->persist($fav);

        $manager->flush();
    }
}
