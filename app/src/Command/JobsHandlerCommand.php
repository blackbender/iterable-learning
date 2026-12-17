<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
#[AsCommand(name:"app:jobs:handle",
            description:"Handle jobs from the queue")]
class JobsHandlerCommand
{
    public function __construct()
    {
    }

    public function __invoke(): int
    {
        return Command::SUCCESS;
    }
}
