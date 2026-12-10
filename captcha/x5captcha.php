<?php
include("../res/x5engine.php");
$nameList = array("u3u","tc4","afr","jgl","zpz","ynn","ctw","tht","erm","uh7");
$charList = array("R","8","X","P","2","4","E","Z","6","H");
$cpt = new X5Captcha($nameList, $charList);
//Show Captcha chars
if ($_GET["action"] == "show")
	echo $cpt->showChallenge($_GET['id'] ?? '', $_GET['context'] ?? '');
// End of file x5captcha.php
