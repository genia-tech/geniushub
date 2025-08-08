<?php
// +------------------------------------------------------------------------+
// | @author Steves Tavares
// | @author_url 1:https://comunidade.geniushub.dev
// | @author_url 2: https://clickgd.com
// | @author_email: stevesat@gmail.com
// +------------------------------------------------------------------------+
// | GeniusHub - Plataforma de Rede Social
// | Copyright (c) 2018 WoWonder. All rights reserved.
// +------------------------------------------------------------------------+
$response_data = array(
    'api_status' => 400,
);
if (!empty(Wo_GetUserFromSessionID($_GET['access_token']))) {
	$cookie = Wo_Secure($_GET['access_token']);
	$_SESSION['user_id'] = $cookie;
	setcookie("user_id", $cookie, time() + (10 * 365 * 24 * 60 * 60));
	header("Location: " . Wo_SeoLink('index.php?link1=get_news_feed'));
	exit();
}