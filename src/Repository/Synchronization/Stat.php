<?php

namespace App\Repository\Synchronization;

class Stat
{
    public int $recordsRefreshed = 0;
    public int $recordsAdded = 0;
    public int $recordsInactivated = 0;
    public int $recordsInconsistent = 0;
}
