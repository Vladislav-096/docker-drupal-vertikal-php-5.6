<?php print '<?xml version="1.0" encoding="UTF-8" ?>'; ?>
<yml_catalog date="<?php echo date('Y-m-d h:i'); ?>">
<shop>
  <name><?php echo variable_get('site_name', 'Drupal'); ?></name>
  <company><?php echo variable_get('site_name', 'Drupal'); ?></company>
  <url><?php echo $GLOBALS['base_url']; ?></url>
  <currencies><currency id="RUR" rate="1"/></currencies>
    <categories>

    <?php    
        $name = 'd7c_commerce_categories';
        $myvoc = taxonomy_vocabulary_machine_name_load($name);
        $tree = taxonomy_get_tree($myvoc->vid);

        foreach ($tree as $term){
            //if($term->status!=0)  
                if($parent = taxonomy_get_parents($term->tid)){
                    $parent = reset($parent);
                }
                ?>
                <category id="<?php print $term->tid; ?>" <?php if(isset($parent) && !empty($parent)) print 'parentId="'.$parent->tid.'"'; ?>><?php print $term->name;?></category>
        <?php } ?>
    </categories>
  <offers>