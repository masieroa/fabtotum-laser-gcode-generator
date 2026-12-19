<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Generatore G-code laser FABtotum</title>
<style>
  :root{
    --bg:#f4f2ee; --panel:#ffffff; --ink:#1f2328; --muted:#6b6f76; --line:#e3e0da;
    --accent:#c2410c; --accent-ink:#ffffff; --ok:#15803d; --warn:#b45309; --err:#b91c1c;
    --wood:#ead7b7; --burn:#3a2213;
  }
  *{box-sizing:border-box}
  html,body{margin:0;background:var(--bg);color:var(--ink);font:14px/1.45 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
  header{padding:14px 20px;border-bottom:1px solid var(--line);background:var(--panel);display:flex;align-items:baseline;gap:12px;flex-wrap:wrap}
  header h1{font-size:17px;margin:0;font-weight:650}
  header span{color:var(--muted);font-size:13px}
  .wrap{display:grid;grid-template-columns:360px 1fr;gap:16px;padding:16px;max-width:1500px;margin:0 auto}
  @media (max-width:900px){.wrap{grid-template-columns:1fr}}
  .card{background:var(--panel);border:1px solid var(--line);border-radius:10px;padding:14px 14px 10px;margin-bottom:14px}
  .card h2{font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin:0 0 10px;font-weight:650}
  .tabs{display:flex;gap:6px;margin-bottom:12px}
  .tabs button{flex:1;padding:8px;border:1px solid var(--line);background:#faf9f7;border-radius:8px;cursor:pointer;font:inherit;color:var(--ink)}
  .tabs button.on{background:var(--ink);color:#fff;border-color:var(--ink)}
  label.f{display:block;margin:0 0 9px}
  label.f > span{display:flex;justify-content:space-between;font-size:12.5px;color:var(--muted);margin-bottom:3px}
  label.f > span b{color:var(--ink);font-weight:600}
  input[type=text],input[type=number],select,textarea{width:100%;padding:7px 8px;border:1px solid var(--line);border-radius:7px;font:inherit;background:#fff;color:var(--ink)}
  textarea{resize:vertical;min-height:62px}
  input[type=range]{width:100%;accent-color:var(--accent)}
  .row{display:flex;gap:8px}
  .row > *{flex:1}
  .chk{display:flex;align-items:center;gap:7px;margin:0 0 8px;font-size:13px;cursor:pointer}
  .chk input{accent-color:var(--accent)}
  .hidden{display:none !important}
  .drop{border:1.5px dashed #cfc9bf;border-radius:9px;padding:16px;text-align:center;color:var(--muted);cursor:pointer;background:#fbfaf8}
  .drop.over{border-color:var(--accent);color:var(--accent)}
  .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:10px 14px;border-radius:8px;border:1px solid var(--line);background:#fff;font:inherit;font-weight:600;cursor:pointer;color:var(--ink)}
  .btn.primary{background:var(--accent);border-color:var(--accent);color:var(--accent-ink)}
  .btn:disabled{opacity:.5;cursor:not-allowed}
  .btn.full{width:100%}
  .preview{position:sticky;top:12px}
  .stage{background:repeating-conic-gradient(#ebe8e2 0 25%,#f6f4f0 0 50%) 0 0/18px 18px;border:1px solid var(--line);border-radius:10px;min-height:380px;display:flex;align-items:center;justify-content:center;padding:18px;overflow:auto}
  #pv{max-width:100%;max-height:68vh;image-rendering:auto;box-shadow:0 1px 6px rgba(0,0,0,.18);background:var(--wood)}
  .empty{color:var(--muted);text-align:center}
  .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:8px;margin-top:12px}
  .stat{background:var(--panel);border:1px solid var(--line);border-radius:8px;padding:8px 10px}
  .stat small{display:block;color:var(--muted);font-size:11.5px}
  .stat b{font-size:15px;font-variant-numeric:tabular-nums}
  .msg{font-size:13px;margin-top:8px;padding:8px 10px;border-radius:7px}
  .msg.warn{background:#fef3c7;color:#78350f}
  .msg.ok{background:#dcfce7;color:#14532d}
  .msg.err{background:#fee2e2;color:#7f1d1d}
  .actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
  details{margin-top:12px}
  details summary{cursor:pointer;color:var(--muted);font-size:13px}
  pre{background:#1f2328;color:#e6e6e6;border-radius:8px;padding:10px;font-size:12px;max-height:260px;overflow:auto}
  .hint{font-size:12px;color:var(--muted);margin:-3px 0 9px}
</style>
</head>
<body>
<header>
  <h1>Generatore G-code laser</h1>
  <span>per testina laser FABtotum · comandi M61 / M62 · origine = punto scelto nel wizard (angolo in basso a sinistra)</span>
  <select id="lang" aria-label="Lingua / Language" style="margin-left:auto;width:auto;padding:5px 8px;border:1px solid var(--line);border-radius:7px;font:inherit"><option value="it">Italiano</option><option value="en">English</option></select>
</header>

<div class="wrap">
  <!-- ======= CONTROLLI ======= -->
  <div>
    <div class="card">
      <div class="tabs">
        <button id="tabImg" class="on" type="button">Immagine</button>
        <button id="tabTxt" type="button">Testo</button>
      </div>

      <div id="srcImg">
        <div class="drop" id="drop">Trascina qui un JPG/PNG<br>oppure clicca per sceglierlo</div>
        <input type="file" id="file" accept="image/*" class="hidden">
      </div>

      <div id="srcTxt" class="hidden">
        <label class="f"><span>Testo (Invio = nuova riga)</span>
          <textarea id="txt">Ciao!</textarea></label>
        <div class="row">
          <label class="f"><span>Font</span>
            <select id="font">
              <option>Arial</option><option>Arial Black</option><option>Verdana</option>
              <option>Tahoma</option><option>Trebuchet MS</option><option>Georgia</option>
              <option>Times New Roman</option><option>Courier New</option><option>Impact</option>
              <option>Comic Sans MS</option><option>Brush Script MT</option><option>Segoe Script</option>
            </select></label>
          <label class="f"><span>Allineamento</span>
            <select id="align"><option value="left">Sinistra</option><option value="center" selected>Centro</option><option value="right">Destra</option></select></label>
        </div>
        <label class="chk"><input type="checkbox" id="bold" checked> Grassetto</label>
        <label class="chk"><input type="checkbox" id="italic"> Corsivo</label>
        <label class="f"><span>Interlinea <b id="lhV">1.15</b></span>
          <input type="range" id="lh" min="0.8" max="2" step="0.05" value="1.15"></label>
        <label class="f"><span>Font personalizzato (.ttf / .otf, facoltativo)</span>
          <input type="file" id="fontFile" accept=".ttf,.otf,.woff,.woff2"></label>
      </div>
    </div>

    <div class="card">
      <h2>Dimensioni</h2>
      <div class="row">
        <label class="f"><span>Larghezza (mm)</span><input type="number" id="wmm" value="60" min="1" max="400" step="0.5"></label>
        <label class="f"><span>Altezza (mm)</span><input type="number" id="hmm" value="40" min="1" max="400" step="0.5"></label>
      </div>
      <label class="chk" id="lockWrap"><input type="checkbox" id="lock" checked> Mantieni proporzioni</label>
      <label class="f"><span>Risoluzione (passo tra le righe)</span>
        <select id="res">
          <option value="0.05">0,05 mm – molto fine, lento</option>
          <option value="0.1" selected>0,1 mm – standard FABtotum</option>
          <option value="0.15">0,15 mm</option>
          <option value="0.2">0,2 mm – veloce</option>
          <option value="0.3">0,3 mm – bozza</option>
        </select></label>
    </div>

    <div class="card">
      <h2>Elaborazione immagine</h2>
      <label class="f"><span>Modalità</span>
        <select id="mode">
          <option value="bw">Bianco e nero (soglia)</option>
          <option value="gray">Scala di grigi (livelli di potenza)</option>
          <option value="dither">Retinatura (dithering, per foto)</option>
        </select></label>
      <label class="f" id="thrWrap"><span>Soglia <b id="thrV">50%</b></span>
        <input type="range" id="thr" min="1" max="99" value="50"></label>
      <label class="f hidden" id="lvWrap"><span>Livelli di grigio <b id="lvV">6</b></span>
        <input type="range" id="lv" min="2" max="16" value="6"></label>
      <label class="f"><span>Luminosità <b id="brV">0</b></span>
        <input type="range" id="br" min="-100" max="100" value="0"></label>
      <label class="f"><span>Contrasto <b id="ctV">0</b></span>
        <input type="range" id="ct" min="-100" max="100" value="0"></label>
      <label class="chk"><input type="checkbox" id="inv"> Inverti (incidi le parti chiare)</label>
    </div>

    <div class="card">
      <h2>Laser</h2>
      <label class="f"><span>Profilo materiale</span>
        <select id="preset">
          <option value="">— personalizzato —</option>
          <option value="wood_bw" selected>Legno · bianco e nero</option>
          <option value="wood_gray">Legno · scala di grigi</option>
          <option value="paper_gray">Carta / cartone · scala di grigi</option>
          <option value="alu">Alluminio verniciato</option>
        </select></label>
      <p class="hint">Legno: valori verificati con fuoco calibrato. Altri profili: valori originali FABtotum (Laser Head 500 mW).</p>
      <label class="f"><span>Potenza massima (S, 0–255) <b id="pmaxV">255</b></span>
        <input type="range" id="pmax" min="10" max="255" value="255"></label>
      <label class="f" id="pminWrap"><span>Potenza minima per i grigi <b id="pminV">0</b></span>
        <input type="range" id="pmin" min="0" max="200" value="0"></label>
      <div class="row">
        <label class="f"><span>Velocità incisione (mm/min)</span><input type="number" id="fburn" value="1500" min="50" max="6000" step="50"></label>
        <label class="f"><span>Velocità spostamento</span><input type="number" id="ftravel" value="10000" min="500" max="15000" step="500"></label>
      </div>
      <div class="row">
        <label class="f"><span>Passate</span><input type="number" id="passes" value="1" min="1" max="20"></label>
        <label class="f"><span>&nbsp;</span><label class="chk" style="margin-top:6px"><input type="checkbox" id="bidir" checked> Bidirezionale</label></label>
      </div>
    </div>
  </div>

  <!-- ======= ANTEPRIMA ======= -->
  <div class="preview">
    <div class="stage" id="stage">
      <div class="empty" id="empty">Carica un'immagine o scrivi un testo<br>per vedere l'anteprima dell'incisione</div>
      <canvas id="pv" class="hidden"></canvas>
    </div>

    <div class="stats" id="stats"></div>
    <div id="warnings"></div>

    <div class="card" style="margin-top:12px">
      <label class="f"><span>Nome del file</span><input type="text" id="fname" value="incisione"></label>
      <div class="actions">
        <button class="btn" id="dl" type="button" disabled>Scarica .gcode</button>
      </div>

      <!-- Solo dentro la FABtotum -->
      <div id="fabBox" class="hidden" style="margin-top:14px;border-top:1px solid var(--line);padding-top:12px">
        <div class="row">
          <label class="f"><span>Progetto</span>
            <select id="proj"><option value="new">+ Nuovo progetto</option></select></label>
          <label class="f" id="projNameWrap"><span>Nome nuovo progetto</span><input type="text" id="projName" value="Incisioni laser"></label>
        </div>
        <button class="btn primary full" id="save" type="button" disabled>Salva nella FABtotum come lavoro laser</button>
        <div id="saveMsg"></div>
      </div>
    </div>

    <details>
      <summary>Mostra le prime righe del G-code</summary>
      <pre id="code"></pre>
    </details>
  </div>
</div>

<script>
(function(){
"use strict";
const $ = id => document.getElementById(id);
const CFG = window.FABLASER_CFG || null;   // definito solo quando la pagina gira dentro la FABUI

/* ---------- lingua / language ---------- */
const EN = {
  "Generatore G-code laser":"Laser G-code generator",
  "per testina laser FABtotum · comandi M61 / M62 · origine = punto scelto nel wizard (angolo in basso a sinistra)":"for the FABtotum laser head · M61 / M62 commands · origin = point chosen in the wizard (bottom-left corner)",
  "Immagine":"Image","Testo":"Text",
  "Trascina qui un JPG/PNG":"Drop a JPG/PNG here","oppure clicca per sceglierlo":"or click to choose one",
  "Testo (Invio = nuova riga)":"Text (Enter = new line)","Font":"Font","Allineamento":"Alignment",
  "Sinistra":"Left","Centro":"Centre","Destra":"Right","Grassetto":"Bold","Corsivo":"Italic","Interlinea":"Line spacing",
  "Font personalizzato (.ttf / .otf, facoltativo)":"Custom font (.ttf / .otf, optional)",
  "Dimensioni":"Size","Larghezza (mm)":"Width (mm)","Altezza (mm)":"Height (mm)","Mantieni proporzioni":"Keep proportions",
  "Risoluzione (passo tra le righe)":"Resolution (line step)",
  "0,05 mm – molto fine, lento":"0.05 mm – very fine, slow","0,1 mm – standard FABtotum":"0.1 mm – FABtotum standard",
  "0,15 mm":"0.15 mm","0,2 mm – veloce":"0.2 mm – fast","0,3 mm – bozza":"0.3 mm – draft",
  "Elaborazione immagine":"Image processing","Modalità":"Mode",
  "Bianco e nero (soglia)":"Black and white (threshold)","Scala di grigi (livelli di potenza)":"Greyscale (power levels)",
  "Retinatura (dithering, per foto)":"Dithering (for photos)","Soglia":"Threshold","Livelli di grigio":"Grey levels",
  "Luminosità":"Brightness","Contrasto":"Contrast","Inverti (incidi le parti chiare)":"Invert (engrave the light areas)",
  "Laser":"Laser","Profilo materiale":"Material profile","— personalizzato —":"— custom —",
  "Legno · bianco e nero":"Wood · black and white","Legno · scala di grigi":"Wood · greyscale",
  "Carta / cartone · scala di grigi":"Paper / cardboard · greyscale","Alluminio verniciato":"Painted aluminium",
  "Legno: valori verificati con fuoco calibrato. Altri profili: valori originali FABtotum (Laser Head 500 mW).":"Wood: values tested with a calibrated focus. Other profiles: original FABtotum values (500 mW Laser Head).",
  "Potenza massima (S, 0–255)":"Max power (S, 0–255)","Potenza minima per i grigi":"Min power for greys",
  "Velocità incisione (mm/min)":"Engraving speed (mm/min)","Velocità spostamento":"Travel speed",
  "Passate":"Passes","Bidirezionale":"Bidirectional",
  "Carica un'immagine o scrivi un testo":"Load an image or type some text","per vedere l'anteprima dell'incisione":"to preview the engraving",
  "Nome del file":"File name","Scarica .gcode":"Download .gcode","Progetto":"Project","+ Nuovo progetto":"+ New project",
  "Nome nuovo progetto":"New project name","Salva nella FABtotum come lavoro laser":"Save to the FABtotum as a laser job",
  "Mostra le prime righe del G-code":"Show the first G-code lines",
  "clicca per cambiare":"click to change","Impossibile leggere questa immagine":"Cannot read this image","Font non valido: ":"Invalid font: ",
  "Troppi punti: riduci le dimensioni o usa una risoluzione più grossolana.":"Too many points: reduce the size or use a coarser resolution.",
  "Tempo stimato":"Estimated time","Righe incise":"Engraved lines","Righe G-code":"G-code lines",
  "L'incisione supera l'area utile indicativa della FABtotum":"The engraving exceeds the approximate FABtotum work area",
  "Con queste impostazioni non c'è niente da incidere: prova a cambiare soglia, luminosità o inverti.":"Nothing to engrave with these settings: try changing threshold or brightness, or invert.",
  "Sotto S≈12 il firmware alza comunque la potenza al minimo del laser.":"Below S≈12 the firmware raises the power to the laser minimum anyway.",
  "Lavoro molto lungo: valuta una risoluzione da 0,15–0,2 mm.":"Very long job: consider a 0.15–0.2 mm resolution.",
  "Salvataggio…":"Saving…","Incisioni laser":"Laser engravings","risposta non valida":"invalid response",
  "Salvato! Il file è nel progetto ed è riconosciuto come lavoro laser.":"Saved! The file is in the project and recognised as a laser job.",
  "Vai all'incisione":"Go to engraving","Salvataggio non riuscito: ":"Save failed: "
};
let lang = 'it';
try{ lang = localStorage.getItem('fab_lasergen_lang') || ''; }catch(e){ lang=''; }
if(lang!=='it' && lang!=='en') lang = /^it\b/i.test(navigator.language||'') ? 'it' : 'en';
function t(s){ return lang==='en' && EN[s] !== undefined ? EN[s] : s; }
const orig = new WeakMap();
function translateDom(){
  document.documentElement.lang = lang;
  document.title = t('Generatore G-code laser') + ' FABtotum';
  const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {acceptNode:n=>{
    const p=n.parentNode; if(!p) return NodeFilter.FILTER_REJECT;
    if(/^(SCRIPT|STYLE|TEXTAREA|PRE)$/.test(p.nodeName) || p.closest('#stats,#warnings,#saveMsg,#drop')) return NodeFilter.FILTER_REJECT;
    return n.nodeValue.trim() ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT; }});
  let n; while((n=w.nextNode())){
    if(!orig.has(n)) orig.set(n, n.nodeValue);
    const o = orig.get(n), k = o.trim();
    n.nodeValue = (lang==='en' && EN[k]!==undefined) ? o.replace(k, EN[k]) : o;
  }
  const defaults = [['txt','Ciao!','Hello!'],['projName','Incisioni laser','Laser engravings'],['fname','incisione','engraving'],['fname','scritta','text']];
  defaults.forEach(([id,it,en])=>{ const el=$(id); if(el.value===it && lang==='en') el.value=en; else if(el.value===en && lang==='it') el.value=it; });
  if(!img) $('drop').innerHTML = t('Trascina qui un JPG/PNG')+'<br>'+t('oppure clicca per sceglierlo');
  $('save').textContent = t('Salva nella FABtotum come lavoro laser');
}

const PRESETS = {
  wood_bw:    {mode:'bw',   pmax:255, pmin:0, fburn:750,  ftravel:10000, res:'0.1'},
  wood_gray:  {mode:'gray', pmax:255, pmin:0, fburn:750,  ftravel:10000, res:'0.1', lv:6},
  paper_gray: {mode:'gray', pmax:255, pmin:0, fburn:1500, ftravel:10000, res:'0.1', lv:8},
  alu:        {mode:'bw',   pmax:255, pmin:0, fburn:1000, ftravel:10000, res:'0.2'}
};
const AREA = {x:200, y:230};   // area utile indicativa della FABtotum in modalità laser

let source = 'image';
let img = null;          // HTMLImageElement caricata
let aspect = 1.5;        // larghezza/altezza della sorgente
let customFont = null;
let result = null;       // ultimo risultato {gcode, stats, ...}
let timer = null;

/* ---------- UI di base ---------- */
function setSource(s){
  source = s;
  $('tabImg').classList.toggle('on', s==='image');
  $('tabTxt').classList.toggle('on', s==='text');
  $('srcImg').classList.toggle('hidden', s!=='image');
  $('srcTxt').classList.toggle('hidden', s!=='text');
  $('lockWrap').classList.toggle('hidden', s==='text');
  if (s==='text') { $('mode').value = 'bw'; syncMode(); }
  if (s==='text' && ['incisione','engraving'].includes($('fname').value)) $('fname').value = lang==='en' ? 'text' : 'scritta';
  refreshAspect(true);
}
$('tabImg').onclick = ()=>setSource('image');
$('tabTxt').onclick = ()=>setSource('text');

function syncMode(){
  const m = $('mode').value;
  $('thrWrap').classList.toggle('hidden', m!=='bw');
  $('lvWrap').classList.toggle('hidden', m!=='gray');
  $('pminWrap').classList.toggle('hidden', m!=='gray');
}

const labels = [['thr','thrV',v=>v+'%'],['lv','lvV',v=>v],['br','brV',v=>v],['ct','ctV',v=>v],
                ['pmax','pmaxV',v=>v],['pmin','pminV',v=>v],['lh','lhV',v=>(+v).toFixed(2)]];
function syncLabels(){ labels.forEach(([i,o,f])=>$(o).textContent=f($(i).value)); }

function applyPreset(){
  const p = PRESETS[$('preset').value]; if(!p) return;
  $('mode').value=p.mode; $('pmax').value=p.pmax; $('pmin').value=p.pmin;
  $('fburn').value=p.fburn; $('ftravel').value=p.ftravel; $('res').value=p.res;
  if(p.lv) $('lv').value=p.lv;
  syncMode(); syncLabels();
}
$('preset').onchange = ()=>{ applyPreset(); schedule(); };
['mode','pmax','pmin','fburn','lv'].forEach(id=>$(id).addEventListener('input',()=>{ if(id!=='lv') $('preset').value=''; }));

/* ---------- caricamento immagine ---------- */
const drop = $('drop');
drop.onclick = ()=>$('file').click();
drop.ondragover = e=>{e.preventDefault(); drop.classList.add('over');};
drop.ondragleave = ()=>drop.classList.remove('over');
drop.ondrop = e=>{e.preventDefault(); drop.classList.remove('over'); if(e.dataTransfer.files[0]) loadFile(e.dataTransfer.files[0]);};
$('file').onchange = e=>{ if(e.target.files[0]) loadFile(e.target.files[0]); };

function loadFile(f){
  const r = new FileReader();
  r.onload = ()=>{
    const im = new Image();
    im.onload = ()=>{
      img = im;
      drop.innerHTML = '<b>'+escapeHtml(f.name)+'</b><br>'+im.naturalWidth+' × '+im.naturalHeight+' px · '+t('clicca per cambiare');
      $('fname').value = f.name.replace(/\.[^.]+$/,'').replace(/[^\w\- ]+/g,'_') || 'incisione';
      refreshAspect(true);
    };
    im.onerror = ()=>{ drop.textContent = t('Impossibile leggere questa immagine'); };
    im.src = r.result;
  };
  r.readAsDataURL(f);
}

$('fontFile').onchange = async e=>{
  const f = e.target.files[0]; if(!f) return;
  try{
    const ff = new FontFace('FabCustomFont', await f.arrayBuffer());
    await ff.load(); document.fonts.add(ff); customFont = 'FabCustomFont';
    const o = document.createElement('option'); o.value='FabCustomFont'; o.textContent='★ '+f.name;
    $('font').prepend(o); $('font').value='FabCustomFont'; schedule();
  }catch(err){ alert(t('Font non valido: ')+err.message); }
};

/* ---------- dimensioni ---------- */
function refreshAspect(keepWidth){
  const s = getSource();
  if(s){ aspect = s.w/s.h; }
  if(source==='text' || $('lock').checked){
    if(keepWidth) $('hmm').value = round1(+$('wmm').value/aspect);
  }
  schedule();
}
$('wmm').addEventListener('input',()=>{ if(source==='text'||$('lock').checked) $('hmm').value = round1(+$('wmm').value/aspect); schedule(); });
$('hmm').addEventListener('input',()=>{ if(source==='text'||$('lock').checked) $('wmm').value = round1(+$('hmm').value*aspect); schedule(); });
$('lock').onchange = ()=>refreshAspect(true);
['txt','font','align','bold','italic','lh'].forEach(id=>$(id).addEventListener('input',()=>{ syncLabels(); refreshAspect(true); }));
['res','mode','thr','lv','br','ct','inv','pmax','pmin','fburn','ftravel','passes','bidir'].forEach(id=>
  $(id).addEventListener('input',()=>{ syncMode(); syncLabels(); schedule(); }));

/* ---------- sorgente: immagine o testo renderizzato ---------- */
let textCache = {key:null, canvas:null};
function getSource(){
  if(source==='image'){
    if(!img) return null;
    return {el:img, w:img.naturalWidth, h:img.naturalHeight};
  }
  const txt = $('txt').value.replace(/\s+$/,'');
  if(!txt.trim()) return null;
  const lines = txt.split('\n');
  const fam = $('font').value;
  const style = ($('italic').checked?'italic ':'')+($('bold').checked?'bold ':'');
  const lh = +$('lh').value;
  const align = $('align').value;
  // dimensione del font: abbastanza grande per la risoluzione richiesta
  const res = +$('res').value;
  const targetPx = (+$('hmm').value/res)/lines.length;
  const fs = Math.round(Math.min(900, Math.max(160, targetPx*1.6)));
  const key = [txt,fam,style,lh,align,fs].join('|');
  if(textCache.key===key) return textCache.src;

  const c = document.createElement('canvas');
  const g = c.getContext('2d');
  const font = style + fs + 'px "' + fam + '"';
  g.font = font;
  const widths = lines.map(l=>g.measureText(l||' ').width);
  const maxW = Math.max(...widths);
  const pad = Math.ceil(fs*0.6);
  c.width = Math.ceil(maxW + pad*2);
  c.height = Math.ceil(fs*lh*(lines.length-1) + fs*1.6 + pad*2);
  g.font = font; g.fillStyle = '#000'; g.textBaseline = 'alphabetic';
  lines.forEach((l,i)=>{
    let x = pad;
    if(align==='center') x = pad + (maxW-widths[i])/2;
    if(align==='right')  x = pad + (maxW-widths[i]);
    g.fillText(l, x, pad + fs*1.1 + i*fs*lh);
  });
  // ritaglio sull'ingombro reale dell'inchiostro
  const d = g.getImageData(0,0,c.width,c.height).data;
  let x0=c.width, y0=c.height, x1=-1, y1=-1;
  for(let y=0;y<c.height;y++){ const o=y*c.width*4;
    for(let x=0;x<c.width;x++){ if(d[o+x*4+3]>20){ if(x<x0)x0=x; if(x>x1)x1=x; if(y<y0)y0=y; if(y>y1)y1=y; } } }
  if(x1<0){ textCache={key,src:null}; return null; }
  const out = document.createElement('canvas');
  out.width = x1-x0+1; out.height = y1-y0+1;
  const og = out.getContext('2d');
  og.fillStyle='#fff'; og.fillRect(0,0,out.width,out.height);
  og.drawImage(c, -x0, -y0);
  const src = {el:out, w:out.width, h:out.height};
  textCache = {key, src};
  return src;
}

/* ---------- raster: sorgente -> matrice di livelli ---------- */
function rasterize(src, W, H){
  // ridimensionamento a passi per una buona qualità
  let cur = src.el, cw = src.w, ch = src.h;
  while(cw/2 > W && ch/2 > H){
    const t = document.createElement('canvas'); t.width=Math.max(W,Math.round(cw/2)); t.height=Math.max(H,Math.round(ch/2));
    const tg=t.getContext('2d'); tg.fillStyle='#fff'; tg.fillRect(0,0,t.width,t.height);
    tg.imageSmoothingQuality='high'; tg.drawImage(cur,0,0,t.width,t.height);
    cur=t; cw=t.width; ch=t.height;
  }
  const c = document.createElement('canvas'); c.width=W; c.height=H;
  const g = c.getContext('2d');
  g.fillStyle='#fff'; g.fillRect(0,0,W,H);
  g.imageSmoothingQuality='high'; g.drawImage(cur,0,0,W,H);
  const px = g.getImageData(0,0,W,H).data;

  const br = +$('br').value/100, ct = +$('ct').value;
  const k = Math.pow((100+ct)/100, 2);    // fattore di contrasto
  const inv = $('inv').checked;
  const dark = new Float32Array(W*H);
  for(let i=0;i<W*H;i++){
    let l = (0.299*px[i*4]+0.587*px[i*4+1]+0.114*px[i*4+2])/255;
    l = (l-0.5)*k + 0.5 + br;
    l = l<0?0:l>1?1:l;
    let dk = 1-l;
    if(inv) dk = 1-dk;
    dark[i] = dk;
  }

  const mode = $('mode').value;
  const lv = new Uint8Array(W*H);
  let L = 1;
  if(mode==='bw'){
    const t = +$('thr').value/100;
    for(let i=0;i<W*H;i++) lv[i] = dark[i] >= t ? 1 : 0;
  } else if(mode==='gray'){
    L = +$('lv').value;
    for(let i=0;i<W*H;i++){
      const q = Math.round(dark[i]*L);
      lv[i] = q<0?0:q>L?L:q;
    }
  } else { // Floyd–Steinberg
    const e = Float32Array.from(dark);
    for(let y=0;y<H;y++) for(let x=0;x<W;x++){
      const i=y*W+x, o=e[i], n = o>=0.5?1:0, err=o-n; lv[i]=n;
      if(x+1<W) e[i+1]+=err*7/16;
      if(y+1<H){ if(x>0) e[i+W-1]+=err*3/16; e[i+W]+=err*5/16; if(x+1<W) e[i+W+1]+=err/16; }
    }
  }
  return {lv, L};
}

/* ---------- G-code ---------- */
function fmt(n){ return (Math.round(n*1000)/1000).toString(); }

function buildGcode(lv, L, W, H, p){
  const out = [];
  const res = p.res;
  const pwmOf = l => L===1 ? p.pmax : Math.round(p.pmin + (p.pmax-p.pmin)*l/L);
  let burnLen=0, travelLen=0, powerChanges=0, rowsUsed=0;

  out.push('; FABtotum laser G-code generator (fab_lasergen)');
  out.push('; Origin: point chosen in the engraving wizard (bottom-left corner)');
  out.push('; Size: '+fmt(W*res)+' x '+fmt(H*res)+' mm, line step '+res+' mm, mode '+p.modeName);
  out.push('; Speed '+p.fburn+' mm/min, max power S'+p.pmax+', passes '+p.passes);
  out.push('G90');
  out.push('G21');
  out.push('M62');

  for(let pass=0; pass<p.passes; pass++){
    if(p.passes>1) out.push('; pass '+(pass+1));
    let cx=0, cy=0, on=false, curPwm=-1, last='';
    let rowN=0;
    for(let r=H-1; r>=0; r--){           // dal basso verso l'alto: si parte vicino all'origine
      const y = (H-1-r)*res;
      const base = r*W;
      const runs = [];
      let c=0;
      while(c<W){
        const l = lv[base+c];
        if(l===0){ c++; continue; }
        let e=c; while(e+1<W && lv[base+e+1]===l) e++;
        runs.push([c,e,l]); c=e+1;
      }
      if(!runs.length) continue;
      if(pass===0) rowsUsed++;
      const rtl = p.bidir && (rowN%2===1);
      rowN++;
      if(rtl) runs.reverse();
      for(const [c0,c1,l] of runs){
        const xs = rtl ? (c1+1)*res : c0*res;
        const xe = rtl ? c0*res : (c1+1)*res;
        if(!on || Math.abs(cx-xs)>1e-6 || Math.abs(cy-y)>1e-6){
          if(on){ out.push('M62'); on=false; curPwm=-1; }
          out.push('G0 X'+fmt(xs)+' Y'+fmt(y)+(last!=='G0'?' F'+p.ftravel:''));
          travelLen += Math.hypot(xs-cx, y-cy);
          last='G0'; cx=xs; cy=y;
        }
        const pw = pwmOf(l);
        if(!on || pw!==curPwm){ out.push('M61 S'+pw); on=true; curPwm=pw; powerChanges++; }
        out.push('G1 X'+fmt(xe)+(last!=='G1'?' F'+p.fburn:''));
        burnLen += Math.abs(xe-cx);
        last='G1'; cx=xe;
      }
    }
    if(on){ out.push('M62'); on=false; }
    // torna all'origine tra una passata e l'altra
    travelLen += Math.hypot(cx,cy); out.push("G0 X0 Y0 F"+p.ftravel);
  }
  out.push('M62');
  out.push('; end');

  // stima: tempo di movimento + piccola sosta ad ogni M61 (che attende la fine dei movimenti)
  const sec = burnLen/p.fburn*60 + travelLen/p.ftravel*60 + powerChanges*0.12;
  return {text: out.join('\n')+'\n', lines: out.length, sec, burnLen, rowsUsed};
}

/* ---------- anteprima ---------- */
function drawPreview(lv, L, W, H, p){
  const cv = $('pv');
  // limita i pixel dell'anteprima per restare reattivi
  const scale = Math.min(1, 1600/Math.max(W,H));
  const pw = Math.max(1,Math.round(W*scale)), ph = Math.max(1,Math.round(H*scale));
  const full = document.createElement('canvas'); full.width=W; full.height=H;
  const g = full.getContext('2d');
  const id = g.createImageData(W,H);
  const wood=[0xea,0xd7,0xb7], burn=[0x3a,0x22,0x13];
  for(let i=0;i<W*H;i++){
    const l = lv[i];
    let t = 0;
    if(l){ const pwv = L===1 ? p.pmax : p.pmin + (p.pmax-p.pmin)*l/L; t = Math.min(1, pwv/255); t = Math.pow(t,0.8); }
    id.data[i*4]   = wood[0]+(burn[0]-wood[0])*t;
    id.data[i*4+1] = wood[1]+(burn[1]-wood[1])*t;
    id.data[i*4+2] = wood[2]+(burn[2]-wood[2])*t;
    id.data[i*4+3] = 255;
  }
  g.putImageData(id,0,0);
  cv.width = pw; cv.height = ph;
  const cg = cv.getContext('2d');
  cg.imageSmoothingQuality='high';
  cg.drawImage(full,0,0,pw,ph);
  // larghezza a schermo proporzionale ai mm (ingrandisce le incisioni piccole)
  const mm = W*p.res;
  cv.style.width = Math.min(900, Math.max(260, mm*6))+'px';
  cv.style.height = 'auto';
  cv.classList.remove('hidden'); $('empty').classList.add('hidden');
}

/* ---------- ciclo principale ---------- */
function schedule(){ clearTimeout(timer); timer = setTimeout(update, 250); }

function update(){
  const src = getSource();
  const warn = [];
  if(!src){
    result=null; $('pv').classList.add('hidden'); $('empty').classList.remove('hidden');
    $('stats').innerHTML=''; $('warnings').innerHTML=''; $('code').textContent='';
    setButtons(false); return;
  }
  if(source==='text'){ aspect = src.w/src.h; $('hmm').value = round1(+$('wmm').value/aspect); }
  const res = +$('res').value;
  const wmm = Math.max(1, +$('wmm').value||1), hmm = Math.max(1, +$('hmm').value||1);
  const W = Math.max(1, Math.round(wmm/res)), H = Math.max(1, Math.round(hmm/res));
  if(W*H > 16e6){ $('warnings').innerHTML = '<div class="msg err">'+t('Troppi punti: riduci le dimensioni o usa una risoluzione più grossolana.')+'</div>'; setButtons(false); return; }

  const p = {
    res, pmax:+$('pmax').value, pmin:Math.min(+$('pmin').value, +$('pmax').value),
    fburn:Math.max(50, +$('fburn').value||1500), ftravel:Math.max(500, +$('ftravel').value||10000),
    passes:Math.max(1, Math.min(20, +$('passes').value||1)), bidir:$('bidir').checked,
    modeName: {bw:'black/white', gray:'greyscale', dither:'dithering'}[$('mode').value]
  };
  const {lv, L} = rasterize(src, W, H);
  drawPreview(lv, L, W, H, p);
  const g = buildGcode(lv, L, W, H, p);
  result = {gcode:g.text, W, H, p};

  const kb = g.text.length/1024;
  $('stats').innerHTML =
    stat(t('Dimensioni'), fmt(W*res)+' × '+fmt(H*res)+' mm') +
    stat(t('Tempo stimato'), fmtTime(g.sec)) +
    stat(t('Righe incise'), g.rowsUsed+' / '+H) +
    stat(t('Righe G-code'), g.lines.toLocaleString(lang==='en'?'en-GB':'it-IT')) +
    stat('File', kb>1024 ? (kb/1024).toFixed(1)+' MB' : Math.ceil(kb)+' KB');

  if(W*res > AREA.x || H*res > AREA.y) warn.push(['warn',t('L\'incisione supera l\'area utile indicativa della FABtotum')+' (~'+AREA.x+' × '+AREA.y+' mm).']);
  if(g.rowsUsed===0) warn.push(['warn',t('Con queste impostazioni non c\'è niente da incidere: prova a cambiare soglia, luminosità o inverti.')]);
  if(p.pmax < 12) warn.push(['warn',t('Sotto S≈12 il firmware alza comunque la potenza al minimo del laser.')]);
  if(g.sec > 3*3600) warn.push(['warn',t('Lavoro molto lungo: valuta una risoluzione da 0,15–0,2 mm.')]);
  $('warnings').innerHTML = warn.map(([k,t])=>'<div class="msg '+k+'">'+t+'</div>').join('');
  $('code').textContent = g.text.split('\n').slice(0,60).join('\n') + (g.lines>60?'\n…':'');
  setButtons(g.rowsUsed>0);
}

function setButtons(ok){ $('dl').disabled = !ok; $('save').disabled = !ok; }
function stat(k,v){ return '<div class="stat"><small>'+k+'</small><b>'+v+'</b></div>'; }
function fmtTime(s){ s=Math.round(s); const h=Math.floor(s/3600), m=Math.floor(s%3600/60), x=s%60;
  return h ? h+' h '+m+' min' : m ? m+' min '+x+' s' : x+' s'; }
function round1(v){ return Math.round(v*10)/10; }
function escapeHtml(s){ return s.replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
function safeName(){ return ($('fname').value.trim()||'incisione').replace(/[^\w\- ]+/g,'_').replace(/\s+/g,'_'); }

/* ---------- download ---------- */
$('dl').onclick = ()=>{
  if(!result) return;
  const blob = new Blob([result.gcode], {type:'text/plain'});
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob); a.download = safeName()+'.gcode';
  document.body.appendChild(a); a.click(); a.remove();
  setTimeout(()=>URL.revokeObjectURL(a.href), 2000);
};

/* ---------- integrazione FABUI ---------- */
if(CFG){
  $('fabBox').classList.remove('hidden');
  $('proj').onchange = ()=>$('projNameWrap').classList.toggle('hidden', $('proj').value!=='new');
  fetch(CFG.projectsUrl, {credentials:'same-origin'}).then(r=>r.json()).then(list=>{
    (list||[]).forEach(o=>{ const op=document.createElement('option'); op.value=o.id; op.textContent=o.name; $('proj').appendChild(op); });
  }).catch(()=>{});

  $('save').onclick = async ()=>{
    if(!result) return;
    const btn = $('save'); btn.disabled = true; btn.textContent = t('Salvataggio…');
    $('saveMsg').innerHTML = '';
    try{
      const fd = new FormData();
      fd.append('gcode_file', new Blob([result.gcode],{type:'text/plain'}), safeName()+'.gcode');
      fd.append('filename', safeName());
      fd.append('mode', $('proj').value==='new' ? 'new' : 'existing');
      fd.append('project_id', $('proj').value);
      fd.append('project_name', $('projName').value.trim() || t('Incisioni laser'));
      fd.append('preview', thumb());
      const r = await fetch(CFG.saveUrl, {method:'POST', body:fd, credentials:'same-origin'});
      const j = await r.json();
      if(!j.success) throw new Error(j.message || t('risposta non valida'));
      const go = CFG.engraveHash + j.file_id;
      $('saveMsg').innerHTML = '<div class="msg ok">'+t('Salvato! Il file è nel progetto ed è riconosciuto come lavoro laser.')+
        '<div class="actions"><button class="btn primary" id="goEngrave" type="button">'+t('Vai all\'incisione')+'</button></div></div>';
      $('goEngrave').onclick = ()=>{ try{ window.top.location.hash = go; }catch(e){ window.open('/fabui/#'+go,'_top'); } };
      if(j.new_project_id){
        const op=document.createElement('option'); op.value=j.new_project_id; op.textContent=$('projName').value; $('proj').appendChild(op);
        $('proj').value = j.new_project_id; $('projNameWrap').classList.add('hidden');
      }
    }catch(err){
      $('saveMsg').innerHTML = '<div class="msg err">'+t('Salvataggio non riuscito: ')+escapeHtml(err.message)+'</div>';
    }
    btn.disabled = false; btn.textContent = t('Salva nella FABtotum come lavoro laser');
  };
}
function thumb(){
  const cv=$('pv'); const s=Math.min(1, 400/Math.max(cv.width,cv.height));
  const t=document.createElement('canvas'); t.width=Math.max(1,Math.round(cv.width*s)); t.height=Math.max(1,Math.round(cv.height*s));
  t.getContext('2d').drawImage(cv,0,0,t.width,t.height);
  return t.toDataURL('image/png');
}

$('lang').value = lang;
$('lang').onchange = ()=>{ lang = $('lang').value; try{ localStorage.setItem('fab_lasergen_lang', lang); }catch(e){} translateDom(); update(); };
applyPreset(); syncMode(); syncLabels(); translateDom(); update();
})();
</script>
</body>
</html>
