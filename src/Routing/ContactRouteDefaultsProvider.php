<?php

namespace Otd\SudcmsConfigBundle\Routing;

use Doctrine\ORM\EntityManagerInterface;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Sulu\Bundle\RouteBundle\Routing\Defaults\RouteDefaultsProviderInterface;

class ContactRouteDefaultsProvider implements RouteDefaultsProviderInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function getByEntity($entityClass, $id, $locale, $object = null)
    {
        return [
            '_controller' => 'Otd\SudcmsConfigBundle\Controller\Website\AddressBookController::indexAction',
            'contact' => $object ?: $this->entityManager->find(Contact::class, $id),
        ];
    }

    public function isPublished($entityClass, $id, $locale)
    {
        return true;
    }

    public function supports($entityClass)
    {
        return $entityClass === Contact::class;
    }
}
