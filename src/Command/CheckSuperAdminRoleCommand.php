<?php

namespace Otd\SudcmsConfigBundle\Command;

use Doctrine\ORM\EntityManagerInterface;
use Sulu\Bundle\AdminBundle\Admin\AdminPool;
use Sulu\Bundle\SecurityBundle\Entity\Permission;
use Sulu\Bundle\SecurityBundle\Entity\Role;
use Sulu\Component\Security\Authentication\RoleRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'sudcms:role:super-admin:check',
    description: 'Vérifie si le rôle super-admin existe.',
    aliases: ['sudcms:r:sa:c'],
    hidden: false,
)]
class CheckSuperAdminRoleCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly RoleRepositoryInterface $roleRepository,
        private readonly AdminPool $adminPool,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $userRole = $this->entityManager->getRepository(Role::class)->findOneBy(['name' => 'User']);
        $superAdminRole = $this->entityManager->getRepository(Role::class)->findOneBy(['name' => 'Super Admin']);

        $io = new SymfonyStyle($input, $output);

        if (!$userRole && !$superAdminRole) {
            $io->warning('Le rôle user n\'existe pas. Veuillez injecter les fixtures SULU.');
            return Command::SUCCESS;
        }

        $io->title('Vérification de l\'existence du rôle super-admin...');

        if (!$superAdminRole) {
            $io->error('Le rôle super-admin n\'existe pas.');
            $io->text('Création du rôle super-admin...');


            $superAdminRole = $userRole ?? new Role();
            $superAdminRole->setName('Super Admin');
            $superAdminRole->setSystem('Sulu');
            $this->entityManager->persist($userRole);

            if (!$userRole) {
                $securityContexts = $this->adminPool->getSecurityContexts();

                // flatten contexts
                $securityContextsFlat = [];

                foreach ($securityContexts['Sulu'] as $section => $contexts) {
                    foreach ($contexts as $context => $permissionTypes) {
                        if (\is_array($permissionTypes)) {
                            $securityContextsFlat[] = $context;
                        } else {
                            // FIXME here for BC reasons, because the array used to only contain values without permission types
                            $securityContextsFlat[] = $permissionTypes;
                        }
                    }
                }

                foreach ($securityContextsFlat as $securityContext) {
                    $permission = new Permission();
                    $permission->setRole($superAdminRole);
                    $permission->setContext($securityContext);
                    $permission->setPermissions(127);
                    $superAdminRole->addPermission($permission);
                }
            }

            $this->entityManager->flush();

            $io->success('Le rôle super-admin a été créé.');
        }

        $io->success('Le rôle super-admin existe.');

        return Command::SUCCESS;
    }
}
