<?php // args: count seed show
[$n,$seed,$show]=[(int)$args[0],(int)$args[1],($args[2]??'')==='show']; global $wpdb; mt_srand($seed);
$buyer=get_user_by('login','buyer')->ID; wp_set_current_user($buyer); wc_load_cart(); $V=get_option('lab_vendors');
$gw=WC()->payment_gateways()->payment_gateways()['cod']; $q=[];
for($i=0;$i<$n;$i++){WC()->cart->empty_cart(); $ks=(array)array_rand(array_flip(range(0,49)),3); if($show)$ks=[0,1,2];
 foreach($ks as $k){$pid=wc_get_product_id_by_sku('V'.($k+1).'-'.($show?10:mt_rand(1,20)));WC()->cart->add_to_cart($pid,1);} WC()->cart->calculate_totals();
 $d=['payment_method'=>'cod','billing_first_name'=>'Lab','billing_last_name'=>'Buyer','billing_address_1'=>'1 Test St','billing_city'=>'Canton','billing_state'=>'OH','billing_postcode'=>'44702','billing_country'=>'US','billing_email'=>'buyer@example.test','billing_phone'=>'3305550100','ship_to_different_address'=>false,'order_comments'=>'','createaccount'=>0,'terms'=>1,'shipping_method'=>[]];
 foreach($d as $k=>$v)if(strpos($k,'billing_')===0&&$k!=='billing_email'&&$k!=='billing_phone')$d['shipping_'.substr($k,8)]=$v;
 $b=$wpdb->num_queries; $id=WC()->checkout()->create_order($d); if(is_wp_error($id)){echo $id->get_error_message();exit;} $o=wc_get_order($id); do_action('woocommerce_checkout_order_processed',$id,$d,$o); $gw->process_payment($id); $q[]=$wpdb->num_queries-$b;}
echo "orders $n, queries per checkout: median ",(function($a){sort($a);return $a[intdiv(count($a),2)];})($q)," (",min($q),"-",max($q),")\n";
if($show){$o=wc_get_order($id);echo "order $id total ",$o->get_total()," status ",$o->get_status(),"\n";
 foreach($wpdb->get_results("select id,parent_order_id,type,status,total_amount from {$wpdb->prefix}wc_orders order by id") as $x)echo "  wc_orders ",json_encode($x),"\n";
 echo "  shop_order rows still in wp_posts: ",$wpdb->get_var("select count(*) from $wpdb->posts where post_type='shop_order'"),", placeholders ",$wpdb->get_var("select count(*) from $wpdb->posts where post_type like 'shop_order_placehold'"),"\n";
 foreach($wpdb->get_col('show tables') as $t)if(preg_match('/dokan|wcfm|pv_/',$t)&&($c=$wpdb->get_var("select count(*) from `$t`")))echo "  $t: $c rows ",substr(json_encode($wpdb->get_row("select * from `$t` limit 1")),0,520),"\n";}
