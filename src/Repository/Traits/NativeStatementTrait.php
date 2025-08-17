<?php

namespace App\Repository\Traits;

trait NativeStatementTrait
{
    protected function executeNativeStatement($sql): void
    {
        $conn = $this->getEntityManager()->getConnection();

        /** @var \PDO $pdo */
        $pdo = $conn->getNativeConnection();
        $pdo->exec($sql);
    }
}
