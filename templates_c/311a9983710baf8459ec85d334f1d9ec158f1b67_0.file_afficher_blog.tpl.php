<?php
/* Smarty version 5.7.0, created on 2026-01-03 01:40:08
  from 'file:afficher_blog.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_69587378e6fdb3_13271504',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '311a9983710baf8459ec85d334f1d9ec158f1b67' => 
    array (
      0 => 'afficher_blog.tpl',
      1 => 1767404387,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_69587378e6fdb3_13271504 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/Applications/MAMP/htdocs/Blog_devoir/templates';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_197283730469587378e363e8_61580091', 'contenu');
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "layout.tpl", $_smarty_current_dir);
}
/* {block 'contenu'} */
class Block_197283730469587378e363e8_61580091 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/Applications/MAMP/htdocs/Blog_devoir/templates';
?>


    <article class="mb-5">
        <h1 class="display-4"><?php echo $_smarty_tpl->getValue('billet')['titre'];?>
</h1>
        <p class="text-muted">
            Publié le <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('billet')['date_billet'],"%d/%m/%Y à %H:%M");?>
 
            <span class="badge bg-info text-dark"><?php echo $_smarty_tpl->getValue('billet')['categorie'];?>
</span>
        </p>
        <hr>
        <div class="fs-5">
            <?php echo nl2br((string) $_smarty_tpl->getValue('billet')['contenu'], (bool) 1);?>

        </div>
    </article>

    <section class="mt-5">
        <h3>Commentaires (<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('commentaires'));?>
)</h3>
        
        <?php if ($_smarty_tpl->getValue('commentaires')) {?>
            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('commentaires'), 'com');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('com')->value) {
$foreach0DoElse = false;
?>
                <div class="card mb-3 bg-light">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $_smarty_tpl->getValue('com')['nom'];?>
 <small class="text-muted fs-6">- <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('com')['date_comment'],"%d/%m/%Y %H:%M");?>
</small></h5>
                        <p class="card-text"><?php echo nl2br((string) $_smarty_tpl->getValue('com')['comment'], (bool) 1);?>
</p>
                    </div>
                </div>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        <?php } else { ?>
            <p class="text-muted">Aucun commentaire pour l'instant. Soyez le premier !</p>
        <?php }?>
    </section>

    <section class="mt-5 mb-5 p-4 border rounded">
        <h4>Laisser un commentaire</h4>
        <form action="commenter_blog.php" method="post">
            <input type="hidden" name="billet_id" value=<?php echo $_smarty_tpl->getValue('billet')['ID'];?>
>
            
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

<?php
}
}
/* {/block 'contenu'} */
}
