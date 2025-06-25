<?php

namespace Otd\SudcmsConfigBundle\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Otd\SudcmsConfigBundle\Entity\ContactTranslation;

readonly class ContactRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function findAllForSitemap(int $limit, ?int $offset = null): array
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('ct')
            ->from(ContactTranslation::class, 'ct')
            ->leftJoin('ct.contact', 'c')
            ->orderBy('c.id', 'ASC')
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        return $qb->getQuery()->getResult();
    }

    /**
     * @throws NonUniqueResultException
     * @throws NoResultException
     */
    public function countForSitemap(): float|bool|int|string|null
    {
        $qb = $this->entityManager->createQueryBuilder()
            ->select('COUNT(c.id)')
            ->from(Contact::class, 'c')
            ->leftJoin('c.translations', 't');

        return $qb->getQuery()->getSingleScalarResult();
    }
}
