<?php
/**
 * logout.php
 * Détruit la session en cours et redirige vers l'accueil.
 */
require_once 'config.php';

$_SESSION = [];
session_destroy();

header('Location: ../index.php');
exit;
