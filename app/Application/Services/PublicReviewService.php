<?php
declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Exceptions\OperationConflict;
use App\Core\Persistence\Connection;
use App\Domain\Cms\PublicReviewRules;
use App\Infrastructure\Persistence\{PdoAccessRepository, PdoAuditRepository, PdoCmsRepository};

final class PublicReviewService
{
    public const MIGRATION = '20261119120000_create_public_review_submissions';

    public function __construct(private readonly PdoCmsRepository $repo, private readonly Connection $connection) {}

    public function installed(): bool
    {
        return $this->repo->one('SELECT id FROM schema_migrations WHERE id=?', [self::MIGRATION]) !== null;
    }

    public function submit(array $input, string $ipHash): int
    {
        $data = PublicReviewRules::submission($input);
        if (!preg_match('/^[a-f0-9]{64}$/D', $ipHash)) throw new \InvalidArgumentException('No pudimos validar el envío.');
        $hash = hash('sha256', json_encode([$data['author'],$data['rating'],$data['body'],$data['privacy_version_id']], JSON_THROW_ON_ERROR));
        return $this->connection->transaction(function () use ($data, $ipHash, $hash): int {
            $existing = $this->repo->one('SELECT id,request_hash FROM public_review_submissions WHERE operation_key=? FOR UPDATE', [$data['operation_key']]);
            if ($existing) {
                if (!hash_equals($existing['request_hash'], $hash)) throw new OperationConflict('Este formulario ya se utilizó con otros datos. Actualiza la página.');
                return (int) $existing['id'];
            }
            // Serialize with legal publication, as the quotation form does, and
            // bind consent to the notice currently shown to visitors.
            $this->repo->one("SELECT id FROM legal_documents WHERE code='privacy' FOR UPDATE");
            $legal = $this->repo->legal('privacy');
            if (!$legal || (int) $legal['id'] !== $data['privacy_version_id']) throw new OperationConflict('El aviso de privacidad cambió. Actualiza la página antes de enviar tu reseña.');
            $recent = (int) $this->repo->query('SELECT COUNT(*) FROM public_review_submissions WHERE ip_hash=? AND created_at>=UTC_TIMESTAMP(6)-INTERVAL 1 HOUR', [$ipHash])->fetchColumn();
            if ($recent >= 3) throw new OperationConflict('Recibimos varios envíos recientes. Intenta nuevamente más tarde.');
            $this->repo->query('INSERT INTO public_review_submissions(operation_key,request_hash,author,rating,body,privacy_version_id,consent_at,ip_hash) VALUES(?,?,?,?,?,?,UTC_TIMESTAMP(6),?)', [$data['operation_key'],$hash,$data['author'],$data['rating'],$data['body'],$data['privacy_version_id'],$ipHash]);
            return $this->repo->insertedId();
        });
    }

    public function listing(string $status, int $offset): array
    {
        if (!in_array($status, ['pending','approved','rejected','all'], true)) $status = 'pending';
        $where = $status === 'all' ? '' : ' WHERE s.status=?';
        $params = $status === 'all' ? [] : [$status];
        return $this->repo->query('SELECT s.*,u.display_name moderator_name FROM public_review_submissions s LEFT JOIN users u ON u.id=s.moderator_user_id'.$where.' ORDER BY s.created_at DESC,s.id DESC LIMIT 26 OFFSET '.max(0,min(100000,$offset)), $params)->fetchAll();
    }

    public function counts(): array
    {
        $counts=['pending'=>0,'approved'=>0,'rejected'=>0];
        foreach ($this->repo->query('SELECT status,COUNT(*) total FROM public_review_submissions GROUP BY status')->fetchAll() as $row) $counts[$row['status']] = (int) $row['total'];
        return $counts;
    }

    public function moderate(int $id, int $lockVersion, string $action, int $actor): void
    {
        if (!in_array($action, ['approve','reject'], true)) throw new \InvalidArgumentException('Acción de moderación inválida.');
        if (!(new PdoAccessRepository($this->connection))->hasPermission($actor, 'cms.publish', null)) throw new OperationConflict('No tienes permiso para publicar o rechazar reseñas.');
        $this->connection->transaction(function () use ($id,$lockVersion,$action,$actor): void {
            $row=$this->repo->one('SELECT * FROM public_review_submissions WHERE id=? FOR UPDATE',[$id]);
            if (!$row) throw new OperationConflict('La reseña ya no está disponible.');
            if ($row['status']!=='pending' || (int)$row['lock_version']!==$lockVersion) throw new OperationConflict('La reseña ya fue moderada o cambió en otra sesión.');
            if ($action==='approve') {
                $slug='resena-cliente-'.$id;
                $fields=json_encode(['author'=>$row['author'],'rating'=>(int)$row['rating']],JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);
                $this->repo->query("INSERT INTO reviews(slug,title,body,fields_json,seo_title,seo_description,display_order,status,publish_at,created_by,updated_by) VALUES(?,?,?,?,?,?,0,'published',UTC_TIMESTAMP(6),?,?)",[$slug,'Reseña de '.$row['author'],$row['body'],$fields,'','',$actor,$actor]);
                $reviewId=$this->repo->insertedId();$saved=$this->repo->content('reviews',$reviewId);
                $this->repo->query('INSERT INTO page_revisions(content_type,content_id,version_number,snapshot_json,actor_user_id) VALUES(?,?,?,?,?)',['reviews',$reviewId,$saved['lock_version'],json_encode($saved,JSON_THROW_ON_ERROR),$actor]);
                $this->repo->query("UPDATE public_review_submissions SET status='approved',published_review_id=?,moderator_user_id=?,moderated_at=UTC_TIMESTAMP(6),lock_version=lock_version+1 WHERE id=?",[$reviewId,$actor,$id]);
            } else {
                $this->repo->query("UPDATE public_review_submissions SET status='rejected',moderator_user_id=?,moderated_at=UTC_TIMESTAMP(6),lock_version=lock_version+1 WHERE id=?",[$actor,$id]);
            }
            (new PdoAuditRepository($this->connection))->record($actor,'public_review.'.($action==='approve'?'approve':'reject'),'public_review_submission',$id,null,'success');
        });
    }
}
