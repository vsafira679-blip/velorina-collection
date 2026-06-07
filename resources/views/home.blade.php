<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings['shop_name'] ?? 'Velorina Collection' }} — Premium Muslimah Fashion</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        :root{
            --cream:#F5F0E8;--cream2:#EDE6D8;--cream3:#E0D5C2;
            --white:#FFFFFF;--black:#2C2416;--brown:#6B4C2A;--text:#2C2416;--brown-dark:#4D331F;
            --gray:#8B7E6E;--border:#DDD5C5;--gold:#C6A15B;--pink:#FAF3EC;
        }
        body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--black);font-weight:300;}

        /* MARQUEE */
        .marquee-strip{background:var(--black);padding:11px 0;overflow:hidden;white-space:nowrap;}
        .marquee-track{display:inline-flex;animation:marquee 32s linear infinite;}
        @keyframes marquee{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
        .marquee-item{font-size:9px;font-weight:500;letter-spacing:3.5px;text-transform:uppercase;color:rgba(255,255,255,.45);padding:0 28px;display:inline-flex;align-items:center;gap:12px;}
        .marquee-item::after{content:'✦';font-size:6px;color:var(--gold);}

        /* NAVBAR */
        .navbar{position:sticky;top:0;z-index:1000;background:#F5F0E8;border-bottom:1px solid var(--border);padding:0 48px;height:68px;display:flex;align-items:center;justify-content:space-between;}
        .nav-logo{font-family:'Playfair Display',serif;font-size:16px;font-weight:400;letter-spacing:3px;text-transform:uppercase;color:var(--black);text-decoration:none;}
        .nav-links{display:flex;gap:32px;list-style:none;}
        .nav-links a{font-size:10px;font-weight:500;letter-spacing:2.5px;text-transform:uppercase;color:var(--black);text-decoration:none;opacity:.65;transition:opacity .2s;}
        .nav-links a:hover{opacity:1;}
        .nav-actions{display:flex;align-items:center;gap:12px;}
        .nav-icons{display:flex;align-items:center;gap:10px;}
        .nav-icon{width:32px;height:32px;display:flex;align-items:center;justify-content:center;border:none;border-radius:8px;background:transparent;color:var(--text);cursor:pointer;transition:all .2s;font-size:0;text-decoration:none;position:relative;}
        .nav-icon:hover{background:var(--cream2);color:var(--black);}
        .nav-icon svg{width:18px;height:18px;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round;}
        .nav-user{font-size:11px;color:var(--gray);}
        .nav-btn-plain{font-size:9.5px;font-weight:500;letter-spacing:2px;text-transform:uppercase;color:var(--black);text-decoration:none;border:none;padding:7px 4px;background:none;font-family:'DM Sans',sans-serif;cursor:pointer;opacity:.7;transition:opacity .2s;}
        .nav-btn-plain:hover{opacity:1;}
        .nav-btn-dark{background:var(--black);color:var(--cream);padding:7px 20px;font-family:'DM Sans',sans-serif;font-size:9.5px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;border-radius:40px;text-decoration:none;display:inline-block;transition:opacity .2s;border:none;}
        .nav-btn-dark:hover{opacity:.8;}

        /* BURGER MENU */
        .burger{display:none;flex-direction:column;justify-content:center;gap:5px;width:36px;height:36px;background:transparent;border:none;cursor:pointer;padding:4px;border-radius:8px;transition:background .2s;}
        .burger:hover{background:var(--cream2);}
        .burger span{display:block;width:22px;height:1.5px;background:var(--black);border-radius:2px;transition:all .3s;}
        .burger.open span:nth-child(1){transform:translateY(6.5px) rotate(45deg);}
        .burger.open span:nth-child(2){opacity:0;transform:scaleX(0);}
        .burger.open span:nth-child(3){transform:translateY(-6.5px) rotate(-45deg);}
        .mobile-menu{position:fixed;top:0;left:0;width:100%;height:100%;background:var(--cream);z-index:999;transform:translateX(100%);transition:transform .35s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;overflow-y:auto;}
        .mobile-menu.open{transform:translateX(0);}
        .mobile-menu-header{display:flex;align-items:center;justify-content:space-between;padding:0 24px;height:68px;border-bottom:1px solid var(--border);flex-shrink:0;}
        .mobile-menu-logo{font-family:'Playfair Display',serif;font-size:16px;font-weight:400;letter-spacing:3px;text-transform:uppercase;color:var(--black);text-decoration:none;}
        .mobile-menu-close{width:36px;height:36px;border-radius:50%;background:var(--cream2);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--black);transition:background .2s;}
        .mobile-menu-close:hover{background:var(--cream3);}
        .mobile-menu-links{padding:24px;display:flex;flex-direction:column;gap:4px;flex:1;}
        .mobile-menu-links a{font-size:11px;font-weight:500;letter-spacing:2.5px;text-transform:uppercase;color:var(--black);text-decoration:none;padding:16px 12px;border-bottom:1px solid var(--border);opacity:.7;transition:all .2s;display:block;}
        .mobile-menu-links a:hover,.mobile-menu-links a:active{opacity:1;padding-left:20px;}
        .mobile-menu-footer{padding:24px;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:12px;}
        @media(max-width:768px){.burger{display:flex;}.nav-links{display:none;}.navbar{padding:0 20px;}}

        /* HERO */
        .hero{background:var(--cream);min-height:90vh;display:grid;grid-template-columns:1fr 1fr;overflow:hidden;}
        .hero-left{padding:90px 52px 60px;display:flex;flex-direction:column;justify-content:center;}
        .hero-eyebrow{font-size:9px;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:22px;display:flex;align-items:center;gap:12px;}
        .hero-eyebrow::before{content:'';display:block;width:28px;height:1px;background:var(--gold);}
        .hero h1{font-family:'Playfair Display',serif;font-size:clamp(3rem,4.8vw,5rem);font-weight:400;line-height:1.05;color:var(--black);margin-bottom:20px;}
        .hero-desc{font-size:13px;color:var(--gray);line-height:1.85;max-width:360px;margin-bottom:36px;}
        .hero-actions{display:flex;align-items:center;gap:22px;}
        .btn-hero{background:var(--black);color:white;border:none;padding:14px 34px;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:500;letter-spacing:2.5px;text-transform:uppercase;cursor:pointer;border-radius:40px;text-decoration:none;display:inline-block;transition:opacity .2s;}
        .btn-hero:hover{opacity:.8;}
        .btn-hero-ghost{font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;color:var(--black);text-decoration:none;opacity:.55;transition:opacity .2s;}
        .btn-hero-ghost:hover{opacity:1;}
        .hero-stats{display:flex;gap:40px;margin-top:52px;padding-top:32px;border-top:1px solid var(--border);}
        .hero-stat-num{font-family:'Playfair Display',serif;font-size:28px;font-weight:400;color:var(--black);line-height:1;}
        .hero-stat-label{font-size:9px;color:var(--gray);letter-spacing:1.5px;text-transform:uppercase;margin-top:4px;}
        .hero-right{position:relative;overflow:hidden;}
        .hero-right img{width:100%;height:100%;object-fit:cover;object-position:center top;display:block;}

        /* KEUNGGULAN */
        .keu-section{background:var(--cream2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:0 48px;}
        .keu-grid{display:grid;grid-template-columns:repeat(4,1fr);max-width:1200px;margin:0 auto;}
        .keu-item{display:flex;flex-direction:column;align-items:center;text-align:center;padding:36px 20px;cursor:pointer;position:relative;transition:background .2s;}
        .keu-item:not(:last-child){border-right:1px solid var(--border);}
        .keu-item:hover{background:rgba(107,76,42,.05);}
        .keu-item:active{transform:scale(.98);}
        .keu-icon-wrap{width:60px;height:60px;border:1.5px solid var(--brown);border-radius:50%;display:flex;align-items:center;justify-content:center;margin-bottom:16px;transition:all .25s;background:transparent;}
        .keu-item:hover .keu-icon-wrap{background:var(--brown);border-color:var(--brown);}
        .keu-item:hover .keu-icon-wrap svg{stroke:white;}
        .keu-icon-wrap svg{width:24px;height:24px;stroke:var(--brown);stroke-width:1.5;fill:none;stroke-linecap:round;stroke-linejoin:round;transition:stroke .25s;}
        .keu-title{font-family:'Playfair Display',serif;font-size:14px;font-weight:500;color:var(--black);margin-bottom:8px;}
        .keu-desc{font-size:12px;color:var(--gray);line-height:1.75;max-width:170px;}
        .keu-arrow{font-size:10px;color:var(--brown);margin-top:10px;opacity:0;transition:opacity .2s;letter-spacing:1px;font-weight:500;}
        .keu-item:hover .keu-arrow{opacity:1;}

        /* MODAL */
        .keu-modal-overlay{position:fixed;inset:0;background:rgba(44,36,22,.45);z-index:5000;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:opacity .25s;backdrop-filter:blur(4px);}
        .keu-modal-overlay.open{opacity:1;pointer-events:all;}
        .keu-modal{background:var(--cream);border-radius:24px;padding:44px 40px;max-width:420px;width:100%;position:relative;transform:translateY(16px) scale(.97);transition:transform .25s;box-shadow:0 24px 60px rgba(44,36,22,.18);}
        .keu-modal-overlay.open .keu-modal{transform:translateY(0) scale(1);}
        .keu-modal-close{position:absolute;top:16px;right:16px;width:32px;height:32px;border-radius:50%;background:var(--cream2);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--gray);transition:all .2s;}
        .keu-modal-close:hover{background:var(--cream3);color:var(--black);}
        .keu-modal-icon{width:64px;height:64px;border:2px solid var(--brown);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;}
        .keu-modal-icon svg{width:28px;height:28px;stroke:var(--brown);stroke-width:1.5;fill:none;stroke-linecap:round;stroke-linejoin:round;}
        .keu-modal-title{font-family:'Playfair Display',serif;font-size:22px;font-weight:400;color:var(--black);text-align:center;margin-bottom:12px;}
        .keu-modal-body{font-size:13.5px;color:var(--gray);line-height:1.9;text-align:center;}
        .keu-modal-points{list-style:none;margin-top:18px;text-align:left;}
        .keu-modal-points li{font-size:12.5px;color:var(--gray);padding:8px 0;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;}
        .keu-modal-points li:last-child{border-bottom:none;}
        .keu-modal-points li::before{content:'✦';color:var(--gold);font-size:8px;flex-shrink:0;}

        /* PROMO SLIDER */
        .promo-slider-wrap{position:relative;overflow:hidden;}
        .promo-slides{display:flex;transition:transform .5s cubic-bezier(.4,0,.2,1);}
        .promo-slide{flex:0 0 100%;display:grid;grid-template-columns:1fr 1fr;min-height:440px;}
        .promo-left{background:var(--cream2);padding:64px 60px;display:flex;flex-direction:column;justify-content:center;}
        .promo-tag{font-size:9px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--brown);background:rgba(107,76,42,.1);padding:5px 14px;border-radius:20px;width:fit-content;margin-bottom:22px;}
        .promo-title{font-family:'Playfair Display',serif;font-size:clamp(1.8rem,3vw,2.8rem);font-weight:700;color:var(--black);line-height:1.15;margin-bottom:16px;}
        .promo-desc{font-size:13px;color:var(--gray);line-height:1.85;margin-bottom:32px;max-width:340px;}
        .btn-promo{background:transparent;color:var(--brown);border:1.5px solid var(--brown);padding:12px 28px;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;border-radius:40px;text-decoration:none;display:inline-block;transition:all .2s;width:fit-content;}
        .btn-promo:hover{background:var(--brown);color:white;}
        .promo-right{position:relative;overflow:hidden;}
        .promo-right img{width:100%;height:100%;object-fit:cover;object-position:center;display:block;}
        .promo-dots{display:flex;justify-content:center;gap:8px;padding:16px 0;background:var(--cream2);}
        .promo-dot{width:8px;height:8px;border-radius:50%;background:var(--border);border:none;cursor:pointer;transition:all .3s;padding:0;}
        .promo-dot.active{background:var(--brown);width:24px;border-radius:4px;}

        /* BEST SELLER */
        .bs-section{background:var(--pink);padding:70px 0;}
        .bs-inner{max-width:1400px;margin:0 auto;padding:0 48px;}
        .bs-head{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:40px;}
        .section-eyebrow{font-size:9px;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:8px;}
        .section-title{font-family:'Playfair Display',serif;font-size:30px;font-weight:400;color:var(--black);}
        .section-link{font-size:9px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;color:var(--black);text-decoration:none;border-bottom:1px solid var(--black);padding-bottom:2px;opacity:.6;transition:opacity .2s;}
        .section-link:hover{opacity:1;}
        .bs-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:28px;}
        .bs-card{background:white;border-radius:20px;overflow:hidden;transition:transform .3s,box-shadow .3s;cursor:pointer;box-shadow:0 4px 20px rgba(0,0,0,.06);}
        .bs-card:hover{transform:translateY(-5px);box-shadow:0 12px 32px rgba(0,0,0,.12);}
        .bs-img{aspect-ratio:3/4;position:relative;overflow:hidden;}
        .bs-img img{width:100%;height:100%;object-fit:cover;transition:transform .5s;}
        .bs-card:hover .bs-img img{transform:scale(1.05);}
        .bs-badge{position:absolute;top:12px;left:12px;background:var(--black);color:white;font-size:8px;font-weight:600;letter-spacing:1px;text-transform:uppercase;padding:4px 12px;border-radius:30px;}
        .bs-info{padding:18px 16px 20px;}
        .bs-cat{font-size:9px;color:var(--gray);letter-spacing:2px;text-transform:uppercase;margin-bottom:6px;}
        .bs-name{font-family:'Playfair Display',serif;font-size:16px;font-weight:500;color:var(--black);margin-bottom:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .bs-stars{font-size:11px;color:var(--gold);margin-bottom:8px;}
        .bs-price-row{display:flex;align-items:center;gap:8px;margin-bottom:12px;}
        .bs-price{font-size:16px;font-weight:600;color:var(--black);}
        .bs-price-old{font-size:11px;color:var(--gray);text-decoration:line-through;}
        .bs-btn{width:100%;padding:10px;background:var(--cream2);color:var(--black);border:none;border-radius:30px;font-size:9px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;transition:all .2s;font-family:'DM Sans',sans-serif;}
        .bs-btn:hover{background:var(--black);color:white;}

        /* KATEGORI */
        .section{padding:60px 48px;max-width:1440px;margin:0 auto;}
        .kat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;}
        .kat-card{position:relative;aspect-ratio:3/4;overflow:hidden;border-radius:16px;cursor:pointer;transition:transform .3s;}
        .kat-card:hover{transform:translateY(-4px);}
        .kat-card img{width:100%;height:100%;object-fit:cover;transition:transform .6s;}
        .kat-card:hover img{transform:scale(1.05);}
        .kat-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.7) 0%,rgba(0,0,0,.1) 55%);display:flex;flex-direction:column;justify-content:flex-end;padding:18px 20px;}
        .kat-name{color:white;font-size:14px;font-weight:500;margin-bottom:3px;}
        .kat-count{color:rgba(255,255,255,.65);font-size:9px;letter-spacing:1px;text-transform:uppercase;}

        /* KATALOG */
        .filter-wrap{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px;justify-content:center;}
        .filter-pill{padding:10px 28px;border:1px solid var(--border);background:white;color:var(--gray);font-family:'DM Sans',sans-serif;font-size:12px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;transition:all .2s;border-radius:40px;}
        .filter-pill:hover{border-color:var(--black);color:var(--black);}
        .filter-pill.active{background:var(--black);border-color:var(--black);color:white;}
        .products-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;}
        .product-card{background:white;position:relative;overflow:hidden;transition:all .25s;border-radius:16px;border:1px solid var(--border);}
        .product-card:hover{transform:translateY(-5px);box-shadow:0 14px 36px rgba(0,0,0,.09);}
        .product-img{aspect-ratio:3/4;position:relative;overflow:hidden;background:var(--cream2);cursor:pointer;}
        .product-img img{width:100%;height:100%;object-fit:cover;transition:transform .55s;display:block;}
        .product-card:hover .product-img img{transform:scale(1.04);}
        .product-tag{position:absolute;top:10px;left:10px;z-index:3;background:var(--black);color:white;font-size:8px;font-weight:600;letter-spacing:1px;text-transform:uppercase;padding:4px 10px;border-radius:30px;}
        .product-tag.sale{background:#b83a3a;}
        .product-info{padding:16px;}
        .product-cat{font-size:8.5px;color:var(--gray);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:4px;}
        .product-name{font-size:14px;font-weight:500;color:var(--black);margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;cursor:pointer;}
        .product-stars{font-size:11px;color:var(--gold);margin-bottom:6px;}
        .product-price-row{display:flex;align-items:center;gap:6px;margin-bottom:12px;}
        .product-price{font-size:15px;font-weight:600;color:var(--black);}
        .product-price-old{font-size:11px;color:var(--gray);text-decoration:line-through;}
        .product-actions{display:flex;gap:8px;align-items:center;}
        .product-actions .btn-detail{flex:1;}
        .btn-detail{padding:10px;background:white;color:var(--black);border:1.5px solid var(--border);border-radius:30px;font-family:'DM Sans',sans-serif;font-size:9px;font-weight:500;letter-spacing:1px;text-transform:uppercase;cursor:pointer;transition:all .2s;text-align:center;text-decoration:none;display:flex;align-items:center;justify-content:center;}
        .btn-detail:hover{border-color:var(--black);background:var(--cream2);}
        .btn-add-cart{width:44px;flex-shrink:0;padding:0;background:var(--black);color:white;border:1.5px solid var(--black);border-radius:30px;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;height:38px;}
        .btn-add-cart:hover{background:var(--brown);border-color:var(--brown);}
        .btn-add-cart.added{background:#2d7a45;border-color:#2d7a45;}

        /* CATALOG PAGINATION NAV */
        .view-more-wrap{text-align:center;margin-top:52px;}
        .catalog-nav{display:inline-flex;align-items:center;gap:0;border:1.5px solid var(--border);border-radius:100px;overflow:hidden;background:white;box-shadow:0 2px 16px rgba(0,0,0,.07);}
        .catalog-nav-btn{width:52px;height:52px;border:none;background:transparent;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--black);transition:all .22s;flex-shrink:0;}
        .catalog-nav-btn:hover:not(:disabled){background:var(--black);color:white;}
        .catalog-nav-btn:disabled{opacity:.25;cursor:default;}
        .catalog-nav-btn svg{width:16px;height:16px;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;}
        .catalog-nav-divider{width:1px;height:22px;background:var(--border);flex-shrink:0;}
        .catalog-nav-label{padding:0 28px;font-family:'Playfair Display',serif;font-size:16px;font-weight:400;color:var(--black);letter-spacing:.5px;white-space:nowrap;user-select:none;min-width:100px;text-align:center;line-height:52px;}
        .catalog-nav-label span{color:var(--gray);font-size:12px;font-family:'DM Sans',sans-serif;font-weight:300;letter-spacing:1.5px;}

        /* ABOUT */
        .about-section{background:var(--cream2);padding:80px 48px;border-bottom:1px solid var(--border);}
        .about-inner{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center;}
        .about-img-wrap{border-radius:24px;overflow:hidden;aspect-ratio:4/5;box-shadow:0 24px 48px rgba(0,0,0,.1);}
        .about-img-wrap img{width:100%;height:100%;object-fit:cover;display:block;}
        .about-text-col{display:flex;flex-direction:column;gap:18px;}
        .about-eyebrow{font-size:9px;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:var(--gold);}
        .about-title{font-family:'Playfair Display',serif;font-size:clamp(2rem,3.5vw,3.2rem);font-weight:400;line-height:1.12;color:var(--black);}
        .about-title span{color:var(--gold);font-style:italic;}
        .about-desc{font-size:14px;color:var(--gray);line-height:1.9;}
        .about-desc-extended{font-size:14px;color:var(--gray);line-height:1.9;margin-top:8px;}
        .about-btn{width:fit-content;padding:13px 30px;background:var(--black);color:white;border:none;border-radius:40px;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:opacity .2s;margin-top:12px;}
        .about-btn:hover{opacity:.8;}

        /* INFO SECTION */
        .info-section{background:var(--cream);padding:80px 48px;border-top:1px solid var(--border);}
        .info-section-header{text-align:center;margin-bottom:52px;}
        .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;max-width:1100px;margin:0 auto;}
        .info-card{background:white;border-radius:28px;padding:40px;border:1px solid var(--border);box-shadow:0 4px 24px rgba(0,0,0,.04);}
        .info-card-title{display:flex;align-items:center;gap:14px;margin-bottom:32px;padding-bottom:20px;border-bottom:1px solid var(--border);}
        .info-card-icon{width:44px;height:44px;background:var(--black);border-radius:14px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .info-card-icon svg{width:20px;height:20px;stroke:white;stroke-width:1.75;fill:none;}
        .info-card-title-text{font-family:'Playfair Display',serif;font-size:22px;font-weight:400;color:var(--black);}
        .order-steps{list-style:none;display:flex;flex-direction:column;}
        .order-steps li{display:flex;align-items:flex-start;gap:16px;padding:14px 0;border-bottom:1px solid var(--border);}
        .order-steps li:last-child{border-bottom:none;padding-bottom:0;}
        .order-steps li:first-child{padding-top:0;}
        .step-num{width:32px;height:32px;background:var(--cream2);color:var(--black);border-radius:10px;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:14px;font-weight:700;flex-shrink:0;margin-top:1px;border:1px solid var(--border);}
        .step-text strong{font-size:13px;font-weight:600;color:var(--black);display:block;margin-bottom:3px;}
        .step-text span{font-size:12px;color:var(--gray);line-height:1.65;}
        .payment-methods{display:flex;flex-direction:column;gap:10px;margin-bottom:18px;}
        .payment-item{background:var(--cream);border-radius:14px;padding:14px 18px;display:flex;align-items:center;gap:14px;border:1px solid var(--border);transition:all .2s;}
        .payment-item:hover{border-color:var(--gold);background:white;}
        .payment-item-icon{width:40px;height:40px;border-radius:12px;background:white;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .payment-item-icon svg{width:18px;height:18px;stroke:var(--brown);stroke-width:1.5;fill:none;}
        .payment-item-body{flex:1;}
        .payment-item-name{font-size:13px;font-weight:600;color:var(--black);margin-bottom:2px;}
        .payment-item-sub{font-size:11px;color:var(--gray);}
        .payment-item-arrow{color:var(--border);font-size:18px;font-weight:300;}
        .payment-note{font-size:12px;color:var(--gray);padding:14px 18px;background:var(--cream);border-radius:12px;line-height:1.75;border:1px solid var(--border);display:flex;gap:12px;align-items:flex-start;}
        .payment-note-icon{width:32px;height:32px;background:white;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid var(--border);}
        .payment-note-icon svg{width:14px;height:14px;stroke:var(--gold);stroke-width:1.75;fill:none;}
        .payment-note a{color:var(--gold);text-decoration:none;font-weight:500;}
        .payment-note a:hover{text-decoration:underline;}

        /* TESTIMONI */
        .testi-section{background:white;padding:64px 48px;}
        .testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;max-width:1100px;margin:0 auto;}
        .testi-card{background:var(--cream);border:1px solid var(--border);border-radius:20px;padding:28px;transition:all .25s;display:flex;flex-direction:column;gap:14px;}
        .testi-card:hover{transform:translateY(-3px);box-shadow:0 10px 32px rgba(0,0,0,.07);}
        .testi-stars-top{display:flex;gap:1px;}
        .testi-text{font-size:13.5px;color:var(--black);line-height:1.85;font-style:italic;flex:1;opacity:.85;}
        .testi-footer{display:flex;align-items:center;gap:12px;padding-top:16px;border-top:1px solid var(--border);margin-top:auto;}
        .testi-avatar{width:40px;height:40px;border-radius:50%;background:var(--cream3);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:600;color:var(--brown);flex-shrink:0;font-family:'Playfair Display',serif;}
        .testi-meta{flex:1;min-width:0;}
        .testi-name{font-size:13px;font-weight:600;color:var(--black);margin-bottom:2px;}
        .testi-product{font-size:10px;color:var(--gold);letter-spacing:.3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}

        /* FOOTER */
        .footer{background:var(--black);color:white;}
        .footer-top{display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:40px;padding:60px 48px 44px;border-bottom:1px solid rgba(255,255,255,.08);}
        .footer-logo{font-family:'Playfair Display',serif;font-size:22px;font-weight:400;letter-spacing:2px;margin-bottom:14px;}
        .footer-tagline{font-size:12px;color:rgba(255,255,255,.45);line-height:1.8;margin-bottom:22px;max-width:220px;}
        .footer-wa{display:inline-flex;align-items:center;gap:8px;background:#25d366;color:white;padding:10px 20px;border-radius:100px;font-size:10px;font-weight:500;text-decoration:none;transition:opacity .2s;}
        .footer-wa:hover{opacity:.85;}
        .footer-heading{font-size:9px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:18px;}
        .footer-links{list-style:none;}
        .footer-links li{margin-bottom:12px;}
        .footer-links a{font-size:12.5px;color:rgba(255,255,255,.55);text-decoration:none;transition:color .2s;}
        .footer-links a:hover{color:white;}
        .footer-contact-info p{font-size:12px;color:rgba(255,255,255,.55);margin-bottom:8px;display:flex;align-items:flex-start;gap:8px;}
        .footer-map{margin-top:16px;border-radius:12px;overflow:hidden;height:120px;}
        .footer-map iframe{width:100%;height:100%;border:none;}
        .footer-bottom{display:flex;justify-content:space-between;align-items:center;padding:18px 48px;font-size:10px;color:rgba(255,255,255,.2);}

        /* LANG TOGGLE */
        .lang-toggle{display:flex;align-items:center;border:1px solid var(--border);border-radius:40px;overflow:hidden;height:26px;flex-shrink:0;}
        .lang-btn{font-size:8px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;padding:0 10px;height:100%;border:none;background:transparent;cursor:pointer;color:var(--gray);transition:all .2s;font-family:'DM Sans',sans-serif;}
        .lang-btn.active{background:var(--black);color:white;}
        .lang-divider{width:1px;height:12px;background:var(--border);}
        .toast{position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--black);color:white;padding:12px 28px;border-radius:40px;font-size:12px;font-weight:500;letter-spacing:.5px;opacity:0;transition:all .3s;z-index:9999;pointer-events:none;white-space:nowrap;}
        .toast.show{opacity:1;transform:translateX(-50%) translateY(0);}

        /* VOUCHER POPUP */
        .voucher-overlay{position:fixed;inset:0;background:rgba(44,36,22,.55);z-index:9990;display:flex;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(6px);transition:opacity .35s;}
        .voucher-overlay.hide{opacity:0;pointer-events:none;}
        .voucher-box{background:transparent;border-radius:24px;overflow:visible;max-width:420px;width:100%;position:relative;animation:voucherIn .4s cubic-bezier(.34,1.56,.64,1) both;display:flex;flex-direction:column;align-items:center;}
        @keyframes voucherIn{from{transform:scale(.88) translateY(24px);opacity:0}to{transform:scale(1) translateY(0);opacity:1}}
        .voucher-img-wrap{position:relative;width:100%;border-radius:24px;overflow:hidden;}
        .voucher-img{width:100%;display:block;aspect-ratio:1/1;object-fit:cover;}
        .voucher-btn-shop{position:absolute;bottom:0;left:0;right:0;text-align:center;background:rgba(245,240,232,0.92);color:var(--black);text-decoration:none;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:600;letter-spacing:3px;text-transform:uppercase;padding:16px 20px;transition:background .2s;cursor:pointer;display:block;}
        .voucher-btn-shop:hover{background:rgba(237,230,216,1);}
        .voucher-btn-close{background:transparent;border:none;color:rgba(255,255,255,0.85);font-family:'DM Sans',sans-serif;font-size:11px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;padding:14px 20px 4px;cursor:pointer;transition:color .2s;}
        .voucher-btn-close:hover{color:white;}
        @media(max-width:480px){.voucher-box{max-width:88vw;}}

        /* RESPONSIVE */
        @media(max-width:1200px){.bs-grid{grid-template-columns:repeat(2,1fr);gap:20px;}.keu-grid{grid-template-columns:repeat(2,1fr);}.keu-item:nth-child(2){border-right:none;}.keu-item:nth-child(2),.keu-item:nth-child(3){border-top:1px solid var(--border);}}
        @media(max-width:1100px){.navbar,.footer-bottom{padding-left:24px;padding-right:24px}.section,.about-section,.testi-section,.info-section{padding-left:24px;padding-right:24px}.bs-inner{padding:0 24px}.products-grid{grid-template-columns:repeat(2,1fr)}.kat-grid{grid-template-columns:repeat(2,1fr)}.footer-top{padding:40px 24px;gap:28px;grid-template-columns:repeat(2,1fr)}.info-grid{grid-template-columns:1fr;gap:24px}.keu-section{padding:0 24px;}}
        @media(max-width:768px){.hero{grid-template-columns:1fr;min-height:auto}.hero-right{height:320px}.hero-left{padding:52px 24px 36px}.promo-slide{grid-template-columns:1fr}.promo-right{height:260px}.bs-grid{grid-template-columns:1fr}.products-grid{grid-template-columns:repeat(2,1fr)}.kat-grid{grid-template-columns:repeat(2,1fr)}.testi-grid{grid-template-columns:1fr}.footer-top{grid-template-columns:1fr}.about-inner{grid-template-columns:1fr;gap:36px}.about-section{padding:52px 20px}.info-card{padding:24px 20px}.keu-grid{grid-template-columns:repeat(2,1fr);}.keu-item:nth-child(2){border-right:none;}.keu-item:nth-child(3),.keu-item:nth-child(4){border-top:1px solid var(--border);}.keu-item:nth-child(odd){border-right:1px solid var(--border);}.catalog-nav-label{padding:0 18px;min-width:80px;font-size:14px;}}
        @media(max-width:480px){.products-grid{grid-template-columns:1fr}.keu-grid{grid-template-columns:1fr;}.keu-item{border-right:none!important;border-bottom:1px solid var(--border);}.keu-item:last-child{border-bottom:none;}.catalog-nav-btn{width:44px;height:44px;}.catalog-nav-label{line-height:44px;}}
    </style>
</head>
<body>

<!-- VOUCHER POPUP -->
@if(!empty($settings['voucher_image']))
<div class="voucher-overlay hide" id="voucherOverlay">
    <div class="voucher-box">
        <div class="voucher-img-wrap">
            <img src="{{ $settings['voucher_image'] }}" alt="Voucher Velorina" class="voucher-img"
                 onerror="this.onerror=null;this.closest('#voucherOverlay').classList.add('hide');">
            <a href="#katalog" onclick="closeVoucher()" class="voucher-btn-shop">SHOP NOW</a>
        </div>
        <button onclick="closeVoucher()" class="voucher-btn-close">✕ &nbsp;Tutup</button>
    </div>
</div>
@else
<div id="voucherOverlay" style="display:none;"></div>
@endif

<!-- MARQUEE -->
<div class="marquee-strip">
    <div class="marquee-track" id="marqueeTrack">
        @for($m=0;$m<2;$m++)
        <span class="marquee-item" data-en="FREE SHIPPING" data-id="GRATIS ONGKIR">FREE SHIPPING</span>
        <span class="marquee-item" data-en="PREMIUM GAMIS" data-id="GAMIS PREMIUM">PREMIUM GAMIS</span>
        <span class="marquee-item" data-en="STYLISH HIJAB" data-id="HIJAB STYLISH">STYLISH HIJAB</span>
        <span class="marquee-item" data-en="BEAUTIFUL MUKENA" data-id="MUKENA CANTIK">BEAUTIFUL MUKENA</span>
        <span class="marquee-item" data-en="ORDER VIA WHATSAPP" data-id="ORDER VIA WA">ORDER VIA WHATSAPP</span>
        <span class="marquee-item" data-en="GUARANTEED QUALITY" data-id="KUALITAS TERJAMIN">GUARANTEED QUALITY</span>
        <span class="marquee-item" data-en="BLESSED SHOPPING" data-id="BERKAH BERLIPAT">BLESSED SHOPPING</span>
        @endfor
    </div>
</div>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <a href="{{ route('home') }}" class="mobile-menu-logo">{{ $settings['shop_name'] ?? 'Velorina' }}</a>
        <button class="mobile-menu-close" onclick="toggleMobileMenu()">✕</button>
    </div>
    <div class="mobile-menu-links">
        <a href="{{ route('home') }}" onclick="toggleMobileMenu()" data-en="Home" data-id="Beranda">Home</a>
        <a href="#katalog" onclick="toggleMobileMenu()" data-en="Catalog" data-id="Katalog">Catalog</a>
        <a href="#tentang" onclick="toggleMobileMenu()" data-en="About" data-id="Tentang">About</a>
        <a href="#kontak" onclick="toggleMobileMenu()" data-en="Contact" data-id="Kontak">Contact</a>
    </div>
    <div class="mobile-menu-footer">
        @auth
            <a href="{{ route('profile') }}" style="display:flex;align-items:center;gap:10px;font-size:12px;color:var(--black);text-decoration:none;padding:12px;background:var(--cream2);border-radius:12px;">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--black);color:white;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:14px;font-weight:600;flex-shrink:0;">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                <div><div style="font-weight:500;">{{ Auth::user()->name }}</div><div style="font-size:10px;color:var(--gray);">{{ Auth::user()->email }}</div></div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;background:transparent;border:1.5px solid var(--border);border-radius:40px;padding:12px;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;color:var(--black);cursor:pointer;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" style="display:block;text-align:center;background:var(--black);color:white;border-radius:40px;padding:13px;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;text-decoration:none;">Masuk</a>
            <a href="{{ route('register') }}" style="display:block;text-align:center;border:1.5px solid var(--border);border-radius:40px;padding:12px;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;text-decoration:none;color:var(--black);">Daftar</a>
        @endauth
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="{{ route('home') }}" class="nav-logo">{{ $settings['shop_name'] ?? 'Velorina' }}</a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" data-en="Home" data-id="Beranda">Home</a></li>
        <li><a href="#katalog" data-en="Catalog" data-id="Katalog">Catalog</a></li>
        <li><a href="#tentang" data-en="About" data-id="Tentang">About</a></li>
        <li><a href="#kontak" data-en="Contact" data-id="Kontak">Contact</a></li>
    </ul>
    <div class="nav-actions">
        <div class="nav-icons">
            <button class="nav-icon" onclick="toggleSearch()" title="Search">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>
            <a href="{{ route('cart') }}" class="nav-icon" title="Cart" style="position:relative;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                <span id="cartBadge" style="display:none;position:absolute;top:-5px;right:-5px;background:var(--brown-dark);color:white;font-size:9px;min-width:16px;height:16px;border-radius:50%;align-items:center;justify-content:center;font-weight:600;padding:0 3px;"></span>
            </a>
        </div>
        @auth
            <div class="nav-profile-wrap" style="position:relative;">
                <button onclick="toggleProfileMenu()" title="{{ Auth::user()->name }}" style="width:38px;height:38px;border-radius:50%;background:var(--cream2);border:1px solid var(--border);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;padding:0;" onmouseover="this.style.background='var(--cream3)'" onmouseout="this.style.background='var(--cream2)'">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="var(--black)" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke="none"/></svg>
                </button>
                <div id="profileMenu" style="display:none;position:absolute;top:calc(100% + 10px);right:0;background:white;border:1px solid var(--border);border-radius:18px;box-shadow:0 12px 40px rgba(0,0,0,.12);min-width:210px;overflow:hidden;z-index:999;">
                    <div style="padding:16px 18px;border-bottom:1px solid var(--border);background:var(--cream);display:flex;align-items:center;gap:12px;">
                        <div style="width:36px;height:36px;border-radius:50%;background:var(--black);color:white;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:15px;font-weight:600;flex-shrink:0;">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                        <div style="min-width:0;"><div style="font-size:13px;font-weight:600;color:var(--black);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->name }}</div><div style="font-size:10px;color:var(--gray);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->email }}</div></div>
                    </div>
                    <a href="{{ route('profile') }}?tab=pesanan" style="display:flex;align-items:center;gap:10px;padding:13px 18px;font-size:12px;color:var(--black);text-decoration:none;border-bottom:1px solid var(--border);transition:background .15s;" onmouseover="this.style.background='var(--cream)'" onmouseout="this.style.background='white'">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="2"/></svg>
                        <span data-en="Order History" data-id="Riwayat Pesanan">Order History</span>
                    </a>
                    <a href="{{ route('profile') }}" style="display:flex;align-items:center;gap:10px;padding:13px 18px;font-size:12px;color:var(--black);text-decoration:none;border-bottom:1px solid var(--border);transition:background .15s;" onmouseover="this.style.background='var(--cream)'" onmouseout="this.style.background='white'">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span data-en="My Profile" data-id="Profil Saya">My Profile</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" style="display:flex;align-items:center;gap:10px;padding:13px 18px;font-size:12px;color:#b91c1c;background:none;border:none;cursor:pointer;width:100%;text-align:left;font-family:'DM Sans',sans-serif;transition:background .15s;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='none'">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            <span data-en="Sign Out" data-id="Keluar">Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="nav-btn-plain" data-en="Sign In" data-id="Masuk">Sign In</a>
            <a href="{{ route('register') }}" class="nav-btn-dark" data-en="Register" data-id="Daftar">Register</a>
        @endauth
        <div class="lang-toggle">
            <button class="lang-btn" id="btnID" onclick="switchLang('id')">ID</button>
            <div class="lang-divider"></div>
            <button class="lang-btn active" id="btnEN" onclick="switchLang('en')">EN</button>
        </div>
        <button class="burger" id="burgerBtn" onclick="toggleMobileMenu()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-left">
        <div class="hero-eyebrow" data-en="Collection · New Arrivals 2024" data-id="Koleksi · Busana Baru 2024">Collection · New Arrivals 2024</div>
        <h1 data-en="Look Elegant &amp;<br>Modest with Style" data-id="Tampil Cantik &amp;<br>Syar'i Dengan Gaya">Look Elegant &<br>Modest with Style</h1>
        <p class="hero-desc" data-en="Premium muslimah fashion collection blending elegance and comfort for the modern woman." data-id="Koleksi busana muslimah premium yang memadukan keanggunan dan kenyamanan untuk wanita modern.">Premium muslimah fashion collection blending elegance and comfort for the modern woman.</p>
        <div class="hero-actions">
            <a href="#katalog" class="btn-hero" data-en="Shop Now" data-id="Belanja Sekarang">Shop Now</a>
            <a href="#tentang" class="btn-hero-ghost" data-en="View Collection →" data-id="Lihat Koleksi →">View Collection →</a>
        </div>
        <div class="hero-stats">
            <div><div class="hero-stat-num">{{ $produk->count() }}+</div><div class="hero-stat-label" data-en="Products" data-id="Produk">Products</div></div>
            <div><div class="hero-stat-num">2K+</div><div class="hero-stat-label" data-en="Customers" data-id="Pelanggan">Customers</div></div>
            <div><div class="hero-stat-num">{{ number_format($testimonials->avg('rating') ?? 4.9, 1) }}★</div><div class="hero-stat-label" data-en="Rating" data-id="Rating">Rating</div></div>
        </div>
    </div>
    <div class="hero-right">
        <img src="{{ !empty($settings['hero_image']) ? $settings['hero_image'] : 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=800&h=900&fit=crop&q=80' }}" alt="Velorina Collection" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=800&h=900&fit=crop&q=80'">
    </div>
