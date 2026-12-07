<?php
$domain = $data['domain'];
$link = "$domain/legal/setting/workers";
?>
<div>Здравствуйте!</div>
<br/>
<div>Вам было отправлено приглашение с сайта <?= Yii::$app->name ?></div>
<br/>
<div>Для просмотра приглашения, перейдите по ссылке:</div>
<div><a href="<?=$link?>"><?=$link?></a></div>

