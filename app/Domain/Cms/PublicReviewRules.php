<?php
declare(strict_types=1);

namespace App\Domain\Cms;

final class PublicReviewRules
{
    public static function submission(array $input): array
    {
        $author = CmsRules::text($input['author'] ?? '', 120, true);
        $body = CmsRules::text($input['body'] ?? '', 1200, true);
        if ((int) preg_match_all('/./us', $body) < 20) throw new \InvalidArgumentException('Cuéntanos un poco más; la reseña debe tener al menos 20 caracteres.');
        $rating = filter_var($input['rating'] ?? null, FILTER_VALIDATE_INT);
        if ($rating === false || $rating < 1 || $rating > 5) throw new \InvalidArgumentException('Selecciona una calificación de 1 a 5 estrellas.');
        if (($input['consent'] ?? '') !== '1') throw new \InvalidArgumentException('Necesitamos tu autorización para revisar y, en su caso, publicar la reseña.');
        if (trim((string) ($input['website'] ?? '')) !== '') throw new \InvalidArgumentException('No pudimos validar el envío.');
        $privacy = filter_var($input['privacy_version_id'] ?? null, FILTER_VALIDATE_INT);
        if ($privacy === false || $privacy < 1) throw new \InvalidArgumentException('Actualiza el formulario para confirmar el aviso de privacidad vigente.');
        $key = (string) ($input['operation_key'] ?? '');
        if (!preg_match('/^[a-f0-9]{48}$/D', $key)) throw new \InvalidArgumentException('Actualiza el formulario antes de enviarlo.');
        return ['author'=>$author,'rating'=>$rating,'body'=>$body,'privacy_version_id'=>$privacy,'operation_key'=>$key];
    }
}
