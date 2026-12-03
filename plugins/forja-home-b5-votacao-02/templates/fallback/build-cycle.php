<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
/* B3.2: troca somente o conteúdo dos dois cards; preserva votação e grid. */
$fmb_doom_page = get_page_by_path( 'doutor-destino-dnd-5e-build' );
$cycle_current_url = ( $fmb_doom_page instanceof WP_Post && 'publish' === $fmb_doom_page->post_status && empty( $fmb_doom_page->post_password ) )
    ? get_permalink( $fmb_doom_page->ID ) : home_url( '/builds/' );
$cycle_current_image = FORJA_HOME_B5_URL . 'assets/images/doom-art-05-banner-nivel-18-panorama-v2-aprovada.webp?ver=' . FORJA_HOME_B5_VERSION;
$cycle_next_image = FMB_URL . 'assets/images/voldemort-l17-img1-bffe22434a23.webp?ver=' . FMB_VERSION;
?>
<style id="forja-home-b3-voldemort-crop">
/* Crop R4 aprovado: desce o rosto de Voldemort sem alterar espaçamento. */
.fmb-build-cycle .fmb-cycle-next-media img { object-position: center 0% !important; }
</style>
<section class="fmb-build-cycle" aria-labelledby="fmb-build-cycle-title">
  <div class="fmb-build-cycle-shell">
    <div class="fmb-build-cycle-heading">
      <span class="fmb-build-cycle-eyebrow">DA FORJA PARA A MESA</span>
      <h2 id="fmb-build-cycle-title">Agora, depois e o que vem em seguida.</h2>
    </div>

    <div class="fmb-build-cycle-grid">

      <article class="fmb-cycle-card fmb-cycle-current">
        <a class="fmb-cycle-current-media" href="<?php echo esc_url( $cycle_current_url ); ?>">
          <img src="<?php echo esc_url( $cycle_current_image ); ?>"
               alt="Dr. Destino (Doctor Doom), build de Artífice 3 / Mago 17"
               loading="lazy" decoding="async">
          <span class="fmb-cycle-badge">NOVA BUILD</span>
        </a>
        <div class="fmb-cycle-card-copy">
          <span class="fmb-cycle-kicker">JÁ SAIU DA FORJA</span>
          <h3>Dr. Destino (Doctor Doom)</h3>
          <p>Ciência, armadura e magia arcana: a build de Victor von Doom.</p>
          <a class="fmb-cycle-cta" href="<?php echo esc_url( $cycle_current_url ); ?>">
            Ver build completa <span aria-hidden="true">→</span>
          </a>
        </div>
      </article>

      <article class="fmb-cycle-card fmb-cycle-next">
        <div class="fmb-cycle-next-media">
          <img src="<?php echo esc_url( $cycle_next_image ); ?>"
               alt="Voldemort — Bruxo 1–20, build anterior"
               loading="lazy" decoding="async">
          <span class="fmb-cycle-badge fmb-cycle-badge--next">BUILD ANTERIOR · DISPONÍVEL</span>
        </div>
        <div class="fmb-cycle-card-copy">
          <span class="fmb-cycle-kicker">DO ARQUIVO DA FORJA</span>
          <h3>Voldemort — Bruxo 1–20</h3>
          <p>Controle, ambição e magia sombria em uma progressão completa até o nível 20.</p>
          <a class="fmb-cycle-cta" href="<?php echo esc_url( home_url( '/voldemort-dnd-5e-build-bruxo/' ) ); ?>">
            Ver build completa <span aria-hidden="true">→</span>
          </a>
        </div>
      </article>

      <?php echo $winner_markup; ?>

    </div>
  </div>
</section>
