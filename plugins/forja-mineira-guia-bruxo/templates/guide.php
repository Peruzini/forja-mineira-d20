<?php
if (!defined('ABSPATH')) { exit; }
?>
<div class="fmwlk-guide" id="preview" data-fmwlk-root data-baseline="<?php echo esc_attr($contract['baseline']); ?>" data-fmwlk-stage="09D" data-fmwlk-assets="<?php echo esc_url(FMWLK_URL . 'assets/images/'); ?>">
  <a class="h7-skip" href="#conteudo-principal">Pular para o conteúdo do guia</a>
  <?php require FMWLK_PATH . 'templates/hero.php'; ?>
  <?php require FMWLK_PATH . 'templates/factbar.php'; ?>
  <?php require FMWLK_PATH . 'templates/index-access.php'; ?>
  <div class="layout">
    <?php require FMWLK_PATH . 'templates/navigation.php'; ?>
    <div class="content" id="conteudo-principal" tabindex="-1">
    <?php require FMWLK_PATH . 'templates/sections/s01-visao-geral.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s02-estilos.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s03-criacao.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s04-progressao.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s05-mecanicas.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s06-patronos.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s07-magias.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s08-invocacoes.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s09-talentos.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s10-equipamentos.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s11-como-jogar.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s12-multiclasse.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s13-blueprints.php'; ?>
    <?php if (FMWLK_S14::available()) { require FMWLK_PATH . 'templates/sections/s14-continue-na-forja.php'; } ?>
    <?php require FMWLK_PATH . 'templates/sections/s15-faq.php'; ?>
    <?php require FMWLK_PATH . 'templates/sections/s16-referencias.php'; ?>
    </div>
  </div>
  <footer class="scope" id="escopo"><strong>R25-08E — integração 09D.</strong> Consulta editorial restrita; artes e interações integradas; validação técnica em curso. S14 sem ativação pública. C09 adiado. Não constitui homologação normativa. <a href="#indice">Voltar ao índice</a></footer>
</div>
