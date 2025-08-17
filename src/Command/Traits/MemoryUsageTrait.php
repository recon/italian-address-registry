<?php

namespace App\Command\Traits;

use Symfony\Component\Console\Output\OutputInterface;

trait MemoryUsageTrait
{
    public function memoryUsage(OutputInterface $output): void
    {
        $output->writeln(sprintf("<info>Memory usage</info>: %d MiB", memory_get_usage() / 1024 / 1024));
    }

}
