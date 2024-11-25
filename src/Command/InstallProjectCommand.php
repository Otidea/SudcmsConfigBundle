<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Process\Process;

#[AsCommand(
    name: 'sudcms:install-project',
    description: 'Install the project',
    aliases: ['sudcms:install'],
    hidden: false,
)]
class InstallProjectCommand extends BaseCommand
{
    private const FIXTURES_GROUPS = ['website_settings', 'categories', 'blocks']; // Ajouter les groupes de fixtures ici

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Initialisation de la séquence d\'installation du projet...');

        // Vérification de la BDD
        if (!$this->runCommand('sudcms:doctrine:database:exist', $output)) {
            return Command::FAILURE;
        }

        // Migrations de la base de données
        $migrateDatabase = $io->ask(
            'Voulez-vous migrer le schéma de données dans la base de données ?',
            'Y',
            function (string $response) use ($output): bool|int {
                if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                    throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                }

                if (\in_array($response, self::YES_RESPONSES, true)) {
                    if (!$this->runCommand('doctrine:schema:update', $output, ['--force' => true])) {
                        return Command::FAILURE;
                    }
                }

                return \in_array($response, self::YES_RESPONSES, true);
            },
        );

        if ($migrateDatabase) {
            $io->success('Migrations du schéma de la base de données effectuées.');
        }

        // Installation des dépendances NODES
        $installNpm = $io->ask(
            'Voulez-vous installer les dépendances NODES ?',
            'Y',
            function (string $response) use ($io): bool {
                if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                    throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                }

                if (\in_array($response, self::YES_RESPONSES, true)) {
                    $npmCommand = ['npm', 'install'];
                    $npmProcess = new Process($npmCommand);

                    // On lance le processus tout en capturant la sortie en temps réel
                    $npmProcess->run(function ($type, $buffer) use ($io) {
                        $io->write($buffer);
                    });

                    if (!$npmProcess->isSuccessful()) {
                        throw new \RuntimeException('La commande npm install a échoué.');
                    }
                }

                return \in_array($response, self::YES_RESPONSES, true);
            },
        );

        if ($installNpm) {
            $io->success('Commande NPM install terminée.');
        }

        // Build des assets
        $buildAssets = $io->ask('Voulez-vous build les assets ?', 'Y', function (string $response) use ($io): bool {
            if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
            }

            if (\in_array($response, self::YES_RESPONSES, true)) {
                $npmCommand = ['npm', 'run', 'build'];
                $npmProcess = new Process($npmCommand);

                // On lance le processus tout en capturant la sortie en temps réel
                $npmProcess->run(function ($type, $buffer) use ($io) {
                    $io->write($buffer);
                });

                if (!$npmProcess->isSuccessful()) {
                    throw new \RuntimeException('La commande npm run build a échoué.');
                }
            }

            return \in_array($response, self::YES_RESPONSES, true);
        });

        if ($buildAssets) {
            $io->success('Build des assets terminé.');
        }

        // Injection des données SULU
        $injectData = $io->ask(
            'Voulez-vous injecter des données SULU dans la base de données ?',
            'Y',
            function (string $response) use ($output): int|bool {
                if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                    throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                }

                if (\in_array($response, self::YES_RESPONSES, true)) {
                    if (!$this->runCommand('sulu:build', $output, ['target' => 'dev'])) {
                        return Command::FAILURE;
                    }
                }

                return \in_array($response, self::YES_RESPONSES, true);
            },
        );

        if ($injectData) {
            $io->success('Injection des données SULU effectuée.');
        }

        // Vérification du rôle super-admin
        if (!$this->runCommand('sudcms:role:super-admin:check', $output)) {
            return Command::FAILURE;
        }

        // Vérification de l'utilisateur admin
        if (!$this->runCommand('sudcms:user:admin:check', $output)) {
            return Command::FAILURE;
        }

        // Injection des données fixtures
        $injectFixtures = $io->ask(
            'Voulez-vous injecter des données fixtures dans la base de données ?',
            'Y',
            function (string $response) use ($io, $output): bool {
                if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                    throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                }

                if (\in_array($response, self::YES_RESPONSES, true)) {
                    // Demander si on efface les anciennes données
                    $commandResponse = $io->ask(
                        'Voulez-vous purger la base de donnée ?',
                        'N',
                        function (string $response) use ($io, $output): int {
                            if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                                throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                            }

                            if (\in_array($response, self::YES_RESPONSES, true)) {
                                $arguments = [];
                            } else {
                                $arguments = ['--append' => true];
                            }

                            // Spécifier les groupes de fixtures à charger
                            $io->ask(
                                'Voulez-vous spécifier les groupes de fixtures à charger ?',
                                'N',
                                function (string $response) use ($io, &$arguments): void {
                                    if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                                        throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                                    }

                                    if (\in_array($response, self::YES_RESPONSES, true)) {
                                        $fixturesGroups = $io->choice(
                                            'Veuillez spécifier les groupes de fixtures à charger séparés par une virgule :',
                                            self::FIXTURES_GROUPS,
                                            multiSelect: true,
                                        );
                                        if (!empty($fixturesGroups)) {
                                            $arguments['--group'] = $fixturesGroups;
                                        }
                                    }
                                },
                            );

                            if (!$this->runCommand('doctrine:fixtures:load', $output, $arguments)) {
                                return Command::FAILURE;
                            }

                            return Command::SUCCESS;
                        },
                    );

                    if (0 === $commandResponse) {
                        return true;
                    }
                }

                return \in_array($response, self::YES_RESPONSES, true);
            },
        );

        if ($injectFixtures) {
            $io->success('Injection des données fixtures effectuée.');
        }

        // Injection d'un formulaire de test
        $injectForm = $io->ask(
            'Voulez-vous injecter un formulaire de test ?',
            'Y',
            function (string $response) use ($output): bool {
                if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                    throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                }

                if (\in_array($response, self::YES_RESPONSES, true)) {
                    $this->runCommand('sulu:build', $output);
                }

                return \in_array($response, self::YES_RESPONSES, true);
            },
        );

        if ($injectForm) {
            $io->success('Injection du formulaire de TEST effectuée.');
        }

        // Installation des traductions de l'administration
        $installTranslations = $io->ask(
            'Voulez-vous installer les traductions de l\'administration ?',
            'Y',
            function (string $response) use ($io, $output): bool {
                if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                    throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                }

                if (\in_array($response, self::YES_RESPONSES, true)) {
                    if (!$this->runCommand('sulu:admin:download-language', $output)) {
                        $io->warning('Impossible de télécharger les traductions de l\'administration.');
                    }
                }

                return \in_array($response, self::YES_RESPONSES, true);
            },
        );

        if ($installTranslations) {
            $io->success('Installation des traductions effectuée.');
        }

        // Build de l'administration
        $buildAdmin = $io->ask(
            'Voulez-vous build l\'administration ?',
            'Y',
            function (string $response) use ($io): bool {
                if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                    throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
                }

                if (\in_array($response, self::YES_RESPONSES, true)) {
                    $npmCommandInstall = ['npm', 'install'];
                    $npmProcessInstall = new Process($npmCommandInstall, 'assets/admin');

                    // On lance le processus tout en capturant la sortie en temps réel
                    $npmProcessInstall->run(function ($type, $buffer) use ($io) {
                        $io->write($buffer);
                    });

                    if (!$npmProcessInstall->isSuccessful()) {
                        throw new \RuntimeException('La commande npm install pour l\'admin a échoué.');
                    }

                    $io->success('Commande NPM install pour l\'admin terminée.');

                    $npmCommand = ['npm', 'run', 'build'];
                    $npmProcess = new Process($npmCommand, 'assets/admin');

                    // On lance le processus tout en capturant la sortie en temps réel
                    $npmProcess->run(function ($type, $buffer) use ($io) {
                        $io->write($buffer);
                    });

                    if (!$npmProcess->isSuccessful()) {
                        throw new \RuntimeException('La commande npm run build pour l\'admin a échoué.');
                    }
                }

                return \in_array($response, self::YES_RESPONSES, true);
            },
        );

        if ($buildAdmin) {
            $io->success('Build de l\'admin terminé.');
        }

        $io->success('Séquence d\'installation du projet terminée avec succès.');

        // Lancement du serveur Symfony
        $io->ask('Voulez-vous lancer le serveur Symfony ?', 'Y', function (string $response) use ($io, $output): void {
            if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                throw new \RuntimeException(self::SENTENCE_INVALID_RESPONSE);
            }

            if (\in_array($response, self::YES_RESPONSES, true)) {
                if (!$this->runCommand('sudcms:server:start', $output)) {
                    $io->warning('Impossible de lancer le serveur Symfony.');
                }
            }
        });

        return Command::SUCCESS;
    }
}
