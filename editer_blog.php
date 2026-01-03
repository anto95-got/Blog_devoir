<?php
require_once 'config_blog.php';

// On initialise les messages à vide
$message_succes = null;
$message_erreur = null;

// Vérifie si le formulaire a été soumis (Méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Récupération et nettoyage des données
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $categorie = trim($_POST['categorie']);

    // 2. Création automatique de l'annonce (le résumé)
    // On prend les 150 premiers caractères du contenu pour faire l'annonce
    $annonce = substr($contenu, 0, 150) . '...'; 

    // 3. Vérification basique
    if (!empty($titre) && !empty($contenu)) {
        try {
            // 4. Insertion SQL sécurisée (Requête préparée)
            $sql = "INSERT INTO billets_blog (titre, contenu, annonce, categorie, date_billet) 
                    VALUES (:titre, :contenu, :annonce, :categorie, NOW())";
            
            $stmt = $bdd->prepare($sql);
            $stmt->execute([
                ':titre' => $titre,
                ':contenu' => $contenu,
                ':annonce' => $annonce,
                ':categorie' => $categorie
            ]);

            $message_succes = "Votre article a été publié avec succès !";
            
        } catch (Exception $e) {
            $message_erreur = "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    } else {
        $message_erreur = "Veuillez remplir tous les champs.";
    }
}

// 5. On passe les messages à Smarty pour qu'il les affiche
if ($message_succes) $smarty->assign('message_succes', $message_succes);
if ($message_erreur) $smarty->assign('message_erreur', $message_erreur);

$smarty->assign('titre_page', 'Rédaction');
$smarty->display('editer_blog.tpl');
?>