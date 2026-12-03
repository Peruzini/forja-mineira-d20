<?php
// Only external editorial domains are stubbed; Builds and Home are the actual plugins.
add_action('init',function(){
 foreach(['forja_build_duncan','forja_guia_talentos_bruxo_2024','forja_guia_magias_bruxo_2024','forja_guia_invocacoes_bruxo_2024','forja_guia_itens_bruxo_1_5','forja_itens_conjuradores_2024','forja_atributos','forja_guias_hub','forja_cards','forja_chance','forja_npcs'] as $tag){
 add_shortcode($tag,static function($atts=[],$content=null,$tag=''){return '<p>QA fixture editorial</p>';});
 }
});
