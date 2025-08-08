<?php
// +------------------------------------------------------------------------+
// | @author Steves Tavares
// | @author_url 1:https://comunidade.geniushub.dev
// | @author_url 2: https://clickgd.com
// | @author_email: stevesat@gmail.com
// +------------------------------------------------------------------------+
// | GeniusHub - Plataforma de Rede Social
// | Copyright (c) 2016 WoWonder. All rights reserved.
// +------------------------------------------------------------------------+
require 'assets/libraries/PHPMailer-Master/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer;
