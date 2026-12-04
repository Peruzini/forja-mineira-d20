<?php
if (!defined('ABSPATH') || !FMWLK_Integration::selected()) { exit; }
// Classic theme owns the site shell. No duplicate theme page title or nested main.
// the_content preserves normal WP filters and the existing guarded shortcode.
get_header();
?>
<div class="fmwlk-host-page">
<?php while (have_posts()) { the_post(); the_content(); } ?>
</div>
<?php get_footer(); ?>
