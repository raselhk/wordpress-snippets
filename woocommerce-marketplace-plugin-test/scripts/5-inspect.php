<?php global $wpdb; $t=array_filter($wpdb->get_col('show tables'),fn($x)=>preg_match('/dokan|wcfm|wcv|pv_|commission/i',$x));
echo "tables(",count($t),"): ",implode(' ',$t),"\n";
echo "roles: ",implode(' ',array_diff(array_keys(wp_roles()->roles),['administrator','editor','author','contributor','subscriber','customer','shop_manager'])),"\n";
$f='Automattic\WooCommerce\Utilities\FeaturesUtil';$c=$f::get_compatible_plugins_for_feature('custom_order_tables',true);
foreach(['compatible','incompatible','uncertain'] as $k)echo "hpos $k: ",implode(' ',$c[$k]),"\n";
$c=$f::get_compatible_plugins_for_feature('cart_checkout_blocks',true);foreach(['compatible','incompatible','uncertain'] as $k)echo "blocks $k: ",implode(' ',$c[$k]),"\n";
foreach(get_posts(['post_type'=>'page','numberposts'=>-1]) as $p)echo "page $p->ID $p->post_name | ";
echo "\nhpos on: ",get_option('woocommerce_custom_orders_table_enabled'),"\n";
