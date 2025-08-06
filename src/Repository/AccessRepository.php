<?php

namespace App\Repository;

use App\Entity\Access;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Access>
 *
 * @method Access|null find($id, $lockMode = null, $lockVersion = null)
 * @method Access|null findOneBy(array $criteria, array $orderBy = null)
 * @method Access[]    findAll()
 * @method Access[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AccessRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $em;
    public function __construct(ManagerRegistry $registry, EntityManagerInterface $em)
    {
        parent::__construct($registry, Access::class);
        $this->em = $em;
    }

    public function save(Access $access, bool $flush = false): void
    {
        $this->em->persist($access);
        if ($flush) {
            $this->em->flush();
        }
    }

    public function remove(Access $access, bool $flush = false): void
    {
        $this->em->remove($access);
        if ($flush) {
            $this->em->flush();
        }
    }

    /**
     * @return Access[] Returns an array of Item objects
     */
    public function findAllByAscendant(): array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
