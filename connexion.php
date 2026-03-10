<?php
// 1. On force l'affichage des erreurs pour voir ce qui bloque
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. On définit les variables manuellement pour tester (sans passer par $_ENV)
$host   = 'mysql-borde.alwaysdata.net';
$bdd    = 'borde_gestionformation';
$user   = 'borde';
$passwd = 'Remy2009@#34B';

try {
    $cnn = new PDO("mysql:host=$host;dbname=$bdd;charset=utf8", $user, $passwd, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch(PDOException $e) {
    die('Erreur de connexion PDO : ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>