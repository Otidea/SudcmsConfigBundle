<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Sulu\Bundle\ContactBundle\Entity\Contact;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Sulu\Component\Security\Authentication\RoleRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactoryInterface;

#[AsCommand(
    name: 'sudcms:user:admin:check',
    description: 'Vérifie si l\'utilisateur admin existe.',
    aliases: ['sudcms:u:a:c'],
    hidden: false,
)]
class CheckAdminUserCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly PasswordHasherFactoryInterface $passwordHasherFactory,
        private readonly RoleRepositoryInterface $roleRepository,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'admin']);
        $otideaUser = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'otidea']) ?? $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'Otidea']);

        $io = new SymfonyStyle($input, $output);

        if (!$user && !$otideaUser) {
            $io->warning('L\'utilisateur admin n\'existe pas. Veuillez injecter les fixtures SULU.');
            return Command::SUCCESS;
        }

        $io->title('Vérification de l\'existence de l\'utilisateur otidea...');


        if (!$otideaUser) {
            $output->writeln('L\'utilisateur otidea n\'existe pas.');
            $output->writeln('Création de l\'utilisateur otidea...');

            $otideaUser = $user ?? new User();
            $otideaUser->setUsername('otidea');
            $otideaUser->setEmail('contact@otidea.com');
            $otideaUser->setLocale('fr');

            $contact = $user ? $user->getContact() : new Contact();
            $contact->setFirstName('Otidea');
            $contact->setLastName('Otidea');
            $user ?: $otideaUser->setContact($contact);

            $password = $io->askHidden(
                'Entrez le mot de passe de l\'utilisateur otidea : [otidea]',
                function (string $password): string {
                    if (empty($password)) {
                        throw new \RuntimeException('Password cannot be empty.');
                    }

                    return $password;
                },
            );

            $otideaUser->setPassword($this->passwordHasherFactory->getPasswordHasher(User::class)->hash($password));

            $this->entityManager->persist($user);
            $this->entityManager->flush();

            $io->success('Création de l\'utilisateur otidea.');

            return Command::SUCCESS;
        }

        $io->success('L\'utilisateur otidea existe.');

        return Command::SUCCESS;
    }
}
