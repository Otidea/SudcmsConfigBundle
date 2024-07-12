<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Sulu\Bundle\CategoryBundle\Entity\Category;
use Sulu\Bundle\CategoryBundle\Entity\CategoryTranslation;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Symfony\Component\Console\ConsoleEvents;
use Symfony\Component\Console\Event\ConsoleCommandEvent;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: ConsoleEvents::COMMAND, method: 'init')]
class CategoriesFixtures extends Fixture implements FixtureGroupInterface
{
    private const LOCALES = ['en', 'fr'];
    private const CATEGORIES = ['news' => 'Actualités', 'events' => 'Événements'];
    private const CATEGORIES_TRANSLATIONS = [
        'en' => [
            'news' => 'News',
            'events' => 'Events',
        ],
        'fr' => [
            'news' => 'Actualités',
            'events' => 'Événements',
        ],
    ];

    private SymfonyStyle $io;
    private OutputInterface $output;

    public function init(ConsoleCommandEvent $event): void
    {
        $this->output = $event->getOutput();
        $this->io = new SymfonyStyle($event->getInput(), $this->output);
    }

    public static function getGroups(): array
    {
        return ['categories'];
    }

    public function load(ObjectManager $manager): void
    {
        // On récupère l'utilisateur otidea
        $user = $manager->getRepository(User::class)->findOneBy(['username' => 'otidea']) ?? $manager->getRepository(User::class)->findOneBy(['username' => 'Otidea']);

        if (!$user) {
            $this->io->warning('L\'utilisateur otidea n\'existe pas. Veuillez injecter les fixtures SULU.');
            return;
        }

        $this->io->title('Initialisation de la création des catégories ...');

        $languages = $this->io->choice('Veuillez spécifier les langues en saisissant les clés séparés par une virgule :', self::LOCALES, multiSelect: true);

        $categories = $this->io->choice('Veuillez spécifier les catégories en saisissant les clés séparées par une virgule :', self::CATEGORIES, multiSelect: true);

        foreach ($categories as $category) {
            $newCategory = new Category();
            $newCategory->setKey($category);
            $newCategory->setDefaultLocale($languages[0]);
            $newCategory->setDepth(0);
            $newCategory->setCreator($user);
            $newCategory->setChanger($user);

            foreach ($languages as $language) {
                $newCategoryTranslation = new CategoryTranslation();
                $newCategoryTranslation->setLocale($language);
                $newCategoryTranslation->setTranslation(self::CATEGORIES_TRANSLATIONS[$language][$category]);
                $newCategoryTranslation->setCategory($newCategory);
                $newCategoryTranslation->setCreator($user);
                $newCategoryTranslation->setChanger($user);
                $manager->persist($newCategoryTranslation);
            }

            $manager->persist($newCategory);
        }

        $manager->flush();

        $this->io->success('Les catégories ont été créées avec succès !');
    }
}
