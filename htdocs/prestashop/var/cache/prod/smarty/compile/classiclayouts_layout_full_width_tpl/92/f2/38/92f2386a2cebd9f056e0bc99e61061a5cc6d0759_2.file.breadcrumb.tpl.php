<?php
/* Smarty version 4.5.5, created on 2026-06-12 12:02:26
  from '/var/www/html/prestashop/themes/classic/templates/_partials/breadcrumb.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a2c3ba2e356f1_75198827',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '92f2386a2cebd9f056e0bc99e61061a5cc6d0759' => 
    array (
      0 => '/var/www/html/prestashop/themes/classic/templates/_partials/breadcrumb.tpl',
      1 => 1781283017,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a2c3ba2e356f1_75198827 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
?>
<nav data-depth="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['breadcrumb']->value['count']), ENT_QUOTES, 'UTF-8');?>
" class="breadcrumb">
  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_348758796a2c3ba2e344b1_86210536', 'breadcrumb_list');
?>

</nav>
<?php }
/* {block 'breadcrumb_item'} */
class Block_960664166a2c3ba2e34af1_24294853 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

            <li>
              <?php if (!(isset($_smarty_tpl->tpl_vars['__smarty_foreach_breadcrumb']->value['last']) ? $_smarty_tpl->tpl_vars['__smarty_foreach_breadcrumb']->value['last'] : null)) {?>
                <a href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['path']->value['url']), ENT_QUOTES, 'UTF-8');?>
"><span><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['path']->value['title']), ENT_QUOTES, 'UTF-8');?>
</span></a>
              <?php } else { ?>
                <span><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['path']->value['title']), ENT_QUOTES, 'UTF-8');?>
</span>
              <?php }?>
            </li>
          <?php
}
}
/* {/block 'breadcrumb_item'} */
/* {block 'breadcrumb_items'} */
class Block_877617916a2c3ba2e345f8_32337268 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['breadcrumb']->value['links'], 'path', false, NULL, 'breadcrumb', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$_smarty_tpl->tpl_vars['path']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['path']->value) {
$_smarty_tpl->tpl_vars['path']->do_else = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_breadcrumb']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_breadcrumb']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_breadcrumb']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_breadcrumb']->value['total'];
?>
          <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_960664166a2c3ba2e34af1_24294853', 'breadcrumb_item', $this->tplIndex);
?>

        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
      <?php
}
}
/* {/block 'breadcrumb_items'} */
/* {block 'breadcrumb_list'} */
class Block_348758796a2c3ba2e344b1_86210536 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'breadcrumb_list' => 
  array (
    0 => 'Block_348758796a2c3ba2e344b1_86210536',
  ),
  'breadcrumb_items' => 
  array (
    0 => 'Block_877617916a2c3ba2e345f8_32337268',
  ),
  'breadcrumb_item' => 
  array (
    0 => 'Block_960664166a2c3ba2e34af1_24294853',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <ol>
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_877617916a2c3ba2e345f8_32337268', 'breadcrumb_items', $this->tplIndex);
?>

    </ol>
  <?php
}
}
/* {/block 'breadcrumb_list'} */
}
