<?php

$class1 = new Custom_Image_Header;
$class2 = new WP_Site_Icon;

$class1->create_attachment_object('foo', 1);
$class2->create_attachment_object('foo', 1);

block_core_query_ensure_interactivity_dependency();
block_core_file_ensure_interactivity_dependency();
block_core_image_ensure_interactivity_dependency();
$changes = inject_ignored_hooked_blocks_metadata_attributes($changes, $request);

?>
-----
<?php

$class1 = new Custom_Image_Header;
$class2 = new WP_Site_Icon;

wp_copy_parent_attachment_properties('foo', 1, 'custom-header');
wp_copy_parent_attachment_properties('foo', 1, 'site-icon');
$changes = inject_ignored_hooked_blocks_metadata_attributes($changes);

?>
