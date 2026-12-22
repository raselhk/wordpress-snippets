<?php
foreach(['woocommerce_store_address'=>'1 Test St','woocommerce_default_country'=>'US:OH','woocommerce_currency'=>'USD','woocommerce_coming_soon'=>'no','woocommerce_enable_guest_checkout'=>'yes','woocommerce_cod_settings'=>['enabled'=>'yes','title'=>'COD']] as $k=>$v)update_option($k,$v);
$ids=[];for($i=1;$i<=50;$i++){$ids[]=wp_insert_user(['user_login'=>sprintf('vendor%02d',$i),'user_email'=>"vendor$i@example.test",'user_pass'=>wp_generate_password(20),'display_name'=>"Vendor $i",'role'=>'customer']);}
wp_insert_user(['user_login'=>'buyer','user_email'=>'buyer@example.test','user_pass'=>wp_generate_password(20),'role'=>'customer']);
update_option('lab_vendors',$ids);echo count($ids)," vendors\n";
