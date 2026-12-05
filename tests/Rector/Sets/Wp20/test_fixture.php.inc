<?php

create_user('foo', 'bar', 'baz');
current_user_can(8);
current_user_can('edit_posts');
user_can($user, 10);
author_can($post, '5');
current_user_can_for_site(2, 1);
user_can_for_site($user, 2, 0);
(new WP_User(1))->has_cap(10);

?>
-----
<?php

wp_create_user('foo', 'bar', 'baz');
current_user_can('level_8');
current_user_can('edit_posts');
user_can($user, 'level_10');
author_can($post, 'level_5');
current_user_can_for_site(2, 'level_1');
user_can_for_site($user, 2, 'level_0');
(new WP_User(1))->has_cap('level_10');

?>
