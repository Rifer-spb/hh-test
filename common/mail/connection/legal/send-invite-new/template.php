<?php
$domain = $data['domain'];
$person = $data['person'];
$password = $data['password'];
$loginLink = "$domain/auth/sign-in";
?>
<div>Здравствуйте!</div>
<br/>
<div>Вам было отправлено приглашение с сайта <?= Yii::$app->name ?></div>
<br/>
<div>Ваши данные для входа:</div>
<br/>
<div>Логин: <?=$person->username?></div>
<div>Логин: <?=$password?></div>
<br/>
<div>Ссылка на авторизацию:</div>
<div><a href="<?=$loginLink?>"><?=$loginLink?></a></div>



