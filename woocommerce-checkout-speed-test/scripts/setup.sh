cd /var/www/html; W="wp --allow-root"
$W core install --url=http://localhost:8099 --title=CKL --admin_user=lab --admin_password=$(head -c12 /dev/urandom|md5sum|cut -c1-20) --admin_email=lab@example.test --skip-email
$W core version; $W plugin activate woocommerce redis-cache; $W rewrite structure '/%postname%/' >/dev/null
$W eval 'foreach(["woocommerce_coming_soon"=>"no","woocommerce_default_country"=>"US:OH","woocommerce_enable_guest_checkout"=>"yes","woocommerce_cod_settings"=>["enabled"=>"yes","title"=>"COD"],"woocommerce_ship_to_countries"=>""] as $k=>$v)update_option($k,$v);
 $z=new WC_Shipping_Zone();$z->set_zone_name("US");$z->add_location("US","country");$z->save();$z->add_shipping_method("lab_carrier");
 for($i=1;$i<=200;$i++){$p=new WC_Product_Simple();$p->set_name("Item $i");$p->set_regular_price((string)(9+$i%40));$p->set_sku("I$i");$p->set_weight(1);$p->save();}
 wp_update_post(["ID"=>wc_get_page_id("checkout"),"post_content"=>"[woocommerce_checkout]"]);wp_update_post(["ID"=>wc_get_page_id("cart"),"post_content"=>"[woocommerce_cart]"]);echo wc_get_page_id("checkout"),"\n";'
$W wc hpos enable --ignore-plugin-compatibility | tail -1; $W option get woocommerce_custom_orders_table_enabled; $W rewrite flush --hard; cat .htaccess | head -5
php -r 'echo "opcache ini ",ini_get("opcache.enable"),"\n";'; php -v | head -1; $W plugin list --fields=name,status,version