</section>

<!-- WAVE DIVIDER: hero → keunggulan -->
<div style="background:var(--cream);line-height:0;overflow:hidden;margin-top:-1px;">
    <svg viewBox="0 0 1440 48" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="display:block;width:100%;height:48px;">
        <path d="M0,0 C360,48 1080,48 1440,0 L1440,48 L0,48 Z" fill="var(--cream2)"/>
    </svg>
</div>

<!-- KEUNGGULAN -->
<div class="keu-section">
    <div class="keu-grid">
        <div class="keu-item" onclick="openKeuModal(0)">
            <div class="keu-icon-wrap"><svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg></div>
            <div class="keu-title" data-en="Quality Materials" data-id="Bahan Berkualitas">Bahan Berkualitas</div>
            <div class="keu-desc" data-en="Carefully selected fabrics that are comfortable, cool, and gentle for everyday wear." data-id="Menggunakan bahan pilihan yang nyaman, adem, dan lembut digunakan sehari-hari.">Menggunakan bahan pilihan yang nyaman, adem, dan lembut digunakan sehari-hari.</div>
            <div class="keu-arrow" data-en="Learn more →" data-id="Selengkapnya →">Selengkapnya →</div>
        </div>
        <div class="keu-item" onclick="openKeuModal(1)">
            <div class="keu-icon-wrap"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></div>
            <div class="keu-title" data-en="Guaranteed Quality" data-id="Kualitas Terjamin">Kualitas Terjamin</div>
            <div class="keu-desc" data-en="Every product goes through strict quality selection for the best standards." data-id="Setiap produk melalui seleksi ketat untuk memastikan standar kualitas terbaik.">Setiap produk melalui seleksi ketat untuk memastikan standar kualitas terbaik.</div>
            <div class="keu-arrow" data-en="Learn more →" data-id="Selengkapnya →">Selengkapnya →</div>
        </div>
        <div class="keu-item" onclick="openKeuModal(2)">
            <div class="keu-icon-wrap"><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/><path d="M6 15h2M10 15h4"/></svg></div>
            <div class="keu-title" data-en="Easy Transaction" data-id="Transaksi Mudah">Transaksi Mudah</div>
            <div class="keu-desc" data-en="Supports various safe and practical payment methods for your convenience." data-id="Mendukung berbagai metode pembayaran yang aman dan praktis untuk kenyamanan Anda.">Mendukung berbagai metode pembayaran yang aman dan praktis untuk kenyamanan Anda.</div>
            <div class="keu-arrow" data-en="Learn more →" data-id="Selengkapnya →">Selengkapnya →</div>
        </div>
        <div class="keu-item" onclick="openKeuModal(3)">
            <div class="keu-icon-wrap"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></div>
            <div class="keu-title" data-en="Friendly Service" data-id="Pelayanan Ramah">Pelayanan Ramah</div>
            <div class="keu-desc" data-en="Our team is ready to help your needs and questions quickly and warmly." data-id="Tim kami siap membantu kebutuhan dan pertanyaan Anda dengan cepat dan ramah.">Tim kami siap membantu kebutuhan dan pertanyaan Anda dengan cepat dan ramah.</div>
            <div class="keu-arrow" data-en="Learn more →" data-id="Selengkapnya →">Selengkapnya →</div>
        </div>
    </div>
