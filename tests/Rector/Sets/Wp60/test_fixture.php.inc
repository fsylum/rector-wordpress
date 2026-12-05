<?php

$test = image_attachment_fields_to_save(['foo'], ['bar']);
$filtered = _filter_query_attachment_filenames($clauses);

wp_add_iframed_editor_assets_html();

?>
-----
<?php

$test = ['foo'];
$filtered = $clauses;

?>
