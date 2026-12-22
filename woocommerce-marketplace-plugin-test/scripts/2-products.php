<?php $s=(int)$args[0];$v=get_option('lab_vendors');
foreach($v as $n=>$u){if($n%5!==$s)continue;for($i=1;$i<=20;$i++){$p=new WC_Product_Simple();$p->set_name("Vendor ".($n+1)." product $i");$p->set_regular_price((string)(10+$i));$p->set_status('publish');$p->set_sku("V".($n+1)."-$i");$p->set_description(str_repeat('Lab product text. ',20));$id=$p->save();wp_update_post(['ID'=>$id,'post_author'=>$u]);}}
echo "shard $s done\n";