</div>

<!-- KEUNGGULAN MODAL -->
<div class="keu-modal-overlay" id="keuModalOverlay" onclick="closeKeuModal(event)">
    <div class="keu-modal" id="keuModal">
        <button class="keu-modal-close" onclick="closeKeuModal()" aria-label="Close">✕</button>
        <div class="keu-modal-icon" id="keuModalIcon"></div>
        <div class="keu-modal-title" id="keuModalTitle"></div>
        <div class="keu-modal-body" id="keuModalBody"></div>
        <ul class="keu-modal-points" id="keuModalPoints"></ul>
    </div>
</div>

<!-- WAVE DIVIDER: keu → promo -->
<div style="background:var(--cream2);line-height:0;overflow:hidden;">
    <svg viewBox="0 0 1440 56" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="display:block;width:100%;height:56px;">
        <path d="M0,0 C240,56 480,56 720,28 C960,0 1200,0 1440,56 L1440,56 L0,56 Z" fill="var(--cream2)"/>
        <path d="M0,56 C240,0 480,0 720,28 C960,56 1200,56 1440,0 L1440,56 L0,56 Z" fill="white" opacity="0.08"/>
    </svg>
</div>
<div style="background:var(--cream2);height:2px;"></div>

<!-- PROMO -->
@php
$promo1Title=$settings['promo_title']??'Get 20% Off for New Members';
$promo1Desc=$settings['promo_desc']??'Sign up now and receive an instant discount on your very first purchase!';
$promo1Badge=$settings['promo_badge']??'20% OFF';
$promo1Img=!empty($settings['promo_image'])?$settings['promo_image']:'https://images.unsplash.com/photo-1594938298603-c8148c4b4d4d?w=800&h=500&fit=crop&q=80';
$promo2Title=$settings['promo2_title']??'Premium Mukena Series';
$promo2Desc=$settings['promo2_desc']??"Curated selection at the best prices.\nComfortably designed for your daily prayers.";
$promo2Badge=$settings['promo2_badge']??'20% OFF';
$promo2Img=!empty($settings['promo2_image'])?$settings['promo2_image']:'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=800&h=500&fit=crop&q=80';
$promo3Title=$settings['promo3_title']??'Koleksi Hijab Terbaru';
$promo3Desc=$settings['promo3_desc']??"Tampil stylish dengan koleksi hijab terbaru kami.\nDesain modern, bahan premium, harga terjangkau.";
$promo3Badge=$settings['promo3_badge']??'15% OFF';
$promo3Img=!empty($settings['promo3_image'])?$settings['promo3_image']:'https://images.unsplash.com/photo-1516762689617-e1cffcef479d?w=800&h=500&fit=crop&q=80';
@endphp
<div class="promo-slider-wrap">
    <div class="promo-slides" id="promoSlides">
        <div class="promo-slide"><div class="promo-left"><div class="promo-tag" data-en="Special Promo" data-id="Promo Spesial">Special Promo</div><h2 class="promo-title">{{ $promo1Title }}</h2><p class="promo-desc">{{ $promo1Desc }}</p><a href="{{ route('register') }}" class="btn-promo" data-en="Register Now" data-id="Daftar Sekarang">Register Now</a></div><div class="promo-right"><img src="{{ $promo1Img }}" alt="Promo 1" onerror="this.src='https://images.unsplash.com/photo-1594938298603-c8148c4b4d4d?w=800&h=500&fit=crop&q=80'"></div></div>
        <div class="promo-slide"><div class="promo-left"><div class="promo-tag" data-en="Special Sale" data-id="Spesial Sale">Special Sale</div><h2 class="promo-title">{{ $promo2Title }}</h2><p class="promo-desc" style="white-space:pre-line;">{{ $promo2Desc }}</p><a href="#katalog" class="btn-promo" data-en="View Promo" data-id="Lihat Promo">View Promo</a></div><div class="promo-right"><img src="{{ $promo2Img }}" alt="Promo 2" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=800&h=500&fit=crop&q=80'"></div></div>
        <div class="promo-slide"><div class="promo-left"><div class="promo-tag" data-en="New Collection" data-id="Koleksi Baru">New Collection</div><h2 class="promo-title">{{ $promo3Title }}</h2><p class="promo-desc" style="white-space:pre-line;">{{ $promo3Desc }}</p><a href="#katalog" class="btn-promo" data-en="Shop Now" data-id="Belanja Sekarang">Shop Now</a></div><div class="promo-right"><img src="{{ $promo3Img }}" alt="Promo 3" onerror="this.src='https://images.unsplash.com/photo-1516762689617-e1cffcef479d?w=800&h=500&fit=crop&q=80'"></div></div>
    </div>
    <div class="promo-dots"><button class="promo-dot active" onclick="goPromo(0)"></button><button class="promo-dot" onclick="goPromo(1)"></button><button class="promo-dot" onclick="goPromo(2)"></button></div>
