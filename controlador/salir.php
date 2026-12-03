<?php
	session_start();
	unset($_SESSION["misesion"]);
	session_destroy();
?>