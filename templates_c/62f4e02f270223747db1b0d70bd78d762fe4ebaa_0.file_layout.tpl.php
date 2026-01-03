<?php
/* Smarty version 5.7.0, created on 2026-01-03 01:47:10
  from 'file:layout.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.7.0',
  'unifunc' => 'content_6958751e222c03_32148479',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '62f4e02f270223747db1b0d70bd78d762fe4ebaa' => 
    array (
      0 => 'layout.tpl',
      1 => 1767404827,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6958751e222c03_32148479 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/Applications/MAMP/htdocs/Blog_devoir/templates';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, false);
?>
<!DOCTYPE html>
<html lang="fr" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo (($tmp = $_smarty_tpl->getValue('titre_page') ?? null)===null||$tmp==='' ? 'AJANA BLOG' ?? null : $tmp);?>
</title>
    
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
            
            <?php if ((true && ($_smarty_tpl->hasVariable('message_succes') && null !== ($_smarty_tpl->getValue('message_succes') ?? null)))) {?>
                <div class="alert alert-success"><?php echo $_smarty_tpl->getValue('message_succes');?>
</div>
            <?php }?>
            <?php if ((true && ($_smarty_tpl->hasVariable('message_erreur') && null !== ($_smarty_tpl->getValue('message_erreur') ?? null)))) {?>
                <div class="alert alert-danger"><?php echo $_smarty_tpl->getValue('message_erreur');?>
</div>
            <?php }?>

            <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_20641739626958751e21cc96_89849529', 'contenu');
?>

            
        </div>
    </main>

    <footer class="footer mt-auto py-3 bg-light">
        <div class="container text-center">
            <span class="text-muted">&copy; 2026 - Projet de Antony Beljac .</span>
        </div>
    </footer>

    <?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"><?php echo '</script'; ?>
>
</body>
</html><?php }
/* {block 'contenu'} */
class Block_20641739626958751e21cc96_89849529 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/Applications/MAMP/htdocs/Blog_devoir/templates';
?>

                <div class="p-5 mb-4 bg-light rounded-3">
                    <div class="container-fluid py-5">
                        <h1 class="display-5 fw-bold">Bienvenue !</h1>
                        <p class="col-md-8 fs-4">Le contenu de la page n'est pas encore chargé.</p>
                    </div>
                </div>
            <?php
}
}
/* {/block 'contenu'} */
}
