<?php

namespace App\State\Processor;

use App\Dto\Input\PostCryptoCoinInputDto;
use App\Entity\Crypto;
use App\Repository\CryptoRepository;
use App\Service\CoinGeckoService;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

readonly class PostCryptoProcessor implements ProcessorInterface
{
    public function __construct(
        private CoinGeckoService       $coinGeckoService,
        private EntityManagerInterface $entityManager,
        private CryptoRepository       $cryptoRepository
    ) {
    }

    /**
     * @param PostCryptoCoinInputDto $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Crypto
    {
        $coinData = null;
        $searchTerm = null;

        if ($data->id) {
            $coinData = $this->coinGeckoService->getCryptoById($data->id);
            $searchTerm = $data->id;
        } elseif ($data->symbol) {
            $coinData = $this->coinGeckoService->getCryptoBySymbol($data->symbol);
            $searchTerm = $data->symbol;
        } elseif ($data->name) {
            $coinData = $this->coinGeckoService->getCryptoByName($data->name);
            $searchTerm = $data->name;
        }

        if (!$coinData) {
            throw new NotFoundHttpException(sprintf('Cryptocurrency "%s" not found on CoinGecko', $searchTerm));
        }

        // Check if crypto already exists in our database
        $crypto = $this->cryptoRepository->findOneBy(['symbol' => $coinData['symbol']]);

        if (!$crypto) {
            $crypto = new Crypto();
            $crypto->setSymbol($coinData['symbol']);
        }

        // Update crypto data
        $crypto->setName($coinData['name']);
        $crypto->setPrice($coinData['price']);
        $crypto->setChange($coinData['change']);
        $crypto->setUpdatedAt(new \DateTimeImmutable());

        $this->entityManager->persist($crypto);
        $this->entityManager->flush();

        return $crypto;
    }
}
