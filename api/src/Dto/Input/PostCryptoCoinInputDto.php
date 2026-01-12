<?php

namespace App\Dto\Input;

use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[Assert\Expression(
    expression: 'this.id !== null || this.symbol !== null || this.name !== null',
    message: 'At least one of id, symbol, or name must be provided'
)]
class PostCryptoCoinInputDto
{
    #[Assert\Type('string')]
    #[Groups(['crypto:read'])]
    public ?string $id = null;

    #[Assert\Type('string')]
    #[Groups(['crypto:read'])]
    public ?string $symbol = null;

    #[Assert\Type('string')]
    #[Groups(['crypto:read'])]
    public ?string $name = null;
}
