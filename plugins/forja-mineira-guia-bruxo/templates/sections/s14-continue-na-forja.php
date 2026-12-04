<?php
if (!defined('ABSPATH')) { exit; }
if (!FMWLK_S14::available()) { return; }
$cards = array(
    'invocacoes'=>array('Invocações','Personalize seu estilo de jogo.','Comparar invocações'),
    'magias'=>array('Magias','Escolha suas magias por função e nível.','Comparar magias'),
    'talentos'=>array('Talentos','Compare escolhas e alternativas para sua progressão.','Comparar talentos'),
);
?>
<section class="chapter fmc-pillar-s14" id="continue-na-forja" data-section="S14" data-editorial-only="true" aria-labelledby="fmwlk-s14-title">
  <div class="fmc-s14-head"><span>CONTINUE NA FORJA</span><h2 id="fmwlk-s14-title">Aprofunde suas escolhas</h2><p>Explore os guias especializados para desenvolver seu Bruxo.</p><p><small>Prévia editorial — links ainda não ativados.</small></p></div>
  <div class="fmc-s14-grid">
    <?php foreach (FMWLK_S14::MATRIX as $key) : $card=$cards[$key]; $prefix=FMWLK_URL . 'assets/images/' . $key . '-s14-'; ?>
    <article class="fmc-s14-card" data-node="<?php echo esc_attr($key); ?>">
      <picture class="fmc-s14-art"><source media="(max-width: 680px)" srcset="<?php echo esc_url($prefix . 'compacto-aprovada.webp'); ?>" width="240" height="360"><img src="<?php echo esc_url($prefix . 'desktop-aprovada.webp'); ?>" alt="" width="600" height="200" decoding="async" loading="lazy"></picture>
      <div class="fmc-s14-copy"><h3><?php echo esc_html($card[0]); ?></h3><p><?php echo esc_html($card[1]); ?></p><span class="fmc-s14-cta" aria-disabled="true"><?php echo esc_html($card[2]); ?> →</span></div>
    </article>
    <?php endforeach; ?>
  </div>
</section>
