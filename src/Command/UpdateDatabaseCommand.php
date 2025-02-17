<?php

namespace Otd\SudcmsConfigBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'sudcms:update:database',
    description: 'Update the database',
    aliases: ['sudcms:u:db'],
    hidden: false,
)]
class UpdateDatabaseCommand extends BaseCommand
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Initialisation de la séquence de mise à jour de la base de données...');

        // Vérification de la BDD
        if (!$this->runCommand('sudcms:doctrine:database:exist', $output)) {
            return Command::FAILURE;
        }

        // Migrations de la base de données
        if (!$this->runCommand('doctrine:schema:update', $output, ['--force' => true])) {
            return Command::FAILURE;
        }

        // Mise à jour des blocs
        if (!$this->runCommand('doctrine:fixtures:load', $output, [
            '--group' => ['blocks'],
            '--append' => true
        ])) {
            return Command::FAILURE;
        }

        // Mise à jour des données
        $io->title('Mise à jour des données...');
        $this->updateWebsiteSettingsBlocksColors();

        $io->success('Mise à jour des données effectuée.');

        return Command::SUCCESS;
    }

    /**
     * @description Met à jour les couleurs par défaut des blocs.
     * @return void
     */
    private function updateWebsiteSettingsBlocksColors(): void
    {
        $websiteSettingsBlocksColors = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->findAll(
        );

        $defaultColor = $this->entityManager->getRepository(WebsiteSettingsColors::class)->findOneBy([]);

        foreach ($websiteSettingsBlocksColors as $websiteSettingsBlocksColor) {
            if ($websiteSettingsBlocksColor->getBackgroundParagraphColor() === null) {
                $websiteSettingsBlocksColor->setBackgroundParagraphColor($defaultColor);
            }

            if ($websiteSettingsBlocksColor->getListColor() === null) {
                $websiteSettingsBlocksColor->setListColor($defaultColor);
            }

            if ($websiteSettingsBlocksColor->getLinkColor() === null) {
                $websiteSettingsBlocksColor->setLinkColor($defaultColor);
            }

            $this->entityManager->persist($websiteSettingsBlocksColor);
        }

        $this->entityManager->flush();
    }
}
