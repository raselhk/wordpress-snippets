INSERT INTO wp_posts (ID,post_author,post_date,post_date_gmt,post_content,post_title,post_excerpt,post_status,post_name,to_ping,pinged,post_modified,post_modified_gmt,post_content_filtered,post_type) SELECT 100000+seq,1,NOW()-INTERVAL seq MINUTE,NOW()-INTERVAL seq MINUTE,'',CONCAT('Order ',seq),'','wc-completed',CONCAT('order-',seq),'','',NOW(),NOW(),'','shop_order' FROM seq_1_to_50000;
INSERT INTO wp_postmeta (post_id,meta_key,meta_value) SELECT 100000+s.seq,CONCAT('_lab_order_field_',k.seq),CONCAT('value ',s.seq) FROM seq_1_to_50000 s JOIN seq_1_to_35 k;
INSERT INTO wp_postmeta (post_id,meta_key,meta_value) SELECT 100000+seq,'_billing_email',CONCAT('c',seq,'@example.test') FROM seq_1_to_50000;
INSERT INTO wp_postmeta (post_id,meta_key,meta_value) SELECT 100000+seq,'_order_total','20.00' FROM seq_1_to_50000;
INSERT INTO wp_wc_orders (id,status,currency,type,tax_amount,total_amount,customer_id,billing_email,date_created_gmt,date_updated_gmt,parent_order_id,payment_method) SELECT 100000+seq,'wc-completed','USD','shop_order',0,20,0,CONCAT('c',seq,'@example.test'),NOW()-INTERVAL seq MINUTE,NOW()-INTERVAL seq MINUTE,0,'cod' FROM seq_1_to_50000;
INSERT INTO wp_wc_orders_meta (order_id,meta_key,meta_value) SELECT 100000+s.seq,CONCAT('_lab_field_',k.seq),CONCAT('value ',s.seq) FROM seq_1_to_50000 s JOIN seq_1_to_10 k;
ANALYZE TABLE wp_posts,wp_postmeta,wp_wc_orders,wp_wc_orders_meta;
