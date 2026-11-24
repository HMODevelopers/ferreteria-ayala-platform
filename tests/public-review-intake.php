<?php
declare(strict_types=1);

use App\Domain\Cms\PublicReviewRules;

$validReview=PublicReviewRules::submission([
    'author'=>'María Cliente',
    'rating'=>'5',
    'body'=>'Encontré el material que necesitaba y la atención fue clara.',
    'consent'=>'1',
    'website'=>'',
    'privacy_version_id'=>'1',
    'operation_key'=>str_repeat('a',48),
]);
check($validReview['rating']===5&&$validReview['author']==='María Cliente','Public review accepts a valid one-to-five-star submission');
foreach([
    ['rating'=>'0','message'=>'zero stars'],
    ['rating'=>'6','message'=>'six stars'],
    ['rating'=>'5','consent'=>'0','message'=>'missing consent'],
    ['rating'=>'5','body'=>'Muy bien','message'=>'short review'],
    ['rating'=>'5','website'=>'spam.example','message'=>'honeypot'],
] as $case){
    $input=['author'=>'Cliente','rating'=>$case['rating'],'body'=>'Una experiencia suficientemente detallada para poder compartirla.','consent'=>$case['consent']??'1','website'=>$case['website']??'','privacy_version_id'=>'1','operation_key'=>str_repeat('b',48)];
    if(isset($case['body']))$input['body']=$case['body'];
    try{PublicReviewRules::submission($input);check(false,'Public review rejected '.$case['message']);}catch(InvalidArgumentException){check(true,'Public review rejects '.$case['message']);}
}
$routes=(string)file_get_contents(dirname(__DIR__).'/config/routes.php');
check(str_contains($routes,"post('/resenas'")&&str_contains($routes,"get('/admin/reviews'")&&str_contains($routes,"post('/admin/reviews/action'"),'Public review intake and moderation routes are registered');
$migration=(string)file_get_contents(dirname(__DIR__).'/database/migrations/20261119120000_create_public_review_submissions.php');
check(str_contains($migration,"DEFAULT 'pending'")&&str_contains($migration,"status IN('pending','approved','rejected')"),'Public reviews default to pending with explicit moderation states');
$service=(string)file_get_contents(dirname(__DIR__).'/app/Application/Services/PublicReviewService.php');
check(str_contains($service,"status='approved'")&&str_contains($service,"INSERT INTO reviews")&&str_contains($service,"status='rejected'"),'Moderation publishes only approved submissions and preserves rejected ones');
$form=(string)file_get_contents(dirname(__DIR__).'/app/Views/components/public/review-form.php');
check(str_contains($form,'data-review-open')&&str_contains($form,'<dialog id="review-dialog"')&&str_contains($form,'data-review-reopen'),'Public review capture uses an accessible modal and reopens after feedback');
$publicJs=(string)file_get_contents(dirname(__DIR__).'/resources/js/components/public-review.js');
$adminJs=(string)file_get_contents(dirname(__DIR__).'/resources/js/components/admin-reviews.js');
check(str_contains($publicJs,"Accept: 'application/json'")&&str_contains($publicJs,'event.preventDefault()'),'Public review submission uses AJAX without a page reload');
check(str_contains($adminJs,"'X-Requested-With': 'XMLHttpRequest'")&&str_contains($adminJs,'window.history.pushState'),'Review moderation filters and actions update asynchronously with browser history');
$reviewsController=(string)file_get_contents(dirname(__DIR__).'/app/Controllers/Admin/ReviewsController.php');
check(str_contains($reviewsController,"'message'=>'La solicitud caducó.")&&str_contains($reviewsController,"],419"),'AJAX moderation returns a JSON error when its CSRF token expires');
check(str_contains($adminJs,'JSON.parse(raw)')&&str_contains($adminJs,'response.status === 419'),'Review moderation safely handles JSON and expired-session responses');
$adminCss=(string)file_get_contents(dirname(__DIR__).'/resources/css/admin.css');
check(str_contains($adminJs,"form.getAttribute('action') || '/admin/reviews/action'"),'Review moderation avoids form action property clobbering by its action field');
check(str_contains($adminCss,'.review-moderation-grid{grid-template-columns:repeat(auto-fit,minmax(min(100%,380px),1fr))'),'Review moderation keeps the original compact responsive card grid');
$cmsController=(string)file_get_contents(dirname(__DIR__).'/app/Controllers/Admin/CmsController.php');
$cmsIndex=(string)file_get_contents(dirname(__DIR__).'/app/Views/admin/cms/index.php');
check(str_contains($cmsController,"query('type')==='reviews'")&&str_contains($cmsController,"redirect('/admin/reviews')"),'Legacy CMS review access redirects to the dedicated moderation module');
check(str_contains($cmsIndex,"if(\$key==='reviews')continue"),'Generic CMS navigation omits testimonials managed by moderation');
