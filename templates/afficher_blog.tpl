{extends file="layout.tpl"}

{block name=contenu}

    <article class="mb-5">
        <h1 class="display-4">{$billet.titre}</h1>
        <p class="text-muted">
            Publié le {$billet.date_billet|date_format:"%d/%m/%Y à %H:%M"} 
            <span class="badge bg-info text-dark">{$billet.categorie}</span>
        </p>
        <hr>
        <div class="fs-5">
            {$billet.contenu|nl2br}
        </div>
    </article>

    <section class="mt-5">
        <h3>Commentaires ({$commentaires|count})</h3>
        
        {if $commentaires}
            {foreach from=$commentaires item=com}
                <div class="card mb-3 bg-light">
                    <div class="card-body">
                        <h5 class="card-title">{$com.nom} <small class="text-muted fs-6">- {$com.date_comment|date_format:"%d/%m/%Y %H:%M"}</small></h5>
                        <p class="card-text">{$com.comment|nl2br}</p>
                    </div>
                </div>
            {/foreach}
        {else}
            <p class="text-muted">Aucun commentaire pour l'instant. Soyez le premier !</p>
        {/if}
    </section>

    <section class="mt-5 mb-5 p-4 border rounded">
        <h4>Laisser un commentaire</h4>
        <form action="commenter_blog.php" method="post">
            <input type="hidden" name="billet_id" value={$billet.ID}>
            
            <div class="mb-3">
                <label for="nom" class="form-label">Votre Nom :</label>
                <input type="text" class="form-control" name="nom" required>
            </div>
            
            <div class="mb-3">
                <label for="comment" class="form-label">Votre Message :</label>
                <textarea class="form-control" name="comment" rows="3" required></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </section>

{/block}