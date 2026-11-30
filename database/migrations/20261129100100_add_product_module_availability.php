<?php
declare(strict_types=1);

use App\Core\Persistence\Migration;
use App\Core\Persistence\PersistenceException;

$assertDefaults = static function (PDO $pdo): void {
    if ((int) $pdo->query('SELECT COUNT(*) FROM modules WHERE is_product_enabled = 0 OR publication_enabled IS NOT NULL')->fetchColumn() > 0) {
        throw new PersistenceException('La configuración del producto o del sitio contiene cambios que se perderían al revertir.');
    }
};

return new Migration(
    '20261129100100_add_product_module_availability',
    'Separate provider availability from CMS publication',
    static function (PDO $pdo): void {
        $pdo->exec('ALTER TABLE modules
            ADD COLUMN is_product_enabled TINYINT(1) NOT NULL DEFAULT 1 CHECK (is_product_enabled IN (0, 1)),
            ADD COLUMN publication_enabled TINYINT(1) NULL CHECK (publication_enabled IN (0, 1)),
            ADD COLUMN product_revision INT UNSIGNED NOT NULL DEFAULT 0');
    },
    static function (PDO $pdo): void {
        $pdo->exec('ALTER TABLE modules DROP COLUMN product_revision, DROP COLUMN publication_enabled, DROP COLUMN is_product_enabled');
    },
    $assertDefaults,
);