</div>

<!-- BEST SELLER -->
@if($bestSeller->count() > 0)
<div class="bs-section">
    <div class="bs-inner">
        <div class="bs-head">
            <div><div class="section-eyebrow" data-en="Top Picks" data-id="Terlaris">Top Picks</div><div class="section-title" data-en="Best Sellers" data-id="Best Seller">Best Sellers</div></div>
            <a href="#katalog" class="section-link" data-en="View All" data-id="Lihat Semua">View All</a>
        </div>
        <div class="bs-grid">
            @foreach($bestSeller->take(4) as $p)
            <div class="bs-card" onclick="window.location='{{ route('produk.detail', $p->slug) }}'">
                <div class="bs-img"><img src="{{ $p->gambar ?? 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=500&fit=crop' }}" alt="{{ $p->nama }}" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=500&fit=crop'"><span class="bs-badge" data-en="Best Seller" data-id="Terlaris">Best Seller</span></div>
                <div class="bs-info">
                    <div class="bs-cat">{{ ucfirst(str_replace('-',' ',$p->kategori)) }}</div>
                    <div class="bs-name">{{ $p->nama }}</div>
                    <div class="bs-stars">★★★★★</div>
                    <div class="bs-price-row"><span class="bs-price">Rp {{ number_format($p->harga,0,',','.') }}</span>@if($p->harga_coret)<span class="bs-price-old">Rp {{ number_format($p->harga_coret,0,',','.') }}</span>@endif</div>
                    <button class="bs-btn" onclick="event.stopPropagation();window.location='{{ route('produk.detail',$p->slug) }}'" data-en="Buy Now" data-id="Beli Sekarang">Buy Now</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- KATEGORI -->
