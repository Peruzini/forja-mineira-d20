<?php
define('ABSPATH', __DIR__);
define('OBJECT','OBJECT');
class WP_Post { public $ID=101; public $post_type='page'; public $post_status='publish'; public $post_password=''; public $post_name='guia-bruxo-5e-2024'; public $post_parent=0; public $post_content='[forja_guia_bruxo_2024]'; }
function get_page_by_path($path,$output=OBJECT,$type='page'){return $GLOBALS['page'];}
function home_url($path){return 'https://example.invalid'.$path;}
function has_shortcode($s,$t){return strpos($s,'['.$t.']')!==false;}
function shortcode_exists($s){return $GLOBALS['registered'];}
function apply_filters($name,$default,$id){if($name!=='forja_d20_guia_bruxo_public_ready'||$default!==false||$id!==101)throw new Exception('unexpected filter');return $GLOBALS['ready'];}
function get_permalink($p){return $GLOBALS['url'];}
function wp_get_canonical_url($p){return $GLOBALS['canonical'];}
require __DIR__.'/../../plugins/forja-mineira-builds/includes/class-build-shortcode.php';
$m=new ReflectionMethod('FMB_Build_Shortcode','default_guide_url');$m->setAccessible(true);
$fallback=home_url('/?s=Bruxo');$target=home_url('/guia-bruxo-5e-2024/');
$cases=['absent'=>['page',null],'draft'=>['post_status','draft'],'pending'=>['post_status','pending'],'future'=>['post_status','future'],'private'=>['post_status','private'],'trash'=>['post_status','trash'],'password'=>['post_password','secret'],'wrong type'=>['post_type','post'],'wrong slug'=>['post_name','guia-do-bruxo'],'nested'=>['post_parent',22],'wrong shortcode'=>['post_content','[other]'],'unregistered'=>['registered',false],'not authorized'=>['ready',false],'non boolean approval'=>['ready',1],'wrong permalink'=>['url','https://example.invalid/other/'],'noncanonical'=>['canonical','https://example.invalid/other/'],'valid future release'=>['valid',true]];
foreach($cases as $name=>$c){$page=new WP_Post;$registered=true;$ready=true;$url=$target;$canonical=$target;[$key,$val]=$c;if(property_exists($page,$key)){$page->$key=$val;}elseif($key!=='valid'){$GLOBALS[$key]=$val;}$actual=$m->invoke(null);$expected=$key==='valid'?$target:$fallback;if($actual!==$expected)throw new Exception($name.' got '.$actual);echo "PASS ".$name.PHP_EOL;}
