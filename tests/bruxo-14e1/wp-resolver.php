<?php
// Disposable WordPress only. No production requests.
if (!defined('ABSPATH') || !defined('FMB_VERSION') || FMB_VERSION !== '2.3.34-candidate') { throw new RuntimeException('candidate not active'); }
function r42assert($ok,$label) { if (!$ok) throw new RuntimeException($label); echo "PASS ".$label.PHP_EOL; }
wp_set_current_user((int)get_user_by('login','qaadmin')->ID);
$m=new ReflectionMethod('FMB_Build_Shortcode','default_guide_url');$m->setAccessible(true);
$fallback=home_url('/?s=Bruxo');$target=home_url('/guia-bruxo-5e-2024/');
function r42check($name,$expected) {
    global $m;
    $actual=$m->invoke(null);
    if($actual!==$expected){$p=get_page_by_path('guia-bruxo-5e-2024',OBJECT,'page');echo 'DIAGNOSTIC '.json_encode(['actual'=>$actual,'expected'=>$expected,'id'=>$p?$p->ID:null,'slug'=>$p?$p->post_name:null,'status'=>$p?$p->post_status:null,'parent'=>$p?$p->post_parent:null,'password'=>$p?$p->post_password:null,'content'=>$p?$p->post_content:null,'permalink'=>$p?get_permalink($p):null,'canonical'=>$p?wp_get_canonical_url($p):null,'registered'=>shortcode_exists('forja_guia_bruxo_2024'),'ready'=>$p?apply_filters('forja_d20_guia_bruxo_public_ready',false,(int)$p->ID):null,'permalink_structure'=>get_option('permalink_structure')]).PHP_EOL;}
    r42assert($actual===$expected,'resolver '.$name);
    $html=do_shortcode('[forja_build nome="voldemort"]');
    r42assert(strpos($html,'href="'.esc_url($expected).'">Guia da classe Bruxo</a>')!==false,'Voldemort CTA '.$name);
}
r42check('absent',$fallback);
$alias=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>'guia-do-bruxo','post_title'=>'QA Alias','post_content'=>'[forja_guia_bruxo_2024]'],true);
r42assert(!is_wp_error($alias),'alias fixture');
r42check('legacy alias only',$fallback);
$id=wp_insert_post(['post_type'=>'page','post_status'=>'draft','post_name'=>'guia-bruxo-5e-2024','post_title'=>'QA Pillar','post_content'=>'[forja_guia_bruxo_2024]'],true);
r42assert(!is_wp_error($id)&&$id>0,'pillar fixture');
$ready=true;$seen=null;
$gate=function($value,$page_id) use (&$ready,&$seen){$seen=$page_id;return $ready;};
add_filter('forja_d20_guia_bruxo_public_ready',$gate,10,2);
function r42update($args) {global $id;$r=wp_update_post(array_merge(['ID'=>$id,'edit_date'=>true,'post_name'=>'guia-bruxo-5e-2024'],$args),true);if(is_wp_error($r))throw new RuntimeException($r->get_error_message());clean_post_cache($id);}
foreach(['draft','pending','future','private'] as $status) {
    $date=$status==='future'?'2035-01-01 12:00:00':'2026-01-01 12:00:00';
    r42update(['post_status'=>$status,'post_date'=>$date,'post_date_gmt'=>$date]);
    r42assert(get_post_status($id)===$status,'fixture status '.$status);
    $located=get_page_by_path('guia-bruxo-5e-2024',OBJECT,'page');
    r42assert($located instanceof WP_Post && (int)$located->ID===$id,'exact slug located '.$status);
    r42check($status,$fallback);
}
r42update(['post_status'=>'publish','post_date'=>'2026-01-01 12:00:00','post_date_gmt'=>'2026-01-01 12:00:00','post_password'=>'secret']);
$located=get_page_by_path('guia-bruxo-5e-2024',OBJECT,'page');r42assert($located instanceof WP_Post && (int)$located->ID===$id,'exact published slug located');
r42check('password',$fallback);
r42update(['post_password'=>'','post_content'=>'[other]']);
r42check('wrong shortcode',$fallback);
r42update(['post_content'=>'[forja_guia_bruxo_2024]']);
remove_shortcode('forja_guia_bruxo_2024');
r42check('unregistered',$fallback);
add_shortcode('forja_guia_bruxo_2024',function(){return '<p>QA public fixture only</p>';});
$ready=false;r42check('false readiness',$fallback);
$ready=1;r42check('nonboolean integer',$fallback);
$ready='true';r42check('nonboolean string',$fallback);
$ready=true;
// page_link second argument is the page ID.
$alter=function($url,$post_id) use($id){return (int)$post_id===$id?home_url('/wrong/'):$url;};
add_filter('page_link',$alter,10,2);r42check('wrong permalink',$fallback);remove_filter('page_link',$alter,10);
$canonical=function($url,$post) use($id){return (int)$post->ID===$id?home_url('/wrong-canonical/'):$url;};
add_filter('get_canonical_url',$canonical,10,2);r42check('wrong canonical',$fallback);remove_filter('get_canonical_url',$canonical,10);
// Set permalink configuration through WP_Rewrite, rather than assuming option update alone resets the in-memory rewrite state.
$GLOBALS['wp_rewrite']->set_permalink_structure('/%postname%/');
$GLOBALS['wp_rewrite']->init();
r42check('hypothetical fully approved fixture',$target);
r42assert($seen===$id,'readiness filter receives correct page ID');
$ready=false;r42check('revoked readiness same request',$fallback);
$ready=true;r42update(['post_status'=>'draft']);r42check('unpublished after approval',$fallback);
r42update(['post_status'=>'publish','post_parent'=>$alias]);r42check('nested page',$fallback);
r42update(['post_parent'=>0,'post_name'=>'guia-bruxo-5e-2024','post_status'=>'publish']);
remove_filter('forja_d20_guia_bruxo_public_ready',$gate,10);
r42check('default filter absent',$fallback);
$html=do_shortcode('[forja_build nome="voldemort" guia_url="https://example.invalid/explicit-guide/"]');
r42assert(strpos($html,'href="https://example.invalid/explicit-guide/">Guia da classe Bruxo</a>')!==false,'explicit override preserved (separate scope)');
foreach(['forja_builds_hub','forja_home_hero','forja_home_build_cycle','forja_home_featured_guide'] as $tag) {
    r42assert(shortcode_exists($tag)&&strlen(do_shortcode('['.$tag.']'))>100,'neighbor shortcode '.$tag);
}
// Leave fixture in draft, never authorize real public release.
r42update(['post_status'=>'draft']);
echo 'PASS R42 focused WordPress assertions complete'.PHP_EOL;
