<?php

namespace App\State\Provider;

use App\Entity\Crypto;
use App\EventListener\CryptoRequestedEvent;
use App\Repository\CryptoRepository;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

readonly class GetCryptoProvider implements ProviderInterface
{

    public function __construct(
        private CryptoRepository $repository,
        private EventDispatcherInterface $eventDispatcher,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): Crypto
    {
        $symbol = $uriVariables['symbol'] ?? null;

        if (!$symbol) {
            throw new NotFoundHttpException('Crypto coin symbol is required.');
        }

        $symbol = strtoupper($symbol);
        $crypto = $this->repository->findOneBy(['symbol' => $symbol]);

        // Dispatch event to fetch data from CoinGecko
        $event = new CryptoRequestedEvent($symbol);
        $this->eventDispatcher->dispatch($event, CryptoRequestedEvent::NAME);

        $freshData = $event->getCryptoData();
        if (!$freshData) {
            throw new NotFoundHttpException(sprintf('Crypto coin with symbol "%s" not found in CoinGecko.', $symbol));
        }

        if ($crypto) {
            $crypto->setPrice($freshData['price']);
            $crypto->setChange($freshData['change']);
            $crypto->setUpdatedAt(new \DateTimeImmutable());
            $this->entityManager->flush();

            return $crypto;
        }

        $crypto = new Crypto();
        $crypto->setSymbol($freshData['symbol']);
        $crypto->setName($freshData['name']);
        $crypto->setPrice($freshData['price']);
        $crypto->setChange($freshData['change']);
        $crypto->setUpdatedAt(new \DateTimeImmutable());

        return $crypto;
    }
}
