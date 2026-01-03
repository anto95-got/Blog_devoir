<?php
/* Smarty version 5.7.0, created on 2026-01-03 01:45:01
  from 'file:index_blog.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_6958749db2bdc6_87054758',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '76d3d86a417f3a9355537e7e21444f7bd7167e81' => 
    array (
      0 => 'index_blog.tpl',
      1 => 1767404693,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6958749db2bdc6_87054758 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/Applications/MAMP/htdocs/Blog_devoir/templates';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_15120519906958749db05f33_69334543', 'contenu');
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "layout.tpl", $_smarty_current_dir);
}
/* {block 'contenu'} */
class Block_15120519906958749db05f33_69334543 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/Applications/MAMP/htdocs/Blog_devoir/templates';
?>


    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4"><?php echo $_smarty_tpl->getValue('titre_page');?>
</h1>

                        <?php if ((true && ($_smarty_tpl->hasVariable('les_billets') && null !== ($_smarty_tpl->getValue('les_billets') ?? null))) && $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('les_billets')) > 0) {?>
            
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('les_billets'), 'billet');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('billet')->value) {
$foreach0DoElse = false;
?>
                    <article class="card mb-4 shadow-sm">
                        <div class="card-body">
                            
                            <h2 class="card-title">
                                <a href="afficher_blog.php?id=<?php echo $_smarty_tpl->getValue('billet')['ID'];?>
" class="text-decoration-none text-dark">
                                    <?php echo $_smarty_tpl->getValue('billet')['titre'];?>

                                </a>
                            </h2>
                            
                            <p class="text-muted">
                                Publié le <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('billet')['date_billet'],"%d/%m/%Y à %H:%M");?>
 
                                <span class="badge bg-secondary ms-2"><?php echo $_smarty_tpl->getValue('billet')['categorie'];?>
</span>
                            </p>
                            
                            <p class="card-text"><?php echo $_smarty_tpl->getValue('billet')['annonce'];?>
</p>
                            
                            <a href="afficher_blog.php?id=<?php echo $_smarty_tpl->getValue('billet')['ID'];?>
" class="btn btn-primary">Lire la suite &rarr;</a>
                        </div>
                    </article>
                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

            <?php } else { ?>
                                <div class="alert alert-info">
                    Aucun article n'a été publié pour le moment. Soyez le premier !
                </div>
            <?php }?>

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

<?php
}
}
/* {/block 'contenu'} */
}
