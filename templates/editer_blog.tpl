{extends file="layout.tpl"}

{block name=contenu}
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Rédiger un nouveau billet</h3>
                </div>
                <div class="card-body">
                    
                    <form action="editer_blog.php" method="post">
                        
                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre du billet :</label>
                            <input type="text" class="form-control" id="titre" name="titre" required>
                        </div>

                        <div class="mb-3">
                            <label for="categorie" class="form-label">Catégorie :</label>
                            <input type="text" class="form-control" id="categorie" name="categorie" placeholder="Ex: PHP, SQL, Vie..." required>
                        </div>

                        <div class="mb-3">
                            <label for="contenu" class="form-label">Contenu :</label>
                            <textarea class="form-control" id="contenu" name="contenu" rows="10" required></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">Publier l'article</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
{/block}