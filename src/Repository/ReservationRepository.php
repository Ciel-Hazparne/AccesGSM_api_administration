<?php

namespace App\Repository;

use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

class ReservationRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $em;
    public function __construct(ManagerRegistry $registry, EntityManagerInterface $em)
    {
        parent::__construct($registry, Reservation::class);
        $this->em = $em;
    }

    public function save(Reservation $reservation, bool $flush = false): void
    {
        $this->em->persist($reservation);
        if ($flush) {
            $this->em->flush();
        }
    }

    public function remove(Reservation $reservation, bool $flush = false): void
    {
        $this->em->remove($reservation);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }


    /**
     * Find all reservations ordered by start_date descending
     *
     * @return Reservation[]
     */
    public function findAllOrderedByIdDesc(): array
    {
        return $this->createQueryBuilder('r')
            ->orderBy('r.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find all active reservations for a beneficiary
     *
     * @param int $beneficiaryId
     * @return Reservation[]
     */
    public function findActiveReservationsByBeneficiary(int $beneficiaryId): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.beneficiaryid = :beneficiaryId')
            ->andWhere('r.end_date >= :today')
            ->setParameter('beneficiaryId', $beneficiaryId)
            ->setParameter('today', new \DateTime('today'))
            ->orderBy('r.start_date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find the last reservation for a beneficiary
     *
     * @param int $beneficiaryId
     * @return Reservation|null
     */
    public function findLastReservationByBeneficiary(int $beneficiaryId): ?Reservation
    {
        return $this->createQueryBuilder('r')
            ->where('r.beneficiaryid = :beneficiaryId')
            ->setParameter('beneficiaryId', $beneficiaryId)
            ->orderBy('r.end_date', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Recherche des réservations qui se chevauchent.
     */
    public function findOverlappingReservations($start_date, $end_date, $start_time, $end_time, $accessId, $beneficiaryId)
    {
        return $this->createQueryBuilder('r')
            ->where('r.accessid = :accessId')
            ->andWhere('r.beneficiaryid != :beneficiaryId')
            // Chevauchement des dates
            ->andWhere('r.start_date <= :end_date AND r.end_date >= :start_date')
            // Chevauchement des heures sur une même journée
            ->andWhere('
            (r.start_date != r.end_date OR :start_date != :end_date)
            OR (r.start_time < :end_time AND r.end_time > :start_time)
        ')
            ->setParameter('start_date', $start_date)
            ->setParameter('end_date', $end_date)
            ->setParameter('start_time', $start_time)
            ->setParameter('end_time', $end_time)
            ->setParameter('accessId', $accessId)
            ->setParameter('beneficiaryId', $beneficiaryId)
            ->getQuery()
            ->getResult();
    }
/*    public function findOverlappingReservations($start_date, $end_date, $start_time, $end_time, $accessId, $beneficiaryId)
    {
        return $this->createQueryBuilder('r')
            ->where('r.accessid = :accessId')
            ->andWhere('r.beneficiaryid != :beneficiaryId')
            ->andWhere('((r.start_date <= :end_date AND r.end_date >= :start_date) OR (r.start_date <= :end_date AND r.end_date >= :start_date))')
            ->andWhere('((r.start_time <= :end_time AND r.end_time >= :start_time) OR (r.start_time <= :end_time AND r.end_time >= :start_time))')
            ->setParameter('start_date', $start_date)
            ->setParameter('end_date', $end_date)
            ->setParameter('start_time', $start_time)
            ->setParameter('end_time', $end_time)
            ->setParameter('accessId', $accessId)
            ->setParameter('beneficiaryId', $beneficiaryId)
            ->getQuery()
            ->getResult();
    }*/
}
