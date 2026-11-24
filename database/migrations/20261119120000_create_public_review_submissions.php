<?php
declare(strict_types=1);

use App\Core\Persistence\{Migration, PersistenceException};

$empty = static function (PDO $pdo): void {
    if ((int) $pdo->query('SELECT COUNT(*) FROM public_review_submissions')->fetchColumn() !== 0) {
        throw new PersistenceException('Rollback refused: public review submissions contain history.');
    }
};

return new Migration(
    '20261119120000_create_public_review_submissions',
    'Create moderated public review intake',
    static function (PDO $pdo): void {
        $pdo->exec(<<<'SQL'
CREATE TABLE public_review_submissions (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 operation_key VARCHAR(48) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
 request_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 author VARCHAR(120) NOT NULL,
 rating TINYINT UNSIGNED NOT NULL,
 body VARCHAR(1200) NOT NULL,
 privacy_version_id BIGINT UNSIGNED NOT NULL,
 consent_at DATETIME(6) NOT NULL,
 status VARCHAR(12) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'pending',
 published_review_id BIGINT UNSIGNED NULL,
 moderator_user_id BIGINT UNSIGNED NULL,
 moderated_at DATETIME(6) NULL,
 ip_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 lock_version INT UNSIGNED NOT NULL DEFAULT 1,
 created_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
 updated_at DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
 FOREIGN KEY(privacy_version_id) REFERENCES legal_document_versions(id) ON DELETE RESTRICT,
 FOREIGN KEY(published_review_id) REFERENCES reviews(id) ON DELETE RESTRICT,
 FOREIGN KEY(moderator_user_id) REFERENCES users(id) ON DELETE RESTRICT,
 CHECK(rating BETWEEN 1 AND 5),
 CHECK(status IN('pending','approved','rejected')),
 CHECK(lock_version > 0),
 CHECK((status='pending' AND moderator_user_id IS NULL AND moderated_at IS NULL AND published_review_id IS NULL) OR (status='approved' AND moderator_user_id IS NOT NULL AND moderated_at IS NOT NULL AND published_review_id IS NOT NULL) OR (status='rejected' AND moderator_user_id IS NOT NULL AND moderated_at IS NOT NULL AND published_review_id IS NULL)),
 INDEX public_reviews_moderation_idx(status,created_at,id),
 INDEX public_reviews_rate_limit_idx(ip_hash,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);
    },
    static function (PDO $pdo) use ($empty): void {
        $empty($pdo);
        $pdo->exec('DROP TABLE public_review_submissions');
    },
    $empty,
);
