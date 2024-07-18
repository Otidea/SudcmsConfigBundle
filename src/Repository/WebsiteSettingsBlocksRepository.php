<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\QueryBuilder;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocks;
use Sulu\Component\Persistence\Repository\ORM\EntityRepository;
use Sulu\Component\SmartContent\Orm\DataProviderRepositoryInterface;
use Sulu\Component\SmartContent\Orm\DataProviderRepositoryTrait;

class WebsiteSettingsBlocksRepository extends EntityRepository implements DataProviderRepositoryInterface
{
    use DataProviderRepositoryTrait;

    public function __construct(EntityManagerInterface $em)
    {
        parent::__construct($em, new ClassMetadata(WebsiteSettingsBlocks::class));
    }

    public function findRelatedByFont($fontId)
    {
        return $this->createQueryBuilder('b')
            ->where('b.titleFont = :fontId')
            ->orWhere('b.subTitleFont = :fontId')
            ->orWhere('b.paragraphFont = :fontId')
            ->setParameter('fontId', $fontId)
            ->getQuery()
            ->getResult();
    }

    protected function appendJoins(QueryBuilder $queryBuilder, $alias, $locale)
    {
        // TODO: Implement appendJoins() method.
    }
}
