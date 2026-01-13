<?php

namespace App\EventListener;

use Symfony\Contracts\EventDispatcher\Event;

class CryptoRequestedEvent extends Event
{
    public const NAME = 'crypto.requested';

    public function __construct(
        private string $symbol,
        private ?array $cryptoData = null
    ) {
    }

    public function getSymbol(): string
    {
        return $this->symbol;
    }

    public function getCryptoData(): ?array
    {
        return $this->cryptoData;
    }

    public function setCryptoData(?array $cryptoData): void
    {
        $this->cryptoData = $cryptoData;
    }
}
