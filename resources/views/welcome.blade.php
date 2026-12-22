<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Create a free digital menu for your restaurant, café or hotel. Share it by QR code and manage menu items, table orders and kitchen workflows with Smart Menu.">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="https://smartmenu.everythingeasy.in/">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://smartmenu.everythingeasy.in/">
    <meta property="og:title" content="Free QR Code &amp; Digital Menu for Restaurants | Smart Menu">
    <meta property="og:description" content="Create a free digital menu for your restaurant, café or hotel. Share it by QR code and manage menu items, table orders and kitchen workflows with Smart Menu.">
    <meta property="og:site_name" content="EverythingEasy Smart Menu">
    <meta property="og:locale" content="en_IN">
    <meta property="og:image" content="https://smartmenu.everythingeasy.in/marketing-assets/smart-menu-social.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Smart Menu by EverythingEasy Technology, free QR code digital menu for restaurants">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Free QR Code &amp; Digital Menu for Restaurants | Smart Menu">
    <meta name="twitter:description" content="Create a free digital menu for your restaurant, café or hotel. Share it by QR code and manage menu items, table orders and kitchen workflows with Smart Menu.">
    <meta name="twitter:image" content="https://smartmenu.everythingeasy.in/marketing-assets/smart-menu-social.jpg">
    <meta name="twitter:image:alt" content="Smart Menu by EverythingEasy Technology">
    <title>Free QR Code &amp; Digital Menu for Restaurants | Smart Menu</title>
    <link rel="icon" type="image/png" sizes="64x64" href="/marketing-assets/favicon.png">
    @php
        $publicOrigin = 'https://smartmenu.everythingeasy.in/';
        $organizationId = 'https://everythingeasy.in/#organization';
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $organizationId,
                    'name' => 'EverythingEasy Technology',
                    'url' => 'https://everythingeasy.in/',
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $publicOrigin.'#website',
                    'name' => 'Smart Menu',
                    'url' => $publicOrigin,
                    'publisher' => ['@id' => $organizationId],
                    'inLanguage' => 'en-IN',
                ],
                [
                    '@type' => 'WebApplication',
                    '@id' => $publicOrigin.'#app',
                    'name' => 'Smart Menu',
                    'url' => $publicOrigin,
                    'applicationCategory' => 'BusinessApplication',
                    'operatingSystem' => 'Web browser',
                    'description' => 'Create digital restaurant menus, share QR codes and manage table orders.',
                    'featureList' => ['Digital menu management', 'QR table ordering', 'Live order tracking', 'Kitchen display', 'Billing', 'Sales reports'],
                    'provider' => ['@id' => $organizationId],
                ],
            ],
        ];
        $schemaJson = json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
    @endphp
    <script type="application/ld+json">{!! $schemaJson !!}</script>
    <style>
        :root{--cream:#f6f0e8;--oat:#e9dfd2;--ink:#202020;--white:#fff;--blue:#aac9f7;--blue-deep:#72a4f2;--orange:#ff7a00;--green:#b9dfc5;--pink:#f3bec7;--max:1200px}
        *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--cream);color:var(--ink);font-family:"DM Sans","Avenir Next",Avenir,system-ui,sans-serif;font-size:16px;line-height:1.5}a{color:inherit;text-decoration:none}button{font:inherit}.wrap{width:min(var(--max),calc(100% - 40px));margin:auto}.display{font-family:"Arial Black","Cooper Black",Impact,sans-serif;font-weight:900;letter-spacing:-.045em;line-height:.98}.pill{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:52px;padding:0 25px;border-radius:999px;border:2px solid #000;font-weight:800;transition:.2s ease;cursor:pointer}.pill:hover{transform:translateY(-2px)}.pill-blue{background:var(--blue)}.pill-blue:hover{background:var(--blue-deep)}.pill-dark{background:var(--ink);color:white}.pill-light{background:white}.sticker{background:white;border:3px solid #000;border-radius:38px}.eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:900;text-transform:uppercase;letter-spacing:.11em}.dot{width:9px;height:9px;border-radius:50%;background:var(--orange)}
        .brand{display:flex;align-items:center;gap:11px;font-weight:950;font-size:20px}.brand-mark,.site-logo{display:grid;place-items:center;width:43px;height:43px;flex:0 0 43px;border:2px solid #000;border-radius:13px;background:var(--orange);color:white;overflow:hidden}.site-logo{background:white;padding:4px;transform:rotate(-3deg)}.site-logo-footer{border-color:white}.site-logo-image{display:block;width:100%;height:100%;object-fit:contain}
        .hero{padding:78px 0 86px;overflow:hidden}.hero-grid{display:grid;grid-template-columns:1.03fr .97fr;gap:60px;align-items:center}.hero h1{font-size:clamp(58px,7vw,92px);margin:18px 0 24px;max-width:730px}.hero h1 span{display:inline-block;background:var(--blue);border:3px solid #000;border-radius:24px;padding:0 .12em .08em;transform:rotate(-1.5deg)}.hero-copy{font-size:20px;max-width:590px;margin:0 0 32px}.hero-actions{display:flex;gap:12px;flex-wrap:wrap}.mini-proof{display:flex;gap:22px;flex-wrap:wrap;margin-top:30px;font-size:14px;font-weight:800}.mini-proof span{display:flex;align-items:center;gap:7px}.mini-proof b{display:grid;place-items:center;width:22px;height:22px;background:var(--green);border:2px solid #000;border-radius:50%}
        .menu-stage{position:relative;min-height:570px;display:grid;place-items:center}.phone{position:relative;width:min(360px,85%);background:var(--ink);padding:13px;border:3px solid #000;border-radius:48px;transform:rotate(2deg);z-index:2}.phone-screen{background:#fffaf3;border-radius:36px;overflow:hidden;min-height:525px}.phone-top{padding:27px 24px 20px;background:var(--oat);border-bottom:2px solid #000}.phone-top small{font-weight:800}.phone-top h3{font-size:29px;margin:2px 0 0}.chips{display:flex;gap:7px;padding:15px 17px;overflow:hidden}.chip{white-space:nowrap;border:2px solid #000;border-radius:99px;padding:7px 12px;font-size:12px;font-weight:800}.chip.active{background:var(--blue)}.dish{margin:0 17px 12px;padding:12px;border:2px solid #000;border-radius:20px;display:grid;grid-template-columns:68px 1fr auto;gap:12px;align-items:center}.dish-photo{height:62px;border:2px solid #000;border-radius:14px;background:var(--pink);display:grid;place-items:center;font-size:29px}.dish:nth-of-type(2) .dish-photo{background:#f7d58b}.dish:nth-of-type(3) .dish-photo{background:var(--green)}.dish h4{margin:0;font-size:14px}.dish p{font-size:11px;margin:3px 0;color:#666}.price{font-size:13px;font-weight:900}.add{display:grid;place-items:center;width:29px;height:29px;background:var(--ink);color:#fff;border-radius:50%;margin-top:7px}.float-card{position:absolute;border:3px solid #000;border-radius:22px;background:white;padding:15px 18px;font-weight:900;z-index:3}.float-card.qr{left:-5px;top:75px;transform:rotate(-7deg)}.float-card.order{right:-10px;bottom:75px;transform:rotate(7deg);background:var(--blue)}.qr-grid{display:grid;grid-template-columns:repeat(5,6px);gap:3px;margin-bottom:9px}.qr-grid i{width:6px;height:6px;background:#000}.scribble{position:absolute;width:150px;height:150px;border:3px dashed #000;border-radius:50%;right:3px;top:13px;opacity:.25}
        .band{background:var(--ink);color:white;border-block:3px solid #000;overflow:hidden}.ticker{display:flex;gap:55px;white-space:nowrap;padding:19px 0;font-weight:900;font-size:18px}.ticker span{display:flex;align-items:center;gap:55px}.ticker span:after{content:"✦";color:var(--orange)}
        section.content{padding:105px 0}.section-head{display:flex;justify-content:space-between;align-items:end;gap:30px;margin-bottom:48px}.section-head h2{font-size:clamp(44px,5vw,70px);margin:10px 0 0;max-width:780px}.section-head p{max-width:410px;margin:0 0 8px;font-size:18px}.feature-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.feature{padding:28px;min-height:290px;display:flex;flex-direction:column;align-items:flex-start}.feature:nth-child(2){background:var(--blue)}.feature:nth-child(3){background:var(--oat)}.icon-box{width:58px;height:58px;display:grid;place-items:center;border:2px solid #000;border-radius:17px;background:white;font-size:25px}.feature h3{font-size:25px;line-height:1.15;margin:26px 0 10px}.feature p{margin:0;color:#4b4b4b}.feature .tag{margin-top:auto;padding-top:24px;font-size:13px;font-weight:900;text-transform:uppercase;letter-spacing:.08em}
        .steps{background:var(--blue);border-block:3px solid #000}.steps-grid{display:grid;grid-template-columns:.8fr 1.2fr;gap:70px;align-items:center}.steps h2{font-size:clamp(48px,6vw,76px);margin:12px 0 20px}.steps-list{display:grid;gap:14px}.step{display:grid;grid-template-columns:58px 1fr;gap:18px;align-items:center;background:white;border:3px solid #000;border-radius:25px;padding:19px}.step-num{display:grid;place-items:center;width:55px;height:55px;border:2px solid #000;border-radius:17px;background:var(--orange);color:white;font-size:22px;font-weight:950;transform:rotate(-3deg)}.step h3{margin:0 0 3px;font-size:20px}.step p{margin:0;color:#555;font-size:15px}
        .showcase-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:22px}.dashboard-card{padding:25px}.browser-bar{display:flex;gap:7px;border-bottom:2px solid #000;padding-bottom:17px}.browser-bar i{width:12px;height:12px;border-radius:50%;background:var(--pink);border:1px solid #000}.browser-bar i:nth-child(2){background:#f7d58b}.browser-bar i:nth-child(3){background:var(--green)}.dash-body{display:grid;grid-template-columns:115px 1fr;gap:17px;padding-top:18px}.dash-nav{background:var(--ink);border-radius:19px;padding:14px}.dash-nav span{display:block;height:9px;border-radius:9px;background:#555;margin-bottom:14px}.dash-nav span:first-child{background:var(--orange);height:28px}.stats{display:grid;grid-template-columns:repeat(3,1fr);gap:9px}.stat{border:2px solid #000;border-radius:15px;padding:13px}.stat small{font-size:9px;font-weight:800}.stat strong{display:block;font-size:20px}.chart{height:130px;margin-top:11px;border:2px solid #000;border-radius:17px;padding:14px;display:flex;align-items:end;gap:9px}.chart i{flex:1;background:var(--blue);border:1px solid #000;border-radius:7px 7px 2px 2px}.side-note{padding:38px;background:var(--oat);display:flex;flex-direction:column;justify-content:space-between}.side-note h3{font-size:36px;line-height:1.05;margin:15px 0}.check-list{list-style:none;padding:0;margin:28px 0}.check-list li{display:flex;gap:10px;margin:12px 0;font-weight:700}.check-list li:before{content:"✓";display:grid;place-items:center;width:24px;height:24px;background:var(--green);border:2px solid #000;border-radius:50%;font-size:13px;flex:none}
        .cta{padding:0 0 105px}.cta-card{padding:65px;text-align:center;background:var(--pink);position:relative;overflow:hidden}.cta-card h2{font-size:clamp(48px,6vw,78px);margin:10px auto 20px;max-width:850px}.cta-card p{font-size:19px;max-width:590px;margin:0 auto 30px}.cta-card:before,.cta-card:after{content:"✦";position:absolute;font-size:90px;color:var(--orange);-webkit-text-stroke:2px #000}.cta-card:before{left:30px;top:10px;transform:rotate(-15deg)}.cta-card:after{right:35px;bottom:-10px;transform:rotate(18deg)}
        footer{background:var(--ink);color:white;padding:55px 0 30px;border-top:3px solid #000}.footer-grid{display:grid;grid-template-columns:1.4fr repeat(2,.7fr);gap:50px}.footer-brand p{max-width:400px;color:#cfcfcf}.footer-links h4{color:var(--blue);margin:0 0 15px}.footer-links a{display:block;margin:9px 0;color:#ddd}.copyright{margin-top:45px;padding-top:22px;border-top:1px solid #555;color:#aaa;font-size:14px;display:flex;justify-content:space-between}
        @media(max-width:900px){.hero-grid,.steps-grid,.showcase-grid{grid-template-columns:1fr}.hero{padding-top:55px}.menu-stage{margin-top:20px}.feature-grid{grid-template-columns:1fr}.feature{min-height:250px}.section-head{display:block}.section-head p{margin-top:20px}.footer-grid{grid-template-columns:1fr 1fr}.footer-brand{grid-column:1/-1}}
        @media(max-width:560px){.wrap{width:min(100% - 24px,var(--max))}.brand{font-size:16px}.hero h1{font-size:51px}.hero-copy{font-size:17px}.pill{width:100%}.hero-actions{display:grid}.menu-stage{min-height:500px}.phone{width:300px}.float-card{font-size:12px}.float-card.qr{left:0}.float-card.order{right:0}.section-head h2,.steps h2{font-size:43px}section.content{padding:75px 0}.dash-body{grid-template-columns:70px 1fr}.stats{grid-template-columns:1fr}.stat:nth-child(n+2){display:none}.cta-card{padding:55px 22px}.cta-card:before,.cta-card:after{display:none}.footer-grid{grid-template-columns:1fr}.copyright{display:block}.copyright span{display:block;margin-top:8px}}
        .video-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
        .video-card{overflow:hidden;padding:15px;background:white}
        .video-player{aspect-ratio:16/9;overflow:hidden;border:2px solid #000;border-radius:24px;background:var(--ink)}
        .video-player iframe{display:block;width:100%;height:100%;border:0}
        .video-card-content{padding:18px 13px 12px}
        .video-card-content h3{font-size:26px;line-height:1.15;margin:0 0 10px}
        .video-card-content p{color:#4b4b4b;margin:0 0 20px}
        .video-link{display:inline-flex;align-items:center;gap:8px;font-weight:800;text-decoration:underline;text-underline-offset:4px}
        #videos{scroll-margin-top:95px}
        @media(max-width:700px){.video-grid{grid-template-columns:1fr}.video-card{padding:10px;border-radius:26px}.video-player{border-radius:17px}.video-card-content{padding:15px 10px 10px}}
        .feature .tag a{text-decoration:underline;text-underline-offset:4px}
        .solution-links{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
        .solution-links a{display:flex;flex-direction:column;gap:6px;padding:22px;background:white;border:2px solid #000;border-radius:22px}
        .solution-links a:hover,.solution-links a:focus-visible{background:var(--blue)}
        .solution-links strong{font-size:18px}.solution-links span{font-size:14px;color:#444}
        .faq-list{max-width:900px;margin:auto;display:grid;gap:12px}
        .faq-list details{background:white;border:2px solid #000;border-radius:20px;padding:20px 24px}
        .faq-list summary{font-weight:800;cursor:pointer}.faq-list p{margin:12px 0 0;color:#444}
        #solutions,#faq{scroll-margin-top:95px}
        @media(max-width:900px){.solution-links{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:560px){.solution-links{grid-template-columns:1fr}}
        @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}.pill{transition:none}.pill:hover{transform:none}}
        .brand-mark svg{width:24px;height:24px}
    </style>
    <link rel="stylesheet" href="/marketing-assets/header.css">
    <script src="/marketing-assets/site.js" defer></script>
</head>
<body>
<header class="marketing-header"><nav class="wrap"><a class="brand" href="/"><img src="/images/smart-menu-logo.png" alt="EverythingEasy Smart Menu logo" width="43" height="43"><span>EverythingEasy <b>Smart Menu</b></span></a><div class="nav-links" id="navLinks"><a href="/#solutions">Features</a><a href="/how-it-works/">How it works</a><a href="/#videos">Video guides</a><a href="/blog/">Guides</a><a href="/tools/">Tools</a><a href="/login">Log in</a><a class="nav-mobile-cta" href="/register">Start free</a></div><div class="nav-actions"><a href="/register" class="pill dark">Start free</a></div><button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="navLinks">☰</button></nav></header>
<main>
    <section class="hero"><div class="wrap hero-grid"><div><div class="eyebrow"><i class="dot"></i>Free digital menu &amp; QR ordering platform</div><h1 class="display">Free QR code menu<br><span>for restaurants.</span></h1><p class="hero-copy">Create a free, mobile-friendly digital menu, give each table its own QR code and manage orders, menu prices and kitchen updates from one dashboard. Built for restaurants, cafés, bakeries and hotels.</p><div class="hero-actions"><a class="pill pill-blue" href="{{ route('register') }}">Create your free digital menu</a><a class="pill pill-light" href="#how-it-works">See how it works</a></div><div class="mini-proof"><span><b>✓</b>No printed-menu updates</span><span><b>✓</b>Works on any phone</span><span><b>✓</b>One owner dashboard</span></div></div>
        <div class="menu-stage" aria-label="Illustrative sample digital restaurant menu"><div class="scribble"></div><div class="float-card qr"><div class="qr-grid">@for($i=0;$i<25;$i++)<i style="opacity:{{ in_array($i,[2,5,7,8,11,13,15,17,18,21,23]) ? '.2' : '1' }}"></i>@endfor</div>Scan. Browse. Order.</div><div class="phone"><div class="phone-screen"><div class="phone-top"><small>WELCOME TO</small><h3 class="display">The Daily Table</h3></div><div class="chips"><span class="chip active">Popular</span><span class="chip">Breakfast</span><span class="chip">Drinks</span></div><div class="dish"><div class="dish-photo">🥞</div><div><h4>Berry Pancakes</h4><p>Fresh berries & maple</p><b class="price">₹249</b></div><span class="add">+</span></div><div class="dish"><div class="dish-photo">🥪</div><div><h4>Garden Sandwich</h4><p>Grilled seasonal veg</p><b class="price">₹189</b></div><span class="add">+</span></div><div class="dish"><div class="dish-photo">🥗</div><div><h4>Green Bowl</h4><p>Crunchy & wholesome</p><b class="price">₹229</b></div><span class="add">+</span></div></div></div><div class="float-card order">✓ New order received</div></div>
    </div></section>
    <div class="band"><div class="ticker"><span>Digital Menus</span><span>QR Ordering</span><span>Live Kitchen Flow</span><span>Smart Billing</span><span>Business Reports</span><span>Digital Menus</span></div></div>
    <section class="content" id="features"><div class="wrap"><div class="section-head"><div><div class="eyebrow"><i class="dot"></i>What you can manage</div><h2 class="display">Less juggling.<br>More serving.</h2></div><p>Keep the moving parts of your food business together, with tools designed around the way your team actually works.</p></div><div class="feature-grid"><article class="sticker feature"><div class="icon-box">▤</div><h3>Menu management</h3><p>Add categories, prices, variants and photos. Mark items available or sold out without reprinting anything.</p><div class="tag"><a href="/digital-menu-for-cafes/">Explore digital menus for cafés ↗</a></div></article><article class="sticker feature"><div class="icon-box">⌁</div><h3>QR ordering</h3><p>Give every table, room or service point its own scannable menu and ordering experience.</p><div class="tag"><a href="/qr-table-ordering/">Explore QR table ordering ↗</a></div></article><article class="sticker feature"><div class="icon-box">◴</div><h3>Order operations</h3><p>Follow orders from received to preparing, ready and served across your dashboard and kitchen display.</p><div class="tag"><a href="/kitchen-display-system/">Explore kitchen display ↗</a></div></article></div></div></section>
    <section class="content steps" id="how-it-works"><div class="wrap steps-grid"><div><div class="eyebrow"><i class="dot"></i>Simple from day one</div><h2 class="display">From signup to serving.</h2><p>Set up the essentials, publish your menu and start accepting orders through a flow your guests already understand.</p><a href="{{ route('register') }}" class="pill pill-dark" style="margin-top:20px">Build your menu</a></div><div class="steps-list"><article class="step"><span class="step-num">1</span><div><h3>Create your business</h3><p>Choose your business type and create the owner account.</p></div></article><article class="step"><span class="step-num">2</span><div><h3>Add your menu</h3><p>Organise categories, dishes, pricing and availability.</p></div></article><article class="step"><span class="step-num">3</span><div><h3>Share your QR</h3><p>Place your unique codes where guests can scan and order.</p></div></article></div></div></section>
    <section class="content" id="videos">
        <div class="wrap">
            <div class="section-head">
                <div>
                    <div class="eyebrow"><i class="dot"></i>Video guides</div>
                    <h2 class="display">See Smart Menu in action.</h2>
                </div>
                <p>Explore the advantages of Smart Menu and learn how to set it up for your business.</p>
            </div>
            <div class="video-grid">
                <article class="sticker video-card">
                    <div class="video-player">
                        <iframe src="https://www.youtube-nocookie.com/embed/qKzFM7Hf2Mo?start=2" title="Smart Menu advantages" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div class="video-card-content">
                        <h3>Smart Menu Advantages</h3>
                        <p>Discover how digital menus and QR ordering can help your business.</p>
                        <a class="video-link" href="https://www.youtube.com/watch?v=qKzFM7Hf2Mo&amp;t=2s" target="_blank" rel="noopener noreferrer">Watch on YouTube ↗</a>
                    </div>
                </article>
                <article class="sticker video-card">
                    <div class="video-player">
                        <iframe src="https://www.youtube-nocookie.com/embed/AZ9Al93QQsY" title="Smart Menu setup guide" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </div>
                    <div class="video-card-content">
                        <h3>Smart Menu Setup Guide</h3>
                        <p>Learn how to get started and set up Smart Menu for your restaurant or café.</p>
                        <a class="video-link" href="https://www.youtube.com/watch?v=AZ9Al93QQsY" target="_blank" rel="noopener noreferrer">Watch on YouTube ↗</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <section class="content" id="dashboard"><div class="wrap"><div class="section-head"><div><div class="eyebrow"><i class="dot"></i>Your control room</div><h2 class="display">See the whole service.</h2></div><p>Your dashboard brings together live orders, menu updates, payments, service points and reporting.</p></div><div class="showcase-grid"><div class="sticker dashboard-card" aria-label="Illustrative dashboard with sample figures"><p style="font-size:12px;font-weight:700;margin:0 0 12px;color:#555">Dashboard illustration · sample figures</p><div class="browser-bar"><i></i><i></i><i></i></div><div class="dash-body"><div class="dash-nav"><span></span><span></span><span></span><span></span><span></span></div><div><div class="stats"><div class="stat"><small>TODAY'S ORDERS</small><strong>128</strong></div><div class="stat"><small>REVENUE</small><strong>₹24.8k</strong></div><div class="stat"><small>ACTIVE TABLES</small><strong>14</strong></div></div><div class="chart"><i style="height:38%"></i><i style="height:76%"></i><i style="height:48%"></i><i style="height:88%"></i><i style="height:62%"></i><i style="height:95%;background:var(--orange)"></i></div></div></div></div><aside class="sticker side-note"><div><div class="eyebrow"><i class="dot"></i>One login</div><h3 class="display">Everything your day needs.</h3><ul class="check-list"><li>Menu and category controls</li><li>Live order tracking</li><li>Kitchen and staff workflows</li><li>Payments and sales reports</li></ul></div><a href="{{ route('login') }}" class="pill pill-light">Open owner login</a></aside></div></div></section>
    <section class="content" id="solutions">
        <div class="wrap">
            <div class="section-head"><div><h2 class="display">Explore Smart Menu features.</h2></div><p>Find the workflow that fits your restaurant, café or hotel.</p></div>
            <div class="solution-links">
                <a href="/qr-table-ordering/"><strong>QR table ordering</strong><span>Connect a guest's scan to the correct service point.</span></a>
                <a href="/restaurant-management-software/"><strong>Restaurant management</strong><span>Manage menus, staff, live orders and sales reports.</span></a>
                <a href="/kitchen-display-system/"><strong>Kitchen display system</strong><span>Follow preparation and order status.</span></a>
                <a href="/restaurant-billing-software/"><strong>Restaurant billing</strong><span>Review orders, discounts and payment records.</span></a>
                <a href="/digital-menu-for-cafes/"><strong>Digital menus for cafés</strong><span>Manage drinks, snacks and menu options.</span></a>
                <a href="/digital-menu-for-hotels/"><strong>Digital menus for hotels</strong><span>Organise dining and room service points.</span></a>
                <a href="/how-it-works/"><strong>Setup guide</strong><span>Prepare your menu and test a table QR.</span></a>
                <a href="/blog/"><strong>Restaurant guides</strong><span>Practical guidance for setting up and maintaining a QR menu.</span></a>
                <a href="/tools/"><strong>Restaurant calculators</strong><span>Estimate food cost percentage and menu prices.</span></a>
            </div>
        </div>
    </section>
    <section class="content steps" id="faq">
        <div class="wrap">
            <div class="section-head"><div><h2 class="display">Frequently asked questions</h2></div></div>
            <div class="faq-list">
                <details><summary>How do I create a restaurant QR menu?</summary><p>Create your business account, add menu categories and dishes, create a service point for each table, and download its QR scanner. Test the scanner before placing it on a table. <a class="video-link" href="/how-it-works/">Read the setup guide</a>.</p></details>
                <details><summary>Do guests need to install an app?</summary><p>Guests can scan the restaurant QR code and open the digital menu in their phone browser. A working internet connection is needed to load the menu and submit orders.</p></details>
                <details><summary>Will my QR code change when I update a price?</summary><p>Edits to menu items and prices are reflected in the online menu. The existing service point QR still identifies the same point.</p></details>
                <details><summary>Can I give every table its own QR code?</summary><p>Yes. Each service point has its own code and scanner download. This helps staff identify the location of an incoming order.</p></details>
                <details><summary>How are kitchen orders and bills managed?</summary><p>Staff can review incoming orders, update preparation status, record payment and print a bill in Smart Menu. See <a class="video-link" href="/kitchen-display-system/">kitchen display</a> and <a class="video-link" href="/restaurant-billing-software/">billing</a> for the workflows.</p></details>
            </div>
        </div>
    </section>
    <section class="cta"><div class="wrap"><div class="sticker cta-card"><div class="eyebrow"><i class="dot"></i>Ready when you are</div><h2 class="display">Put your menu in every guest's pocket.</h2><p>Create your business account, add your dishes and turn tables into digital ordering points.</p><a href="{{ route('register') }}" class="pill pill-dark">Create admin account</a></div></div></section>
</main>
<footer><div class="wrap"><div class="footer-grid"><div class="footer-brand"><a class="brand" href="{{ route('home') }}"><x-super-admin-logo image-box-class="site-logo site-logo-footer" fallback-box-class="brand-mark" image-class="site-logo-image" alt="EverythingEasy logo" /><span>EverythingEasy Smart Menu</span></a><p>A practical menu and order management system for restaurants, cafés, bakeries and hotels.</p></div><div class="footer-links"><h4>Product</h4><a href="#features">Features</a><a href="#how-it-works">How it works</a><a href="#dashboard">Dashboard</a><a href="#videos">Video Guides</a><a href="#solutions">Explore features</a><a href="/blog/">Restaurant guides</a><a href="/tools/">Restaurant calculators</a></div><div class="footer-links"><h4>Account</h4><a href="{{ route('login') }}">Owner login</a><a href="{{ route('register') }}">Create account</a></div></div><div class="copyright">© {{ date('Y') }} EverythingEasy. All rights reserved.<span>Designed &amp; developed by <a href="https://everythingeasy.in/" target="_blank" rel="noopener noreferrer" style="color:var(--blue);font-weight:800">EverythingEasy Technology</a></span></div></div></footer>
</body>
</html>
