{extends file="layout.tpl"}

{block name=contenu}

    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4">{$titre_page}</h1>

            {if isset($les_billets) && count($les_billets) > 0}
            
                {foreach from=$les_billets item=billet}
                    <article class="card mb-4 shadow-sm">
                        <div class="card-body">
                            
                            <h2 class="card-title">
                                <a href="afficher_blog.php?id={$billet.ID}" class="text-decoration-none text-dark">
                                    {$billet.titre}
                                </a>
                            </h2>
                            
                            <p class="text-muted">
                                Publié le {$billet.date_billet|date_format:"%d/%m/%Y à %H:%M"} 
                                <span class="badge bg-secondary ms-2">{$billet.categorie}</span>
                            </p>
                            
                            <p class="card-text">{$billet.annonce}</p>
                            
                            <a href="afficher_blog.php?id={$billet.ID}" class="btn btn-primary">Lire la suite &rarr;</a>
                        </div>
                    </article>
                {/foreach}

            {else}
                {* S'il n'y a rien dans la base *}
                <div class="alert alert-info">
                    Aucun article n'a été publié pour le moment. Soyez le premier !
                </div>
            {/if}

        </div>

        <div class="col-md-4">
            <div class="p-4 mb-3 bg-light rounded">
                <h4>À propos</h4>
                <p class="mb-0">Bienvenue sur le Blog de AJANA</p>
                <div class="mt-3">
                    <a href="editer_blog.php" class="btn btn-sm btn-outline-dark">Écrire un article</a>
                </div>
            </div>
        </div>
    </div>

{/block}