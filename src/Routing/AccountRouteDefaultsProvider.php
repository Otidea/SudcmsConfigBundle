<?php

namespace Otd\SudcmsConfigBundle\Routing;

use Doctrine\ORM\EntityManagerInterface;
use Otd\SudcmsConfigBundle\Entity\Account;
use Sulu\Bundle\RouteBundle\Routing\Defaults\RouteDefaultsProviderInterface;

class AccountRouteDefaultsProvider implements RouteDefaultsProviderInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function getByEntity($entityClass, $id, $locale, $object = null)
    {
        return [
            '_controller' => 'Otd\SudcmsConfigBundle\Controller\Website\AddressBookController::indexAction',
            'contact' => $object ?: $this->entityManager->find(Account::class, $id),
        ];
    }

    public function isPublished($entityClass, $id, $locale)
    {
        return true;
    }

    public function supports($entityClass)
    {
        return $entityClass === Account::class;
    }
}
