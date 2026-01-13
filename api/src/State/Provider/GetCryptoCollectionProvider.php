<?php

namespace App\State\Provider;

use App\Entity\Crypto;
use App\Repository\CryptoRepository;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Service\CoinGeckoService;
use Doctrine\ORM\EntityManagerInterface;

readonly class GetCryptoCollectionProvider implements ProviderInterface
{
    public function __construct(
        private CryptoRepository $repository,
        private CoinGeckoService $coinGeckoService,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $cryptos = $this->repository->findAll();

        foreach ($cryptos as $crypto) {
            $freshData = $this->coinGeckoService->getCryptoBySymbol($crypto->getSymbol());

            if ($freshData) {
                $crypto->setPrice($freshData['price']);
                $crypto->setChange($freshData['change']);
                $crypto->setUpdatedAt(new \DateTimeImmutable());
            }
        }

        $this->entityManager->flush();

        return $cryptos;
    }
}