<div class="section" id="kategori">
    <div style="text-align:center;margin-bottom:32px;">
        <div class="section-eyebrow" data-en="Our Products" data-id="Produk Kami">Our Products</div>
        <div class="section-title" data-en="Shop by Category" data-id="Kategori Produk">Shop by Category</div>
    </div>
    <div class="kat-grid">
        @forelse($kategoris->take(4) as $kat)
        <div class="kat-card" onclick="filterBy('{{ $kat->slug }}');document.getElementById('katalog').scrollIntoView({behavior:'smooth'})">
            <img src="{{ $kat->foto ?? 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=600&fit=crop' }}" alt="{{ $kat->nama }}" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=600&fit=crop'">
            <div class="kat-overlay"><div class="kat-name">{{ $kat->nama }}</div><div class="kat-count">{{ $produk->where('kategori',$kat->slug)->count() }} Items</div></div>
        </div>
        @empty
        <div class="kat-card" onclick="filterBy('hijab')"><img src="https://images.unsplash.com/photo-1585903695684-09e4fc9f6c92?w=400&h=600&fit=crop" alt="Hijab"><div class="kat-overlay"><div class="kat-name">Hijab Collection</div><div class="kat-count">{{ $produk->where('kategori','hijab')->count() }} Items</div></div></div>
        <div class="kat-card" onclick="filterBy('mukena')"><img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=400&h=600&fit=crop" alt="Mukena"><div class="kat-overlay"><div class="kat-name">Mukena Series</div><div class="kat-count">{{ $produk->where('kategori','mukena')->count() }} Items</div></div></div>
        <div class="kat-card" onclick="filterBy('daily')"><img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=400&h=600&fit=crop" alt="Daily"><div class="kat-overlay"><div class="kat-name">Daily Muslim Wear</div><div class="kat-count">{{ $produk->where('kategori','daily')->count() }} Items</div></div></div>
        <div class="kat-card" onclick="filterBy('set')"><img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&h=600&fit=crop" alt="Set"><div class="kat-overlay"><div class="kat-name">Oneset Outfit</div><div class="kat-count">{{ $produk->where('kategori','set')->count() }} Items</div></div></div>
        @endforelse
    </div>
