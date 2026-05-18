<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Booking;
use App\Entity\Property;
use App\Entity\User;
use App\Enum\BookingStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Booking>
 */
class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    /** @return list<Booking> */
    public function findForTenant(User $tenant): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.property', 'p')->addSelect('p')
            ->andWhere('b.tenant = :tenant')
            ->setParameter('tenant', $tenant)
            ->orderBy('b.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return list<Booking> */
    public function findForOwnerProperties(User $owner): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.property', 'p')->addSelect('p')
            ->innerJoin('b.tenant', 't')->addSelect('t')
            ->andWhere('p.owner = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('b.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** Liste complète pour la console admin (jointures utiles aux tableaux). */
    /** @return list<Booking> */
    public function findAllForAdmin(): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.property', 'p')->addSelect('p')
            ->innerJoin('b.tenant', 't')->addSelect('t')
            ->innerJoin('p.owner', 'o')->addSelect('o')
            ->orderBy('b.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Détecte un chevauchement avec une réservation « bloquante » (en attente ou confirmée).
     * Intervalles de dates inclusifs : [start, end].
     */
    public function hasBlockingOverlap(
        Property $property,
        \DateTimeImmutable $start,
        \DateTimeImmutable $end,
        ?int $excludeBookingId = null,
    ): bool {
        $qb = $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->andWhere('b.property = :property')
            ->setParameter('property', $property)
            ->andWhere('b.status IN (:blocking)')
            ->setParameter('blocking', [BookingStatus::Pending->value, BookingStatus::Confirmed->value], ArrayParameterType::STRING)
            ->andWhere('b.dateDebut <= :end AND b.dateFin >= :start')
            ->setParameter('start', $start)
            ->setParameter('end', $end);

        if ($excludeBookingId !== null) {
            $qb->andWhere('b.id != :exId')->setParameter('exId', $excludeBookingId);
        }

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }
}
