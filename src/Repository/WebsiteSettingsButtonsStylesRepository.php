<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\QueryBuilder;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsButtonsStyles;
use Sulu\Component\Persistence\Repository\ORM\EntityRepository;
use Sulu\Component\SmartContent\Orm\DataProviderRepositoryInterface;
use Sulu\Component\SmartContent\Orm\DataProviderRepositoryTrait;

class WebsiteSettingsButtonsStylesRepository extends EntityRepository implements DataProviderRepositoryInterface
{
    use DataProviderRepositoryTrait;

    public function __construct(EntityManagerInterface $em)
    {
        parent::__construct($em, new ClassMetadata(WebsiteSettingsButtonsStyles::class));
    }

    public function findAllRelatedButtonsByColor($colorId)
    {
        return $this->createQueryBuilder('b')
            ->where('b.textColor = :colorId')
            ->orWhere('b.borderColor = :colorId')
            ->orWhere('b.backgroundColor = :colorId')
            ->setParameter('colorId', $colorId)
            ->getQuery()
            ->getResult();
    }

    protected function appendJoins(QueryBuilder $queryBuilder, $alias, $locale)
    {
        // TODO: Implement appendJoins() method.
    }
}
