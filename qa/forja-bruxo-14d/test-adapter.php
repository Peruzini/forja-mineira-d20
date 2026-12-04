<?php
require __DIR__.'/adapter.php';
class WP_Post {
    public $ID,$post_type='page',$post_status='publish',$post_password='',$post_parent=0,$post_name='guia-bruxo-5e-2024',$post_content='[forja_guia_bruxo_2024]';
    function __construct($id) {$this->ID=$id;}
}
$gate=false;$choice=null;$registered=true;$posts=[];$urls=[];$canon=[];$n=0;
function apply_filters($key,$default){global $gate,$choice;return $key===FMC_Pillar_S14_Candidate::GATE?$gate:$choice;}
function get_post($id){global $posts;return $posts[$id]??null;}
function home_url($path){return 'https://forjamineirad20.com.br'.$path;}
function get_permalink($id){global $urls;return $urls[$id]??'';}
function wp_get_canonical_url($id){global $canon;return $canon[$id]??'';}
function shortcode_exists($s){global $registered;return $registered;}
function has_shortcode($c,$s){return strpos($c,'['.$s.']')!==false;}
function check($ok,$label){global $n;if(!$ok){throw new RuntimeException('FAIL '.$label);}echo 'PASS '.(++$n).' '.$label.PHP_EOL;}
foreach(FMC_Pillar_S14_Candidate::catalog() as $c){$posts[$c['id']]=new WP_Post($c['id']);$urls[$c['id']]=$canon[$c['id']]=home_url($c['path']);}
$id=999;$posts[$id]=new WP_Post($id);$urls[$id]=$canon[$id]=home_url(FMC_Pillar_S14_Candidate::SLUG);
$class='FMC_Pillar_S14_Candidate';
check($class::proposed_node()['page_id']===null && !$class::proposed_node()['publicationReady'],'node remains inactive');
check($class::matrix('r39')===['invocacoes','magias','itens'],'R39 intact');
check($class::matrix('r25')===['invocacoes','magias','talentos'],'R25 visual alternative');
check($class::matrix('bad')===[],'unknown matrix empty');
check($class::registry_delta($id)===[],'default gate closed');
$gate=1;check($class::registry_delta($id)===[],'nonboolean gate closed');
$gate=true;check($class::registry_delta($id)===[],'no selected matrix');
$choice='r39';check($class::registry_delta($id)===[],'missing Itens art blocks matrix');
$choice='r25';check($class::registry_delta(null)===[],'missing real ID');
foreach(['draft','private','future','pending','trash'] as $s){$posts[$id]->post_status=$s;check($class::registry_delta($id)===[],'reject '.$s);}$posts[$id]->post_status='publish';
$posts[$id]->post_password='secret';check($class::registry_delta($id)===[],'password');$posts[$id]->post_password='';
$posts[$id]->post_type='post';check($class::registry_delta($id)===[],'wrong type');$posts[$id]->post_type='page';
$posts[$id]->post_parent=5;check($class::registry_delta($id)===[],'nested');$posts[$id]->post_parent=0;
$posts[$id]->post_name='wrong';check($class::registry_delta($id)===[],'wrong slug');$posts[$id]->post_name='guia-bruxo-5e-2024';
$posts[$id]->post_content='[other]';check($class::registry_delta($id)===[],'wrong shortcode');$posts[$id]->post_content='[forja_guia_bruxo_2024]';
$registered=false;check($class::registry_delta($id)===[],'unregistered shortcode');$registered=true;
$canon[$id]='https://example.org/';check($class::registry_delta($id)===[],'wrong canonical');$canon[$id]=$urls[$id];
$urls[$id]='https://example.org/';check($class::registry_delta($id)===[],'wrong permalink');$urls[$id]=$canon[$id];
check($class::registry_delta($id)['nodes']['guia_bruxo']['page_id']===$id,'valid hypothetical future delta');
check(count($class::cards('r25',false,$id))===3,'three eligible targets');
check($class::cards('r39',false,$id)===[],'mismatched matrix not rendered');
$posts[318]->post_status='draft';check(count($class::cards('r25',false,$id))===2,'draft target excluded');
$posts[156]->post_password='secret';check(count($class::cards('r25',false,$id))===1,'password target excluded');
$canon[247]='https://example.org/';check($class::render('r25','assets',false,$id)==='','no section with zero eligible targets');
$gate=false;check($class::render('r25','assets',false,$id)==='','no public runtime when closed');
foreach(['r39','r25'] as $m){$html=$class::render($m,'assets');check(substr_count($html,'<article')===3,'three preview cards '.$m);check(strpos($html,'href=')===false,'no preview links '.$m);check(substr_count($html,'<section')===1,'one section '.$m);}
check(strpos($class::render('r39','assets'),'Arte S14 pendente')!==false,'missing art explicitly labeled');
check(substr_count($class::render('r25','assets'),'<picture')===3,'three approved art families');
echo "TOTAL $n/$n PASS\n";
