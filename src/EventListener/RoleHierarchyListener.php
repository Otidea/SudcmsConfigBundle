<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\EventListener;

use Otd\SudcmsConfigBundle\Exception\RoleHierarchyException;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class RoleHierarchyListener
{
    public function __construct(
        private readonly TokenStorageInterface $tokenStorage,
        private readonly AuthorizationCheckerInterface $authorizationChecker,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * @throws RoleHierarchyException
     */
    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        if ('sulu_security.put_user' === $request->get('_route')) {
            $token = $this->tokenStorage->getToken();
            $currentUser = $token?->getUser();

            if (!$currentUser || !\is_object($currentUser)) {
                return;
            }

            $roleToAssign = $request->get('userRoles');

            foreach ($roleToAssign as $role) {
                if ('Super Admin' === $role['role']['name'] && !$this->authorizationChecker->isGranted(
                    'ROLE_SULU_SUPER ADMIN',
                )) {
                    throw new RoleHierarchyException(
                        $this->translator->trans('sudcms.role_hierarchy.error.super_admin'),
                    );
                }
            }
        }
    }
}
