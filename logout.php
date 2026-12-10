<?php
session_start();

// Dzēšam visus sesijas datus
$_SESSION = [];

// Iznīcinām sesiju
session_destroy();

// Atgriežamies pieslēgšanās lapā
header("Location: login.php");
exit;