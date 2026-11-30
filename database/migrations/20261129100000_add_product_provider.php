<?php
declare(strict_types=1);

use App\Core\Persistence\Migration;
use App\Core\Persistence\PersistenceException;

$assertNoProviders = static function (PDO $pdo): void {
    if ((int) $pdo->query('SELECT COUNT(*) FROM users WHERE is_product_provider = 1')->fetchColumn() > 0) {
        throw new PersistenceException('Revoca los accesos de proveedor antes de revertir esta migración.');
    }
};

return new Migration(
    '20261129100000_add_product_provider',
    'Separate product provider accounts from enterprise roles',
    static function (PDO $pdo): void {
        $pdo->exec('ALTER TABLE users ADD COLUMN is_product_provider TINYINT(1) NOT NULL DEFAULT 0 CHECK (is_product_provider IN (0, 1))');
    },
    static function (PDO $pdo): void {
        $pdo->exec('ALTER TABLE users DROP COLUMN is_product_provider');
    },
    $assertNoProviders,
);
