<?php

namespace App\Command\Traits;

use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

trait SkipDownloadOptionTrait
{
    public function addSkipDownloadOption(): void
    {
        $this
            ->addOption(
                'skip-download',
                null,
                InputOption::VALUE_NONE,
                'Skip download'
            );
    }
}
