<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\QueryBuilder;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Sulu\Component\Persistence\Repository\ORM\EntityRepository;
use Sulu\Component\SmartContent\Orm\DataProviderRepositoryInterface;
use Sulu\Component\SmartContent\Orm\DataProviderRepositoryTrait;

class WebsiteSettingsBlocksColorsRepository extends EntityRepository implements DataProviderRepositoryInterface
{
    use DataProviderRepositoryTrait;

    public function __construct(EntityManagerInterface $em)
    {
        parent::__construct($em, new ClassMetadata(WebsiteSettingsBlocksColors::class));
    }

    public function findAllRelatedBlocksByColor($colorId)
    {
        return $this->createQueryBuilder('b')
            ->where('b.titleColor = :colorId')
            ->orWhere('b.subTitleColor = :colorId')
            ->orWhere('b.paragraphColor = :colorId')
            ->orWhere('b.backgroundParagraphColor = :colorId')
            ->orWhere('b.backgroundColor = :colorId')
            ->orWhere('b.hrColor = :colorId')
            ->setParameter('colorId', $colorId)
            ->getQuery()
            ->getResult();
    }

    protected function appendJoins(QueryBuilder $queryBuilder, $alias, $locale)
    {
        // TODO: Implement appendJoins() method.
    }
}
