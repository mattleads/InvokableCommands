<?php

namespace App\DTO;

use App\Enum\ServerRegion;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Validator\Constraints as Assert;

class ServerInput
{
    #[Argument(description: 'The region to deploy to')]
    public ServerRegion $region;

    #[Option(description: 'The size of the instance')]
    #[Assert\Choice(choices: ['small', 'medium', 'large'])]
    public string $size = 'small';

    #[Option(description: 'Simulate the creation', name: 'dry-run')]
    public bool $dryRun = false;
}