</div>

<!-- KATALOG -->
<div style="background:white;">
    <div class="section" id="katalog">
        <div style="text-align:center;margin-bottom:28px;">
            <div class="section-eyebrow" data-en="Our Products" data-id="Produk Kami">Our Products</div>
            <div class="section-title" data-en="Featured Catalog" data-id="Katalog Pilihan">Featured Catalog</div>
        </div>
        @if(session('success'))<div style="background:#f0faf2;border:1px solid #b8e0c2;color:#2d7a45;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:12px;">{{ session('success') }}</div>@endif
        <div class="filter-wrap">
            <button class="filter-pill active" onclick="filterBy('all')" data-en="All" data-id="Semua">All</button>
            @forelse($kategoris as $kat)
                <button class="filter-pill" data-slug="{{ $kat->slug }}" onclick="filterBy('{{ $kat->slug }}')">{{ $kat->nama }}</button>
            @empty
                <button class="filter-pill" onclick="filterBy('hijab')">Hijab</button>
                <button class="filter-pill" onclick="filterBy('mukena')">Mukena</button>
                <button class="filter-pill" onclick="filterBy('daily')">Daily</button>
                <button class="filter-pill" onclick="filterBy('set')">Set</button>
            @endforelse
        </div>
        <div class="products-grid" id="productsGrid">
            @forelse($produk as $p)
            <div class="product-card" data-kategori="{{ $p->kategori }}">
                <div class="product-img" onclick="window.location='{{ route('produk.detail',$p->slug) }}'">
                    <img src="{{ $p->gambar ?? 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=500&fit=crop' }}" alt="{{ $p->nama }}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=500&fit=crop'">
                    @if($p->harga_coret)<span class="product-tag sale">Sale</span>@elseif($p->is_best_seller)<span class="product-tag">Best Seller</span>@endif
                </div>
                <div class="product-info">
                    <div class="product-cat">{{ ucfirst(str_replace('-',' ',$p->kategori)) }}</div>
                    <div class="product-name" onclick="window.location='{{ route('produk.detail',$p->slug) }}'">{{ $p->nama }}</div>
                    <div class="product-stars">★★★★★</div>
                    <div class="product-price-row"><span class="product-price">Rp {{ number_format($p->harga,0,',','.') }}</span>@if($p->harga_coret)<span class="product-price-old">Rp {{ number_format($p->harga_coret,0,',','.') }}</span>@endif</div>
                    <div class="product-actions">
                        <a href="{{ route('produk.detail',$p->slug) }}" class="btn-detail" data-en="View Details" data-id="Lihat Detail">View Details</a>
                        <button class="btn-add-cart" title="Add to cart" onclick="addToCart(this,'{{ $p->slug }}','{{ addslashes($p->nama) }}','{{ $p->kategori }}','{{ $p->gambar }}',{{ $p->harga }},{{ $p->harga_coret ?? 'null' }})">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--gray);">No products available yet.</div>
            @endforelse
        </div>

        <!-- PAGINATION NAV -->
        <div class="view-more-wrap">
            <div class="catalog-nav" id="catalogNav">
                <button class="catalog-nav-btn" id="catalogPrev" onclick="catalogPage(-1)" disabled title="Sebelumnya">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <div class="catalog-nav-divider"></div>
                <div class="catalog-nav-label" id="catalogLabel">01 <span>/ 01</span></div>
                <div class="catalog-nav-divider"></div>
                <button class="catalog-nav-btn" id="catalogNext" onclick="catalogPage(1)" title="Selanjutnya">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
        </div>

    </div>
</div>

<!-- ABOUT -->
<div class="about-section" id="tentang">
    <div class="about-inner">
        <div class="about-img-wrap">
            @php $aboutImg=!empty($settings['about_image'])?$settings['about_image']:'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=1000&fit=crop'; @endphp
            <img src="{{ $aboutImg }}" alt="Velorina Collection" onerror="this.src='https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=1000&fit=crop'">
        </div>
        <div class="about-text-col">
            <div class="about-eyebrow" data-en="About Us" data-id="Tentang Kami">About Us</div>
            <h2 class="about-title">Velorina <span>Collection</span></h2>
            <p class="about-desc" data-en="Velorina Collection is here to meet the needs of modern muslimah fashion — modest, stylish, and comfortable for every occasion." data-id="Velorina Collection hadir untuk memenuhi kebutuhan busana muslimah modern yang tetap syar'i, stylish, dan nyaman.">Velorina Collection is here to meet the needs of modern muslimah fashion — modest, stylish, and comfortable for every occasion.</p>
            <p class="about-desc" data-en="Founded in 2024 and trusted by over 2,000 loyal customers, Velorina continues to deliver the latest and finest collections." data-id="Didirikan tahun 2024, kini dengan kepercayaan lebih dari 2.000 pelanggan setia, Velorina terus menghadirkan koleksi terbaru.">Founded in 2024 and trusted by over 2,000 loyal customers, Velorina continues to deliver the latest and finest collections.</p>
            <p class="about-desc-extended" data-en="Every piece in our collection is carefully selected to ensure the highest quality materials and craftsmanship. We believe that modesty should never compromise style." data-id="Setiap koleksi kami dipilih dengan cermat untuk kualitas terbaik. Kami percaya kesederhanaan tidak boleh mengorbankan gaya.">Every piece in our collection is carefully selected to ensure the highest quality materials and craftsmanship. We believe that modesty should never compromise style.</p>
            <a href="#katalog" class="about-btn" data-en="Explore Collection" data-id="Lihat Koleksi">Explore Collection</a>
        </div>
    </div>
</div>

