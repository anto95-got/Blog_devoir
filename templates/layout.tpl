<!DOCTYPE html>
<html lang="fr" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$titre_page|default:'AJANA BLOG'}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column h-100">

    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="index_blog.php">AJANA BLOG</a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index_blog.php">AJANA BLOG</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="editer_blog.php">Rédiger un article</a>
                        </li>
                        </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-shrink-0">
        <div class="container mt-5">
            
            {if isset($message_succes)}
                <div class="alert alert-success">{$message_succes}</div>
            {/if}
            {if isset($message_erreur)}
                <div class="alert alert-danger">{$message_erreur}</div>
            {/if}

            {block name=contenu}
                <div class="p-5 mb-4 bg-light rounded-3">
                    <div class="container-fluid py-5">
                        <h1 class="display-5 fw-bold">Bienvenue !</h1>
                        <p class="col-md-8 fs-4">Le contenu de la page n'est pas encore chargé.</p>
                    </div>
                </div>
            {/block}
            
        </div>
    </main>

    <footer class="footer mt-auto py-3 bg-light">
        <div class="container text-center">
            <span class="text-muted">&copy; 2026 - Projet de Antony Beljac .</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>