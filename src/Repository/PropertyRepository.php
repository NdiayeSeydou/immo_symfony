<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Property;
use App\Entity\User;
use App\Enum\PropertyPublicationStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Property>
 */
class PropertyRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Property::class);
    }

    /** @return list<Property> */
    public function findByOwner(User $owner): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.owner = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** Biens visibles catalogue public (validés par l’admin). */
    /** @return list<Property> */
    public function findPublishedCatalog(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.publicationStatus = :published')
            ->setParameter('published', PropertyPublicationStatus::Published)
            ->orderBy('p.prixParNuit', 'ASC')
            ->addOrderBy('p.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /** @return list<Property> */
    public function findAllForAdmin(): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.owner', 'o')->addSelect('o')
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
