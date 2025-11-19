<?php

namespace App\Repository;

use App\Entity\Carnet;
use App\Entity\Member;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Carnet>
 */
class CarnetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Carnet::class);
    }

    /**
     * Find all carnets accessible by the given user (or null for anonymous users).
     * Returns:
     * - All public carnets for everyone
     * - Private carnets owned by the user (if authenticated)
     * - All carnets if user is admin
     *
     * @return Carnet[] Returns an array of Carnet objects
     */
    public function findAccessibleCarnets(?Member $member): array
    {
        $qb = $this->createQueryBuilder('c');

        // If user is admin, return all carnets
        if ($member && in_array('ROLE_ADMIN', $member->getRoles())) {
            return $qb->getQuery()->getResult();
        }

        // Start with public carnets
        $qb->where('c.isPublic = :isPublic')
           ->setParameter('isPublic', true);

        // Add private carnets owned by the authenticated user
        if ($member) {
            $qb->orWhere('c.auteur = :auteur')
               ->setParameter('auteur', $member);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Find all public carnets
     *
     * @return Carnet[] Returns an array of Carnet objects
     */
    public function findPublicCarnets(): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.isPublic = :isPublic')
            ->setParameter('isPublic', true)
            ->getQuery()
            ->getResult();
    }

    /**
     * Find all carnets owned by a specific member
     *
     * @return Carnet[] Returns an array of Carnet objects
     */
    public function findByAuteur(Member $member): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.auteur = :auteur')
            ->setParameter('auteur', $member)
            ->getQuery()
            ->getResult();
    }
}
