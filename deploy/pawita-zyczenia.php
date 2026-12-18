<?php
/**
 * Plugin Name: Pawita – życzenia świąteczne 2026/2027
 * Description: Okienko z życzeniami świątecznymi i noworocznymi (choinka, fajerwerki, śnieg). Aktywne 18.12.2026–6.01.2027, każdy odwiedzający widzi je raz. Po 6.01 samo się wyłącza – plik można wtedy usunąć z mu-plugins.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) { exit; }

add_action('wp_footer', function () {
    if (is_admin() || is_customize_preview()) return;

    $tz    = wp_timezone();
    $now   = new DateTime('now', $tz);
    $start = new DateTime('2026-12-18 00:00', $tz);
    $end   = new DateTime('2027-01-07 00:00', $tz);
    if ($now < $start || $now >= $end) return;
    ?>
<div id="pw-overlay" class="pw-overlay" hidden>
  <div class="pw-card" role="dialog" aria-modal="true" aria-labelledby="pw-title">
    <canvas class="pw-fw" aria-hidden="true"></canvas>
    <div class="pw-snow" aria-hidden="true"></div>

    <!-- Choinka (prawy dolny róg) -->
    <svg class="pw-tree" viewBox="0 0 100 124" overflow="visible" aria-hidden="true">
      <defs>
        <linearGradient id="pw-g1" x1="0" x2="1"><stop offset="0" stop-color="#1c7a45"/><stop offset=".5" stop-color="#26a05a"/><stop offset="1" stop-color="#145c34"/></linearGradient>
        <radialGradient id="pw-glow"><stop offset="0" stop-color="#ffe9a8"/><stop offset="1" stop-color="#ffe9a8" stop-opacity="0"/></radialGradient>
      </defs>
      <ellipse cx="50" cy="119" rx="48" ry="5.5" fill="#eaf6ff" opacity=".85"/>
      <rect x="45" y="100" width="10" height="16" rx="2" fill="#6b4226"/>
      <path d="M50 52 L8 104 Q50 112 92 104 Z" fill="url(#pw-g1)"/>
      <path d="M50 32 L16 78 Q50 86 84 78 Z" fill="url(#pw-g1)"/>
      <path d="M50 12 L24 52 Q50 59 76 52 Z" fill="url(#pw-g1)"/>
      <!-- śnieg na gałązkach -->
      <g fill="#f4fbff">
        <path d="M8 104 q5-5 10-1 q5-4 10 0 q5-4 11 1 q5-3 11-1 q6-3 11 1 q5-4 10 0 q6-4 11 0 q-21 9-84 0z"/>
        <path d="M16 78 q5-5 10-1 q5-4 10 0 q5-3 10 1 q5-4 10 0 q5-4 10 0 q5-4 12 0 q-31 9-62 0z"/>
        <path d="M24 52 q4-4 9-1 q4-3 8 0 q5-3 9 0 q5-3 9 0 q5-3 8 1 q-21 7-43 0z"/>
        <path d="M50 52 q-6 8-14 22 q6-6 9-10 z" opacity=".55"/>
        <path d="M50 32 q-5 7-12 17 q5-4 8-8 z" opacity=".55"/>
        <path d="M58 70 q6 10 14 16 q-8-3-12-8 z" opacity=".45"/>
      </g>
      <!-- prezenty -->
      <g><g class="pw-gift" style="animation-delay:0s"><rect x="6" y="107" width="17" height="13" rx="1.2" fill="#e63946"/><rect x="5" y="106" width="19" height="3.4" rx="1" fill="#b8202d"/><rect x="13.3" y="106" width="2.4" height="14" fill="#ffd166"/><rect x="6" y="113.5" width="17" height="2" fill="#ffd166" opacity=".85"/><ellipse cx="11.5" cy="104" rx="3.2" ry="2.1" transform="rotate(-25 11.5 104)" fill="none" stroke="#ffd166" stroke-width="1.6"/><ellipse cx="17.5" cy="104" rx="3.2" ry="2.1" transform="rotate(25 17.5 104)" fill="none" stroke="#ffd166" stroke-width="1.6"/><circle cx="14.5" cy="105.4" r="1.4" fill="#ffd166"/></g><g class="pw-gift" style="animation-delay:-0.7s"><rect x="27" y="111" width="12" height="9" rx="1.2" fill="#22c3e6"/><rect x="26" y="110" width="14" height="3.4" rx="1" fill="#1592ad"/><rect x="31.8" y="110" width="2.4" height="10" fill="#ffffff"/><rect x="27" y="115.5" width="12" height="2" fill="#ffffff" opacity=".85"/><ellipse cx="30.0" cy="108" rx="3.2" ry="2.1" transform="rotate(-25 30.0 108)" fill="none" stroke="#ffffff" stroke-width="1.6"/><ellipse cx="36.0" cy="108" rx="3.2" ry="2.1" transform="rotate(25 36.0 108)" fill="none" stroke="#ffffff" stroke-width="1.6"/><circle cx="33.0" cy="109.4" r="1.4" fill="#ffffff"/></g><g class="pw-gift" style="animation-delay:-1.4s"><rect x="61" y="110" width="13" height="10" rx="1.2" fill="#c77dff"/><rect x="60" y="109" width="15" height="3.4" rx="1" fill="#9b4fd6"/><rect x="66.3" y="109" width="2.4" height="11" fill="#ffd166"/><rect x="61" y="115.0" width="13" height="2" fill="#ffd166" opacity=".85"/><ellipse cx="64.5" cy="107" rx="3.2" ry="2.1" transform="rotate(-25 64.5 107)" fill="none" stroke="#ffd166" stroke-width="1.6"/><ellipse cx="70.5" cy="107" rx="3.2" ry="2.1" transform="rotate(25 70.5 107)" fill="none" stroke="#ffd166" stroke-width="1.6"/><circle cx="67.5" cy="108.4" r="1.4" fill="#ffd166"/></g><g class="pw-gift" style="animation-delay:-0.35s"><rect x="77" y="106" width="18" height="14" rx="1.2" fill="#f2c14e"/><rect x="76" y="105" width="20" height="3.4" rx="1" fill="#cf9a1f"/><rect x="84.8" y="105" width="2.4" height="15" fill="#e63946"/><rect x="77" y="113.0" width="18" height="2" fill="#e63946" opacity=".85"/><ellipse cx="83.0" cy="103" rx="3.2" ry="2.1" transform="rotate(-25 83.0 103)" fill="none" stroke="#e63946" stroke-width="1.6"/><ellipse cx="89.0" cy="103" rx="3.2" ry="2.1" transform="rotate(25 89.0 103)" fill="none" stroke="#e63946" stroke-width="1.6"/><circle cx="86.0" cy="104.4" r="1.4" fill="#e63946"/></g></g>
      <!-- bombki -->
      <g class="pw-baubles">
        <circle cx="38" cy="45" r="3.6" fill="#e63946"/><circle cx="62" cy="68" r="4" fill="#f2c14e"/>
        <circle cx="34" cy="72" r="4" fill="#22c3e6"/><circle cx="56" cy="93" r="4.4" fill="#e63946"/>
        <circle cx="26" cy="97" r="4" fill="#ff7ab6"/><circle cx="76" cy="98" r="4" fill="#22c3e6"/>
        <circle cx="52" cy="40" r="3.2" fill="#ff7ab6"/><circle cx="42" cy="88" r="3.6" fill="#f2c14e"/>
      </g>
      <g fill="#fff" opacity=".75">
        <circle cx="37" cy="44" r="1"/><circle cx="61" cy="67" r="1.1"/><circle cx="33" cy="71" r="1.1"/><circle cx="55" cy="92" r="1.2"/>
        <circle cx="25" cy="96" r="1.1"/><circle cx="75" cy="97" r="1.1"/><circle cx="51" cy="39" r=".9"/><circle cx="41" cy="87" r="1"/>
      </g>
      <circle class="pw-topglow" cx="50" cy="11" r="12" fill="url(#pw-glow)"/>
      <path d="M50 2 l2.6 5.6 6 .6-4.5 4 1.3 6-5.4-3.1-5.4 3.1 1.3-6-4.5-4 6-.6z" fill="#f7c948"/>
    </svg>

    <button type="button" class="pw-x" aria-label="Zamknij">&times;</button>

    <!-- Płatek śniegu -->
    <svg class="pw-flake" viewBox="-50 -50 100 100" aria-hidden="true">
      <defs>
        <g id="pw-arm" fill="none" stroke="#e4f8ff" stroke-linecap="round" stroke-linejoin="round">
          <path d="M0 -6 V-44" stroke-width="3.2"/>
          <path d="M0 -16 l-9 -8 M0 -16 l9 -8" stroke-width="2.6"/>
          <path d="M0 -27 l-7 -7 M0 -27 l7 -7" stroke-width="2.3"/>
          <path d="M0 -36 l-4 -4 M0 -36 l4 -4" stroke-width="2"/>
          <path d="M-5 -14 l-4 1.5 M5 -14 l4 1.5" stroke-width="1.6"/>
          <path d="M0 -44 l-2.5 3 M0 -44 l2.5 3" stroke-width="1.8"/>
        </g>
      </defs>
      <g class="pw-flake-spin">
        <use href="#pw-arm"/><use href="#pw-arm" transform="rotate(60)"/><use href="#pw-arm" transform="rotate(120)"/>
        <use href="#pw-arm" transform="rotate(180)"/><use href="#pw-arm" transform="rotate(240)"/><use href="#pw-arm" transform="rotate(300)"/>
        <polygon points="0,-7 6,-3.5 6,3.5 0,7 -6,3.5 -6,-3.5" fill="none" stroke="#dff6ff" stroke-width="2"/>
        <circle r="2.2" fill="#fff"/>
      </g>
    </svg>

    <div class="pw-body">
      <p class="pw-kicker">Święta 2026 · Nowy Rok 2027</p>
      <h2 id="pw-title" class="pw-title">Wesołych Świąt<br>i szczęśliwego Nowego Roku!</h2>
      <p class="pw-text">
        Dziękujemy za zaufanie w mijającym roku. Życzymy ciepłych, rodzinnych
        Świąt Bożego Narodzenia, a w 2027 roku – zdrowia, pomyślności
        i wielu szczęśliwych chwil we własnym, wymarzonym domu.
      </p>
      <p class="pw-sign">Zespół <strong>PAWITA</strong></p>
      <button type="button" class="pw-btn">Dziękuję, wzajemnie!</button>
    </div>
  </div>
</div>

<style>
.pw-overlay{position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(5,10,16,.72);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);opacity:0;transition:opacity .35s ease}
.pw-overlay[hidden]{display:none}
.pw-overlay.pw-show{opacity:1}
.pw-card{--pw-accent:#ec0f4b;position:relative;overflow:hidden;width:100%;max-width:460px;padding:30px 28px 30px;border-radius:18px;text-align:center;color:#e6edf3;font-family:inherit;background:radial-gradient(120% 80% at 50% 0%,#3b1526 0%,#1a0d14 55%,#10080c 100%);border:1px solid rgba(236,15,75,.4);box-shadow:0 0 0 1px rgba(255,255,255,.04) inset,0 25px 60px rgba(0,0,0,.55),0 0 40px rgba(236,15,75,.15);transform:translateY(16px) scale(.97);transition:transform .4s cubic-bezier(.2,.8,.2,1)}
.pw-show .pw-card{transform:none}
.pw-fw{position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0}
.pw-snow{position:absolute;inset:0;pointer-events:none;z-index:1}
.pw-snow i{position:absolute;top:-14px;border-radius:50%;background:#fff;opacity:.75;animation:pw-fall linear infinite}
.pw-snow b{position:absolute;top:-14px;opacity:.8;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-10 -10 20 20'%3E%3Cg stroke='%23fff' stroke-width='1.4' stroke-linecap='round'%3E%3Cpath d='M0-9V9M-7.8-4.5L7.8 4.5M-7.8 4.5L7.8-4.5M0-6l-2-2M0-6l2-2M0 6l-2 2M0 6l2 2'/%3E%3C/g%3E%3C/svg%3E") center/contain no-repeat;animation:pw-fall linear infinite}
@keyframes pw-fall{to{transform:translate3d(var(--pw-drift),560px,0) rotate(var(--pw-rot,0deg))}}
.pw-tree{position:absolute;right:6px;bottom:10px;width:clamp(70px,22%,112px);height:auto;z-index:2;filter:drop-shadow(0 4px 10px rgba(0,0,0,.45))}
.pw-baubles circle{animation:pw-twinkle 2.4s ease-in-out infinite}
.pw-baubles circle:nth-child(2n){animation-delay:-1.2s}.pw-baubles circle:nth-child(3n){animation-delay:-.6s}
@keyframes pw-twinkle{50%{opacity:.55}}
.pw-topglow{animation:pw-twinkle 1.8s ease-in-out infinite}
.pw-gift{transform-box:fill-box;transform-origin:50% 100%;animation:pw-wiggle 2.6s ease-in-out infinite}
@keyframes pw-wiggle{0%,60%,100%{transform:none}68%{transform:translateY(-2px) rotate(-6deg)}76%{transform:translateY(0) rotate(5deg)}84%{transform:rotate(-3deg)}92%{transform:rotate(1.5deg)}}
.pw-x{position:absolute;top:10px;right:12px;z-index:3;width:36px;height:36px;border:0;border-radius:50%;background:transparent;color:#b9a3ad;font-size:26px;line-height:1;cursor:pointer}
.pw-x:hover,.pw-x:focus-visible{color:#fff;background:rgba(255,255,255,.08)}
.pw-flake{position:relative;z-index:2;width:72px;height:72px;margin:0 auto 8px;display:block;filter:drop-shadow(0 0 6px rgba(159,230,255,.8)) drop-shadow(0 0 18px rgba(255,25,85,.4))}
.pw-flake-spin{animation:pw-spin 40s linear infinite;transform-origin:0 0}
@keyframes pw-spin{to{transform:rotate(360deg)}}
.pw-body{position:relative;z-index:2}
.pw-kicker{margin:0 0 8px;font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:#ff6b92}
.pw-title{margin:0 0 14px;font-size:clamp(22px,5.4vw,27px);line-height:1.25;font-weight:700;color:#fff;text-shadow:0 2px 12px rgba(0,0,0,.6)}
.pw-text{margin:0 0 16px;font-size:15.5px;line-height:1.6;color:#e2d3da;text-shadow:0 1px 8px rgba(0,0,0,.6)}
.pw-sign{margin:0 0 20px;font-size:15px;color:#b9a3ad}
.pw-sign strong{color:#fff;letter-spacing:.06em}
.pw-btn{display:inline-block;padding:12px 22px;border:0;border-radius:10px;font:inherit;font-weight:600;font-size:15px;color:#fff;background:linear-gradient(135deg,var(--pw-accent),#ff4f7e);cursor:pointer;box-shadow:0 8px 22px rgba(236,15,75,.35);transition:transform .15s,box-shadow .15s}
.pw-btn:hover,.pw-btn:focus-visible{transform:translateY(-1px);box-shadow:0 10px 28px rgba(236,15,75,.5)}
@media (max-width:420px){.pw-card{padding:26px 18px 26px}.pw-btn{margin-right:64px}}
@media (prefers-reduced-motion:reduce){.pw-snow,.pw-fw{display:none}.pw-overlay,.pw-card{transition:none}.pw-flake-spin,.pw-baubles circle,.pw-topglow,.pw-gift{animation:none}}
</style>

<script>
(function(){
  var KEY='pawita_zyczenia_2026', ov=document.getElementById('pw-overlay');
  if(!ov) return;
  try{ if(localStorage.getItem(KEY)) return; }catch(e){}
  var calm=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* śnieg: kropki + małe płatki */
  var snow=ov.querySelector('.pw-snow');
  for(var i=0;i<34;i++){
    var flake=i%3===0, s=document.createElement(flake?'b':'i'), d=flake?7+Math.random()*6:2+Math.random()*3;
    s.style.cssText='left:'+(Math.random()*100)+'%;width:'+d+'px;height:'+d+'px;'+
      'animation-duration:'+(7+Math.random()*8)+'s;animation-delay:-'+(Math.random()*14)+'s;'+
      '--pw-drift:'+(Math.random()*50-25)+'px;--pw-rot:'+(Math.random()*360-180)+'deg';
    snow.appendChild(s);
  }

  /* fajerwerki (lewy górny róg) */
  var cv=ov.querySelector('.pw-fw'), ctx=cv.getContext('2d'), W=0, H=0, parts=[], rockets=[], flash=[], raf=0, nextAt=0;
  var COLORS=['#ff4d6d','#ffd166','#06d6a0','#4cc9f0','#c77dff','#ff9f1c','#ffffff'];
  function size(){
    var r=cv.getBoundingClientRect(), dpr=Math.min(window.devicePixelRatio||1,2);
    W=r.width; H=r.height; cv.width=W*dpr; cv.height=H*dpr; ctx.setTransform(dpr,0,0,dpr,0,0);
  }
  function launch(){
    rockets.push({x:W*(.1+Math.random()*.22), y:H, ty:H*(.07+Math.random()*.16), vy:-(H*.016+Math.random()*2), c:COLORS[Math.random()*COLORS.length|0]});
  }
  function burst(x,y,c){
    var n=60+Math.random()*30|0, c2=COLORS[Math.random()*COLORS.length|0];
    for(var k=0;k<n;k++){
      var a=Math.PI*2*k/n+Math.random()*.2, sp=(1.4+Math.random()*2.2)*Math.min(1,W/460);
      parts.push({x:x,y:y,px:x,py:y,vx:Math.cos(a)*sp,vy:Math.sin(a)*sp,life:1,dec:.008+Math.random()*.009,c:k%3?c:c2});
    }
  }
  function frame(t){
    raf=requestAnimationFrame(frame);
    if(t>nextAt){ launch(); if(Math.random()<.35) launch(); nextAt=t+800+Math.random()*800; }
    ctx.globalCompositeOperation='destination-out';
    ctx.fillStyle='rgba(0,0,0,.14)'; ctx.fillRect(0,0,W,H);
    ctx.globalCompositeOperation='lighter';
    for(var i=rockets.length-1;i>=0;i--){
      var r=rockets[i]; r.y+=r.vy; r.vy*=.985;
      ctx.fillStyle='#ffe7b0'; ctx.beginPath(); ctx.arc(r.x,r.y,1.6,0,7); ctx.fill();
      if(r.y<=r.ty||r.vy>-1){ burst(r.x,r.y,r.c); flash.push({x:r.x,y:r.y,a:1}); rockets.splice(i,1); }
    }
    for(var f=flash.length-1;f>=0;f--){ var fl=flash[f], g=ctx.createRadialGradient(fl.x,fl.y,0,fl.x,fl.y,28);
      g.addColorStop(0,'rgba(255,240,200,'+fl.a*.8+')'); g.addColorStop(1,'rgba(255,240,200,0)');
      ctx.fillStyle=g; ctx.fillRect(fl.x-28,fl.y-28,56,56); fl.a-=.08; if(fl.a<=0) flash.splice(f,1); }
    for(var j=parts.length-1;j>=0;j--){
      var p=parts[j]; p.px=p.x; p.py=p.y; p.vx*=.955; p.vy=p.vy*.955+.035; p.x+=p.vx; p.y+=p.vy; p.life-=p.dec;
      if(p.life<=0){ parts.splice(j,1); continue; }
      ctx.globalAlpha=p.life; ctx.strokeStyle=p.c; ctx.lineWidth=2.2;
      ctx.beginPath(); ctx.moveTo(p.px,p.py); ctx.lineTo(p.x,p.y); ctx.stroke();
      ctx.fillStyle=p.c; ctx.beginPath(); ctx.arc(p.x,p.y,1.3,0,7); ctx.fill();
    }
    ctx.globalAlpha=1;
  }

  var last=null;
  function close(){
    try{ localStorage.setItem(KEY,'1'); }catch(e){}
    ov.classList.remove('pw-show');
    setTimeout(function(){ ov.hidden=true; cancelAnimationFrame(raf); if(last) last.focus(); },350);
    document.removeEventListener('keydown',onKey);
    window.removeEventListener('resize',size);
  }
  function onKey(e){ if(e.key==='Escape') close(); }

  setTimeout(function(){
    last=document.activeElement;
    ov.hidden=false;
    requestAnimationFrame(function(){ ov.classList.add('pw-show'); });
    ov.querySelector('.pw-btn').focus({preventScroll:true});
    document.addEventListener('keydown',onKey);
    if(!calm){ size(); window.addEventListener('resize',size); raf=requestAnimationFrame(frame); }
  },1500);

  ov.addEventListener('click',function(e){
    if(e.target===ov || e.target.closest('.pw-x,.pw-btn')) close();
  });
})();
</script>
    <?php
}, 99);
