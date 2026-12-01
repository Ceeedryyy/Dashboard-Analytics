<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard</title>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#0d1117;--sur:#161b22;--sur2:#1f2937;--bdr:#30363d;
  --mut:#6b7280;--txt:#e6edf3;--soft:#8b949e;
  --blu:#3b82f6;--blu-lt:#60a5fa;--blu-bg:rgba(59,130,246,.12);
  --grn:#22c55e;--grn-bg:rgba(34,197,94,.12);
  --amb:#f59e0b;--red:#ef4444;--pur:#a855f7;
  --sw:160px;--r:7px;
}
html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--txt);font-family:'Segoe UI',system-ui,sans-serif;font-size:11px;line-height:1.3}
a{color:inherit;text-decoration:none}

.shell{display:flex;min-height:100vh}
.sidebar{position:fixed;top:0;left:0;bottom:0;width:var(--sw);background:var(--sur);border-right:1px solid var(--bdr);display:flex;flex-direction:column;padding:10px 8px;z-index:50;overflow-y:auto}
.brand{display:flex;align-items:center;gap:7px;padding:0 4px 10px;border-bottom:1px solid var(--bdr);margin-bottom:8px}
.brand-ico{width:26px;height:26px;border-radius:6px;background:var(--blu);display:grid;place-items:center;font-weight:800;font-size:12px;color:#fff;flex-shrink:0}
.brand-name{font-size:12px;font-weight:700}
.brand-sub{font-size:9px;color:var(--mut)}
.nav-lbl{font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--mut);padding:0 4px;margin-bottom:3px}
.nav-btn{display:flex;align-items:center;gap:7px;width:100%;padding:6px 8px;border-radius:5px;border:none;background:transparent;color:var(--soft);font-size:11px;font-weight:500;cursor:pointer;text-align:left;margin-bottom:1px;transition:background .15s,color .15s}
.nav-btn:hover{background:var(--sur2);color:var(--txt)}
.nav-btn.active{background:var(--blu-bg);color:var(--blu-lt);font-weight:600}
.nav-ico{font-size:12px;width:14px;text-align:center}
.sb-gap{flex:1}
.sb-foot{padding:8px 4px 0;border-top:1px solid var(--bdr);font-size:10px}
.sb-foot-name{font-weight:600}
.sb-foot-role{color:var(--mut);margin-top:1px}

.main{margin-left:var(--sw);flex:1;padding:10px 16px 32px;min-width:0}
.pg-ey{font-size:9px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--blu-lt);margin-bottom:1px}
.pg-ti{font-size:14px;font-weight:800;letter-spacing:-.3px}
.pg-su{font-size:10px;color:var(--soft);margin-top:1px;margin-bottom:10px}

.sg{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:10px}
.sc{background:var(--sur);border:1px solid var(--bdr);border-radius:var(--r);padding:8px 10px}
.sc-hd{display:flex;justify-content:space-between;align-items:center;margin-bottom:4px}
.sc-lbl{font-size:9px;font-weight:600;text-transform:uppercase;letter-spacing:.3px;color:var(--soft)}
.sc-ico{width:18px;height:18px;border-radius:4px;display:grid;place-items:center;font-size:9px}
.i-b{background:var(--blu-bg);color:var(--blu-lt)}
.i-g{background:var(--grn-bg);color:var(--grn)}
.i-a{background:rgba(245,158,11,.15);color:var(--amb)}
.i-r{background:rgba(239,68,68,.12);color:var(--red)}
.sc-val{font-size:14px;font-weight:800;letter-spacing:-.4px;margin-bottom:1px}
.sc-dsc{font-size:9px;color:var(--mut)}

.g2{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px}
.g3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:8px}
.g4{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:8px}

.pnl{background:var(--sur);border:1px solid var(--bdr);border-radius:var(--r);overflow:hidden}
.pnl-hd{display:flex;justify-content:space-between;align-items:center;padding:6px 10px;border-bottom:1px solid var(--bdr)}
.pnl-ti{font-size:10px;font-weight:700}
.pnl-bg{font-size:9px;padding:1px 6px;border-radius:20px;background:var(--sur2);border:1px solid var(--bdr);color:var(--soft)}

.hbl{padding:6px 10px}
.hbr{margin-bottom:5px}.hbr:last-child{margin-bottom:0}
.hbt{display:flex;justify-content:space-between;margin-bottom:2px}
.hbn{font-size:9px;color:var(--soft)}.hbv{font-size:9px;font-weight:700;color:var(--txt)}
.hbk{height:4px;background:var(--sur2);border-radius:2px;overflow:hidden}
.hbf{height:100%;border-radius:2px;background:var(--blu)}.hbf.top{background:var(--grn)}

