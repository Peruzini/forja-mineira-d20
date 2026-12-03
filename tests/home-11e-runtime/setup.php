<?php
// Isolated test installation. No real posts, voters or credentials.
function qa_page($slug,$title,$content,$parent=0){
 $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_content'=>$content,'post_parent'=>$parent],true);
 if(is_wp_error($id))throw new Exception($id->get_error_message());return $id;
}
$home=qa_page('inicio','Inicio','<!-- wp:shortcode -->[forja_home_hero]<!-- /wp:shortcode -->'."\n".'<!-- wp:shortcode -->[forja_home_build_cycle]<!-- /wp:shortcode -->'."\n".'<!-- wp:shortcode -->[forja_home_featured_guide guide_url="https://forjamineirad20.com.br/melhores-itens-para-bruxo-dnd-5e/"]<!-- /wp:shortcode -->');
$duncan=qa_page('duncan-o-alto-dnd-5e-build-guerreiro','Duncan','[forja_build_duncan]');
foreach([
 'melhores-talentos-para-bruxo-dnd-2024'=>'forja_guia_talentos_bruxo_2024',
 'melhores-magias-para-bruxo-dd-5e-2024'=>'forja_guia_magias_bruxo_2024',
 'melhores-invocacoes-para-bruxo-dnd-2024'=>'forja_guia_invocacoes_bruxo_2024',
 'melhores-itens-para-bruxo-dnd-5e'=>'forja_guia_itens_bruxo_1_5',
 'itens-magicos-conjuradores-dnd-2024'=>'forja_itens_conjuradores_2024',
 'calculadora-de-atributos'=>'forja_atributos','guias'=>'forja_guias_hub','builds'=>'forja_builds_hub'
] as $slug=>$tag)qa_page($slug,$slug,'['.$tag.']');
$tools=qa_page('ferramentas','Ferramentas','[forja_cards]');
qa_page('chance-no-d20','Chance','[forja_chance]',$tools);qa_page('gerador-de-npcs','NPCs','[forja_npcs]',$tools);
qa_page('radar-dnd','Radar','Radar QA');qa_page('doutor-destino-dnd-5e-build','Doom','[forja_build nome="doutor-destino"]');qa_page('voldemort-dnd-5e-build-bruxo','Voldemort','[forja_build nome="voldemort"]');
qa_page('pagina-interna-qa','Página interna QA','Conteúdo de controle');
$term=wp_insert_term('Notícias D&D','category',['slug'=>'noticias-dnd']);$term2=wp_insert_term('Notícias Warcraft','category',['slug'=>'noticias-de-warcraft']);
if(is_wp_error($term)||is_wp_error($term2))throw new Exception('category fixture failed');
foreach([['noticia-qa-antiga','Notícia QA antiga','2020-01-01 12:00:00',$term['term_id']],['noticia-qa-recente','Notícia QA mais recente','2021-01-01 12:00:00',$term2['term_id']]] as [$slug,$title,$date,$cat]){
 $id=wp_insert_post(['post_type'=>'post','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_date'=>$date,'post_content'=>'Notícia sintética','post_category'=>[$cat]],true);if(is_wp_error($id))throw new Exception($id->get_error_message());
}
update_option('show_on_front','page');update_option('page_on_front',$home);update_option('page_for_posts',0);
update_option('forja_b5_duncan_page_id',$duncan);update_option('forja_b5_poll_02_open','1');
update_option('fmb_build_vote_open','0');update_option('fmb_build_vote_poll_id',1);update_option('fmb_build_vote_counts',['guts'=>2,'duncan'=>5,'trevor'=>1]);
flush_rewrite_rules(false);
echo "FIXTURE_HOME=$home DUNCAN=$duncan\n";
