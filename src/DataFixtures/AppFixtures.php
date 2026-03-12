<?php

namespace App\DataFixtures;

use App\Entity\Artwork;
use App\Entity\Mission;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // =========================
        // USERS
        // =========================

        $user1 = new User();
        $user1->setEmail('player1@test.com');
        $user1->setRoles(['ROLE_USER']);
        $user1->setPassword($this->passwordHasher->hashPassword($user1, 'password123'));
        $manager->persist($user1);

        $user2 = new User();
        $user2->setEmail('player2@test.com');
        $user2->setRoles(['ROLE_USER']);
        $user2->setPassword($this->passwordHasher->hashPassword($user2, 'password123'));
        $manager->persist($user2);

        $admin = new User();
        $admin->setEmail('admin@test.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // =========================
        // MISSION 1
        // =========================

        $mission1 = new Mission();
        $mission1->setTitle('Mission Égypte');
        $mission1->setDescription('Découvrir trois œuvres liées à l’Égypte antique.');
        $mission1->setFinalQuestion('Quel thème commun relie ces trois œuvres ?');
        $mission1->setFinalAnswer('Le pouvoir et le passage vers l’au-delà');
        $manager->persist($mission1);

        $artwork1 = new Artwork();
        $artwork1->setTitle('Statue du pharaon');
        $artwork1->setQuestion('Qui est représenté dans cette œuvre ?');
        $artwork1->setHint('Pense à une figure de pouvoir de l’Égypte antique.');
        $artwork1->setDisplayOrder(1);
        $artwork1->setChoise1('Un pharaon');
        $artwork1->setChoise2('Un empereur romain');
        $artwork1->setChoise3('Un dieu grec');
        $artwork1->setCorrectAnswer('Un pharaon');
        $artwork1->setMission($mission1);
        $manager->persist($artwork1);

        $artwork2 = new Artwork();
        $artwork2->setTitle('Peinture funéraire');
        $artwork2->setQuestion('À quoi servait principalement cette œuvre ?');
        $artwork2->setHint('Observe son lien avec les croyances après la mort.');
        $artwork2->setDisplayOrder(2);
        $artwork2->setChoise1('Décorer un palais');
        $artwork2->setChoise2('Accompagner un rituel funéraire');
        $artwork2->setChoise3('Illustrer un marché');
        $artwork2->setCorrectAnswer('Accompagner un rituel funéraire');
        $artwork2->setMission($mission1);
        $manager->persist($artwork2);

        $artwork3 = new Artwork();
        $artwork3->setTitle('Papyrus sacré');
        $artwork3->setQuestion('Quel était le rôle principal de ce papyrus ?');
        $artwork3->setHint('Il contient des textes utiles pour le défunt.');
        $artwork3->setDisplayOrder(3);
        $artwork3->setChoise1('Une liste d’impôts');
        $artwork3->setChoise2('Un guide spirituel pour l’au-delà');
        $artwork3->setChoise3('Un traité militaire');
        $artwork3->setCorrectAnswer('Un guide spirituel pour l’au-delà');
        $artwork3->setMission($mission1);
        $manager->persist($artwork3);

        // =========================
        // MISSION 2
        // =========================

        $mission2 = new Mission();
        $mission2->setTitle('Mission Grèce');
        $mission2->setDescription('Découvrir trois œuvres liées au monde grec antique.');
        $mission2->setFinalQuestion('Quelle idée centrale unit ces trois œuvres grecques ?');
        $mission2->setFinalAnswer('La mythologie et la cité');
        $manager->persist($mission2);

        $artwork4 = new Artwork();
        $artwork4->setTitle('Vase mythologique');
        $artwork4->setQuestion('Que raconte principalement ce vase ?');
        $artwork4->setHint('Il représente souvent des récits connus des dieux et héros.');
        $artwork4->setDisplayOrder(1);
        $artwork4->setChoise1('Une scène de mythologie');
        $artwork4->setChoise2('Un inventaire commercial');
        $artwork4->setChoise3('Une carte marine');
        $artwork4->setCorrectAnswer('Une scène de mythologie');
        $artwork4->setMission($mission2);
        $manager->persist($artwork4);

        $artwork5 = new Artwork();
        $artwork5->setTitle('Casque hoplite');
        $artwork5->setQuestion('À qui appartenait ce type d’objet ?');
        $artwork5->setHint('Pense aux citoyens-soldats grecs.');
        $artwork5->setDisplayOrder(2);
        $artwork5->setChoise1('À un prêtre égyptien');
        $artwork5->setChoise2('À un hoplite');
        $artwork5->setChoise3('À un marchand phénicien');
        $artwork5->setCorrectAnswer('À un hoplite');
        $artwork5->setMission($mission2);
        $manager->persist($artwork5);

        $artwork6 = new Artwork();
        $artwork6->setTitle('Buste d’Athéna');
        $artwork6->setQuestion('Athéna est associée à quoi ?');
        $artwork6->setHint('Elle protège une célèbre cité grecque.');
        $artwork6->setDisplayOrder(3);
        $artwork6->setChoise1('La mer et les tempêtes');
        $artwork6->setChoise2('La sagesse et la guerre stratégique');
        $artwork6->setChoise3('Le vin et la fête');
        $artwork6->setCorrectAnswer('La sagesse et la guerre stratégique');
        $artwork6->setMission($mission2);
        $manager->persist($artwork6);

        $manager->flush();
    }
}
