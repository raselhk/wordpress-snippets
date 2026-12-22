<?php $r=['dokan'=>'seller','wcfm'=>'wcfm_vendor','wcv'=>'vendor'][$args[0]]; global $wpdb;
foreach(get_option('lab_vendors') as $n=>$id){$u=new WP_User($id);$u->set_role($r);$name='Lab Store '.($n+1);
 if($r==='seller'){update_user_meta($id,'dokan_enable_selling','yes');$v=dokan()->vendor->get($id);$v->set_store_name($name);$v->save();}
 if($r==='wcfm_vendor'){update_user_meta($id,'wcfmmp_profile_settings',['store_name'=>$name,'store_slug'=>"lab-store-".($n+1)]);update_user_meta($id,'store_name',$name);update_user_meta($id,'wcfmmp_store_name',$name);}
 if($r==='vendor'){update_user_meta($id,'pv_shop_name',$name);update_user_meta($id,'pv_shop_slug',"lab-store-".($n+1));}}
if($r==='seller'){update_option('dokan_selling',array_merge((array)get_option('dokan_selling',[]),['commission_type'=>'fixed','admin_percentage'=>'10','additional_fee'=>'0']));}
if($r==='wcfm_vendor'){update_option('wcfm_commission_options',array_merge((array)get_option('wcfm_commission_options',[]),['commission_for'=>'vendor','commission_mode'=>'percent','commission_percent'=>'90']));}
if($r==='vendor'){update_option('wcvendors_vendor_commission_rate','90');}
echo $r,' ',count(get_users(['role'=>$r,'fields'=>'ID'])),"\n";
