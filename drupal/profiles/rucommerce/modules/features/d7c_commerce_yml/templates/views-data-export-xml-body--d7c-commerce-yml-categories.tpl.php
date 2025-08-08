<?php
/**
 * @file views-view-table.tpl.php
 * Template to display a view as a table.
 *
 * - $title : The title of this group of rows.  May be empty.
 * - $rows: An array of row items. Each row is an array of content
 *   keyed by field ID.
 * - $header: an array of headers(labels) for fields.
 * - $themed_rows: a array of rows with themed fields.
 * @ingroup views_templates
 */
?>
<?php foreach ($themed_rows as $count => $row): ?>
  <category id="<?php echo $row['tid'] ?>"<?php if (!empty($row['tid_1'])): ?> parentId="<?php echo $row['tid_1'] ?>"<?php endif; ?>><?php echo $row['name'] ?></category>
<?php endforeach; ?>