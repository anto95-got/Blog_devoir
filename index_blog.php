<?php
// 1. On charge la configuration (connexion BDD + Smarty)
require_once 'config_blog.php';

// 2. Préparation de la requête SQL
// On sélectionne tous les billets, triés du plus récent au plus vieux
$sql = "SELECT * FROM billets_blog ORDER BY date_billet DESC";

// 3. Exécution de la requête
try {
    $stmt = $bdd->query($sql);
    $billets = $stmt->fetchAll(); // On récupère TOUS les résultats dans un tableau
} catch (Exception $e) {
    die("Erreur SQL : " . $e->getMessage());
}

// 4. On donne les données à Smarty
// 'les_billets' est le nom de la variable qu'on utilise dans le fichier .tpl
$smarty->assign('les_billets', $billets);
$smarty->assign('titre_page', 'Accueil - AJANA BLOG ');

// 5. On affiche le template final
$smarty->display('index_blog.tpl');
?>