<!-- HOW TO ORDER & PAYMENT -->
<div class="info-section" id="cara-pesan">
    <div class="info-section-header">
        <div class="section-eyebrow" data-en="Shopping Guide" data-id="Panduan Belanja">Shopping Guide</div>
        <div class="section-title" data-en="Easy & Secure Shopping" data-id="Belanja Mudah & Aman">Easy & Secure Shopping</div>
    </div>
    <div class="info-grid">
        <div class="info-card">
            <div class="info-card-title">
                <div class="info-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"/></svg></div>
                <span class="info-card-title-text" data-en="How to Order" data-id="Cara Pemesanan">How to Order</span>
            </div>
            <ul class="order-steps">
                <li><div class="step-num">1</div><div class="step-text"><strong data-en="Browse & Choose" data-id="Pilih Produk">Browse & Choose</strong><span data-en="Browse our catalog and select the items you love" data-id="Lihat katalog dan pilih produk yang Anda sukai">Browse our catalog and select the items you love</span></div></li>
                <li><div class="step-num">2</div><div class="step-text"><strong data-en="Add to Cart" data-id="Tambah ke Keranjang">Add to Cart</strong><span data-en="Select size, quantity, then add to your shopping cart" data-id="Pilih ukuran, jumlah, lalu tambahkan ke keranjang belanja">Select size, quantity, then add to your shopping cart</span></div></li>
                <li><div class="step-num">3</div><div class="step-text"><strong data-en="Fill in Details" data-id="Isi Data Pengiriman">Fill in Details</strong><span data-en="Complete your name, address, and contact information" data-id="Lengkapi nama, alamat, dan informasi kontak Anda">Complete your name, address, and contact information</span></div></li>
                <li><div class="step-num">4</div><div class="step-text"><strong data-en="Confirm via WhatsApp" data-id="Konfirmasi via WhatsApp">Confirm via WhatsApp</strong><span data-en="Order sent to WhatsApp. Complete payment and get confirmation." data-id="Pesanan dikirim ke WhatsApp. Selesaikan pembayaran dan dapatkan konfirmasi.">Order sent to WhatsApp. Complete payment and get confirmation.</span></div></li>
            </ul>
        </div>
        <div class="info-card">
            <div class="info-card-title">
                <div class="info-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg></div>
                <span class="info-card-title-text" data-en="Payment Methods" data-id="Metode Pembayaran">Payment Methods</span>
            </div>
            <div class="payment-methods">
                <div class="payment-item">
                    <div class="payment-item-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg></div>
                    <div class="payment-item-body"><div class="payment-item-name" data-en="Bank Transfer" data-id="Transfer Bank">Bank Transfer</div><div class="payment-item-sub">BCA &nbsp;·&nbsp; BNI &nbsp;·&nbsp; Mandiri &nbsp;·&nbsp; BRI</div></div>
                    <span class="payment-item-arrow">›</span>
                </div>
                <div class="payment-item">
                    <div class="payment-item-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M16 13a1 1 0 100-2 1 1 0 000 2z" fill="var(--brown)" stroke="none"/><line x1="2" y1="10" x2="22" y2="10"/></svg></div>
                    <div class="payment-item-body"><div class="payment-item-name" data-en="Digital Wallet" data-id="Dompet Digital">Digital Wallet</div><div class="payment-item-sub">OVO &nbsp;·&nbsp; GoPay &nbsp;·&nbsp; Dana &nbsp;·&nbsp; ShopeePay</div></div>
                    <span class="payment-item-arrow">›</span>
                </div>
                <div class="payment-item">
                    <div class="payment-item-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
                    <div class="payment-item-body"><div class="payment-item-name" data-en="Cash on Delivery" data-id="Bayar di Tempat">Cash on Delivery</div><div class="payment-item-sub" data-en="Available in selected areas" data-id="Tersedia di area tertentu">Available in selected areas</div></div>
                    <span class="payment-item-arrow">›</span>
                </div>
            </div>
            <div class="payment-note">
                <div class="payment-note-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
                <div><span data-en="After payment, send proof of transfer via WhatsApp for confirmation." data-id="Setelah pembayaran, kirim bukti transfer via WhatsApp untuk konfirmasi.">After payment, send proof of transfer via WhatsApp for confirmation.</span><br><a href="https://wa.me/{{ preg_replace('/[^0-9]/','', $settings['shop_whatsapp'] ?? '6281221289047') }}" target="_blank" data-en="Send Confirmation →" data-id="Kirim Konfirmasi →">Send Confirmation →</a></div>
            </div>
        </div>
    </div>
</div>

<!-- TESTIMONI -->
@if($testimonials->count() > 0)
<div style="background:var(--cream);line-height:0;overflow:hidden;">
    <svg viewBox="0 0 1440 48" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="display:block;width:100%;height:48px;">
        <path d="M0,0 C360,48 1080,48 1440,0 L1440,0 L0,0 Z" fill="white"/>
    </svg>
</div>
<div class="testi-section" id="kontak">
    <div style="text-align:center;margin-bottom:40px;">
        <div class="section-eyebrow" style="display:block;" data-en="Testimonials" data-id="Testimoni">Testimonials</div>
        <div class="section-title"><span data-en="What Our" data-id="Kata">What Our</span><span style="color:var(--gold);font-style:italic;" data-en="Customers Say" data-id="Pelanggan Kami"> Customers Say</span></div>
    </div>
    <div class="testi-grid">
        @foreach($testimonials as $t)
        <div class="testi-card">
            <div class="testi-stars-top">@for($i=1;$i<=5;$i++)<span style="color:{{ $i<=($t->rating??5)?'var(--gold)':'var(--border)' }};font-size:15px;">★</span>@endfor</div>
            <p class="testi-text">"{{ $t->message }}"</p>
            <div class="testi-footer">
                <div class="testi-avatar">{{ strtoupper(substr($t->name??'A',0,1)) }}</div>
                <div class="testi-meta">
                    <div class="testi-name">{{ $t->name }}</div>
                    @if($t->produk)<div class="testi-product">{{ $t->produk }}</div>@endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-top">
        <div>
            <div class="footer-logo">{{ $settings['shop_name'] ?? 'Velorina' }}</div>
            <p class="footer-tagline" data-en="Premium muslim fashion that is modest, stylish, and comfortable for Indonesian women." data-id="Busana muslim premium yang syar'i, stylish, dan nyaman untuk wanita Indonesia.">Premium muslim fashion that is modest, stylish, and comfortable for Indonesian women.</p>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/','', $settings['shop_whatsapp'] ?? '6281221289047') }}" class="footer-wa" target="_blank" data-en="Chat on WhatsApp" data-id="Chat WhatsApp">Chat on WhatsApp</a>
        </div>
        <div>
            <div class="footer-heading" data-en="Navigation" data-id="Navigasi">Navigation</div>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}" data-en="Home" data-id="Beranda">Home</a></li>
                <li><a href="#katalog" data-en="Catalog" data-id="Katalog">Catalog</a></li>
                <li><a href="#tentang" data-en="About" data-id="Tentang">About</a></li>
                <li><a href="#cara-pesan" data-en="How to Order" data-id="Cara Pesan">How to Order</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-heading" data-en="Help" data-id="Bantuan">Help</div>
            <ul class="footer-links">
                <li><a href="#" id="faqLink" data-en="FAQ" data-id="FAQ">FAQ</a></li>
                <li><a href="#" data-en="Shipping Info" data-id="Info Pengiriman">Shipping Info</a></li>
                <li><a href="#" data-en="Returns" data-id="Pengembalian">Returns</a></li>
                <li><a href="#" data-en="Terms & Conditions" data-id="Syarat & Ketentuan">Terms & Conditions</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-heading" data-en="Contact & Location" data-id="Kontak & Lokasi">Contact & Location</div>
            <div class="footer-contact-info">
                <p><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:2px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg><span>SMK Negeri 1 Bangsri, Jepara</span></p>
                <p><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 01.22 1.18 2 2 0 012.18 0h3a2 2 0 012 1.72c.13 1 .37 1.97.72 2.91a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.94.35 1.91.59 2.91.72A2 2 0 0122 16.92z"/></svg><span>{{ $settings['shop_whatsapp'] ?? '0812-2128-9047' }}</span></p>
                <p><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><span>info@velorina.com</span></p>
            </div>
            <div class="footer-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7927.906494855716!2d110.74815665370484!3d-6.527589306341508!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e71224fcb07076b%3A0xd0eadbcc365f1b0d!2sSMK%20Negeri%201%20Bangsri!5e0!3m2!1sid!2sid!4v1780489505677!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <span data-en="© 2024 {{ $settings['shop_name'] ?? 'Velorina Collection' }} — Premium Muslimah Fashion" data-id="© 2024 {{ $settings['shop_name'] ?? 'Velorina Collection' }} — Butik Fashion Muslimah">© 2024 {{ $settings['shop_name'] ?? 'Velorina Collection' }} — Premium Muslimah Fashion</span>
        <span>WA: {{ $settings['shop_whatsapp'] ?? '0812-2128-9047' }}</span>
    </div>
</footer>

<div class="toast" id="toast"></div>

<!-- SEARCH OVERLAY -->
<div id="searchOverlay" style="display:none;position:fixed;inset:0;background:rgba(61,35,20,.5);z-index:4000;align-items:flex-start;justify-content:center;padding-top:120px;backdrop-filter:blur(6px);">
    <form action="{{ route('search') }}" method="GET" style="width:90%;max-width:560px;display:flex;align-items:center;background:white;border-radius:100px;padding:14px 24px;gap:12px;box-shadow:0 20px 60px rgba(0,0,0,.15);">
        <svg width="18" height="18" fill="none" stroke="#9E8C7E" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" name="q" id="searchInput" placeholder="Search Velorina products..." autofocus data-en="Search Velorina products..." data-id="Cari produk Velorina..." style="flex:1;border:none;outline:none;font-family:'DM Sans',sans-serif;font-size:15px;color:#3D2314;background:transparent;">
        <button type="submit" id="searchBtn" data-en="Search" data-id="Cari" style="background:var(--brown-dark);color:var(--cream);border:none;padding:8px 20px;border-radius:100px;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:500;letter-spacing:2px;cursor:pointer;">Search</button>
    </form>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
let currentLang = localStorage.getItem('velorinaLang') || 'en';

