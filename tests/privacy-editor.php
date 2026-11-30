<?php
declare(strict_types=1);

$privacyFixture=['csrf'=>'test-token','error'=>null,'current'=>['id'=>42,'title'=>'Aviso vigente','body'=>'Texto vigente'],'values'=>['title'=>'Aviso vigente','body'=>'Texto vigente']];
$privacyHtml=App\Core\View::partial('admin/cms/privacy',$privacyFixture);
check(str_contains($privacyHtml,'action="/admin/privacy"')&&str_contains($privacyHtml,'name="expected_version" value="42"'),'Privacy editor submits the current notice identifier');
check(str_contains($privacyHtml,'/legal?document=privacy')&&str_contains($privacyHtml,'Vista previa del aviso vigente'),'Privacy editor links and previews the published notice');
$privacyFixture['values']=['title'=>'<script>alert(1)</script>','body'=>'<img src=x onerror=alert(1)>','expected_version'=>'41'];
$privacyFixture['error']='El aviso cambió';
$privacyHtml=App\Core\View::partial('admin/cms/privacy',$privacyFixture);
check(!str_contains($privacyHtml,'<script>')&&!str_contains($privacyHtml,'<img src=x'),'Privacy editor escapes retained input');
check(str_contains($privacyHtml,'name="expected_version" value="41"')&&str_contains($privacyHtml,'El aviso cambió'),'Privacy editor retains stale version and shows validation errors');
