<?php
/* Smarty version 5.7.0, created on 2026-01-03 01:29:54
  from 'file:editer_blog.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_695871129c56f9_38775042',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '16ccb6bae44512b382b97662ca6ddcded64df407' => 
    array (
      0 => 'editer_blog.tpl',
      1 => 1767402882,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_695871129c56f9_38775042 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/Applications/MAMP/htdocs/Blog_devoir/templates';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_639831994695871129be994_50812128', 'contenu');
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "layout.tpl", $_smarty_current_dir);
}
/* {block 'contenu'} */
class Block_639831994695871129be994_50812128 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/Applications/MAMP/htdocs/Blog_devoir/templates';
?>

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
<?php
}
}
/* {/block 'contenu'} */
}