/* ── KEUNGGULAN MODAL DATA ── */
const keuData = {
    en: [
        { title:'Quality Materials', body:'We carefully select only the finest fabrics for every product in our collection.', points:['Premium breathable fabrics','Soft and gentle on skin','Lightweight for all-day wear','Wrinkle-resistant materials'], svg:'<svg width="28" height="28" fill="none" stroke="var(--brown)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>' },
        { title:'Guaranteed Quality', body:'Every item is inspected before shipping to ensure it meets our high standards.', points:['Strict quality control process','Inspected before every shipment','Durable stitching & finishing','Satisfaction guaranteed'], svg:'<svg width="28" height="28" fill="none" stroke="var(--brown)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>' },
        { title:'Easy Transaction', body:'We support a variety of safe and convenient payment methods for you.', points:['Bank Transfer (BCA, BNI, Mandiri)','E-Wallet (OVO, GoPay, Dana)','COD available in selected areas','Secure & encrypted payments'], svg:'<svg width="28" height="28" fill="none" stroke="var(--brown)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/><path d="M6 15h2M10 15h4"/></svg>' },
        { title:'Friendly Service', body:'Our customer service team is always ready to assist you warmly and quickly.', points:['WhatsApp chat available','Fast response time','Helpful & friendly staff','Operating hours 08.00–21.00 WIB'], svg:'<svg width="28" height="28" fill="none" stroke="var(--brown)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>' }
    ],
    id: [
        { title:'Bahan Berkualitas', body:'Kami memilih bahan-bahan terbaik untuk setiap produk dalam koleksi kami.', points:['Bahan premium yang breathable','Lembut dan nyaman di kulit','Ringan untuk pemakaian seharian','Bahan anti-kusut pilihan'], svg:'<svg width="28" height="28" fill="none" stroke="var(--brown)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>' },
        { title:'Kualitas Terjamin', body:'Setiap item dicek sebelum dikirim untuk memastikan memenuhi standar tinggi kami.', points:['Proses quality control ketat','Dicek sebelum setiap pengiriman','Jahitan & finishing yang kuat','Kepuasan pelanggan terjamin'], svg:'<svg width="28" height="28" fill="none" stroke="var(--brown)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>' },
        { title:'Transaksi Mudah', body:'Kami mendukung berbagai metode pembayaran yang aman dan praktis untuk Anda.', points:['Transfer Bank (BCA, BNI, Mandiri)','E-Wallet (OVO, GoPay, Dana)','COD tersedia di area tertentu','Pembayaran aman & terenkripsi'], svg:'<svg width="28" height="28" fill="none" stroke="var(--brown)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/><path d="M6 15h2M10 15h4"/></svg>' },
        { title:'Pelayanan Ramah', body:'Tim layanan pelanggan kami selalu siap membantu Anda dengan hangat dan cepat.', points:['Chat WhatsApp tersedia','Respon cepat & tanggap','Staf ramah dan membantu','Jam operasional 08.00–21.00 WIB'], svg:'<svg width="28" height="28" fill="none" stroke="var(--brown)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>' }
    ]
};

function openKeuModal(idx) {
    const d = keuData[currentLang][idx];
    document.getElementById('keuModalIcon').innerHTML = d.svg;
    document.getElementById('keuModalTitle').innerText = d.title;
    document.getElementById('keuModalBody').innerText = d.body;
    document.getElementById('keuModalPoints').innerHTML = d.points.map(p => `<li>${p}</li>`).join('');
    document.getElementById('keuModalOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeKeuModal(e) {
    if (e && e.target !== document.getElementById('keuModalOverlay') && !e.target.classList.contains('keu-modal-close')) return;
    document.getElementById('keuModalOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

/* ── LANG ── */
function setLang(lang) {
    currentLang = lang;
    localStorage.setItem('velorinaLang', lang);
    document.getElementById('btnID').classList.toggle('active', lang === 'id');
    document.getElementById('btnEN').classList.toggle('active', lang === 'en');
    document.querySelectorAll('[data-en][data-id]').forEach(el => {
        const val = lang === 'en' ? el.getAttribute('data-en') : el.getAttribute('data-id');
        if (!val) return;
        if (el.tagName === 'INPUT') { el.placeholder = val; }
        else if (val.includes('<')) { el.innerHTML = val; }
        else { el.innerText = val; }
    });
}
function switchLang(lang) { setLang(lang); showToast(lang === 'en' ? 'Language: English' : 'Bahasa: Indonesia'); }
setLang(currentLang);

/* ── PROMO ── */
let promoIdx = 0;
function goPromo(idx) {
    promoIdx = idx;
    document.getElementById('promoSlides').style.transform = `translateX(-${idx*100}%)`;
    document.querySelectorAll('.promo-dot').forEach((d,i) => d.classList.toggle('active', i===idx));
}
setInterval(() => goPromo((promoIdx+1)%3), 5000);

/* ── CATALOG PAGINATION ── */
const CATALOG_PER_PAGE = 6;
let catalogCurrentPage = 1;
let catalogActiveFilter = 'all';

function getCatalogCards() {
    return Array.from(document.querySelectorAll('.product-card')).filter(c =>
        catalogActiveFilter === 'all' || c.getAttribute('data-kategori') === catalogActiveFilter
    );
}

function renderCatalogPage() {
    const cards      = getCatalogCards();
    const total      = cards.length;
    const totalPages = Math.max(1, Math.ceil(total / CATALOG_PER_PAGE));
    catalogCurrentPage = Math.min(Math.max(1, catalogCurrentPage), totalPages);

    const start = (catalogCurrentPage - 1) * CATALOG_PER_PAGE;
    const end   = start + CATALOG_PER_PAGE;

    document.querySelectorAll('.product-card').forEach(c => c.style.display = 'none');
    cards.slice(start, end).forEach(c => c.style.display = 'block');

    const pageStr  = String(catalogCurrentPage).padStart(2, '0');
    const totalStr = String(totalPages).padStart(2, '0');
    const label    = document.getElementById('catalogLabel');
    if (label) label.innerHTML = `${pageStr} <span>/ ${totalStr}</span>`;

    const prevBtn = document.getElementById('catalogPrev');
    const nextBtn = document.getElementById('catalogNext');
    if (prevBtn) prevBtn.disabled = catalogCurrentPage <= 1;
    if (nextBtn) nextBtn.disabled = catalogCurrentPage >= totalPages;

    const nav = document.getElementById('catalogNav');
    if (nav) nav.style.display = totalPages <= 1 ? 'none' : 'inline-flex';
}

function catalogPage(dir) {
    catalogCurrentPage += dir;
    renderCatalogPage();
    const katalog = document.getElementById('katalog');
    if (katalog) katalog.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function filterBy(cat) {
    catalogActiveFilter = cat;
    catalogCurrentPage  = 1;
    document.querySelectorAll('.filter-pill').forEach(b => {
        b.classList.remove('active');
        const slug = b.getAttribute('data-slug');
        if (cat === 'all' && !slug) b.classList.add('active');
        if (cat !== 'all' && slug === cat) b.classList.add('active');
    });
    renderCatalogPage();
}

document.addEventListener('DOMContentLoaded', renderCatalogPage);

/* ── CART ── */
function addToCart(btn, slug, nama, kategori, gambar, harga, harga_coret) {
    btn.disabled = true;
    fetch('{{ route("cart.add") }}', {
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CSRF},
        body:JSON.stringify({slug,nama,kategori,gambar,harga,harga_coret,warna:'-',ukuran:'M',jumlah:1}),
    })
    .then(r => { if(!r.headers.get('content-type')?.includes('application/json')) throw new Error('redirect'); return r.json(); })
    .then(data => {
        if(!data.success) throw new Error(data.message||'Failed');
        btn.classList.add('added');
        updateCartBadge(data.count);
        showToast(currentLang==='en'?'Item added to cart ✓':'Produk ditambahkan ke keranjang ✓');
        setTimeout(() => { btn.disabled=false; btn.classList.remove('added'); }, 2000);
    })
    .catch(err => {
        btn.disabled=false;
        showToast((err.message||'').includes('redirect') ? (currentLang==='en'?'Please sign in first':'Silakan login terlebih dahulu') : (currentLang==='en'?'Failed to add item':'Gagal menambahkan produk'));
    });
}
function updateCartBadge(count) {
    const badge = document.getElementById('cartBadge');
    if(!badge) return;
    if(count>0){badge.innerText=count;badge.style.display='flex';}else{badge.style.display='none';}
}
fetch('{{ route("cart.count") }}').then(r=>r.json()).then(d=>updateCartBadge(d.count));

/* ── PROFILE DROPDOWN ── */
function toggleProfileMenu() {
    const menu = document.getElementById('profileMenu');
    if(menu) menu.style.display = menu.style.display==='block'?'none':'block';
}
document.addEventListener('click', function(e) {
    const wrap = document.querySelector('.nav-profile-wrap');
    if(wrap && !wrap.contains(e.target)) { const menu=document.getElementById('profileMenu'); if(menu) menu.style.display='none'; }
});

/* ── TOAST ── */
function showToast(msg) {
    const t = document.getElementById('toast');
    t.innerText=msg; t.classList.add('show');
    setTimeout(()=>t.classList.remove('show'), 2500);
}

/* ── SEARCH ── */
function toggleSearch() {
    const s = document.getElementById('searchOverlay');
    s.style.display = s.style.display==='flex'?'none':'flex';
    if(s.style.display==='flex') s.querySelector('input').focus();
}
document.getElementById('searchOverlay').addEventListener('click', function(e){ if(e.target===this) this.style.display='none'; });
document.getElementById('faqLink')?.addEventListener('click', function(e){ e.preventDefault(); showToast(currentLang==='en'?'FAQ page coming soon':'Halaman FAQ segera hadir'); });

/* ── MOBILE MENU ── */
function toggleMobileMenu() {
    const menu   = document.getElementById('mobileMenu');
    const burger = document.getElementById('burgerBtn');
    const isOpen = menu.classList.toggle('open');
    burger.classList.toggle('open', isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
}

/* ── ESC KEY ── */
document.addEventListener('keydown', function(e) {
    if(e.key==='Escape') {
        document.getElementById('keuModalOverlay').classList.remove('open');
        document.body.style.overflow='';
        document.getElementById('searchOverlay').style.display='none';
        closeVoucher();
        const menu = document.getElementById('mobileMenu');
        if(menu.classList.contains('open')) toggleMobileMenu();
    }
});

/* ── VOUCHER POPUP ── */
function closeVoucher() {
    const overlay = document.getElementById('voucherOverlay');
    if (!overlay) return;
    overlay.classList.add('hide');
    document.body.style.overflow = '';
    sessionStorage.setItem('voucherClosed', '1');
}
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('voucherOverlay');
    if (!overlay || overlay.style.display === 'none') return;
    if (!sessionStorage.getItem('voucherClosed')) {
        document.body.style.overflow = 'hidden';
        overlay.classList.remove('hide');
    } else {
        overlay.classList.add('hide');
    }
});
const _vo = document.getElementById('voucherOverlay');
if (_vo && _vo.style.display !== 'none') {
    _vo.addEventListener('click', function(e) { if (e.target === this) closeVoucher(); });
}
</script>
</body>
</html>