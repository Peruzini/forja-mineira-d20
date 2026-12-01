<?php
// Isolated contract harness: no WordPress, database, network or production writes.
error_reporting(E_ALL);
set_error_handler(function($n,$s,$f,$l){throw new ErrorException($s,0,$n,$f,$l);});
define('ABSPATH', __DIR__ . '/');
define('FMB_URL', 'https://forjamineirad20.com.br/wp-content/plugins/forja-mineira-builds/');
define('FMB_VERSION', '2.3.33');
$root=dirname(__DIR__,2);
$plugin=$root.'/plugins/forja-home-b5-votacao-02';
$front=true;$admin=false;$theme='forja-mineira-d20';$opts=['show_on_front'=>'page','page_on_front'=>10,'forja_b5_duncan_page_id'=>426,'forja_b5_poll_02_open'=>'1'];
$hooks=[];$assets=[];$dequeued=[];$posts=[];$urls=[];$tags=[];$checks=0;
class WP_Post { public $ID,$post_status='publish',$post_type='page',$post_password='',$post_content='',$post_title=''; public function __construct($id,$tag=''){ $this->ID=$id;$this->post_content=$tag?'['.$tag.']':''; } }
class FMB_Build_Voting {}
function check($ok,$msg){global $checks;if(!$ok)throw new RuntimeException($msg);$checks++;echo "PASS $msg\n";}
function add_action($h,$cb,$p=10,$a=1){add_filter($h,$cb,$p,$a);}
function add_filter($h,$cb,$p=10,$a=1){$GLOBALS['hooks'][$h][$p][serialize($cb)]=$cb;}
function remove_filter($h,$cb,$p=10){unset($GLOBALS['hooks'][$h][$p][serialize($cb)]);}
function remove_action($h,$cb,$p=10){remove_filter($h,$cb,$p);}
function hook_count($h){return array_sum(array_map('count',$GLOBALS['hooks'][$h]??[]));}
function run_action($h){$p=$GLOBALS['hooks'][$h]??[];ksort($p);foreach($p as $c)foreach($c as $cb)call_user_func($cb);}
function plugin_dir_path($f){return dirname($f).'/';}
function plugin_dir_url($f){return 'https://forjamineirad20.com.br/wp-content/plugins/'.basename(dirname($f)).'/';}
function register_activation_hook($f,$c){}
function is_admin(){return $GLOBALS['admin'];}
function is_front_page(){return $GLOBALS['front'];}
function get_template(){return $GLOBALS['theme'];}
function get_option($k,$d=false){return $GLOBALS['opts'][$k]??$d;}
function get_queried_object_id(){return 10;}
function get_page_template(){return $GLOBALS['plugin'].'/templates/hero.php';}
function home_url($p='/'){return 'https://forjamineirad20.com.br'.'/'.ltrim($p,'/');}
function wp_parse_url($u,$p=-1){return parse_url($u,$p);}
function url_to_postid($u){return $GLOBALS['urls'][parse_url($u,PHP_URL_PATH)]??0;}
function get_post($id){return $GLOBALS['posts'][$id]??null;}
function get_page_by_path($p){return get_post($GLOBALS['urls']['/'.trim($p,'/').'/']??0);}
function get_permalink($p){$id=is_object($p)?$p->ID:$p;return home_url(array_search($id,$GLOBALS['urls'],true)?:'/');}
function shortcode_exists($t){return isset($GLOBALS['tags'][$t]);}
function has_shortcode($s,$t){return strpos($s,'['.$t.']')!==false;}
function esc_url($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function esc_url_raw($s){return $s;}
function esc_attr($s){return esc_url($s);}
function esc_html($s){return esc_url($s);}
function absint($n){return abs((int)$n);}
function wp_json_encode($s,$f=0){return json_encode($s,$f);}
function add_query_arg($a,$b,$c){return $c;}
function get_posts($a){$GLOBALS['last_query']=$a;return [$GLOBALS['posts'][999]];}
function get_the_date($f,$p){return '2026-12-01';}
function get_post_timestamp($p){return 1796083200;}
function wp_date($f,$t){return '01 Dec 2026';}
function get_the_title($p){return $p->post_title;}
function rest_url($p){return home_url('/wp-json/'.$p);}
function wp_enqueue_style($h,$s,$d=[],$v=false){$GLOBALS['assets'][$h.'-css']=$s;}
function wp_enqueue_script($h,$s,$d=[],$v=false,$f=false){$GLOBALS['assets'][$h.'-js']=$s;}
function wp_dequeue_script($h){$GLOBALS['dequeued'][]=$h;unset($GLOBALS['assets'][$h.'-js']);}
function wp_print_inline_script_tag($s,$a=[]){echo '<script id="'.esc_attr($a['id']??'').'">'.$s.'</script>';}
$fixtures=[
10=>['/','forja_home_hero'],426=>['/duncan-o-alto-dnd-5e-build-guerreiro/','forja_build_duncan'],
318=>['/melhores-talentos-para-bruxo-dnd-2024/','forja_guia_talentos_bruxo_2024'],
247=>['/melhores-magias-para-bruxo-dd-5e-2024/','forja_guia_magias_bruxo_2024'],
156=>['/melhores-invocacoes-para-bruxo-dnd-2024/','forja_guia_invocacoes_bruxo_2024'],
139=>['/melhores-itens-para-bruxo-dnd-5e/','forja_guia_itens_bruxo_1_5'],
334=>['/itens-magicos-conjuradores-dnd-2024/','forja_itens_conjuradores_2024'],
14=>['/calculadora-de-atributos/','forja_atributos'],25=>['/ferramentas/chance-no-d20/','forja_chance'],26=>['/ferramentas/gerador-de-npcs/','forja_npcs'],
12=>['/guias/','forja_guias_hub'],24=>['/ferramentas/','forja_cards'],74=>['/builds/','forja_builds_hub'],350=>['/radar-dnd/',''],351=>['/doutor-destino-dnd-5e-build/','forja_build'],69=>['/voldemort-dnd-5e-build-bruxo/','forja_build'],999=>['/noticia-sintetica/','']];
foreach($fixtures as $id=>[$url,$tag]){$posts[$id]=new WP_Post($id,$tag);$urls[$url]=$id;if($tag)$tags[$tag]=true;}
$posts[999]->post_title='Notícia sintética dinâmica';$posts[999]->post_type='post';
require $plugin.'/forja-home-b5-votacao-02.php';
// Simulate coexistence: original legacy hook identities are registered without executing old plugin.
add_filter('do_shortcode_tag','forja_home_b3_hotfix_shortcode',20,4);
add_filter('do_shortcode_tag','forja_home_b4_trocar_votacao',80,4);
add_filter('do_shortcode_tag',['Forja_Home_V2_Candidate','replace'],200,4);
add_filter('template_include','fmhc_template_inicial',99);
add_action('wp_head','fmhc_estilo_inicial',99);
add_action('wp_enqueue_scripts','forja_home_b4_enqueue',25);
add_action('wp_enqueue_scripts',['Forja_Home_V2_Candidate','enqueue'],200);
run_action('wp');
check(hook_count('do_shortcode_tag')===1,'one Home render filter with legacy hooks present');
check(hook_count('template_include')===1&&hook_count('wp_head')===2,'one template correction and style callback');
check(Forja_Home_Front_Page::template('original')===get_page_template(),'editable page template selected');
ob_start();Forja_Home_Front_Page::style();$css=ob_get_clean();check(strpos($css,'forja-home-correcao')!==false,'native title style');
run_action('wp_enqueue_scripts');
check(count($assets)===2,'one CSS and one external JS at preserved handles');
check($dequeued===['fmd20-navigation'],'theme controller dequeued only for Home');
ob_start();Forja_Home_Renderer::navigation_head();$nav_inline=ob_get_clean();check(strpos($nav_inline,'forja-home-navigation-js')!==false&&strpos($nav_inline,'(max-width:900px)')!==false,'early controller in head');
foreach($assets as $url){$rel=substr($url,strlen(FORJA_HOME_B5_URL));check(is_file($plugin.'/'.$rel),'asset exists '.$rel);}
function render_tag($tag,$atts=[]){return Forja_Home_Renderer::render('ORIGINAL',$tag,$atts,[]);}
$hero=render_tag('forja_home_hero');
check(substr_count($hero,'id="fmb-home-hero-title"')===1 && strpos($hero,'Duncan, o Alto (Dunk)')!==false&&strpos($hero,'Explorar talentos')!==false,'approved hero and highlights');
check(strpos(render_tag('forja_home_hero',['builds_url'=>'https://forjamineirad20.com.br/custom/']),'/custom/')!==false,'hero attribute preserved');
$cycle=render_tag('forja_home_build_cycle');
check(substr_count($cycle,'id="votacao-proxima-build"')===1&&strpos($cycle,'data-forja-b5-vote="02"')!==false&&strpos($cycle,'Percy Jackson')!==false,'B5 ballot and candidates');
check(strpos($cycle,'Notícia sintética dinâmica')!==false&&$last_query['tax_query'][0]['terms']===['noticias-dnd','noticias-de-warcraft'],'dynamic Radar query and title');
$lib=render_tag('forja_home_featured_guide');
check(substr_count($lib,'id="biblioteca"')===1&&substr_count($lib,'id="oficina"')===1&&substr_count($lib,'id="fv2-data"')===1,'library workshop and data once');
check(substr_count($lib,'class="fv2-guide"')===4&&substr_count($lib,'class="fvo-card"')===3&&strpos($lib,'%%ASSET_BASE%%')===false,'server rendered four cards and three tools');
check(strpos($lib,'<noscript>')!==false,'no-JS fallback retained');
$posts[318]->post_status='draft';check(strpos(render_tag('forja_home_hero'),'Explorar talentos')===false,'draft highlight falls back');check(strpos(render_tag('forja_home_featured_guide'),'id="biblioteca"')===false,'draft guide falls back');$posts[318]->post_status='publish';
$posts[247]->post_password='secret';$g=render_tag('forja_home_featured_guide');check(strpos($g,'melhores-magias-para-bruxo-dd-5e-2024/')===false,'protected guide not linked in fallback');$posts[247]->post_password='';
unset($tags['forja_npcs']);check(strpos(render_tag('forja_home_featured_guide'),'id="oficina"')===false,'missing tool shortcode falls back');$tags['forja_npcs']=true;
$posts[426]->post_status='draft';$fallback=render_tag('forja_home_build_cycle');check(strpos($fallback,'data-forja-b4-vencedor')!==false&&strpos($fallback,'data-fmb-vote')===false&&strpos($fallback,'data-forja-b5-vote')===false,'historical winner without reopened round');$posts[426]->post_status='publish';
check(!Forja_Home_Renderer::published('https://example.com/melhores-talentos-para-bruxo-dnd-2024/'),'external URL rejected');
$menu=Forja_Home_Front_Page::fallback_menu(['echo'=>false]);check(strpos($menu,'/guias/')!==false&&strpos($menu,'/#guias')===false,'canonical menu fallback');
$front=false;$assets=[];$dequeued=[];Forja_Home_B5::enqueue();ob_start();Forja_Home_Renderer::navigation_head();$off=ob_get_clean();check(!$assets&&!$dequeued&&$off==='','outside Home no asset or navigation override');check(render_tag('forja_home_hero')==='ORIGINAL'&&Forja_Home_Front_Page::template('original')==='original','outside Home unchanged');$front=true;$admin=true;check(render_tag('forja_home_build_cycle')==='ORIGINAL','admin unchanged');$admin=false;$theme='other';check(!Forja_Home_Front_Page::active(),'other theme unchanged');$theme='forja-mineira-d20';
$hooks=[];$assets=[];$dequeued=[];Forja_Home_Front_Page::init();Forja_Home_Renderer::init();run_action('wp');run_action('wp_enqueue_scripts');check(hook_count('do_shortcode_tag')===1&&count($assets)===2&&strpos(render_tag('forja_home_featured_guide'),'id="biblioteca"')!==false,'works without legacy plugins');
$navfile=$plugin.'/assets/js/home-navigation.js';$navtmp=$navfile.'.test-disabled';rename($navfile,$navtmp);try{$dequeued=[];Forja_Home_B5::enqueue();check(!$dequeued,'missing navigation does not dequeue theme');}finally{rename($navtmp,$navfile);}
if (getenv('HOME_FIXTURE')) file_put_contents(getenv('HOME_FIXTURE'),json_encode(['hero'=>$hero,'cycle'=>$cycle,'library'=>$lib],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
echo "TOTAL=$checks\n";
