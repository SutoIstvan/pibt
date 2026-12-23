<!doctype html>
<html lang="hu">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $live?'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1':'noindex,nofollow' }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="hu_HU">
<meta property="og:site_name" content="Paksi Informatika">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta name="twitter:card" content="summary_large_image">
@if($items->isNotEmpty())
<meta property="og:image" content="https://pikft.hu/dimop-images/{{ $items->first()['image'] }}.webp">
<meta property="og:image:alt" content="{{ $items->first()['name'] }}">
@endif
@php
$crumbs=['Kezdőlap'=>'https://pikft.hu/','DIMOP Plusz eszközbeszerzés'=>'https://pikft.hu'.$base];
if($slug) $crumbs[$category]=$canonical;
$trail=[];
foreach($crumbs as $name=>$url) $trail[]=['@type'=>'ListItem','position'=>count($trail)+1,'name'=>$name,'item'=>$url];
$list=[];
foreach($items as $item) $list[]=['@type'=>'ListItem','position'=>count($list)+1,'name'=>$item['name'].' · '.$item['sku'],'image'=>'https://pikft.hu/dimop-images/'.$item['image'].'.webp'];
$schema=['@context'=>'https://schema.org','@type'=>'CollectionPage','url'=>$canonical,'name'=>$heading,'description'=>$description,'inLanguage'=>'hu-HU',
'publisher'=>['@type'=>'Organization','name'=>'Paksi Informatika','url'=>'https://pikft.hu/','email'=>'dimop@pikft.hu','telephone'=>'+36707021252'],
'breadcrumb'=>['@type'=>'BreadcrumbList','itemListElement'=>$trail],
'mainEntity'=>['@type'=>'ItemList','name'=>$category,'numberOfItems'=>count($list),'itemListElement'=>$list]];
@endphp
<script type="application/ld+json">{!! json_encode($schema,JSON_HEX_TAG|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f5f8;color:#162841;font:15px/1.5 system-ui,sans-serif}header,article,aside,.controls{background:white}main,nav{max-width:1320px;margin:auto;padding:0 4%}nav,.line,.controls,.tabs,.step{display:flex;align-items:center;gap:12px;flex-wrap:wrap}nav{min-height:77px}nav b{font-size:18px}nav a{margin-left:auto;color:inherit;font-weight:650}nav img{width:44px}button,input,select{font:inherit;color:inherit;background:white;border:1px solid #d5dce5;border-radius:9px;padding:10px 14px;max-width:100%}button,select{cursor:pointer}button{font-weight:650}button:hover,select:hover{border-color:#e85a23}button[aria-pressed=true],.add{background:#152b46;color:white;border-color:#152b46}.add:hover{background:#b94012}h1,h2,h3,p{margin:0}h1{font-size:clamp(28px,4vw,47px);letter-spacing:-.04em;line-height:1.13;margin:10px 0}h2{font-size:22px;letter-spacing:-.03em}h3{font-size:19px}small,.muted{color:#56667a}small{font-size:13px}.hero{background:#112944;color:white;border-radius:20px;padding:32px 4%;margin:24px 0 16px;position:relative;overflow:hidden}.hero:after{content:'';position:absolute;inset:0 0 0 64%;background:repeating-radial-gradient(ellipse at 98% 140%,transparent 0 13px,#6ba6d14a 14px 15px,transparent 16px 21px);pointer-events:none}.hero>*{position:relative;z-index:1}.hero b{color:#ff9d67;letter-spacing:.1em;font-size:13px}.hero p{color:#d8e6f4}.controls{padding:16px;border-radius:14px;gap:22px}.controls label{font-weight:650}.controls select{margin-left:8px}.notice{font-size:14px;color:#794314;padding:13px 0 20px}.layout{display:grid;grid-template-columns:minmax(0,1fr) 325px;gap:24px;align-items:start}.cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.tabs{margin:16px 0}.line{justify-content:space-between}article,aside{border:1px solid #dde3ea;padding:20px;border-radius:16px}article{display:flex;flex-direction:column;gap:9px}aside{position:sticky;top:15px;max-height:94vh;overflow:auto}aside hr{border:0;border-top:1px solid #dde3ea;margin:17px 0}.art{height:143px;border-radius:10px;background:linear-gradient(140deg,#f6f9fc,#e6eef7);display:grid;place-items:center}.screen{position:relative;width:158px;height:95px;border:5px solid #1a2433;border-radius:7px;background:radial-gradient(ellipse at 70% 110%,#ffb16f,transparent 52%),linear-gradient(138deg,#081a39 15%,#296ba7 50%,#7dbbda 51%,#245f9f 80%);box-shadow:0 11px 13px -9px #0f244d70}.Laptop:after,.Monitor:after{content:'';position:absolute;top:calc(100% + 4px);left:-14%;width:128%;height:7px;border-radius:1px 1px 10px 10px;background:linear-gradient(#c0c6ce,#767f8b)}.Monitor{transform:translateY(-8px)}.Monitor:after{width:45%;left:28%;height:20px;clip-path:polygon(40% 0,60% 0,60% 80%,100% 80%,100% 100%,0 100%,0 80%,40% 80%)}.Tablet{width:84px;height:114px}.tag{color:#12624c;background:#e4f6ed;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:700}.over{background:#fff0df;color:#963809}.price{font-size:23px;margin-top:auto}.step{gap:7px}.step button{padding:5px 12px}.step input{width:64px;padding:6px;text-align:center}.item{margin:17px 0}.item .line{margin:6px 0}.total{font-size:21px;font-weight:750}.mobile{display:none}footer{margin:30px 0 70px}summary{cursor:pointer}details{margin:10px 0}article p{font-size:14px}
@media(max-width:1050px){.layout{grid-template-columns:1fr}aside{position:static;max-height:none}.mobile{display:block;position:fixed;bottom:10px;left:5%;width:90%;background:#102944;color:white;text-align:center;text-decoration:none;padding:14px;border-radius:12px;z-index:5}}
@media(max-width:650px){.cards{grid-template-columns:1fr}nav b{font-size:15px}.hero{padding:22px}.controls{gap:12px}.controls label{display:flex;width:100%;align-items:center;justify-content:space-between}.tabs{gap:5px}.tabs a{padding:8px;font-size:14px}.line input[type=search]{width:100%}nav a{font-size:13px}}
main,nav{max-width:1800px;padding-inline:3%}
.layout{grid-template-columns:220px minmax(0,1fr) 300px;gap:20px}
.layout>section,.layout>aside{min-width:0}
.cards{grid-template-columns:repeat(3,minmax(0,1fr))}
.catalog>.line{margin:0 0 15px}
.filters{margin-bottom:20px;padding:15px;background:white;border-radius:14px;display:flex;align-items:center;flex-wrap:wrap;gap:12px}
.filters label{font-weight:600;display:flex;align-items:center;gap:10px}
.filters input,.filters select{font-weight:400;min-width:0}
.filters label:first-child,#query{flex:1}
.tabs{width:100%;margin:0;gap:8px;display:grid;grid-template-columns:repeat(8,auto)}
.tabs a{display:flex;align-items:center;justify-content:center;gap:8px;font-size:14px;padding:10px 6px}
@media(max-width:1030px){.tabs{grid-template-columns:repeat(4,1fr)}}
.tabs span{font-size:12px;opacity:.8}
.layout{grid-template-columns:245px minmax(0,1fr) 270px;grid-template-areas:"specs products cart"}
.catalog{grid-area:products}
#cart{grid-area:cart}
.specs{grid-area:specs;padding:0;scrollbar-width:thin}
.specs summary{display:flex;justify-content:space-between;align-items:center;padding:16px;font-weight:700}
.specs summary:after{content:"+"}
.specs details{margin:0}
.specs details[open] summary:after{content:"−"}
#clearFeatures{font-size:13px;padding:6px 12px;margin:0 16px 14px}
#clearFeatures:disabled{display:none}
#facets fieldset{margin:0;padding:14px 16px;border:none;border-top:1px solid #dfe5ec;min-width:0}
#facets legend{float:left;width:100%;font-size:12px;font-weight:750;text-transform:uppercase;letter-spacing:.04em;margin-bottom:7px;padding:0}
#facets label{clear:both;display:grid;grid-template-columns:17px 1fr auto;align-items:center;gap:8px;font-size:13px;cursor:pointer;padding:4px 0}
#facets input{width:16px;height:16px;accent-color:#13634d;margin:0}
#facets label:has(:disabled){opacity:.5}
#facets label:has(:checked){font-weight:700;color:#116648}
.Mobiltelefon{width:57px;height:116px;border-radius:11px}
.NAS{width:107px;height:99px;background:repeating-linear-gradient(90deg,#26394d 0 42px,#172338 42px 49px)}
.NAS:before,.Router:before{content:"";position:absolute;top:10px;left:8px;width:5px;height:5px;border-radius:50%;background:#76e7bc;box-shadow:49px 0 #76e7bc}
.Router{width:158px;height:36px;background:repeating-linear-gradient(90deg,#334b63 0 9px,#172338 9px 13px)}
.Nyomtató{height:61px;background:linear-gradient(#bdcddd 36%,#23364a 36% 65%,#8ca1b4 65%)}
.Nyomtató:before,.Nyomtató:after{content:"";position:absolute;left:15%;width:70%;height:34px;background:white;border:1px solid #adbccd;bottom:100%}
.Nyomtató:after{top:55%;background:repeating-linear-gradient(white 0 6px,#cbd6df 6px 7px)}
.Számítógép{width:72px;height:113px;background:linear-gradient(100deg,#36485c 18%,#132739 19%);border:2px solid #142337}
.Számítógép:before{content:"";position:absolute;right:9px;top:10px;width:7px;height:7px;border-radius:50%;background:#79daca}
article{padding:13px;overflow-wrap:anywhere}
.description{display:grid;align-content:start;gap:8px;flex:1;padding:13px;border-radius:10px;background:#dcf6e8;color:#103d32}
.description.over{background:#ffead6;color:#633313}
.description .line{gap:5px}
.description .muted,.description small{color:inherit}
.description .tag{background:#116648;color:white}
.description.over .tag{background:#a3400c}
.balance{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:3px 8px;padding:11px 13px;border-radius:10px;font-size:14px;font-weight:650;font-variant-numeric:tabular-nums}
.balance strong{font-size:18px;white-space:nowrap}
.remaining{background:#e0edff;color:#154682}
.extra{background:#ffe1e5;color:#941a37}
.units{width:66px;padding:10px 6px}
.add{flex:1;padding-inline:8px}
#cards>p{grid-column:1/-1}
@media(max-width:1420px){
  .layout{grid-template-columns:210px minmax(0,1fr) 240px;gap:12px}
  .cards{gap:12px}
  #cart{padding:14px}
}
@media(max-width:1240px){.cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:1050px){
  .layout{grid-template-columns:220px minmax(0,1fr);grid-template-areas:"specs products" "specs cart"}
  #cart{position:static;max-height:none;scroll-margin-top:15px}
  .mobile{display:block;position:fixed;inset:auto 3% 12px auto;width:auto;z-index:5;padding:13px 22px;background:#102944;color:white;text-decoration:none;border-radius:12px;box-shadow:0 4px 18px #122a4633}
}
@media(max-width:1080px){.cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:810px){
  .layout{grid-template-columns:minmax(0,1fr);grid-template-areas:"specs" "products" "cart"}
  .specs{position:static;max-height:none}
  #facets{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}
  .filters label,.filters label:first-child{flex:1 1 100%;justify-content:space-between}
  .tabs{display:grid;grid-template-columns:repeat(4,minmax(0,1fr))}
  .tabs a{justify-content:space-between;padding:9px 6px;gap:4px;font-size:13px}
  .mobile{width:94%}
}
@media(max-width:570px){
  .cards{grid-template-columns:1fr}
  .tabs{grid-template-columns:repeat(2,minmax(0,1fr))}
  #facets{grid-template-columns:1fr}
}
dialog{width:min(720px,94vw);max-height:92dvh;border:0;border-radius:20px;padding:24px;color:#162841}
dialog::backdrop{background:#102944aa}
.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.fields label{font-size:14px;font-weight:600;min-width:0}
.fields :is(input,textarea,select){display:block;font:inherit;font-weight:400;width:100%;margin-top:5px}
.fields textarea{padding:10px;border:1px solid #d5dce5;border-radius:9px}
.wide{grid-column:1/-1}
.fields .consent input{display:inline;width:auto}
#requestInfo{padding:12px;background:#edf4fc;border-radius:10px;margin-top:12px}
#feedback{font-weight:600;color:#a3400c}
#feedback:focus{outline:none}
#openQuote{width:100%;margin-bottom:10px}
.add:disabled{opacity:.55;cursor:not-allowed}
@media(max-width:580px){.fields{grid-template-columns:1fr}dialog{padding:16px}}
.art{background:white;height:166px;display:grid;place-items:center}.art img{width:100%;height:160px;object-fit:contain}
nav a:first-child{padding:0;background:transparent;margin:0}nav #counter{margin-left:auto}
.description small{overflow-wrap:anywhere}.description .tag{flex-shrink:0}article{min-width:0}
#cart .total{font-variant-numeric:tabular-nums}footer a{color:inherit}
.tabs a{background:white;border:1px solid #d5dce5;border-radius:9px;color:inherit;text-decoration:none;font-weight:650}
.tabs a:hover{border-color:#e85a23}.tabs a[aria-current]{background:#152b46;color:white}
.trail{margin-top:16px;font-size:14px}.trail a{color:#154682}.hero p{max-width:84ch}
footer details{margin:12px 0}
header nav{padding-block:10px}
.plan-row{display:grid;grid-template-columns:auto minmax(0,1fr);gap:16px}
.plan-row .controls{display:grid;grid-template-columns:auto auto;align-content:center;gap:16px}
.plan-row .controls label{display:grid;gap:6px;justify-content:stretch}
.plan-row .controls select{margin:0;width:100%}
.paperwork{background:#e5f1ff;border:1px solid #c8dff8;border-left:5px solid #155298;border-radius:14px;padding:15px 20px;display:grid;grid-template-columns:1.1fr 1fr;gap:9px 24px;color:#13335a}
.paperwork h2{grid-column:1/-1;font-size:18px;line-height:1.3;margin:0}
.paperwork h3{margin:0 0 3px;color:#155298;font-size:15px}
.paperwork p{font-size:14px;margin:0;line-height:1.45}
@media(max-width:1050px){.plan-row .controls{grid-template-columns:1fr}}
@media(max-width:850px){
header nav{row-gap:10px}
.plan-row{grid-template-columns:1fr;gap:10px}
.plan-row .controls{grid-template-columns:1fr 1fr}
}
@media(max-width:600px){
.paperwork{grid-template-columns:1fr;padding:15px;gap:12px}
.plan-row .controls{gap:10px;padding:12px}
}
.hero{display:grid;grid-template-columns:1fr auto;gap:6%;align-items:center}
.bubble{border-radius:23px;background:white;padding:21px 24px 16px;box-shadow:0 10px 24px #07152555;color:#082b65}
.bubble:before{content:'';position:absolute;left:-20px;bottom:25px;background:white;width:24px;height:26px;clip-path:polygon(100% 0,0 100%,100% 85%)}
.bubble img{display:block;width:210px;margin:auto}
.bubble strong{display:flex;align-items:center;justify-content:center;gap:8px;font-size:17px;border-top:1px solid #dfe7ef;margin-top:14px;padding-top:12px}
@media(max-width:850px){.hero{grid-template-columns:1fr;gap:24px}.bubble{justify-self:center;padding:15px 19px 12px}.bubble img{width:178px}.bubble:before{left:31px;top:-15px;clip-path:polygon(0 0,100% 75%,15% 75%)}.bubble strong{font-size:16px;margin-top:10px;padding-top:9px}}
</style>
</head><body>
<header><nav><a href="/" aria-label="Kezdőlap"><img src="/assets/img/paksi-informatika-logo.png" alt=""></a><b>Paksi Informatika</b>

<a href="#cart" id="counter">Kosár (0)</a></nav></header>
<main>
<div class="trail"><a href="/">Kezdőlap</a> › @if($slug)<a href="{{ $base }}">DIMOP Plusz eszközbeszerzés</a> › {{ $category }}@else DIMOP Plusz eszközbeszerzés @endif</div>
<section class="hero"><div><b>DIMOP Plusz-1.2.6/B-26 és DIMOP Plusz-1.2.6/C-26</b>
<h1>{{ $heading }}</h1><p>{{ $description }}</p></div>
<div class="bubble"><img src="/logo-mvp.png" alt="Modern Vállalkozások Programja"><strong><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="#f58213" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m7 12 3.5 3.5 6.5-7"/></svg>Minősített beszállítója</strong></div></section>
<div class="plan-row"><div class="controls">
<label>Konstrukció<select id="program"><option>B-26</option><option>C-26</option></select></label>
<label>Árnézet<select id="mode"><option>Nettó</option><option>Bruttó</option></select></label>
</div>
<section class="paperwork" aria-labelledby="paper-title">
<h2 id="paper-title">Minden géphez kitöltve adjuk át az elszámolási dokumentumokat</h2>
<div><h3>Eszköznyilvántartás</h3><p>A felhívás 3. mellékletének mintáját követjük. Rögzítjük a gép nevét, típusát és gyári számát, a beszerzés dátumát, a szállító nevét és a megrendelés számát.</p></div>
<div><h3>Üzembe helyezési jegyzőkönyv</h3><p>Gépenként külön jegyzőkönyvet készítünk, és mindegyiket a nyilvántartás megfelelő sorához rendeljük. Így minden tételhez meglesz a hozzá tartozó igazolás.</p></div>
</section></div>
<p class="notice">@unless($live)TESZTOLDAL · Kizárólag kitalált adatokat használj. @endunless
Az árak tájékoztató jellegűek. A készletet, az árat és a pályázati feltételeket ajánlatadás előtt ellenőrizzük. <span id="budgetInfo"></span> A keretkülönbség nem kifizetendő támogatás.</p>
<section class="filters" aria-label="Termékszűrők">
<label>Keresés<input id="query" type="search" placeholder="Név vagy cikkszám"></label>
<label>Keret<select id="budget"><option value="all">Minden termék</option><option value="within">Kereten belül</option><option value="over">Keret felett</option></select></label>
<button id="reset">Szűrők törlése</button>
<div class="tabs" id="tabs" data-category="{{ $category }}">
@foreach($pages as $path=>$page)
@if($path)
<a href="{{ $base }}/{{ $path }}" data-type="{{ $page[0] }}" @if($page[0]===$category) aria-current="{{ $slug?'page':'true' }}" @endif>{{ $page[0]==='Mobiltelefon'?'Telefon':$page[0] }} <span>{{ $groups->get($page[0],collect())->count() }}</span></a>
@endif
@endforeach
</div>
</section>
<div class="layout">
<aside class="specs"><details id="specific" open><summary>Részletes szűrők</summary>
<button id="clearFeatures">Kijelölések törlése</button><div id="facets"></div></details></aside>
<section class="catalog">
<div class="line"><h2>{{ $category }} <small id="count" aria-live="polite"></small></h2><select id="sort" aria-label="Rendezés"><option value="asc">Ár szerint növekvő</option><option value="desc">Ár szerint csökkenő</option></select></div>
<noscript>A szűréshez és a kosárhoz engedélyezd a JavaScriptet, vagy kérj ajánlatot a dimop@pikft.hu címen.</noscript>
<div class="cards" id="cards">
@foreach($items as $p)
<article><div class="art"><img src="/dimop-images/{{ $p['image'] }}.webp" loading="{{ $loop->index<3?'eager':'lazy' }}" alt="{{ $p['name'] }} – {{ $p['sku'] }}"></div>
<div class="description {{ $p['net']>$p['limit']?'over':'within' }}"><small>{{ $p['sku'] }}</small>
<h3>{{ $p['name'] }}</h3><p>{{ $p['spec'] }}</p><p class="muted">{{ $p['text'] }}</p></div>
<b class="price">{{ number_format($p['net'],0,',',' ') }} Ft nettó</b>
<small>Bruttó {{ number_format(round($p['net']*127/100),0,',',' ') }} Ft</small></article>
@endforeach
</div>
</section>
<aside id="cart"><h2>Beszerzési terv</h2><small id="context"></small><hr><div id="items"></div><hr><div id="summary" aria-live="polite"></div><hr><button class="add" id="openQuote" disabled>Ajánlatot kérek</button><small>Az ajánlatkérés nem jár vásárlási kötelezettséggel.</small></aside></div>
<dialog id="quote" aria-labelledby="quoteTitle">
<div class="line"><h2 id="quoteTitle">Ajánlatkérés</h2><button id="closeQuote" aria-label="Bezárás">×</button></div>
<div id="requestInfo"></div>
<form id="requestForm" method="post" action="/dimop" enctype="multipart/form-data" autocomplete="off">
@csrf
<p class="notice">A megadott adatokat a Paksi Informatika az ajánlat összeállításához és a kapcsolattartáshoz kezeli a saját ajánlatkezelőjében. Kérdésedet a dimop@pikft.hu címen jelezheted.</p>
<div class="fields">
<label>Konstrukció<select name="program" id="requestProgram"><option>B-26</option><option>C-26</option></select></label>
<label>Pályázati elszámolás<select name="settlement" required><option value="">Válassz elszámolási módot</option><option value="net">Nettó</option><option value="gross">Bruttó</option></select></label>
<small class="wide">Az elszámolási módot a pályázatod szerint válaszd ki. Az árnézet ettől független. A kalkuláció támogatási összeget nem számít.</small>
<label>Cégnév<input name="company" required maxlength="120"></label>
<label>Adószám<input name="tax" required pattern="[0-9]{8}-[0-9]-[0-9]{2}" placeholder="12345678-1-12"></label>
<label>Kapcsolattartó<input name="contact" required maxlength="100"></label>
<label>Telefonszám<input name="phone" type="tel" required minlength="7" maxlength="30"></label>
<label>E-mail-cím<input name="email" type="email" required maxlength="150"></label>
<label>Pályázati azonosító (opcionális)<input name="project" maxlength="100"></label>
<label class="wide">Támogatói okirat (opcionális, PDF, legfeljebb 5 MB)<input type="file" name="document" accept="application/pdf"></label>
<label class="wide">Megjegyzés (opcionális)<textarea rows="2" name="notes" maxlength="1500"></textarea></label>
<label class="wide consent"><input type="checkbox" name="consent" value="1" required> Hozzájárulok a megadott adataim ajánlatkérés céljából történő kezeléséhez.</label>
<button id="submitQuote" class="add wide">Ajánlatkérés elküldése</button>
</div></form>
<p id="feedback" role="status" tabindex="-1"></p>
</dialog>
<footer><h2>DIMOP Plusz ajánlatkérés minősített beszállítótól</h2>
<p>A Paksi Informatika a B és a C konstrukcióhoz is ad ajánlatot. A beszerzési tervben több kategória termékeit is összeválogathatod.</p>
<details><summary>Hogyan kérhetek árajánlatot?</summary>Állítsd be a darabszámokat, tedd kosárba az eszközöket, majd nyisd meg az ajánlatkérést. Munkatársunk ellenőrzi a tételeket. A PDF-ajánlatot jóváhagyás után küldjük.</details>
<details><summary>Mit jelent a mintakeret a C konstrukciónál?</summary>Összehasonlításként a B konstrukció nettó egységkereteit használjuk. A fennmaradó összeget és a ráfizetést bruttó értéken mutatjuk. A tényleges keretet a támogatói okirat alapján egyeztetjük.</details>
<p>A gyártói képek illusztrációk. A pontos konfigurációt a cikkszám alapján egyeztetjük.</p><details><summary>Mit mutat a kereten felüli összeg?</summary>A termékenkénti egységkeret feletti összegeket adjuk össze. Egy olcsóbb eszköz nem csökkenti egy másik túllépését.</details><b>Paksi Informatika</b> · <a href="mailto:dimop@pikft.hu">dimop@pikft.hu</a> · <a href="tel:+36707021252">+36 70 702 1252</a></footer>
<a href="#cart" class="mobile" id="mobile"></a>
</main>
<script>
if(matchMedia("(max-width:810px)").matches) document.getElementById("specific").open=false;
const products = {{ Illuminate\Support\Js::from($products) }};
</script>
<script src="/dimop-catalog-v2.js"></script>
</body></html>
