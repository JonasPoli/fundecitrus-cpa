<?php

namespace App\Repository;

use App\Entity\JobOpportunity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<JobOpportunity>
 */
class JobOpportunityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, JobOpportunity::class);
    }

    /**
     * @return JobOpportunity[]
     */
    public function findAllOrderedByOpenStatus(): array
    {
        return $this->createQueryBuilder('j')
            ->addSelect(
                "CASE WHEN LOWER(j.statusPt) IN ('aberto', 'aberta') OR LOWER(j.statusEn) = 'open' THEN 0 ELSE 1 END AS HIDDEN openOrder"
            )
            ->orderBy('openOrder', 'ASC')
            ->addOrderBy('j.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
