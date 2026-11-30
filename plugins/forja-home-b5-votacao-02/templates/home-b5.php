<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$latest_posts = get_posts( array(
    'post_type' => 'post', 'post_status' => 'publish',
    'tax_query' => array( array( 'taxonomy' => 'category', 'field' => 'slug', 'terms' => array( 'noticias-dnd', 'noticias-de-warcraft' ), 'operator' => 'IN' ) ),
    'posts_per_page' => 1, 'orderby' => 'date', 'order' => 'DESC',
    'ignore_sticky_posts' => true, 'no_found_rows' => true,
    'suppress_filters' => false,
) );
$latest_post = ! empty( $latest_posts ) ? $latest_posts[0] : null;
$duncan_url = get_permalink( $duncan_post );
?>
<section aria-labelledby="fmb-build-cycle-title" class="fmb-build-cycle" id="builds">
<div class="fmb-build-cycle-shell">
<div class="fmb-build-cycle-heading"><span class="fmb-build-cycle-eyebrow">DA FORJA PARA A MESA</span><h2 id="fmb-build-cycle-title">Agora, depois e o que vem em seguida.</h2></div>
<div class="fmb-build-cycle-grid">
<article class="fmb-cycle-card fmb-cycle-current b5-r7-duncan-current">
<a aria-label="Ver a build completa de Duncan, o Alto" class="fmb-cycle-current-media" href="<?php echo esc_url( $duncan_url ); ?>">
<img alt="Duncan, o Alto, com armadura, espada e o escudo da árvore diante de um castelo; arte aprovada da Forja." decoding="async" height="1402" loading="lazy" src="<?php echo esc_url( FORJA_HOME_B5_URL . 'assets/images/duncan-art-level-09-escudo-arvore-v1-aprovada.webp?ver=' . FORJA_HOME_B5_VERSION ); ?>" width="1122"/>
<span class="fmb-cycle-badge">NOVA BUILD · ELEITO PELA COMUNIDADE</span></a>
<div class="fmb-cycle-card-copy"><span class="fmb-cycle-kicker">DA VOTAÇÃO PARA A FORJA</span><h3>Duncan, o Alto (Dunk)</h3><p>De escudeiro errante a cavaleiro lendário: uma jornada de nível 1 a 20 em D&amp;D 2024.</p><a class="fmb-cycle-cta" href="<?php echo esc_url( $duncan_url ); ?>">Ver build completa <span aria-hidden="true">→</span></a></div>
</article>
<article class="fmb-cycle-card fmb-cycle-next b5-r7-doom-previous">
<a aria-label="Ver a build completa de Dr. Destino (Doctor Doom)" class="fmb-cycle-next-media" href="https://forjamineirad20.com.br/doutor-destino-dnd-5e-build/"><img alt="Dr. Destino em armadura e manto esmeralda conjurando magia arcana; arte aprovada da Forja." decoding="async" loading="lazy" src="<?php echo esc_url( FORJA_HOME_B5_URL . 'assets/images/doom-art-05-banner-nivel-18-panorama-v2-aprovada.webp?ver=' . FORJA_HOME_B5_VERSION ); ?>"/><span class="fmb-cycle-badge fmb-cycle-badge--next">BUILD ANTERIOR · DISPONÍVEL</span></a>
<div class="fmb-cycle-card-copy"><span class="fmb-cycle-kicker">DO ARQUIVO DA FORJA</span><h3>Dr. Destino (Doctor Doom)</h3><p>Ciência, armadura e magia arcana: a build completa de Victor von Doom.</p><a class="fmb-cycle-cta" href="https://forjamineirad20.com.br/doutor-destino-dnd-5e-build/">Ver build completa <span aria-hidden="true">→</span></a></div>
</article>
<aside aria-labelledby="v02-title" class="fmb-cycle-vote fmb-vote02" data-forja-b5-vote="02" data-v02-status-url="<?php echo esc_url( rest_url( 'forja-home-b5/v1/vote' ) ); ?>" data-v02-vote-url="<?php echo esc_url( rest_url( 'forja-home-b5/v1/vote' ) ); ?>" id="votacao-proxima-build">
<div class="v02-head">
<div class="v02-head-copy">
<span class="v02-eyebrow"><span aria-hidden="true" class="v02-ornament">✦</span> FORJA MINEIRA D20 <span aria-hidden="true" class="v02-mini-divider"></span> VOTAÇÃO 02</span>
<h3 id="v02-title">A próxima lenda <em>é escolha sua.</em></h3>
<p>Três universos. Três destinos. <strong>Uma próxima build.</strong> Escolha o personagem que você quer ver ganhar vida em D&amp;D 2024.</p>
</div>
<div class="v02-head-action"><div class="v02-action-stack"><span class="v02-selection-status" id="v02-selection-status">ESCOLHA UM PERSONAGEM</span><button class="v02-submit" disabled="" form="v02-form" id="v02-submit" type="submit"><span id="v02-submit-label">CONFIRMAR MEU VOTO</span><svg aria-hidden="true" height="20" viewbox="0 0 20 20" width="20"><path d="M3 10h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path></svg></button><span class="v02-action-note">PARCIAIS OCULTAS ATÉ O ENCERRAMENTO</span></div><div aria-label="Rodada 02, três candidatos, uma escolha" class="v02-head-seal">
<div class="v02-seal-inner"><span>RODADA</span><strong>02</strong><small>3 CANDIDATOS</small></div>
</div></div></div><p aria-live="polite" class="v02-feedback" hidden="hidden" id="v02-feedback" role="status"></p>
<form autocomplete="off" class="v02-form" id="v02-form">
<fieldset class="v02-fieldset">
<legend class="v02-fieldset-title v02-sr-only">Escolha o próximo personagem da Forja</legend>
<div aria-label="Escolha um dos três personagens" class="v02-grid" role="radiogroup">
<label class="v02-choice v02-link" for="vote-link">
<input id="vote-link" name="v02-character" type="radio" value="Link"/>
<span class="v02-choice-surface">
<span class="v02-art"><img alt="Link com túnica verde, Espada Mestra e Escudo Hyliano em cenário pictórico de Hyrule" decoding="async" height="1448" loading="lazy" src="<?php echo esc_url( FORJA_HOME_B5_URL . 'assets/images/link-art-hero-01-hyrule-v1-aprovada.webp?ver=' . FORJA_HOME_B5_VERSION ); ?>" width="1086"/><span aria-hidden="true" class="v02-art-shadow"></span><span aria-hidden="true" class="v02-corner-index">I</span></span>
<span class="v02-card-content"><span class="v02-universe">THE LEGEND OF ZELDA</span><span class="v02-name">Link</span></span>
</span>
</label>
<label class="v02-choice v02-sauron" for="vote-sauron">
<input id="vote-sauron" name="v02-character" type="radio" value="Sauron"/>
<span class="v02-choice-surface">
<span class="v02-art"><img alt="Sauron com armadura negra e o Um Anel diante de Mordor, em pintura editorial sombria" decoding="async" height="1402" loading="lazy" src="<?php echo esc_url( FORJA_HOME_B5_URL . 'assets/images/sauron-art-hero-01-mordor-v1-aprovada.webp?ver=' . FORJA_HOME_B5_VERSION ); ?>" width="1122"/><span aria-hidden="true" class="v02-art-shadow"></span><span aria-hidden="true" class="v02-corner-index">II</span></span>
<span class="v02-card-content"><span class="v02-universe">O SENHOR DOS ANÉIS</span><span class="v02-name">Sauron</span></span>
</span>
</label>
<label class="v02-choice v02-percy" for="vote-percy">
<input id="vote-percy" name="v02-character" type="radio" value="Percy Jackson"/>
<span class="v02-choice-surface">
<span class="v02-art"><img alt="Percy Jackson com espada de bronze, manto azul e símbolos do mar e de Poseidon ao fundo" decoding="async" height="1402" loading="lazy" src="<?php echo esc_url( FORJA_HOME_B5_URL . 'assets/images/percy-art-hero-01-poseidon-v1-aprovada.webp?ver=' . FORJA_HOME_B5_VERSION ); ?>" width="1122"/><span aria-hidden="true" class="v02-art-shadow"></span><span aria-hidden="true" class="v02-corner-index">III</span></span>
<span class="v02-card-content"><span class="v02-universe">PERCY JACKSON E OS OLIMPIANOS</span><span class="v02-name">Percy Jackson</span></span>
</span>
</label>
</div>
</fieldset>
</form>
</aside>
</div><section aria-labelledby="b5-r7-radar-title" class="b5-r7-radar" id="radar-noticias-home">
<div class="b5-r7-radar-art">
<img alt="Grimório aberto, pergaminhos e mapas em biblioteca gótica, com cidadela nas montanhas: arte oficial do Radar D&amp;D." decoding="async" height="941" loading="lazy" src="<?php echo esc_url( FORJA_HOME_B5_URL . 'assets/images/radar-dnd-semanal-01-aprovada.webp?ver=' . FORJA_HOME_B5_VERSION ); ?>" width="1672"/>
<span class="b5-r7-radar-art-label">O ARQUIVO DAS NOTÍCIAS ARCANAS</span>
</div>
<div class="b5-r7-radar-copy">
<div class="b5-r7-radar-headerline"><span aria-hidden="true" class="b5-r7-radar-spark">✦</span><span>RADAR D&amp;D</span><span aria-hidden="true" class="b5-r7-radar-hairline"></span><span>NOTÍCIAS DA FORJA</span></div>
<h3 id="b5-r7-radar-title">O mundo muda. <em>Sua mesa acompanha.</em></h3>
<p class="b5-r7-radar-intro">Lançamentos, regras e playtests de D&amp;D — com análises em português do que realmente importa para jogadores e mestres.</p>
<?php if ( $latest_post instanceof WP_Post ) : ?>
<div aria-labelledby="b5-r7-latest-label" class="b5-r7-radar-latest">
<div class="b5-r7-radar-latest-meta">
<span id="b5-r7-latest-label">ÚLTIMA NOTÍCIA NO RADAR</span>
<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $latest_post ) ); ?>"><?php echo esc_html( strtoupper( wp_date( 'd M Y', get_post_timestamp( $latest_post ) ) ) ); ?></time>
</div>
<a class="b5-r7-radar-latest-link" href="<?php echo esc_url( get_permalink( $latest_post ) ); ?>"><?php echo esc_html( get_the_title( $latest_post ) ); ?> <span aria-hidden="true">↗</span></a>
</div>
<?php endif; ?>
<div class="b5-r7-radar-actions">
<a class="b5-r7-radar-cta" href="https://forjamineirad20.com.br/radar-dnd/">Explorar o Radar D&amp;D <span aria-hidden="true">→</span></a>
<span class="b5-r7-radar-footnote">Notícias · Playtests · Regras de mesa</span>
</div>
</div>
</section></div></section>
