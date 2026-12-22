import requests,re,json,random,time,statistics as st,sys
B="http://localhost:8099"
def buyer(cfg,rec):
    s=requests.Session(); s.headers["X-Lab"]=json.dumps(cfg); z=lambda:str(random.randint(43001,45999))
    s.get(B+f"/?add-to-cart={random.randint(IDS[0],IDS[-1])}",timeout=60)
    def t(name,f):
        a=time.perf_counter(); r=f(); rec.setdefault(name,[]).append((time.perf_counter()-a)*1000); return r
    h=t("checkout",lambda:s.get(B+"/checkout/",timeout=60)).text
    n1=re.search(r'"update_order_review_nonce":"(\w+)"',h).group(1); n2=re.search(r'name="woocommerce-process-checkout-nonce" value="(\w+)"',h).group(1)
    rec.setdefault("frag_script",[]).append(int("cart-fragments" in h))
    zz=z(); pd={"billing_first_name":"A","billing_last_name":"B","billing_country":"US","billing_address_1":"1 St","billing_city":"Canton","billing_state":"OH","billing_postcode":zz,"billing_phone":"3305550100","billing_email":"b@example.test"}
    def uor(p): return s.post(B+"/?wc-ajax=update_order_review",data={"security":n1,"payment_method":"cod","country":"US","state":"OH","postcode":p,"city":"Canton","address":"1 St","s_country":"US","s_state":"OH","s_postcode":p,"s_city":"Canton","s_address":"1 St","has_full_address":"true","post_data":""},timeout=60)
    r=t("zip change",lambda:uor(zz)); assert r.json()["result"]=="success",r.text[:300]
    t("refresh, same zip",lambda:uor(zz)); t("fragments",lambda:s.post(B+"/?wc-ajax=get_refreshed_fragments",timeout=60))
    m=re.search(r'name="shipping_method\[0\]"[^>]*value="([^"]+)"',r.json()["fragments"][".woocommerce-checkout-review-order-table"]); 
    d=dict(pd,payment_method="cod",**{"woocommerce-process-checkout-nonce":n2,"shipping_method[0]":m.group(1) if m else ""})
    r=t("place order",lambda:s.post(B+"/?wc-ajax=checkout",data=d,timeout=60)); assert r.json()["result"]=="success",r.text[:400]
def run(cfgs,n):
    R={k:{} for k in cfgs}; buyer({}, {})
    for i in range(n):
        ks=list(cfgs); random.shuffle(ks)
        for k in ks: buyer(cfgs[k],R[k])
    return R
IDS=json.load(open("ids.json"))
def show(R):
    for k,r in R.items(): print(f"{k:28}"," | ".join(f"{a} {st.median(v):.0f}" for a,v in r.items() if a!="frag_script"),"| frag script on checkout",max(r["frag_script"]),flush=True)
