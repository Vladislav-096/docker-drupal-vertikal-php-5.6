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
  <offer id="<?php echo $row['product_id']; ?>">
    <url>https://vertikal-nn.ru<?php echo $row['path']; ?></url>
    <price><?php echo $row['php']; ?></price>
    <currencyId>RUR</currencyId>
    <categoryId><?php echo $row['field_d7c_commerce_categories']; ?></categoryId>
    <?php if (!empty($row['field_product_images'])): ?>
      <picture>
     <?php print $row['field_product_images'];?>
      </picture>
    <?php endif; ?>
    <?php if (!empty($row['field_d7c_commerce_images'])): ?>
      <picture><?php print $row['field_d7c_commerce_images'];?></picture>
    <?php endif; ?>
     <?php if (!empty($row['field_product_images'])): ?>
      <picture><?php print $row['field_product_images'];?></picture>
    <?php endif; ?>
    <name><?php echo $row['title']; ?></name> 
    <description><![CDATA[ <?php  print ($row['field_d7c_commerce_body']); ?>]]></description>
    <country_of_origin>Россия</country_of_origin>
    <?php if (!empty($row['field_posad_mesto'])) :?>
      <param name="Посадочное место"><?php echo $row['field_posad_mesto']; ?></param>
    <?php endif; ?>
    <?php if (!empty($row['field_gruppa_rosta'])) :?>
      <param name="Группа роста"><?php echo $row['field_gruppa_rosta']; ?></param>
    <?php endif; ?>
     <?php if (!empty($row['field_razmer'])) :?>
      <param name="Размер"><?php echo $row['field_razmer']; ?></param>
    <?php endif; ?>
  </offer>
<?php endforeach; ?>