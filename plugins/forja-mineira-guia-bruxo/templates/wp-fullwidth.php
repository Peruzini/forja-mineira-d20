<?php
if (!defined('ABSPATH') || !FMWLK_Integration::selected()) { exit; }
// Classic theme owns the site shell. No duplicate theme page title or nested main.
// the_content preserves normal WP filters and the existing guarded shortcode.
get_header();
?>
<?php
// Forja's classic page shell uses #conteudo; keep the global skip-link destination.
// Other classic themes may already open a main landmark in header.php.
$forja_shell = 'forja-mineira-d20' === get_stylesheet();
if ($forja_shell) { echo '<main id="conteudo" tabindex="-1" class="fmwlk-host-page">'; }
else { echo '<div class="fmwlk-host-page">'; }
while (have_posts()) { the_post(); the_content(); }
echo $forja_shell ? '</main>' : '</div>';
?>
<?php get_footer(); ?>
