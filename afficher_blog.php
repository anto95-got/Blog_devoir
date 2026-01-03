<?php
require_once 'config_blog.php';

// 1. On vérifie qu'on a bien un ID dans l'URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id']; // On force en entier pour la sécurité
} else {
    die("Erreur : Aucun article spécifié.");
}

// 2. Récupérer l'article
try {
    $sql = "SELECT * FROM billets_blog WHERE ID = :id";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([':id' => $id]);
    $billet = $stmt->fetch();

    if (!$billet) {
        die("Erreur : Cet article n'existe pas.");
    }
} catch (Exception $e) {
    die("Erreur SQL : " . $e->getMessage());
}

// 3. Récupérer les commentaires liés à cet article
try {
    // On trie par date décroissante (les plus récents en premier)
    $sql_com = "SELECT * FROM commentaires_blog WHERE billet_id = :id ORDER BY date_comment DESC";
    $stmt_com = $bdd->prepare($sql_com);
    $stmt_com->execute([':id' => $id]);
    $commentaires = $stmt_com->fetchAll();
} catch (Exception $e) {
    die("Erreur SQL commentaires : " . $e->getMessage());
}

// 4. On passe tout à Smarty
$smarty->assign('billet', $billet);
$smarty->assign('commentaires', $commentaires);
$smarty->assign('titre_page', $billet['titre']);

$smarty->display('afficher_blog.tpl');
?>