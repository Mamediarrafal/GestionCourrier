<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Service;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Créer des services
        $serviceRH = new Service();
        $serviceRH->setNom('Ressources Humaines');
        $serviceRH->setDescription('Gestion du personnel et des ressources humaines');
        $serviceRH->setCode('RH');
        $serviceRH->setEmail('rh@entreprise.com');
        $serviceRH->setIsActive(true);
        $manager->persist($serviceRH);

        $serviceJuridique = new Service();
        $serviceJuridique->setNom('Service Juridique');
        $serviceJuridique->setDescription('Conseil juridique et gestion des contrats');
        $serviceJuridique->setCode('JUR');
        $serviceJuridique->setEmail('juridique@entreprise.com');
        $serviceJuridique->setIsActive(true);
        $manager->persist($serviceJuridique);

        $serviceCompta = new Service();
        $serviceCompta->setNom('Comptabilité');
        $serviceCompta->setDescription('Gestion financière et comptable');
        $serviceCompta->setCode('COMPTA');
        $serviceCompta->setEmail('compta@entreprise.com');
        $serviceCompta->setIsActive(true);
        $manager->persist($serviceCompta);

        // Créer des catégories
        $categorieEntrant = new Categorie();
        $categorieEntrant->setNom('Courrier entrant');
        $categorieEntrant->setDescription('Courriers reçus de l\'extérieur');
        $categorieEntrant->setCouleur('#28a745');
        $categorieEntrant->setDelaiTraitement(5);
        $manager->persist($categorieEntrant);

        $categorieSortant = new Categorie();
        $categorieSortant->setNom('Courrier sortant');
        $categorieSortant->setDescription('Courriers envoyés vers l\'extérieur');
        $categorieSortant->setCouleur('#007bff');
        $categorieSortant->setDelaiTraitement(3);
        $manager->persist($categorieSortant);

        $categorieInterne = new Categorie();
        $categorieInterne->setNom('Courrier interne');
        $categorieInterne->setDescription('Communications internes');
        $categorieInterne->setCouleur('#ffc107');
        $categorieInterne->setDelaiTraitement(2);
        $manager->persist($categorieInterne);

        // Créer des utilisateurs
        // Admin
        $admin = new User();
        $admin->setEmail('admin@entreprise.com');
        $admin->setNom('Admin');
        $admin->setPrenom('Super');
        $admin->setMatricule('ADM001');
        $admin->setTelephone('0102030405');
        $admin->setPoste('Administrateur système');
        $admin->setRole('ROLE_ADMIN');
        $admin->setService($serviceRH);
        $admin->setIsActive(true);
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedPassword);
        $manager->persist($admin);

        // Chef de service RH
        $chefRH = new User();
        $chefRH->setEmail('chef.rh@entreprise.com');
        $chefRH->setNom('Dubois');
        $chefRH->setPrenom('Marie');
        $chefRH->setMatricule('RH001');
        $chefRH->setTelephone('0102030406');
        $chefRH->setPoste('Chef de service RH');
        $chefRH->setRole('ROLE_CHEF_SERVICE');
        $chefRH->setService($serviceRH);
        $chefRH->setIsActive(true);
        $hashedPassword = $this->passwordHasher->hashPassword($chefRH, 'chef123');
        $chefRH->setPassword($hashedPassword);
        $manager->persist($chefRH);

        // Utilisateur RH
        $userRH = new User();
        $userRH->setEmail('user.rh@entreprise.com');
        $userRH->setNom('Martin');
        $userRH->setPrenom('Pierre');
        $userRH->setMatricule('RH002');
        $userRH->setTelephone('0102030407');
        $userRH->setPoste('Chargé RH');
        $userRH->setRole('ROLE_UTILISATEUR');
        $userRH->setService($serviceRH);
        $userRH->setIsActive(true);
        $hashedPassword = $this->passwordHasher->hashPassword($userRH, 'user123');
        $userRH->setPassword($hashedPassword);
        $manager->persist($userRH);

        // Utilisateur Juridique
        $userJuridique = new User();
        $userJuridique->setEmail('user.jur@entreprise.com');
        $userJuridique->setNom('Leroy');
        $userJuridique->setPrenom('Sophie');
        $userJuridique->setMatricule('JUR001');
        $userJuridique->setTelephone('0102030408');
        $userJuridique->setPoste('Juriste');
        $userJuridique->setRole('ROLE_UTILISATEUR');
        $userJuridique->setService($serviceJuridique);
        $userJuridique->setIsActive(true);
        $hashedPassword = $this->passwordHasher->hashPassword($userJuridique, 'user123');
        $userJuridique->setPassword($hashedPassword);
        $manager->persist($userJuridique);

        $manager->flush();
    }
}
