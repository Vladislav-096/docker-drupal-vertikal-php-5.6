<?php
/**
 * @file
 * Template "remove filter" in the filters block
 *
 * Theme your own "remove filter" sighn here.
 */

?>
 <h3><?php print t('Filter applied') . ':' ?><br /> <strong><?php print t($menuHed->termName); ?></strong>
<a title ="<?php print t('Remove filter') . ': ' . t($menuHed->termName); ?>" href="<?php print $menuHed->linkUrl ?>">
[X]</a>
</h3>
