<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Sulu\Bundle\CategoryBundle\Entity\Category;
use Sulu\Bundle\CategoryBundle\Entity\CategoryTranslation;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Symfony\Component\Console\Output\ConsoleOutput;

class CategoriesFixtures extends Fixture implements FixtureGroupInterface
{
    private const CATEGORIES_TRANSLATIONS = [
        'en' => [
            'address_book' => 'Address Book',
            'events' => 'Events',
            'news' => 'News',
        ],
        'fr' => [
            'address_book' => 'Carnet d\'adresses',
            'events' => 'Événements',
            'news' => 'Actualités',
        ],
    ];

    public static function getGroups(): array
    {
        return ['categories'];
    }

    public function load(ObjectManager $manager): void
    {
        $output = new ConsoleOutput();

        $locales = \explode(',', $_ENV['LOCALES']);
        $categories = \explode(',', $_ENV['CATEGORIES']);

        // On récupère l'utilisateur otidea
        $user = $manager->getRepository(User::class)->findOneBy(['username' => 'otidea']) ?? $manager->getRepository(
            User::class,
        )->findOneBy(['username' => 'Otidea']);

        if (!$user) {
            $output->writeln(
                '<error>L\'utilisateur otidea n\'existe pas. Veuillez injecter les fixtures SULU.</error>',
            );

            return;
        }

        foreach ($categories as $category) {
            $newCategory = new Category();
            $newCategory->setKey($category);
            $newCategory->setDefaultLocale($locales[0]);
            $newCategory->setDepth(0);
            $newCategory->setCreator($user);
            $newCategory->setChanger($user);

            foreach ($locales as $language) {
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

        $output->writeln('<info>Les catégories ont été créées avec succès !</info>');
    }
}
