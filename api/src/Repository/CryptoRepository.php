<?php

namespace App\Repository;

use App\Entity\Crypto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Crypto>
 */
class CryptoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Crypto::class);
    }


    public function findBySymbol(string $symbol): ?Crypto
    {
        return $this->createQueryBuilder('c')
            ->andWhere('UPPER(c.symbol) = :symbol')
            ->setParameter('symbol', strtoupper($symbol))
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findPopularCryptos(): array
    {
        return $this->findAll();
    }
}
