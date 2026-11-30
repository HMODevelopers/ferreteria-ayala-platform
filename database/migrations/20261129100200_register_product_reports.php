<?php
declare(strict_types=1);

use App\Core\Persistence\Migration;

return new Migration(
    '20261129100200_register_product_reports',
    'Register installation-wide reporting in the module store',
    static function (PDO $pdo): void {
        $pdo->exec("INSERT INTO modules (code, name, is_globally_enabled, requires_branch_enablement) VALUES ('M13', 'Reportes', 1, 0)
            ON DUPLICATE KEY UPDATE code = modules.code");
    },
    // Keep the additive entry on rollback: a pre-existing installation may own it.
    static function (PDO $pdo): void {},
    static function (PDO $pdo): void {},
);
