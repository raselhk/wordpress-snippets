<?php // Checkout lab: per-request log + switches read from wp-content/lab.json. Local container only.
$GLOBALS['lab']=['ship'=>0,'mail'=>0]; $GLOBALS['labcfg']=json_decode($_SERVER['HTTP_X_LAB']??'{}',true)?:[];
function labc($k,$d=0){return $GLOBALS['labcfg'][$k]??$d;}
add_filter('pre_wp_mail',function(){$GLOBALS['lab']['mail']++;usleep((int)(labc('mail_ms')*1000));return true;});
if(labc('defer'))add_filter('woocommerce_defer_transactional_emails','__return_true');
if(labc('nofrag'))add_action('wp_enqueue_scripts',function(){wp_dequeue_script('wc-cart-fragments');},99);
add_action('woocommerce_shipping_init',function(){class Lab_Carrier extends WC_Shipping_Method{
 function __construct($i=0){$this->id='lab_carrier';$this->instance_id=absint($i);$this->method_title='Lab carrier';$this->title='Lab carrier';$this->enabled='yes';$this->supports=['shipping-zones'];}
 function calculate_shipping($p=[]){$k='lab_rate_'.md5($p['destination']['country'].$p['destination']['postcode'].count($p['contents']));$r=labc('ship_cache')?get_transient($k):false;
  if($r===false){$GLOBALS['lab']['ship']++;usleep((int)(labc('ship_ms')*1000));$r=8;if(labc('ship_cache'))set_transient($k,$r,3*3600);}
  $this->add_rate(['id'=>$this->get_rate_id(),'label'=>'Lab carrier','cost'=>$r]);}}});
add_filter('woocommerce_shipping_methods',function($m){$m['lab_carrier']='Lab_Carrier';return $m;});
register_shutdown_function(function(){if(PHP_SAPI==='cli')return;global $wpdb;$ms=(microtime(true)-$_SERVER['REQUEST_TIME_FLOAT'])*1000;
 @file_put_contents('/tmp/lab.log',json_encode(['u'=>$_SERVER['REQUEST_URI'],'ms'=>round($ms,1),'q'=>$wpdb->num_queries,'mb'=>round(memory_get_peak_usage()/1048576,1)]+$GLOBALS['lab'])."\n",FILE_APPEND);});
