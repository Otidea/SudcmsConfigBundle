<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Sulu\Bundle\AdminBundle\Admin\AdminPool;
use Sulu\Component\Security\Authentication\RoleRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactoryInterface;
use Symfony\Component\Process\Process;

#[AsCommand(
    name: 'sudcms:server:start',
    description: 'Start the server',
    aliases: ['sudcms:start'],
    hidden: false,
)]
class StartServerCommand extends BaseCommand
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly PasswordHasherFactoryInterface $passwordHasherFactory,
        private readonly RoleRepositoryInterface $roleRepository,
        private readonly AdminPool $adminPool,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Initialisation de la séquence de démarrage du serveur...');

        // Build SCSS avec ou sans watcher
        $watcher = $io->ask('Voulez-vous build les ASSETS en mode WATCHER ? [Y/n]', 'Y', function (string $response): bool {
            if (!\in_array($response, self::ALL_VALID_RESPONSES, true)) {
                throw new \RuntimeException('La réponse doit être Y ou n.');
            }

            return \in_array($response, self::YES_RESPONSES, true);
        });

        $watcherCommand = ['npm', 'run'];
        $watcherCommand[] = $watcher ? 'watch' : 'build';
        $watcherProcess = new Process($watcherCommand);
        $watcherProcess->start();

        $io->success('Commande build lancée' . ($watcher ? ' en mode WATCH' : '') . '.');

        $io->title('Vérification des paramètres de SudCMS...');

        // Vérification de la BDD
        if (!$this->runCommand('sudcms:doctrine:database:exist', $output)) {
            return Command::FAILURE;
        }

        // Vérification du rôle super-admin
        if (!$this->runCommand('sudcms:role:super-admin:check', $output)) {
            return Command::FAILURE;
        }

        // Vérification de l'utilisateur admin
        if (!$this->runCommand('sudcms:user:admin:check', $output)) {
            return Command::FAILURE;
        }

        // Lancement du serveur Symfony
//        if (!$this->runCommand('server:start', $output)) {
//            return Command::FAILURE;
//        }

        return $this->serverStart($output);
    }
}
