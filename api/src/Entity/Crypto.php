<?php

namespace App\Entity;

use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Dto\Input\PostCryptoCoinInputDto;
use App\Repository\CryptoRepository;
use App\State\Processor\PostCryptoProcessor;
use App\State\Provider\GetCryptoProvider;
use App\State\Provider\GetCryptoCollectionProvider;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\OpenApi\Model\Operation;

#[ORM\Entity(repositoryClass: CryptoRepository::class)]

#[GetCollection(
    uriTemplate: '/crypto',
    openapi: new Operation(
        summary: 'List all favorite crypto coins'
    ),
    paginationEnabled: false,
    normalizationContext: ['groups' => ['crypto:read']],
    provider: GetCryptoCollectionProvider::class
)]

#[Get(
    uriTemplate: '/crypto/{symbol}',
    uriVariables: ['symbol'],
    normalizationContext: ['groups' => ['crypto:read']],
    provider: GetCryptoProvider::class
)]

#[Post(
    uriTemplate: '/crypto',
    openapi: new Operation(
        summary: 'Add a favorite crypto from CoinGecko',
        description: "This looks for the crypto coin inside 'CoinGecko' and adds it to our crypto collection. You can search by coin ID (e.g., 'bitcoin'), symbol (e.g., 'BTC'), or name (e.g., 'Bitcoin'). Provide at least one of these fields."
    ),
    input: PostCryptoCoinInputDto::class,
    processor: PostCryptoProcessor::class
)]

#[Patch(
    uriTemplate: '/crypto/{id}',
    openapi: new Operation(
        summary: 'Update crypto alias and sort order'
    ),
    denormalizationContext: ['groups' => ['crypto:write']]
)]

#[Delete(
    uriTemplate: '/crypto/{id}',
    openapi: new Operation(
        summary: 'Remove a crypto coin from favorites'
    ),
)]

class Crypto
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['crypto:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 10, unique: true)]
    #[Groups(['crypto:read'])]
    private ?string $symbol = null;

    #[ORM\Column(length: 100)]
    #[Groups(['crypto:read'])]
    private ?string $name = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(['crypto:read', 'crypto:write'])]
    private ?string $alias = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['crypto:read', 'crypto:write'])]
    private ?int $sort = null;

    #[ORM\Column]
    #[Groups(['crypto:read'])]
    private ?float $price = null;

    #[ORM\Column]
    #[Groups(['crypto:read'])]
    private ?float $change = null;

    #[ORM\Column]
    #[Groups(['crypto:read'])]
    private ?\DateTimeImmutable $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSymbol(): ?string
    {
        return $this->symbol;
    }

    public function setSymbol(string $symbol): static
    {
        $this->symbol = $symbol;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getAlias(): ?string
    {
        return $this->alias;
    }

    public function setAlias(?string $alias): static
    {
        $this->alias = $alias;

        return $this;
    }

    public function getSort(): ?int
    {
        return $this->sort;
    }

    public function setSort(?int $sort): static
    {
        $this->sort = $sort;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getChange(): ?float
    {
        return $this->change;
    }

    public function setChange(float $change): static
    {
        $this->change = $change;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}
