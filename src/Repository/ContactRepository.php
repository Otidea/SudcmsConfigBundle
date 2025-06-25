<?php

namespace Otd\SudcmsConfigBundle\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Otd\SudcmsConfigBundle\Entity\AccountTranslation;
use Otd\SudcmsConfigBundle\Entity\Contact;
use Otd\SudcmsConfigBundle\Entity\ContactTranslation;

readonly class ContactRepository
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    public function findAllForSitemap(int $limit, ?int $offset = null): array
    {
        $contactQb = $this->entityManager->createQueryBuilder()
            ->select('ct', 'c')
            ->from(ContactTranslation::class, 'ct')
            ->leftJoin('ct.contact', 'c')
            ->orderBy('c.id', 'ASC')
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        $accountQb = $this->entityManager->createQueryBuilder()
            ->select('at', 'a')
            ->from(AccountTranslation::class, 'at')
            ->leftJoin('at.account', 'a')
            ->orderBy('a.id', 'ASC')
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        $contacts = $contactQb->getQuery()->getResult();
        $accounts = $accountQb->getQuery()->getResult();

        return array_merge($contacts, $accounts);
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
