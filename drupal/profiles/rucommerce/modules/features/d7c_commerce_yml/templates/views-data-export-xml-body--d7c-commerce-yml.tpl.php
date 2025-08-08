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
    <offer id="<?php echo $row['product_id'];  ?>" available="true">
      <url><?php echo $row['path']; ?></url>
      <price><?php echo $row['commerce_price'] / 100; ?></price>
      <currencyId>RUR</currencyId>
      <categoryId><?php echo $row['term_node_tid']; ?></categoryId>
      <?php if (!empty($row['field_d7c_commerce_images'])): ?>
      <picture><?php
$matches = array();
if (!empty($row['field_d7c_commerce_images']) && preg_match('/src="(.*\.(jpg|png|jpeg))"/', $row['field_d7c_commerce_images'], $matches)) {
  echo $matches[1];
}
?></picture>
      <?php endif; ?>
      <delivery>true</delivery>
      <name><?php echo $row['title']; ?></name>	
      <vendorCode><?php echo $row['sku']; ?></vendorCode>
      <description><?php echo htmlspecialchars($row['field_d7c_commerce_body']); ?></description>
      <?php if (!empty($offer['article'])) :?>
      <article><?php echo $offer['article']; ?></article>
      <?php endif; ?>
      <?php if (!empty($offer['manufacturer_article'])) :?>
      <manufacturer_article><?php echo $offer['manufacturer_article']; ?></manufacturer_article>
      <?php endif; ?>
    </offer>
<?php endforeach; ?>
