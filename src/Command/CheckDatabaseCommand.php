<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Command;

use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Exception;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'sudcms:doctrine:database:exist',
    description: 'Vérifie si la base de données existe.',
    aliases: ['sudcms:d:d:e'],
    hidden: false,
)]
class CheckDatabaseCommand extends BaseCommand
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Vérification de l\'existence de la base de données...');

        // Création des paramètres de connexion
        $params = [
            'user' => $_ENV['DATABASE_USER'],
            'password' => $_ENV['DATABASE_PASSWORD'],
            'host' => $_ENV['DATABASE_HOST'],
            'port' => $_ENV['DATABASE_PORT'],
            'dbname' => $_ENV['DATABASE_NAME'],
            'driver' => 'pdo_mysql',
        ];

        // Connexion à la base de données
        try {
            // Création de la connexion
            $conn = DriverManager::getConnection($params);

            // Test de la connexion
            $conn->connect();
            $io->success('La base de données existe.');

            return Command::SUCCESS;
        } catch (Exception $e) {
            $io->error('La base de données n\'existe pas.');

            $createDB = $io->ask('Voulez-vous créer la base de données ?', 'Y', function (string $response) use ($output): bool {
                if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                    throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                }

                if (\in_array($response, self::YES_RESPONSES, true)) {
                    if (!$this->runCommand('doctrine:database:create', $output)) {
                        return false;
                    }
                }

                return \in_array($response, self::YES_RESPONSES, true);
            });

            if ($createDB) {
                $io->text('Création de la base de données...');
                $io->success('Base de données créée.');

                return Command::SUCCESS;
            }
            $io->warning('La base de données n\'a pas été créée.');

            return Command::FAILURE;
        }
    }
}
