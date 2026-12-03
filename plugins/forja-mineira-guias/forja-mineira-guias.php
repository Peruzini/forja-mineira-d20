<?php
/**
 * Plugin Name: Forja Mineira D20 — Guias
 * Description: Guias editoriais e Hub de Guias da Forja Mineira D20.
 * Version: 1.2.8
 * Author: Forja Mineira D20
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'FMG_VERSION', '1.2.8' );
define( 'FMG_PATH', plugin_dir_path( __FILE__ ) );
define( 'FMG_URL', plugin_dir_url( __FILE__ ) );

function fmg_page_has_shortcode( $shortcode ) {
    if ( ! is_singular() ) {
        return false;
    }

    global $post;
    return $post && has_shortcode( $post->post_content, $shortcode );
}

function fmg_has_warlock_items_guide() {
    return fmg_page_has_shortcode( 'forja_guia_itens_bruxo_1_5' );
}

function fmg_has_guides_hub() {
    return fmg_page_has_shortcode( 'forja_guias_hub' );
}

function fmg_find_page_by_shortcode( $shortcode, $fallback = '' ) {
    global $wpdb;

    $needle = '%[' . $wpdb->esc_like( $shortcode ) . '%';
    $page_id = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT ID
             FROM {$wpdb->posts}
             WHERE post_type = 'page'
               AND post_status = 'publish'
               AND post_content LIKE %s
             ORDER BY post_modified_gmt DESC
             LIMIT 1",
            $needle
        )
    );

    if ( $page_id ) {
        return get_permalink( (int) $page_id );
    }

    return $fallback;
}

/**
 * Resolve a página real do novo guia. A página 334 deve estar publicada,
 * conter o shortcode correto e não possuir canonical divergente.
 * Nunca gera URL a partir do slug de um rascunho.
 *
 * @return array|null Dados da página pública ou null.
 */
function fmg_get_public_conjurers_guide() {
    $post = get_post( 334 );

    if ( ! $post instanceof WP_Post
        || 'page' !== $post->post_type
        || 'publish' !== $post->post_status
        || ! has_shortcode( $post->post_content, 'forja_itens_conjuradores_2024' ) ) {
        return null;
    }

    $url = get_permalink( $post->ID );
    if ( ! $url || ! wp_http_validate_url( $url ) ) {
        return null;
    }

    // Rank Math usa o permalink do WordPress quando não há canonical customizado.
    // Uma URL canônica customizada divergente exige auditoria antes de exibir o card.
    $canonical = trim( (string) get_post_meta( $post->ID, 'rank_math_canonical_url', true ) );
    if ( '' !== $canonical && untrailingslashit( $canonical ) !== untrailingslashit( $url ) ) {
        return null;
    }

    return array(
        'url'          => esc_url_raw( $url ),
        'published_at' => (int) get_post_time( 'U', true, $post->ID ),
    );
}

/**
 * Guia de Talentos (Feats) — nó do catálogo do Hub, sem URL presumida.
 * A página 318 só aparece após publicação, shortcode verdadeiro e canonical coerente.
 * Sem fallback para slug de rascunho nem criação de páginas.
 *
 * @return array|null
 */
function fmg_get_public_warlock_feats_guide() {
    $post = get_post( 318 );

    if ( ! $post instanceof WP_Post
        || 'page' !== $post->post_type
        || 'publish' !== $post->post_status
        || ! has_shortcode( $post->post_content, 'forja_guia_talentos_bruxo_2024' ) ) {
        return null;
    }

    $url = get_permalink( $post->ID );
    if ( ! $url || ! wp_http_validate_url( $url ) ) {
        return null;
    }

    $canonical = trim( (string) get_post_meta( $post->ID, 'rank_math_canonical_url', true ) );
    if ( '' !== $canonical && untrailingslashit( $canonical ) !== untrailingslashit( $url ) ) {
        return null;
    }

    return array(
        'url'          => esc_url_raw( $url ),
        'published_at' => (int) get_post_time( 'U', true, $post->ID ),
    );
}