.dnut{display:flex;align-items:center;gap:8px;padding:8px 10px}
.dleg{flex:1}
.dlr{display:flex;align-items:center;gap:4px;margin-bottom:3px;font-size:9px}.dlr:last-child{margin-bottom:0}
.dld{width:7px;height:7px;border-radius:2px;flex-shrink:0}
.dln{flex:1;color:var(--soft)}.dlc{font-weight:700;color:var(--txt)}

.gw{padding:8px 10px}
.gl{display:flex;justify-content:space-between;margin-bottom:4px}
.glo{font-size:9px;color:var(--grn);font-weight:700}.ghi{font-size:9px;color:var(--red);font-weight:700;text-align:right}
.gtk{height:8px;border-radius:4px;background:linear-gradient(to right,#22c55e,#f59e0b,#ef4444);position:relative;margin-bottom:4px}
.gpin{position:absolute;top:-4px;transform:translateX(-50%);width:16px;height:16px;border-radius:50%;background:var(--sur);border:2px solid var(--amb)}
.glbl{position:absolute;top:14px;transform:translateX(-50%);background:var(--amb);color:#000;font-size:7px;font-weight:700;padding:1px 3px;border-radius:2px;white-space:nowrap}
.gst{display:flex;justify-content:space-between;margin-top:18px}
.gs{text-align:center}.gsv{font-size:11px;font-weight:800}.gsl{font-size:8px;color:var(--mut);margin-top:1px}

.tnl{padding:4px 10px 8px}
.tnr{display:flex;align-items:center;gap:6px;padding:3px 0;border-bottom:1px solid var(--bdr)}.tnr:last-child{border-bottom:none}
.tnrk{font-size:8px;font-weight:700;color:var(--mut);width:12px;flex-shrink:0}
.tnn{flex:1;font-size:10px;color:var(--txt);font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.tnbw{width:50px}.tntk{height:3px;background:var(--sur2);border-radius:2px;overflow:hidden}
.tnf{height:100%;background:var(--blu);border-radius:2px}
.tnp{font-size:9px;font-weight:700;color:var(--grn);width:50px;text-align:right;flex-shrink:0}

.lll{padding:4px 10px 8px}
.llr{display:flex;align-items:center;gap:6px;padding:3px 0;border-bottom:1px solid var(--bdr)}.llr:last-child{border-bottom:none}
.lln{font-size:9px;color:var(--soft);width:65px;flex-shrink:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.llt{flex:1;position:relative;height:2px;background:var(--bdr);border-radius:2px}
.llln{position:absolute;left:0;top:0;height:2px;background:var(--grn);border-radius:2px}
.lldt{position:absolute;top:50%;transform:translateY(-50%);width:7px;height:7px;border-radius:50%;background:var(--grn);border:2px solid var(--sur)}
.llv{font-size:9px;font-weight:700;color:var(--grn);width:46px;text-align:right;flex-shrink:0}

.vsw{padding:8px 10px}
.vsr{display:flex;align-items:center;gap:8px}.vss{flex:1}
.vslbl{font-size:9px;color:var(--soft);font-weight:600;margin-bottom:2px}
.vsv{font-size:14px;font-weight:800;letter-spacing:-.3px}
.vsv.e{color:var(--blu-lt)}.vsv.b{color:var(--pur)}
.vssp{font-size:10px;font-weight:700;color:var(--mut);flex-shrink:0}
.vsbar{display:flex;height:4px;margin-top:8px;border-radius:2px;overflow:hidden}
.vsbe{background:var(--blu)}.vsbb{background:var(--pur)}

.dgw{padding:6px 10px 10px}
.dgg{display:flex;flex-wrap:wrap;gap:2px;margin-bottom:6px}
.dg{width:9px;height:9px;border-radius:2px}
.dg.y{background:var(--grn)}.dg.n{background:var(--sur2);border:1px solid var(--bdr)}
.dgpct{font-size:18px;font-weight:800;color:var(--grn);letter-spacing:-.5px;margin-bottom:1px}
.dglg{display:flex;gap:8px}
.dglr{display:flex;align-items:center;gap:4px;font-size:9px;color:var(--soft)}
.dgls{width:7px;height:7px;border-radius:2px}

hr.dv{border:none;border-top:1px solid var(--bdr);margin:14px 0}
.sec{margin-bottom:12px}
.sec-ti{font-size:12px;font-weight:700;margin-bottom:1px}
.sec-su{font-size:9px;color:var(--mut);margin-bottom:6px}

.tsc{overflow-x:auto}
table{width:100%;border-collapse:collapse}
thead tr{background:var(--sur2)}
th{padding:5px 10px;text-align:left;font-size:8px;font-weight:700;letter-spacing:.7px;text-transform:uppercase;color:var(--mut);white-space:nowrap}
td{padding:5px 10px;border-top:1px solid var(--bdr);font-size:10px;color:var(--soft);white-space:nowrap}
tbody tr:hover{background:rgba(255,255,255,.025)}
td.ci{color:var(--mut);font-size:9px}td.cn{color:var(--txt);font-weight:500}
td.cp{color:var(--grn);font-weight:700;font-variant-numeric:tabular-nums}td.cc{color:var(--blu-lt)}
.bv{display:inline-flex;align-items:center;gap:3px;padding:2px 7px;border-radius:4px;font-size:9px;font-weight:600;border:1px solid var(--bdr);background:var(--sur2);color:var(--soft);cursor:pointer}
.er td{padding:12px;text-align:center;color:var(--mut);font-style:italic}

/* pagination — prev/next only, no reload */
.pgw{display:flex;align-items:center;justify-content:space-between;padding:5px 10px;border-top:1px solid var(--bdr)}
.pgi{font-size:9px;color:var(--mut)}
.pgl{display:flex;align-items:center;gap:4px}
.pgb{display:inline-flex;align-items:center;padding:3px 9px;border-radius:4px;border:1px solid var(--bdr);font-size:9px;font-weight:600;color:var(--soft);background:var(--sur2);cursor:pointer;transition:background .15s,color .15s}
.pgb:hover:not(:disabled){background:var(--blu-bg);color:var(--blu-lt);border-color:var(--blu)}
.pgb:disabled{opacity:.3;cursor:default}
.pgc{font-size:9px;color:var(--mut);padding:0 4px}

.qgt{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--blu-lt);display:flex;align-items:center;gap:7px;margin-bottom:8px;margin-top:14px}
.qgt::after{content:'';flex:1;height:1px;background:var(--bdr)}
.qst{font-size:10px;font-weight:600;color:var(--txt);display:flex;align-items:center;gap:5px;margin-bottom:4px}
.qst::before{content:'';width:2px;height:10px;background:var(--blu);border-radius:2px}
.qfb{margin-bottom:10px}
.tag{display:inline-block;padding:1px 5px;border-radius:3px;font-size:8px;font-weight:600;background:var(--blu-bg);color:var(--blu-lt)}
.loading{padding:12px;text-align:center;color:var(--mut);font-size:9px}
</style>
</head>
<body>
<div class="shell">

<aside class="sidebar">
  <div class="brand">
    <div class="brand-ico">C</div>
    <div><div class="brand-name">Cedrick</div><div class="brand-sub">Men's care &amp; essentials</div></div>
  </div>
  <div class="nav-lbl">Menu</div>
  <button class="nav-btn active" onclick="goTo('overview',0)"><span class="nav-ico">⊞</span> Dashboard</button>
  <button class="nav-btn" onclick="goTo('products-section',1)"><span class="nav-ico">◈</span> Products</button>
  <button class="nav-btn" onclick="goTo('qf-section',2)"><span class="nav-ico">⊛</span> Query Filters</button>
  <div class="sb-gap"></div>
  <div class="sb-foot"><div class="sb-foot-name">Dashboard</div><div class="sb-foot-role">Product Dashboard</div></div>
</aside>

<main class="main">

  <div id="overview">
    <div class="pg-ey">Activity 5 — Eloquent ORM Dashboard</div>
    <div class="pg-ti">Product API and Database Query Results</div>
    <div class="pg-su">Real-time product catalog stats, charts, and query demonstrations.</div>
  </div>

  {{-- stats --}}
  <div class="sg">
    <div class="sc"><div class="sc-hd"><div class="sc-lbl">Total Product Prices</div><div class="sc-ico i-b">Σ</div></div><div class="sc-val">₱{{ number_format($totalPrice,2) }}</div><div class="sc-dsc">{{ number_format($totalCount) }} products</div></div>
    <div class="sc"><div class="sc-hd"><div class="sc-lbl">Average Price</div><div class="sc-ico i-g">∅</div></div><div class="sc-val">₱{{ number_format($averagePrice,2) }}</div><div class="sc-dsc">Mean across catalog</div></div>
    <div class="sc"><div class="sc-hd"><div class="sc-lbl">Highest Price</div><div class="sc-ico i-a">↑</div></div><div class="sc-val">₱{{ number_format($highestPrice,2) }}</div><div class="sc-dsc">Most expensive item</div></div>
    <div class="sc"><div class="sc-hd"><div class="sc-lbl">Lowest Price</div><div class="sc-ico i-r">↓</div></div><div class="sc-val">₱{{ number_format($lowestPrice,2) }}</div><div class="sc-dsc">Least expensive item</div></div>
  </div>

  {{-- row 1: hbar + donut + gauge --}}
  <div class="g3">
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">Total Price per Category</div><span class="pnl-bg">{{ $chartData->count() }}</span></div>
      @php $cm=$chartData->max('total')?:1; @endphp
      <div class="hbl">
        @forelse($chartData as $i=>$r)
          @php $p=round(($r->total/$cm)*100); @endphp
          <div class="hbr"><div class="hbt"><span class="hbn">{{ $r->category }}</span><span class="hbv">₱{{ number_format($r->total,2) }}</span></div><div class="hbk"><div class="hbf {{ $i===0?'top':'' }}" style="width:{{ $p }}%"></div></div></div>
        @empty<p style="color:var(--mut);font-size:9px;padding:4px 0">No data.</p>@endforelse
      </div>
    </div>
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">Product Share: Top 5 Categories</div><span class="pnl-bg">by count</span></div>
      @php
        $pal=['#3b82f6','#22c55e','#f59e0b','#a855f7','#06b6d4','#ef4444'];
        $t5=$countPerCategory->take(5);$t5t=$t5->sum('product_count')?:1;
        $cx=48;$cy=48;$rv=36;$sw=15;$circ=2*M_PI*$rv;$off=0;$segs=[];
        foreach($t5 as $ix=>$cat){$sh=$cat->product_count/$t5t;$da=$sh*$circ;$ga=$circ-$da;$segs[]=['da'=>$da,'ga'=>$ga,'off'=>$off,'col'=>$pal[$ix%count($pal)],'cat'=>$cat->category,'cnt'=>$cat->product_count];$off+=$da;}
      @endphp
      <div class="dnut">
        <svg width="96" height="96" viewBox="0 0 96 96" style="flex-shrink:0">
          @foreach($segs as $s)<circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $rv }}" fill="none" stroke="{{ $s['col'] }}" stroke-width="{{ $sw }}" stroke-dasharray="{{ $s['da'] }} {{ $s['ga'] }}" stroke-dashoffset="{{ $circ-$s['off'] }}" transform="rotate(-90 {{ $cx }} {{ $cy }})"/>@endforeach
          <text x="{{ $cx }}" y="{{ $cy-3 }}" text-anchor="middle" font-size="10" font-weight="800" fill="#e6edf3">{{ $t5->sum('product_count') }}</text>
          <text x="{{ $cx }}" y="{{ $cy+8 }}" text-anchor="middle" font-size="7" fill="#6b7280">products</text>
        </svg>
        <div class="dleg">@foreach($segs as $s)<div class="dlr"><div class="dld" style="background:{{ $s['col'] }}"></div><span class="dln">{{ $s['cat'] }}</span><span class="dlc">{{ $s['cnt'] }}</span></div>@endforeach</div>
      </div>
    </div>
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">Price Range: Lowest to Highest</div></div>
      @php $rng=$highestPrice-$lowestPrice?:1;$ap=max(5,min(93,round((($averagePrice-$lowestPrice)/$rng)*100))); @endphp
      <div class="gw">
        <div class="gl"><span class="glo">Lowest<br><strong>₱{{ number_format($lowestPrice,2) }}</strong></span><span class="ghi">Highest<br><strong>₱{{ number_format($highestPrice,2) }}</strong></span></div>
        <div class="gtk"><div class="gpin" style="left:{{ $ap }}%"></div><div class="glbl" style="left:{{ $ap }}%">Avg ₱{{ number_format($averagePrice,2) }}</div></div>
        <div class="gst">
          <div class="gs"><div class="gsv" style="color:var(--grn)">₱{{ number_format($lowestPrice,2) }}</div><div class="gsl">Lowest</div></div>
          <div class="gs"><div class="gsv" style="color:var(--amb)">₱{{ number_format($averagePrice,2) }}</div><div class="gsl">Average</div></div>
          <div class="gs"><div class="gsv" style="color:var(--red)">₱{{ number_format($highestPrice,2) }}</div><div class="gsl">Highest</div></div>
        </div>
      </div>
    </div>
  </div>

  {{-- row 2: lollipop + top10 + vs + dot grid --}}
  <div class="g4">
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">Avg Price per Category</div><span class="pnl-bg">asc</span></div>
      @php $lmx=$lollipopData->max('avg_price')?:1; @endphp
      <div class="lll">
        @forelse($lollipopData as $r)
          @php $lp=round(($r->avg_price/$lmx)*100); @endphp
          <div class="llr"><span class="lln" title="{{ $r->category }}">{{ $r->category }}</span><div class="llt"><div class="llln" style="width:{{ $lp }}%"></div><div class="lldt" style="left:{{ $lp }}%;right:auto;transform:translate(-50%,-50%)"></div></div><span class="llv">₱{{ number_format($r->avg_price,2) }}</span></div>
        @empty<p style="color:var(--mut);font-size:9px;padding:4px 0">No data.</p>@endforelse
      </div>
    </div>
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">Top 10 Most Expensive</div><span class="pnl-bg">by price</span></div>
      @php $tmx=$top10ByPrice->first()?->price?:1; @endphp
      <div class="tnl">
        @forelse($top10ByPrice as $i=>$r)
          <div class="tnr"><span class="tnrk">#{{ $i+1 }}</span><span class="tnn" title="{{ $r->name }}">{{ $r->name }}</span><div class="tnbw"><div class="tntk"><div class="tnf" style="width:{{ round(($r->price/$tmx)*100) }}%"></div></div></div><span class="tnp">₱{{ number_format($r->price,2) }}</span></div>
        @empty<p style="color:var(--mut);font-size:9px;padding:4px 0">No data.</p>@endforelse
      </div>
    </div>
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">{{ $cat1 }} vs {{ $cat2 }}</div><span class="pnl-bg">avg price</span></div>
      @php $et=$cat1Avg+$cat2Avg?:1;$ep=round(($cat1Avg/$et)*100);$bp=100-$ep; @endphp
      <div class="vsw">
        <div class="vsr">
          <div class="vss"><div class="vslbl">{{ $cat1 }}</div><div class="vsv e">₱{{ number_format($cat1Avg,2) }}</div></div>
          <div class="vssp">vs</div>
          <div class="vss" style="text-align:right"><div class="vslbl" style="text-align:right">{{ $cat2 }}</div><div class="vsv b">₱{{ number_format($cat2Avg,2) }}</div></div>
        </div>
        <div class="vsbar"><div class="vsbe" style="flex:{{ $ep }}"></div><div class="vsbb" style="flex:{{ $bp }}"></div></div>
        <div style="display:flex;justify-content:space-between;margin-top:3px"><span style="font-size:8px;color:var(--blu-lt)">{{ $ep }}%</span><span style="font-size:8px;color:var(--pur)">{{ $bp }}%</span></div>
      </div>
    </div>
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">Products with Price ≥ 3</div><span class="pnl-bg">{{ $priceGt3Count }}/{{ $totalCount }}</span></div>
      <div class="dgw">
        <div class="dgpct">{{ $priceGt3Percent }}%</div>
        <div style="font-size:9px;color:var(--mut);margin-bottom:5px">priced above ₱3.00</div>
        <div class="dgg">@for($d=0;$d<min($totalCount,100);$d++)<div class="dg {{ $d<min($priceGt3Count,100)?'y':'n' }}"></div>@endfor</div>
        <div class="dglg"><div class="dglr"><div class="dgls" style="background:var(--grn)"></div>&gt;₱3</div><div class="dglr"><div class="dgls" style="background:var(--sur2);border:1px solid var(--bdr)"></div>≤₱3</div></div>
      </div>
    </div>
  </div>

  <div class="g2">
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">Lowest Price per Category</div><span class="pnl-bg">min</span></div>
      @php $mmx=$lowestPerCat->max('min_price')?:1; @endphp
      <div class="hbl">
        @forelse($lowestPerCat as $r)
          @php $p2=round(($r->min_price/$mmx)*100); @endphp
          <div class="hbr"><div class="hbt"><span class="hbn">{{ $r->category }}</span><span class="hbv" style="color:var(--red)">₱{{ number_format($r->min_price,2) }}</span></div><div class="hbk"><div class="hbf" style="width:{{ $p2 }}%;background:var(--red)"></div></div></div>
        @empty<p style="color:var(--mut);font-size:9px;padding:4px 0">No data.</p>@endforelse
      </div>
    </div>
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">Product Count per Category</div></div>
      @php $pcm=$countPerCatChart->max('product_count')?:1; @endphp
      <div class="hbl">
        @forelse($countPerCatChart as $r)
          @php $pp=round(($r->product_count/$pcm)*100); @endphp
          <div class="hbr"><div class="hbt"><span class="hbn">{{ $r->category }}</span><span class="hbv">{{ $r->product_count }}</span></div><div class="hbk"><div class="hbf" style="width:{{ $pp }}%;background:var(--pur)"></div></div></div>
        @empty<p style="color:var(--mut);font-size:9px;padding:4px 0">No data.</p>@endforelse
      </div>
    </div>
  </div>

  <hr class="dv">

  {{-- PRODUCTS TABLE — AJAX --}}
  <div id="products-section" class="sec">
    <div class="sec-ti">Products</div>
    <div class="sec-su">Complete catalog — 10 per page</div>
    <div class="pnl">
      <div class="pnl-hd"><div class="pnl-ti">All Products</div><span class="pnl-bg" id="products-total">—</span></div>
      <div class="tsc"><table><thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Action</th></tr></thead><tbody id="products-body"><tr><td colspan="4" class="loading">Loading…</td></tr></tbody></table></div>
      <div class="pgw"><div class="pgi" id="products-info"></div><div class="pgl"><button class="pgb" id="products-prev" onclick="prevPage('products')" disabled>← Prev</button><span class="pgc" id="products-page"></span><button class="pgb" id="products-next" onclick="nextPage('products')">Next →</button></div></div>
    </div>
  </div>

  <hr class="dv">

  {{-- QUERY FILTERS — all AJAX --}}
  <div id="qf-section" class="sec">
    <div class="sec-ti">Query Filters</div>
    <div class="sec-su">Eloquent and DB query demonstrations</div>

    <div class="qgt">A. Query Tables</div>
    <div class="g2">
      <div class="qfb"><div class="qst">Name and price of all products</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>Name</th><th>Price</th></tr></thead><tbody id="name_price-body"><tr><td colspan="2" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="name_price-info"></div><div class="pgl"><button class="pgb" id="name_price-prev" onclick="prevPage('name_price')" disabled>← Prev</button><span class="pgc" id="name_price-page"></span><button class="pgb" id="name_price-next" onclick="nextPage('name_price')">Next →</button></div></div></div>
      </div>
      <div class="qfb"><div class="qst">Products with their category</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th></tr></thead><tbody id="with_category-body"><tr><td colspan="4" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="with_category-info"></div><div class="pgl"><button class="pgb" id="with_category-prev" onclick="prevPage('with_category')" disabled>← Prev</button><span class="pgc" id="with_category-page"></span><button class="pgb" id="with_category-next" onclick="nextPage('with_category')">Next →</button></div></div></div>
      </div>
    </div>
    <div class="g2">
      <div class="qfb"><div class="qst">Products ordered by price (ascending)</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>ID</th><th>Name</th><th>Price</th></tr></thead><tbody id="by_price_asc-body"><tr><td colspan="3" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="by_price_asc-info"></div><div class="pgl"><button class="pgb" id="by_price_asc-prev" onclick="prevPage('by_price_asc')" disabled>← Prev</button><span class="pgc" id="by_price_asc-page"></span><button class="pgb" id="by_price_asc-next" onclick="nextPage('by_price_asc')">Next →</button></div></div></div>
      </div>
      <div class="qfb"><div class="qst">First 5 products</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>ID</th><th>Name</th><th>Price</th></tr></thead><tbody id="first5-body">
          @forelse($firstFive as $r)<tr><td class="ci">#{{ $r->id }}</td><td class="cn">{{ $r->name }}</td><td class="cp">₱{{ number_format($r->price,2) }}</td></tr>
          @empty<tr class="er"><td colspan="3">No data.</td></tr>@endforelse
        </tbody></table></div></div>
      </div>
    </div>

    <div class="qgt">B. Filtering Data</div>
    <div class="g2">
      <div class="qfb"><div class="qst">Products with price &gt; 3</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>ID</th><th>Name</th><th>Price</th></tr></thead><tbody id="price_gt3-body"><tr><td colspan="3" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="price_gt3-info"></div><div class="pgl"><button class="pgb" id="price_gt3-prev" onclick="prevPage('price_gt3')" disabled>← Prev</button><span class="pgc" id="price_gt3-page"></span><button class="pgb" id="price_gt3-next" onclick="nextPage('price_gt3')">Next →</button></div></div></div>
      </div>
      <div class="qfb"><div class="qst">Products in the "{{ $cat1 }}" category</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>ID</th><th>Name</th><th>Price</th></tr></thead><tbody id="cat1_products-body"><tr><td colspan="3" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="cat1_products-info"></div><div class="pgl"><button class="pgb" id="cat1_products-prev" onclick="prevPage('cat1_products')" disabled>← Prev</button><span class="pgc" id="cat1_products-page"></span><button class="pgb" id="cat1_products-next" onclick="nextPage('cat1_products')">Next →</button></div></div></div>
      </div>
    </div>

    <div class="qgt">C. Catalog Insights</div>
    <div class="g3">
      <div class="qfb"><div class="qst">Product count per category</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>Category</th><th>Products</th></tr></thead><tbody>
          @forelse($countPerCatChart as $r)<tr><td class="cc">{{ $r->category }}</td><td style="color:var(--txt);font-weight:600">{{ $r->product_count }}</td></tr>
          @empty<tr class="er"><td colspan="2">No data.</td></tr>@endforelse
        </tbody></table></div></div>
      </div>
      <div class="qfb"><div class="qst">Products by status</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>Status</th><th>Count</th></tr></thead><tbody>
          @forelse($statusBreakdown as $r)<tr><td><span class="tag">{{ $r->status }}</span></td><td style="color:var(--txt);font-weight:600">{{ $r->count }}</td></tr>
          @empty<tr class="er"><td colspan="2">No data.</td></tr>@endforelse
        </tbody></table></div></div>
      </div>
      <div class="qfb"><div class="qst">Top 5 most expensive products</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>#</th><th>Name</th><th>Category</th><th>Price</th></tr></thead><tbody>
          @forelse($top5ByPrice as $i=>$r)<tr><td class="ci">{{ $i+1 }}</td><td class="cn">{{ $r->name }}</td><td class="cc">{{ $r->category?->name??'—' }}</td><td class="cp">₱{{ number_format($r->price,2) }}</td></tr>
          @empty<tr class="er"><td colspan="4">No data.</td></tr>@endforelse
        </tbody></table></div></div>
      </div>
    </div>

    <div class="qgt">D. Grouping, Filtering, Sorting</div>
    <div class="g2">
      <div class="qfb"><div class="qst">Total price per category</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>Category</th><th>Total Price</th></tr></thead><tbody id="total_per_cat-body"><tr><td colspan="2" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="total_per_cat-info"></div><div class="pgl"><button class="pgb" id="total_per_cat-prev" onclick="prevPage('total_per_cat')" disabled>← Prev</button><span class="pgc" id="total_per_cat-page"></span><button class="pgb" id="total_per_cat-next" onclick="nextPage('total_per_cat')">Next →</button></div></div></div>
      </div>
      <div class="qfb"><div class="qst">Average price per category</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>Category</th><th>Avg Price</th></tr></thead><tbody id="avg_per_cat-body"><tr><td colspan="2" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="avg_per_cat-info"></div><div class="pgl"><button class="pgb" id="avg_per_cat-prev" onclick="prevPage('avg_per_cat')" disabled>← Prev</button><span class="pgc" id="avg_per_cat-page"></span><button class="pgb" id="avg_per_cat-next" onclick="nextPage('avg_per_cat')">Next →</button></div></div></div>
      </div>
    </div>
    <div class="g3">
      <div class="qfb"><div class="qst">Lowest price per category</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>Category</th><th>Min Price</th></tr></thead><tbody id="min_per_cat-body"><tr><td colspan="2" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="min_per_cat-info"></div><div class="pgl"><button class="pgb" id="min_per_cat-prev" onclick="prevPage('min_per_cat')" disabled>← Prev</button><span class="pgc" id="min_per_cat-page"></span><button class="pgb" id="min_per_cat-next" onclick="nextPage('min_per_cat')">Next →</button></div></div></div>
      </div>
      <div class="qfb"><div class="qst">Avg price per category (sorted asc)</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>Category</th><th>Avg Price</th></tr></thead><tbody id="avg_sorted-body"><tr><td colspan="2" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="avg_sorted-info"></div><div class="pgl"><button class="pgb" id="avg_sorted-prev" onclick="prevPage('avg_sorted')" disabled>← Prev</button><span class="pgc" id="avg_sorted-page"></span><button class="pgb" id="avg_sorted-next" onclick="nextPage('avg_sorted')">Next →</button></div></div></div>
      </div>
      <div class="qfb"><div class="qst">Avg price: "{{ $cat1 }}" and "{{ $cat2 }}"</div>
        <div class="pnl"><div class="tsc"><table><thead><tr><th>Category</th><th>Avg Price</th></tr></thead><tbody id="cat_comparison-body"><tr><td colspan="2" class="loading">Loading…</td></tr></tbody></table></div>
        <div class="pgw"><div class="pgi" id="cat_comparison-info"></div><div class="pgl"><button class="pgb" id="cat_comparison-prev" onclick="prevPage('cat_comparison')" disabled>← Prev</button><span class="pgc" id="cat_comparison-page"></span><button class="pgb" id="cat_comparison-next" onclick="nextPage('cat_comparison')">Next →</button></div></div></div>
      </div>
    </div>

  </div>
</main>
</div>

<script>
const DATA_URL = '{{ route("dashboard.data") }}';

// State: current page per table
const pages = {};

// Column renderers per query key
const renderers = {
  products:       r => `<td class="ci">#${r.id}</td><td class="cn">${r.name}</td><td class="cp">₱${fmt(r.price)}</td><td><span class="bv">👁 View</span></td>`,
  name_price:     r => `<td class="cn">${r.name}</td><td class="cp">₱${fmt(r.price)}</td>`,
  with_category:  r => `<td class="ci">#${r.id}</td><td class="cn">${r.name}</td><td class="cc">${r.category?.name ?? '—'}</td><td class="cp">₱${fmt(r.price)}</td>`,
  by_price_asc:   r => `<td class="ci">#${r.id}</td><td class="cn">${r.name}</td><td class="cp">₱${fmt(r.price)}</td>`,
  price_gt3:      r => `<td class="ci">#${r.id}</td><td class="cn">${r.name}</td><td class="cp">₱${fmt(r.price)}</td>`,
  cat1_products:  r => `<td class="ci">#${r.id}</td><td class="cn">${r.name}</td><td class="cp">₱${fmt(r.price)}</td>`,
  total_per_cat:  r => `<td class="cc">${r.category}</td><td class="cp">₱${fmt(r.total_price)}</td>`,
  avg_per_cat:    r => `<td class="cc">${r.category}</td><td class="cp">₱${fmt(r.avg_price)}</td>`,
  min_per_cat:    r => `<td class="cc">${r.category}</td><td class="cp">₱${fmt(r.min_price)}</td>`,
  avg_sorted:     r => `<td class="cc">${r.category}</td><td class="cp">₱${fmt(r.avg_price)}</td>`,
  cat_comparison: r => `<td class="cc">${r.category}</td><td class="cp">₱${fmt(r.avg_price)}</td>`,
};

function fmt(v) {
  return parseFloat(v).toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
}

async function loadTable(key, page) {
  pages[key] = page;
  const tbody = document.getElementById(key + '-body');
  tbody.innerHTML = '<tr><td colspan="10" class="loading">Loading…</td></tr>';

  const res  = await fetch(`${DATA_URL}?query=${key}&page=${page}`);
  const json = await res.json();

  // Render rows
  if (!json.data || json.data.length === 0) {
    tbody.innerHTML = '<tr class="er"><td colspan="10">No data found.</td></tr>';
  } else {
    tbody.innerHTML = json.data.map(r => `<tr>${renderers[key](r)}</tr>`).join('');
  }

  // Update pagination controls
  const info = document.getElementById(key + '-info');
  const pageEl = document.getElementById(key + '-page');
  const prev = document.getElementById(key + '-prev');
  const next = document.getElementById(key + '-next');

  if (info)   info.textContent   = json.from && json.to ? `${json.from}–${json.to} of ${json.total}` : '';
  if (pageEl) pageEl.textContent = `${json.current_page} / ${json.last_page}`;
  if (prev)   prev.disabled      = json.current_page <= 1;
  if (next)   next.disabled      = json.current_page >= json.last_page;

  // Update badge on products header
  if (key === 'products') {
    const badge = document.getElementById('products-total');
    if (badge) badge.textContent = json.total + ' total';
  }
}

function prevPage(key) { if ((pages[key] || 1) > 1) loadTable(key, pages[key] - 1); }
function nextPage(key) { loadTable(key, (pages[key] || 1) + 1); }

function goTo(id, idx) {
  document.getElementById(id)?.scrollIntoView({behavior:'smooth', block:'start'});
  setActive(idx);
}

const sections = [
  { id: 'overview',         idx: 0 },
  { id: 'products-section', idx: 1 },
  { id: 'qf-section',       idx: 2 },
];

function setActive(idx) {
  document.querySelectorAll('.nav-btn').forEach((b, i) => b.classList.toggle('active', i === idx));
}

function onScroll() {
  // Walk sections from bottom to top — the last one whose top is at or above
  // the middle of the viewport wins. If none crossed the midpoint, default to 0.
  const mid = window.innerHeight / 2;
  let active = 0;
  sections.forEach(s => {
    const el = document.getElementById(s.id);
    if (el && el.getBoundingClientRect().top <= mid) {
      active = s.idx;
    }
  });
  setActive(active);
}

// Set Dashboard active immediately on load, then track scroll
setActive(0);
window.addEventListener('scroll', onScroll, { passive: true });

// Load all tables on page ready
const allKeys = ['products','name_price','with_category','by_price_asc','price_gt3','cat1_products','total_per_cat','avg_per_cat','min_per_cat','avg_sorted','cat_comparison'];
allKeys.forEach(k => loadTable(k, 1));
</script>
</body>
</html>
