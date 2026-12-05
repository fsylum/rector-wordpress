<?php

echo _c('Draft|post status', 'my-plugin');
echo translate_with_context('Draft|post status');
echo _nc('One item|items', 'Many items|items', $count, 'my-plugin');

?>
-----
<?php

echo before_last_bar(translate('Draft|post status', 'my-plugin'));
echo before_last_bar(translate('Draft|post status'));
echo before_last_bar(_n('One item|items', 'Many items|items', $count, 'my-plugin'));

?>