/** Resolve exclusivamente o Guia de Subclasses, sem fallback para rascunho. */
function fmg_get_public_warlock_subclasses_guide() {
    $post = get_post( 343 );
    $shortcode = 'forja_guia_subclasses_bruxo';

    if ( ! $post instanceof WP_Post
        || 343 !== (int) $post->ID
        || 'page' !== $post->post_type
        || 'publish' !== $post->post_status
        || '' !== (string) $post->post_password
        || ! shortcode_exists( $shortcode )
        || ! has_shortcode( $post->post_content, $shortcode ) ) {
        return null;
    }

    $url = get_permalink( $post->ID );
    if ( ! $url || ! wp_http_validate_url( $url )
        || 0 !== strcasecmp( (string) wp_parse_url( $url, PHP_URL_HOST ), (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ) ) {
        return null;
    }

    $canonical = trim( (string) get_post_meta( $post->ID, 'rank_math_canonical_url', true ) );
    if ( '' !== $canonical && untrailingslashit( $canonical ) !== untrailingslashit( $url ) ) {
        return null;
    }

    $published_at = (int) get_post_time( 'U', true, $post->ID );
    if ( $published_at <= 0 || $published_at > time() ) {
        return null;
    }

    return array(
        'url'          => esc_url_raw( $url ),
        'published_at' => $published_at,
    );
}

/** Resolve guias introdutórios publicados, sem expor rascunhos ou canonicals divergentes. */
function fmg_get_public_foundation_guide( $id, $shortcode ) {
    $post = get_post( $id );

    if ( ! $post instanceof WP_Post
        || 'page' !== $post->post_type
        || 'publish' !== $post->post_status
        || '' !== (string) $post->post_password
        || ! shortcode_exists( $shortcode )
        || ! has_shortcode( $post->post_content, $shortcode ) ) {
        return null;
    }

    $url = get_permalink( $post->ID );
    if ( ! $url || ! wp_http_validate_url( $url )
        || 0 !== strcasecmp( (string) wp_parse_url( $url, PHP_URL_HOST ), (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ) ) {
        return null;
    }

    $canonical = trim( (string) get_post_meta( $post->ID, 'rank_math_canonical_url', true ) );
    if ( '' !== $canonical && untrailingslashit( $canonical ) !== untrailingslashit( $url ) ) {
        return null;
    }

    $published_at = (int) get_post_time( 'U', true, $post->ID );
    if ( $published_at <= 0 || $published_at > time() ) {
        return null;
    }

    return array(
        'url'          => esc_url_raw( $url ),
        'published_at' => $published_at,
    );
}

/** Retorna timestamp de publicação real de uma URL WordPress pública. */
function fmg_published_timestamp_for_url( $url ) {
    $id = url_to_postid( $url );
    $post = $id ? get_post( $id ) : null;
    return $post instanceof WP_Post && 'publish' === $post->post_status
        ? (int) get_post_time( 'U', true, $post->ID )
        : 0;
}

/** Ordenação determinística por publicação, sem alterar guia em destaque. */
function fmg_sort_guides_by_publication( &$guides ) {
    foreach ( $guides as $index => &$guide ) {
        $guide['_original_order'] = $index;
    }
    unset( $guide );

    usort( $guides, function( $a, $b ) {
        $by_date = (int) $b['published_at'] <=> (int) $a['published_at'];
        return $by_date ?: ( (int) $a['_original_order'] <=> (int) $b['_original_order'] );
    } );

    foreach ( $guides as &$guide ) {
        unset( $guide['_original_order'] );
    }
    unset( $guide );
}

function fmg_enqueue_assets() {
    wp_enqueue_style(
        'forja-mineira-guias',
        FMG_URL . 'assets/css/guide-warlock-items.css',
        array(),
        FMG_VERSION
    );
}

function fmg_enqueue_hub_assets() {
    wp_enqueue_style(
        'forja-mineira-guias-hub',
        FMG_URL . 'assets/css/guides-hub.css',
        array(),
        FMG_VERSION
    );

    wp_enqueue_script(
        'forja-mineira-guias-hub',
        FMG_URL . 'assets/js/guides-hub.js',
        array(),
        FMG_VERSION,
        true
    );
}

function fmg_render_warlock_items_guide( $atts = array() ) {
    fmg_enqueue_assets();

    $guide_art = FMG_URL . 'assets/images/guia-itens-bruxo-1-5.webp?ver=' . FMG_VERSION;

    ob_start();
    include FMG_PATH . 'templates/guide-warlock-items.php';
    return ob_get_clean();
}
add_shortcode( 'forja_guia_itens_bruxo_1_5', 'fmg_render_warlock_items_guide' );

function fmg_render_guides_hub( $atts = array() ) {
    $atts = shortcode_atts(
        array(
            'magias_url'     => '',
            'invocacoes_url' => '',
            'itens_url'      => '',
            'builds_url'     => '',
            'ferramentas_url'=> '',
        ),
        $atts,
        'forja_guias_hub'
    );

    fmg_enqueue_hub_assets();

    $hub_invocations_url = ! empty( $atts['invocacoes_url'] )
        ? esc_url_raw( $atts['invocacoes_url'] )
        : fmg_find_page_by_shortcode(
            'forja_guia_invocacoes_bruxo_2024',
            add_query_arg( 's', 'Invocações Místicas Bruxo', home_url( '/' ) )
        );

    $hub_spells_url = ! empty( $atts['magias_url'] )
        ? esc_url_raw( $atts['magias_url'] )
        : fmg_find_page_by_shortcode(
            'forja_guia_magias_bruxo_2024',
            home_url( '/melhores-magias-para-bruxo-dd-5e-2024/' )
        );

    $hub_items_url = ! empty( $atts['itens_url'] )
        ? esc_url_raw( $atts['itens_url'] )
        : home_url( '/melhores-itens-para-bruxo-dnd-5e/' );

    $hub_builds_url = ! empty( $atts['builds_url'] )
        ? esc_url_raw( $atts['builds_url'] )
        : home_url( '/builds/' );

    $hub_tools_url = ! empty( $atts['ferramentas_url'] )
        ? esc_url_raw( $atts['ferramentas_url'] )
        : home_url( '/ferramentas/' );

    $hub_home_url = home_url( '/' );

    $img = function( $filename ) {
        return FMG_URL . 'assets/images/' . $filename . '?ver=' . FMG_VERSION;
    };

    $hub_assets = array(
        'hero'        => $img( 'hub-guias-hero-aprovado.webp' ),
        'classes'     => $img( 'classes.webp' ),
        'spells'      => $img( 'spells.webp' ),
        'feats'       => $img( 'feats.webp' ),
        'backgrounds' => $img( 'backgrounds.webp' ),
        'items'       => $img( 'itens.webp' ),
        'warlock'     => $img( 'bruxo-warlock.webp' ),
        'dnd2024'     => $img( 'dnd-5e-2024.webp' ),
        'builds'      => $img( 'builds.webp' ),
        'compass'     => $img( 'forja-bussola-institucional.webp' ),
        'featured'    => $img( 'maera-banner-referencia-aprovada.webp' ),
        'invocations' => $img( 'home-featured-guide-invocacoes.webp' ),
        'spells_card' => $img( 'elyra-guia-magias-portal-aprovada.webp' ),
        'items_card'  => $img( 'elyra-guia-itens-card-aprovada.webp' ),
        'conjurers'   => $img( 'guia-itens-conjuradores-hero-vaeros-aprovada.webp' ),
        'feats_card'  => $img( 'guia-talentos-bruxo-hero-rhazek-aprovada.webp' ),
        'subclasses_card' => $img( 'guia-subclasses-bruxo-hero-thyra-aprovada.webp' ),
    );

    $hub_guides = array(
        array(
            'title'       => 'Melhores Magias para Bruxo',
            'edition'     => 'D&D 5e 2024',
            'url'         => $hub_spells_url,
            'published_at'=> fmg_published_timestamp_for_url( $hub_spells_url ),
            'image'       => $hub_assets['spells_card'],
            'image_pos'   => 'center 38%',
            'category'    => 'Magias',
            'class'       => 'Bruxo (Warlock)',
            'system'      => 'D&D 5e 2024',
            'levels'      => '1-5 6-10 11-16 17-20',
            'styles'      => 'Dano Controle Defesa Utilidade Exploração Social',
            'search'      => 'bruxo warlock magias spells truques pacto magia eldritch grimório níveis 2024 elyra',
            'description' => 'Seleção de magias para Bruxo com escolhas por nível, função e uso prático em D&D 5e 2024.',
            'meta_icon'   => $hub_assets['spells'],
            'meta_label'  => 'Magias',
        ),
        array(
            'title'       => 'Melhores Invocações Místicas para Bruxo',
            'edition'     => 'D&D 5e 2024',
            'url'         => $hub_invocations_url,
            'published_at'=> fmg_published_timestamp_for_url( $hub_invocations_url ),
            'image'       => $hub_assets['invocations'],
            'image_pos'   => '74% center',
            'category'    => 'Invocações',
            'class'       => 'Bruxo (Warlock)',
            'system'      => 'D&D 5e 2024',
            'levels'      => '1-5 6-10 11-16 17-20',
            'styles'      => 'Dano Controle Suporte Utilidade Gish',
            'search'      => 'bruxo warlock invocações eldritch invocations rajada lâmina tomo corrente',
            'description' => 'As melhores Invocações Místicas organizadas por estilo de jogo, com dicas práticas e exemplos de uso.',
            'meta_icon'   => $hub_assets['builds'],
            'meta_label'  => 'Builds',
        ),
        array(
            'title'       => 'Melhores Itens para Bruxo nos Níveis 1–5',
            'edition'     => 'D&D 5e 2024',
            'url'         => $hub_items_url,
            'published_at'=> fmg_published_timestamp_for_url( $hub_items_url ),
            'image'       => $hub_assets['items_card'],
            'image_pos'   => 'center 26%',
            'category'    => 'Itens',
            'class'       => 'Bruxo (Warlock)',
            'system'      => 'D&D 5e 2024',
            'levels'      => '1-5',
            'styles'      => 'Defesa Utilidade Gish',
            'search'      => 'bruxo warlock itens equipamentos foco arcano defesa consumíveis níveis 1 5 elyra',
            'description' => 'Itens, equipamentos e prioridades práticas para fortalecer o Bruxo (Warlock) nos primeiros níveis.',
            'meta_icon'   => $hub_assets['items'],
            'meta_label'  => 'Itens',
        ),
    );

    $conjurers = fmg_get_public_conjurers_guide();
    if ( $conjurers ) {
        $hub_guides[] = array(
            'title'       => '10 Melhores Itens Mágicos para Conjuradores no D&D 5e 2024: Níveis 1–5',
            'edition'     => 'D&D 5e 2024 · níveis 1–5',
            'url'         => $conjurers['url'],
            'published_at'=> $conjurers['published_at'],
            'image'       => $hub_assets['conjurers'],
            'image_pos'   => '64% center',
            'category'    => 'Itens',
            'class'       => 'Conjuradores',
            'system'      => 'D&D 5e 2024',
            'levels'      => '1-5',
            'styles'      => 'Defesa Utilidade Mobilidade Recursos Exploração Suporte',
            'search'      => 'itens mágicos conjuradores caster druida bardo mago clérigo bruxo 10 melhores 2024 vaeros draconato',
            'description' => 'Dez itens mágicos para reforçar defesa, mobilidade, recursos e versatilidade dos conjuradores entre os níveis 1 e 5.',
            'class_icon'  => $hub_assets['classes'],
            'class_label' => 'Conjuradores',
            'meta_icon'   => $hub_assets['items'],
            'meta_label'  => 'Itens mágicos',
        );
    }

    // A quinta entrada é material editorial publicado, nunca um link para draft.
    $feats = fmg_get_public_warlock_feats_guide();
    if ( $feats ) {
        $hub_guides[] = array(
            'title'        => 'Melhores Talentos para Bruxo D&D 5e 2024',
            'edition'      => 'D&D 5e 2024 · por build e nível',
            'url'          => $feats['url'],
            'published_at' => $feats['published_at'],
            'image'        => $hub_assets['feats_card'],
            'image_pos'    => '74% center',
            'category'     => 'Talentos',
            'class'        => 'Bruxo (Warlock)',
            'system'       => 'D&D 5e 2024',
            'levels'       => '1-5 6-10 11-16 17-20',
            'styles'       => 'Dano Controle Defesa Suporte Utilidade Gish Concentração',
            'search'       => 'bruxo warlock talentos feats origem epic boons dádivas épicas core arcana unleashed 2024 progressão build rajada lâmina tomo corrente rhazek',
            'description'  => 'Compare talentos por nível e estilo de jogo, com escolhas Core e suplementos, requisitos e sinergias para cada build.',
            'meta_icon'    => $hub_assets['feats'],
            'meta_label'   => 'Talentos',
        );
    }

    $subclasses = fmg_get_public_warlock_subclasses_guide();
    if ( $subclasses ) {
        $hub_guides[] = array(
            'title' => 'Melhores Subclasses de Bruxo D&D 5e 2024',
            'edition' => 'Patronos e estilos de jogo',
            'image_pos' => '68% center',
            'category' => 'Subclasses',
            'class' => 'Bruxo (Warlock)',
            'system' => 'D&D 5e 2024',
            'levels' => '1-5 6-10 11-16 17-20',
            'styles' => 'Dano Controle Defesa Suporte Utilidade Gish',
            'search' => 'bruxo warlock subclasses patronos patron patrono arquifada celestial infero grande antigo morto-vivo vestígio thyra 2024 progressão',
            'description' => 'Compare patronos por função, magias, progressão e sinergias para escolher a subclasse que combina com sua build.',
            'meta_label' => 'Subclasses',
            'cta' => 'Comparar Patronos',
            'url' => $subclasses['url'],
            'published_at' => $subclasses['published_at'],
            'image' => $hub_assets['subclasses_card'],
            'meta_icon' => $hub_assets['classes'],
        );
    }

    $attributes = fmg_get_public_foundation_guide( 528, 'forja_guia_atributos_2024' );
    if ( $attributes ) {
        $hub_guides[] = array(
            'title'        => 'Atributos e modificadores em D&D 2024',
            'edition'      => 'D&D 5e 2024',
            'url'          => $attributes['url'],
            'published_at' => $attributes['published_at'],
            'image'        => plugins_url( 'forja-mineira-guia-atributos/assets/images/atributos-art-hero-01-v1-aprovada.webp' ),
            'image_pos'    => '78% center',
            'category'     => 'Atributos',
            'class'        => 'Geral',
            'system'       => 'D&D 5e 2024',
            'levels'       => '1-5 6-10 11-16 17-20',
            'styles'       => 'Utilidade',
            'search'       => 'atributos ability scores modificadores modifiers força destreza constituição inteligência sabedoria carisma testes perícias simulador',
            'description'  => 'Entenda os seis atributos, consulte a tabela de modificadores e aprenda a aplicá-los nos testes e ataques.',
            'class_icon'   => $hub_assets['classes'],
            'class_label'  => 'Geral',
            'meta_icon'    => $hub_assets['dnd2024'],
            'meta_label'   => 'Atributos',
        );
    }

    $sheet = fmg_get_public_foundation_guide( 529, 'forja_guia_ficha_2024' );
    if ( $sheet ) {
        $hub_guides[] = array(
            'title'        => 'Como criar e preencher uma ficha de personagem em D&D 2024',
            'edition'      => 'D&D 5e 2024',
            'url'          => $sheet['url'],
            'published_at' => $sheet['published_at'],
            'image'        => plugins_url( 'forja-mineira-guia-ficha/assets/images/ficha-art-hero-01-v1-aprovada.webp' ),
            'image_pos'    => '78% center',
            'category'     => 'Ficha',
            'class'        => 'Geral',
            'system'       => 'D&D 5e 2024',
            'levels'       => '1-5',
            'styles'       => 'Utilidade',
            'search'       => 'ficha personagem character sheet criação classe origem atributos proficiências pontos de vida equipamentos checklist iniciante',
            'description'  => 'Preencha uma ficha de personagem do zero, com classe, origem, atributos, proficiências, pontos de vida e equipamentos.',
            'class_icon'   => $hub_assets['classes'],
            'class_label'  => 'Geral',
            'meta_icon'    => $hub_assets['dnd2024'],
            'meta_label'   => 'Ficha',
        );
    }

    fmg_sort_guides_by_publication( $hub_guides );

    ob_start();
    include FMG_PATH . 'templates/guides-hub.php';
    return ob_get_clean();
}
add_shortcode( 'forja_guias_hub', 'fmg_render_guides_hub' );

/**
 * Detecta o Rank Math sem criar dependência obrigatória.
 * A checagem ocorre no momento de uso, depois do carregamento dos plugins.
 */
function fmg_rank_math_active() {
    return defined( 'RANK_MATH_VERSION' ) || function_exists( 'rank_math' );
}

/**
 * Verifica shortcodes em uma página no painel sem depender da query do front-end.
 */
function fmg_admin_post_has_shortcode( $post_id, $shortcode ) {
    $post = get_post( $post_id );

    return $post instanceof WP_Post
        && 'page' === $post->post_type
        && has_shortcode( $post->post_content, $shortcode );
}

/**
 * Conteúdo textual real do Hub enviado somente ao analisador do Rank Math.
 * Não é impresso no front-end e não cria texto oculto para buscadores.
 */
function fmg_get_guides_hub_analysis_content() {
    $invocations_url = fmg_find_page_by_shortcode(
        'forja_guia_invocacoes_bruxo_2024',
        home_url( '/' )
    );
    $spells_url = fmg_find_page_by_shortcode(
        'forja_guia_magias_bruxo_2024',
        home_url( '/melhores-magias-para-bruxo-dd-5e-2024/' )
    );
    $items_url = home_url( '/melhores-itens-para-bruxo-dnd-5e/' );
    $builds_url = home_url( '/builds/' );
    $tools_url = home_url( '/ferramentas/' );

    ob_start();
    ?>
    <h1>Guias de RPG para levar direto à mesa.</h1>
    <p>Conteúdo prático para escolher melhor, montar personagens e entender como cada decisão funciona em jogo.</p>

    <h2>Melhores Invocações Místicas para Bruxo</h2>
    <p>D&amp;D 5e 2024. Escolha Invocações Místicas (Eldritch Invocations) por nível, função e estilo de jogo, com foco no que realmente funciona na mesa.</p>
    <p>Bruxo (Warlock). Quatro estilos de jogo: Rajada &amp; Controle, Pacto da Lâmina (Pact of the Blade), Pacto do Tomo (Pact of the Tome) e Pacto da Corrente (Pact of the Chain).</p>
    <p><a href="<?php echo esc_url( $invocations_url ); ?>">Ler guia de Invocações Místicas</a></p>

    <h2>Biblioteca da Forja</h2>
    <p>Pesquise por conteúdo ou refine a biblioteca por categoria, nível, função e estilo de jogo.</p>

    <h3>Melhores Magias para Bruxo D&amp;D 5e 2024</h3>
    <p>Seleção de magias para Bruxo com escolhas por nível, função e uso prático em D&amp;D 5e 2024.</p>
    <p><a href="<?php echo esc_url( $spells_url ); ?>">Ler guia de melhores magias para Bruxo</a></p>

    <h3>Melhores Invocações Místicas para Bruxo</h3>
    <p>As melhores Invocações Místicas organizadas por estilo de jogo, com dicas práticas e exemplos de uso.</p>

    <h3>Melhores Itens para Bruxo nos Níveis 1–5</h3>
    <p>D&amp;D 5e 2024. Itens, equipamentos e prioridades práticas para fortalecer o Bruxo (Warlock) nos primeiros níveis.</p>
    <p><a href="<?php echo esc_url( $items_url ); ?>">Ler guia de itens para Bruxo</a></p>

    <?php $published_conjurers = fmg_get_public_conjurers_guide(); ?>
    <?php if ( $published_conjurers ) : ?>
    <h3>10 Melhores Itens Mágicos para Conjuradores no D&amp;D 5e 2024: Níveis 1–5</h3>
    <p>Dez itens mágicos para reforçar defesa, mobilidade, recursos e versatilidade dos conjuradores entre os níveis 1 e 5. Guia transversal para conjuradores de D&amp;D 5e 2024.</p>
    <p><a href="<?php echo esc_url( $published_conjurers['url'] ); ?>">Ler guia de itens mágicos para Conjuradores</a></p>
    <?php endif; ?>

    <?php $published_feats = fmg_get_public_warlock_feats_guide(); ?>
    <?php if ( $published_feats ) : ?>
    <h3>Melhores Talentos para Bruxo D&amp;D 5e 2024</h3>
    <p>Talentos (Feats) para Bruxo (Warlock) por build, nível e pré-requisitos, com distinção entre regras Core 2024 e suplementos, além de recomendações contextualizadas.</p>
    <p><a href="<?php echo esc_url( $published_feats['url'] ); ?>">Comparar talentos para Bruxo</a></p>
    <?php endif; ?>

    <?php $published_subclasses = fmg_get_public_warlock_subclasses_guide(); ?>
    <?php if ( $published_subclasses ) : ?>
    <h3>Melhores Subclasses de Bruxo D&amp;D 5e 2024</h3>
    <p>Patronos e estilos de jogo. Compare patronos por função, magias, progressão e sinergias para escolher a subclasse que combina com sua build.</p>
    <p><a href="<?php echo esc_url( $published_subclasses['url'] ); ?>">Comparar Patronos</a></p>
    <?php endif; ?>

    <?php $published_attributes = fmg_get_public_foundation_guide( 528, 'forja_guia_atributos_2024' ); ?>
    <?php if ( $published_attributes ) : ?>
    <h3>Atributos e modificadores em D&amp;D 2024</h3>
    <p>Seis atributos, tabela de modificadores e aplicação em testes e ataques.</p>
    <p><a href="<?php echo esc_url( $published_attributes['url'] ); ?>">Ler guia de atributos e modificadores</a></p>
    <?php endif; ?>

    <?php $published_sheet = fmg_get_public_foundation_guide( 529, 'forja_guia_ficha_2024' ); ?>
    <?php if ( $published_sheet ) : ?>
    <h3>Como criar e preencher uma ficha de personagem em D&amp;D 2024</h3>
    <p>Criação de personagem, atributos, proficiências, pontos de vida e equipamentos.</p>
    <p><a href="<?php echo esc_url( $published_sheet['url'] ); ?>">Ler guia de ficha de personagem</a></p>
    <?php endif; ?>

    <h2>Continue na Forja</h2>
    <p>Explore outras áreas da Forja Mineira D20 quando quiser ir além dos guias.</p>
    <p><a href="<?php echo esc_url( $builds_url ); ?>">Explorar Builds</a></p>
    <p><a href="<?php echo esc_url( $tools_url ); ?>">Ver Ferramentas</a></p>
    <?php

    return trim( ob_get_clean() );
}

/**
 * Integra o shortcode do Hub à Content Analysis API do Rank Math.
 * Carrega somente ao editar a página que contém [forja_guias_hub].
 */
function fmg_enqueue_rank_math_analysis( $hook_suffix ) {
    if ( ! fmg_rank_math_active() || 'post.php' !== $hook_suffix ) {
        return;
    }

    $post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;

    if ( ! $post_id || ! fmg_admin_post_has_shortcode( $post_id, 'forja_guias_hub' ) ) {
        return;
    }

    if ( ! wp_script_is( 'rank-math-analyzer', 'registered' ) && ! wp_script_is( 'rank-math-analyzer', 'enqueued' ) ) {
        return;
    }

    wp_enqueue_script(
        'forja-mineira-guias-rank-math',
        FMG_URL . 'assets/js/rank-math-integration.js',
        array( 'wp-hooks', 'rank-math-analyzer' ),
        FMG_VERSION,
        true
    );

    wp_localize_script(
        'forja-mineira-guias-rank-math',
        'fmgRankMathAnalysis',
        array(
            'content' => fmg_get_guides_hub_analysis_content(),
        )
    );
}
add_action( 'admin_enqueue_scripts', 'fmg_enqueue_rank_math_analysis', 99 );

/* SEO fallback: só é emitido quando o Rank Math não está ativo. */
add_filter( 'document_title_parts', function( $parts ) {
    if ( fmg_rank_math_active() ) {
        return $parts;
    }

    if ( fmg_has_guides_hub() ) {
        $parts['title'] = 'Guias de RPG para D&D 5e 2024';
    } elseif ( fmg_has_warlock_items_guide() ) {
        $parts['title'] = 'Melhores Itens para Bruxo D&D 5e: Níveis 1–5';
    }
    return $parts;
} );

add_action( 'wp_head', function() {
    if ( fmg_rank_math_active() ) {
        return;
    }

    if ( fmg_has_guides_hub() ) {
        $description = 'Guias de RPG da Forja Mineira D20: D&D 5e 2024, Bruxo, magias, Invocações Místicas, itens e conteúdo prático para levar direto à mesa.';
        echo "\n<meta name=\"description\" content=\"" . esc_attr( $description ) . "\">\n";

        $data = array(
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Guias de RPG — Forja Mineira D20',
            'description' => $description,
            'inLanguage' => 'pt-BR',
            'publisher' => array(
                '@type' => 'Organization',
                'name' => 'Forja Mineira D20',
            ),
        );

        echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
        return;
    }

    if ( ! fmg_has_warlock_items_guide() ) {
        return;
    }

    $description = 'Guia de itens para Bruxo em D&D 5e 2024 nos níveis 1 a 5: equipamentos iniciais, melhorias de defesa, itens mágicos e prioridades para seus primeiros níveis.';
    echo "\n<meta name=\"description\" content=\"" . esc_attr( $description ) . "\">\n";

    $data = array(
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => 'Melhores Itens para Bruxo D&D 5e: Níveis 1–5',
        'description' => $description,
        'inLanguage' => 'pt-BR',
        'publisher' => array(
            '@type' => 'Organization',
            'name' => 'Forja Mineira D20',
        ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}, 20 );
