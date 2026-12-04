<?php
/** R40 / 14D candidate only. Not included by any plugin bootstrap. */
final class FMC_Pillar_S14_Candidate {
    const SLUG = '/guia-bruxo-5e-2024/';
    const SHORTCODE = 'forja_guia_bruxo_2024';
    const GATE = 'forja_d20_guia_bruxo_public_ready';
    public static function catalog() {
        return array(
            'invocacoes' => array('id'=>156,'title'=>'Invocações','path'=>'/melhores-invocacoes-para-bruxo-dnd-2024/','description'=>'Personalize seu estilo de jogo.','cta'=>'Comparar invocações','art'=>'invocacoes'),
            'magias' => array('id'=>247,'title'=>'Magias','path'=>'/melhores-magias-para-bruxo-dd-5e-2024/','description'=>'Escolha suas magias por função e nível.','cta'=>'Comparar magias','art'=>'magias'),
            'itens' => array('id'=>139,'title'=>'Itens','path'=>'/melhores-itens-para-bruxo-dnd-5e/','description'=>'Complemente sua build com equipamentos.','cta'=>'Explorar equipamentos','art'=>null),
            'talentos' => array('id'=>318,'title'=>'Talentos','path'=>'/melhores-talentos-para-bruxo-dnd-2024/','description'=>'Compare escolhas e alternativas para sua progressão.','cta'=>'Comparar talentos','art'=>'talentos'),
        );
    }
    public static function matrix($choice) {
        if ('r39' === $choice) { return array('invocacoes','magias','itens'); }
        if ('r25' === $choice) { return array('invocacoes','magias','talentos'); }
        return array();
    }
    public static function proposed_node() {
        return array('id'=>'guia_bruxo','role'=>'pillar','title'=>'Bruxo D&D 5e 2024: Guia Completo da Classe (1–20)','path'=>self::SLUG,'page_id'=>null,'shortcode'=>self::SHORTCODE,'require_canonical'=>true,'publicationReady'=>false);
    }
    private static function public_url($id, $path, $shortcode = '') {
        if (!is_int($id) || $id <= 0 || !function_exists('wp_get_canonical_url')) { return ''; }
        $post = get_post($id);
        if (!($post instanceof WP_Post) || (int)$post->ID !== $id || 'page' !== $post->post_type || 'publish' !== $post->post_status || !empty($post->post_password)) { return ''; }
        if ($shortcode && (0 !== (int)$post->post_parent || 'guia-bruxo-5e-2024' !== $post->post_name || !shortcode_exists($shortcode) || !has_shortcode($post->post_content,$shortcode))) { return ''; }
        $expected = home_url($path);
        return get_permalink($id) === $expected && wp_get_canonical_url($id) === $expected ? $expected : '';
    }
    // Future explicit registry adapter, intentionally not hooked. Never supplies a fallback.
    public static function registry_delta($page_id) {
        if (!function_exists('apply_filters') || true !== apply_filters(self::GATE,false)) { return array(); }
        $choice = apply_filters('forja_d20_guia_bruxo_s14_matrix',null);
        $keys = self::matrix($choice);
        $url = self::public_url($page_id,self::SLUG,self::SHORTCODE);
        if (!$url || !$keys) { return array(); }
        $catalog = self::catalog();
        // R39 cannot go live until an approved Itens art family exists.
        foreach ($keys as $key) { if (!$catalog[$key]['art']) { return array(); } }
        $node = self::proposed_node();
        $node['page_id'] = $page_id; $node['publicationReady'] = true;
        return array('nodes'=>array('guia_bruxo'=>$node),'relations'=>array('guia_bruxo'=>$keys));
    }
    public static function cards($choice, $preview = true, $page_id = null) {
        $keys = self::matrix($choice); $catalog = self::catalog(); $out = array(); $seen = array();
        if (!$preview) {
            $delta = self::registry_delta($page_id);
            if (!$delta || $keys !== $delta['relations']['guia_bruxo']) { return array(); }
        }
        foreach ($keys as $key) {
            $card = $catalog[$key];
            $url = $preview ? '' : self::public_url($card['id'],$card['path']);
            if (!$preview && (!$url || $card['id'] === $page_id || isset($seen[$url]))) { continue; }
            $seen[$url] = true; $card['key'] = $key; $card['url'] = $url; $out[] = $card;
        }
        return array_slice($out,0,3);
    }
    private static function e($value) { return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
    public static function render($choice,$asset_base,$preview=true,$page_id=null) {
        $cards = self::cards($choice,$preview,$page_id);
        if (!$cards) { return ''; }
        // $asset_base is a trusted local asset directory supplied by the caller.
        $base = rtrim($asset_base,'/').'/';
        $html = '<section class="fmc-pillar-s14" aria-label="Continue na Forja"><div class="fmc-s14-head"><span>CONTINUE NA FORJA</span><h2>Aprofunde suas escolhas</h2><p>Explore os guias especializados para desenvolver seu Bruxo.</p></div><div class="fmc-s14-grid">';
        foreach ($cards as $card) {
            $html .= '<article class="fmc-s14-card" data-node="'.self::e($card['key']).'">';
            if ($card['art']) {
                $prefix = self::e($base.$card['art'].'-s14-');
                $html .= '<picture class="fmc-s14-art"><source media="(max-width: 680px)" srcset="'.$prefix.'compacto-aprovada.webp" width="240" height="360"><img src="'.$prefix.'desktop-aprovada.webp" alt="" width="600" height="200" decoding="async"></picture>';
            } else { $html .= '<div class="fmc-s14-art fmc-s14-pending">Arte S14 pendente</div>'; }
            $html .= '<div class="fmc-s14-copy"><h3>'.self::e($card['title']).'</h3><p>'.self::e($card['description']).'</p>';
            $html .= $preview ? '<span class="fmc-s14-cta" aria-disabled="true">'.self::e($card['cta']).' →</span>' : '<a class="fmc-s14-cta" href="'.self::e($card['url']).'">'.self::e($card['cta']).' →</a>';
            $html .= '</div></article>';
        }
        return $html.'</div></section>';
    }
}
