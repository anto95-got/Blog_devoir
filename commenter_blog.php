<?php
require_once 'config_blog.php';

// On vérifie que le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Récupération des données du formulaire
    // On utilise intval pour sécuriser l'ID (ça doit être un nombre)
    $billet_id = intval($_POST['billet_id']);
    $nom = trim($_POST['nom']);
    $comment = trim($_POST['comment']);

    // 2. Vérification que tout est rempli
    if (!empty($billet_id) && !empty($nom) && !empty($comment)) {
        
        try {
            // 3. Insertion dans la base (Requête préparée pour la sécurité)
            $sql = "INSERT INTO commentaires_blog (billet_id, nom, comment, date_comment) 
                    VALUES (:billet_id, :nom, :comment, NOW())";
            
            $stmt = $bdd->prepare($sql);
            $stmt->execute([
                ':billet_id' => $billet_id,
                ':nom'       => $nom,
                ':comment'   => $comment
            ]);

            // 4. Succès : On redirige l'utilisateur vers l'article
            // header('Location: ...') sert à changer de page automatiquement
            header("Location: afficher_blog.php?id=" . $billet_id);
            exit();

        } catch (Exception $e) {
            // C'est ICI que le Trigger "Anti-Gros-Mots" va se déclencher !
            // Si le trigger bloque, MySQL renvoie une erreur code 45000
            
            $message = "Erreur lors de l'envoi du commentaire.";
            
            // On affiche l'erreur brute pour que tu voies si ton Trigger marche
            echo "<h1>Oups !</h1>";
            echo "<p>" . $e->getMessage() . "</p>";
            echo "<a href='afficher_blog.php?id=$billet_id'>Retour à l'article</a>";
            exit();
        }
        
    } else {
        // Si un champ est vide
        die("Erreur : Tous les champs sont obligatoires. <a href='javascript:history.back()'>Retour</a>");
    }
} else {
    // Si on essaie d'ouvrir ce fichier sans passer par le formulaire
    header("Location: index_blog.php");
    exit();
}
?>