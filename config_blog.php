<?php
// 1. Démarrage de session (utile si on veut gérer la connexion admin plus tard)
session_start();

// 2. Configuration de la Base de Données (PDO)
// Remplacez 'root' et '' par vos vrais login/pass
$host = 'mysql-fleetmanager.alwaysdata.net';
$dbname = 'fleetmanager_blog'; // Le nom de votre base créée à l'étape SQL
$username = '444918'; 
$password = 'Tony95100*';

try {
    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Active les erreurs SQL pour qu'on les voie pendant le développement
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Par défaut, on récupère les résultats sous forme de tableau associatif
    $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // if ($bdd) {
    //     die("connecté");
    // } // essaie de connexion 
} catch (Exception $e) {
    die('Erreur de connexion BDD : ' . $e->getMessage());
}

// 3. Configuration de Smarty
// Assurez-vous d'avoir téléchargé Smarty et mis le dossier 'libs' dans votre projet
require_once('libs/Smarty.class.php');

$smarty = new \Smarty\Smarty();

// On indique à Smarty où sont les dossiers
$smarty->setTemplateDir('templates/');
$smarty->setCompileDir('templates_c/');
$smarty->setConfigDir('configs/');
$smarty->setCacheDir('cache/');

// Petite sécurité XSS globale (optionnel mais recommandé)
// Cela évite d'avoir à faire |escape partout dans les templates
// $smarty->escape_html = true; 
?>