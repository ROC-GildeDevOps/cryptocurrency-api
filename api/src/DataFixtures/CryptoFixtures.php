<?php

namespace App\DataFixtures;

use App\Entity\Crypto;
use App\Service\CoinGeckoService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CryptoFixtures extends Fixture
{
    public function __construct(
        private readonly CoinGeckoService $coinGeckoService
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $cryptosData = $this->coinGeckoService->getPopularCryptos();

        if (empty($cryptosData)) {
            throw new \RuntimeException('Failed to fetch cryptocurrency data from CoinGecko API');
        }

        foreach ($cryptosData as $cryptoData) {
            $crypto = new Crypto();
            $crypto->setSymbol(strtoupper($cryptoData['symbol']));
            $crypto->setName($cryptoData['name']);
            $crypto->setPrice($cryptoData['price']);
            $crypto->setChange($cryptoData['change']);
            $crypto->setUpdatedAt(new \DateTimeImmutable());

            $manager->persist($crypto);
        }

        $manager->flush();
    }
}
