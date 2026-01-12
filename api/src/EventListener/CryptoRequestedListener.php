<?php

namespace App\EventListener;

use App\Service\CoinGeckoService;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: CryptoRequestedEvent::NAME, method: 'onCryptoRequested')]
class CryptoRequestedListener
{
    public function __construct(
        private readonly CoinGeckoService $coinGeckoService
    ) {
    }

    public function onCryptoRequested(CryptoRequestedEvent $event): void
    {
        $symbol = $event->getSymbol();

        // Call CoinGecko API
        $freshData = $this->coinGeckoService->getCryptoBySymbol($symbol);

        // Set the data in the event
        $event->setCryptoData($freshData);
    }
}
