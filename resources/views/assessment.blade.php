<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="robots" content="noindex">
<title>ارزیابی اولیه مهارت‌های حرکتی کودک | AliUPFit</title>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#F4F8FF; --surface:#FFFFFF; --surface-2:#E9F0FF; --ink:#0B1A4A; --muted:#566690; --line:#D9E4FA;
  --btn:#1E50FF; --brand:#1E50FF; --brand-ink:#1239C9; --brand-soft:#E3ECFF;
  --navy:#081447; --navy-2:#0F2170; --sky:#3FC8F7; --amber:#FFC83D; --ok:#0F7B4F; --ok-bg:#DDF5E9;
  --danger:#B42318; --danger-bg:#FDE7E4;
  --f:'Vazirmatn',Tahoma,'Segoe UI',Arial,sans-serif;
  --shadow:0 1px 2px rgba(8,20,71,.06),0 14px 34px -14px rgba(8,20,71,.2);
  --ring:0 0 0 4px rgba(30,80,255,.18);
}
@media (prefers-color-scheme: dark){
  :root{
    --bg:#050A1E; --surface:#0C1535; --surface-2:#111D47; --ink:#EAF0FF; --muted:#9BABD3; --line:#1C2B5C;
    --btn:#2F5FFF; --brand:#5C86FF; --brand-ink:#9DB9FF; --brand-soft:#14224F;
    --ok:#5ADBA0; --ok-bg:#0F3324; --danger:#FF9A8F; --danger-bg:#3B1512;
    --shadow:0 1px 2px rgba(0,0,0,.4),0 14px 36px -14px rgba(0,0,0,.65);
    color-scheme:dark;
  }
}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{background:var(--bg);color:var(--ink);font:16px/1.9 var(--f);-webkit-text-size-adjust:100%;min-height:100vh;display:flex;flex-direction:column}
a{color:var(--brand-ink)}
.top{background:var(--surface);border-bottom:1px solid var(--line);padding:12px 18px}
.top-in{max-width:760px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:12px}
.logo{display:flex;align-items:center;gap:9px;text-decoration:none;color:var(--ink);font-weight:800;font-size:19px}
.logo b{color:var(--brand)}
.back{font-size:14px;color:var(--muted);text-decoration:none;border:1px solid var(--line);border-radius:999px;padding:6px 13px;white-space:nowrap}
.back:hover{color:var(--brand-ink);border-color:var(--brand)}
main{flex:1;width:100%;max-width:760px;margin:0 auto;padding:26px 18px 60px}

/* progress */
.prog{margin-bottom:18px}
.prog-top{display:flex;justify-content:space-between;align-items:center;font-size:13px;color:var(--muted);margin-bottom:8px}
.prog-bar{height:9px;border-radius:999px;background:var(--surface-2);overflow:hidden}
.prog-fill{height:100%;width:0;border-radius:999px;background:linear-gradient(90deg,var(--sky),var(--btn));transition:width .35s ease}

.card{background:var(--surface);border:1px solid var(--line);border-radius:22px;padding:24px;box-shadow:var(--shadow)}
@media(max-width:560px){.card{padding:18px;border-radius:18px}}

/* intro */
.hero-badge{display:inline-flex;align-items:center;gap:7px;background:var(--brand-soft);color:var(--brand-ink);border-radius:999px;padding:6px 14px;font-size:13px;font-weight:700;margin-bottom:14px}
h1{margin:0 0 6px;font-size:27px;line-height:1.5;font-weight:800}
@media(max-width:560px){h1{font-size:22px}}
.lead{color:var(--muted);margin:0 0 16px}
.facts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin:18px 0 22px}
@media(max-width:560px){.facts{grid-template-columns:1fr}}
.fact{background:var(--surface-2);border-radius:14px;padding:12px 14px;font-size:14px}
.fact b{display:block;font-size:17px;font-weight:800}
.fact span{color:var(--muted)}

h2{margin:0 0 4px;font-size:21px;line-height:1.6;font-weight:800}
@media(max-width:560px){h2{font-size:18px}}
.hint{color:var(--muted);font-size:14px;margin:0 0 18px}

/* options */
.opts{display:grid;gap:10px;margin:0 0 6px}
.opt{position:relative;display:block}
.opt input{position:absolute;inset:0;opacity:0;width:100%;height:100%;margin:0;cursor:pointer}
.opt span{display:flex;align-items:center;gap:12px;min-height:58px;padding:12px 16px;border:2px solid var(--line);border-radius:15px;background:var(--surface);transition:border-color .15s,background .15s,transform .1s;cursor:pointer}
.opt span::before{content:'';flex:none;width:22px;height:22px;border-radius:50%;border:2px solid var(--line);transition:all .15s}
.opt input:checked + span{border-color:var(--brand);background:var(--brand-soft)}
.opt input:checked + span::before{border-color:var(--brand);background:var(--brand);box-shadow:inset 0 0 0 4px var(--surface)}
.opt input:focus-visible + span{box-shadow:var(--ring)}
.opt span:hover{border-color:var(--brand)}
.opt input:active + span{transform:scale(.995)}
.multi .opt span::before{border-radius:7px}
.multi .opt input:checked + span::before{box-shadow:none;background:var(--brand);
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6L9 17l-5-5'/%3E%3C/svg%3E");
  background-size:16px;background-position:center;background-repeat:no-repeat}

/* fields */
.field{margin-bottom:16px}
.field label{display:block;font-weight:700;margin-bottom:7px;font-size:15px}
.field input{width:100%;font:inherit;color:var(--ink);background:var(--surface);border:2px solid var(--line);border-radius:14px;padding:13px 15px}
.field input:focus{outline:0;border-color:var(--brand);box-shadow:var(--ring)}
.field input[inputmode="tel"]{direction:ltr;text-align:left;letter-spacing:.04em}
.err{color:var(--danger);background:var(--danger-bg);border-radius:10px;padding:8px 12px;font-size:14px;margin:10px 0 0}
.err[hidden]{display:none}

/* actions */
.actions{display:flex;gap:10px;margin-top:22px;flex-wrap:wrap}
.btn{font:inherit;font-weight:700;border:0;border-radius:14px;padding:14px 24px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;min-height:52px}
.btn-primary{background:var(--btn);color:#fff;flex:1}
.btn-primary:hover{background:var(--brand-ink)}
.btn-ghost{background:var(--surface-2);color:var(--brand-ink)}
.btn:focus-visible{outline:0;box-shadow:var(--ring)}
.btn[disabled]{opacity:.6;cursor:progress}

/* done */
.done{text-align:center;padding:14px 4px}
.done .tick{width:78px;height:78px;border-radius:50%;background:var(--ok-bg);color:var(--ok);display:grid;place-items:center;margin:0 auto 18px}
.done h2{font-size:23px}
.done p{color:var(--muted);margin:0 auto 10px;max-width:46ch}
.sig{margin-top:18px;font-weight:700;color:var(--brand-ink)}

/* report */
.rep-head{display:flex;align-items:center;gap:18px;flex-wrap:wrap;border-bottom:1px solid var(--line);padding-bottom:20px;margin-bottom:20px}
.dial{flex:none;width:104px;height:104px;border-radius:50%;display:grid;place-items:center;position:relative;background:conic-gradient(var(--btn) var(--deg,0deg),var(--surface-2) 0)}
.dial::after{content:'';position:absolute;inset:9px;border-radius:50%;background:var(--surface)}
.dial b{position:relative;z-index:1;font-size:27px;font-weight:800;line-height:1.2}
.dial small{position:relative;z-index:1;display:block;font-size:12px;color:var(--muted);font-weight:500}
.rep-head h2{margin:0 0 4px}
.rep-head .kick{color:var(--muted);font-size:14px;margin:0 0 6px}
.rep-head .tag{color:var(--brand-ink);font-weight:700;margin:0}
.rep p{margin:0 0 12px;line-height:2}
.rep h3{font-size:17px;margin:24px 0 10px}
.chips{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 6px;padding:0;list-style:none}
.chips li{background:var(--surface-2);border-radius:11px;padding:7px 13px;font-size:14px;line-height:1.6}
.chips.good li{background:var(--ok-bg);color:var(--ok)}
.chips.work li{background:var(--brand-soft);color:var(--brand-ink)}
.coach{background:var(--surface-2);border-radius:16px;padding:16px 18px;margin:22px 0 0;text-align:right}
.coach b{display:block;color:var(--brand-ink);margin-bottom:4px}
.coach p{margin:0}
.track{margin-top:22px;border-radius:18px;padding:22px;background:linear-gradient(135deg,var(--navy),var(--navy-2));color:#fff;text-align:right}
.track .kick{font-size:13px;opacity:.75;margin:0 0 4px}
.track h3{margin:0 0 8px;font-size:22px;color:#fff}
.track p{margin:0 0 16px;opacity:.9;color:#fff}
.track .btn{background:#fff;color:var(--navy);width:100%}
.track .btn:hover{background:var(--brand-soft)}
.track-note{font-size:13px;opacity:.75;margin:12px 0 0;color:#fff;line-height:1.8}
.rep-foot{font-size:13px;color:var(--muted);margin:18px 0 0;line-height:1.9}
@media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}
.step{animation:in .3s ease}
@keyframes in{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
</style>
</head>
<body>
<header class="top"><div class="top-in">
  <a class="logo" href="{{ route('home') }}">
    <svg width="34" height="34" viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="12" fill="var(--btn)"/><circle cx="20" cy="11" r="4" fill="#fff"/><path d="M10 31l10-13 10 13" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <span>Ali<b>UP</b>Fit</span>
  </a>
  <a class="back" href="{{ route('home') }}">بازگشت به سایت</a>
</div></header>

<main>
  <div class="prog" id="prog" hidden>
    <div class="prog-top"><span id="prog-label"></span><span id="prog-count"></span></div>
    <div class="prog-bar"><div class="prog-fill" id="prog-fill"></div></div>
  </div>
  <div class="card"><div id="stage"></div></div>
</main>

<script>
const QUESTIONS = @json($questions, JSON_UNESCAPED_UNICODE);
const BASICS = @json($basics, JSON_UNESCAPED_UNICODE);
const SPORTS = @json($sports, JSON_UNESCAPED_UNICODE);

const stage = document.getElementById('stage');
const prog = document.getElementById('prog');
const fill = document.getElementById('prog-fill');
const label = document.getElementById('prog-label');
const count = document.getElementById('prog-count');
const fa = n => String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
const esc = s => String(s).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const answers = {};

/* Steps: intro, child+phone, sports, 3 background questions, 8 scored questions, done. */
const steps = [
  {kind: 'intro'},
  {kind: 'who'},
  {kind: 'sports'},
  ...Object.keys(BASICS).map(key => ({kind: 'pick', name: key, q: BASICS[key][1], opts: BASICS[key][2], group: 'اطلاعات اولیه کودک'})),
  ...QUESTIONS.map((row, i) => ({kind: 'pick', name: 'q' + i, q: row[1], opts: row[2], group: 'سؤالات ارزیابی', n: i + 1})),
];
let at = 0;

function render(){
  const s = steps[at];
  const total = steps.length - 1;
  prog.hidden = s.kind === 'intro';
  if(!prog.hidden){
    fill.style.width = (at / total * 100) + '%';
    label.textContent = s.n ? 'سؤالات ارزیابی مهارت‌های حرکتی' : 'اطلاعات اولیه کودک';
    count.textContent = s.n ? 'سؤال ' + fa(s.n) + ' از ' + fa(QUESTIONS.length) : 'گام ' + fa(at) + ' از ' + fa(total);
  }

  if(s.kind === 'intro'){
    stage.innerHTML = '<div class="step">' +
      '<span class="hero-badge">AliUPFit · همراهی هوشمند با رشد حرکتی کودکان</span>' +
      '<h1>ارزیابی اولیه مهارت‌های حرکتی کودک</h1>' +
      '<p class="lead">هر کودک مسیر رشد و یادگیری متفاوتی داره. با پاسخ به چند سؤال کوتاه، می‌تونیم شناخت اولیه‌ای از مهارت‌های حرکتی، تجربه ورزشی و میزان فعالیت فرزندتون به دست بیاریم.</p>' +
      '<p class="lead">این ارزیابی کمک می‌کنه نقاط قوت کودک و مهارت‌هایی که بهتره بیشتر روشون کار بشه رو بشناسیم.</p>' +
      '<div class="facts">' +
        '<div class="fact"><b>۳ دقیقه</b><span>زمان تکمیل</span></div>' +
        '<div class="fact"><b>۱۲ سؤال</b><span>کوتاه و ساده</span></div>' +
        '<div class="fact"><b>۳ تا ۱۲ سال</b><span>گروه سنی</span></div>' +
      '</div>' +
      '<div class="actions"><button class="btn btn-primary" data-next>شروع ارزیابی</button></div></div>';
    return;
  }

  if(s.kind === 'who'){
    stage.innerHTML = '<div class="step"><h2>بیایید با فرزندتان آشنا شویم</h2>' +
      '<p class="hint">این اطلاعات فقط برای ثبت نتیجه و تماس مربی با شما استفاده می‌شود.</p>' +
      '<div class="field"><label for="child">نام و نام خانوادگی فرزند</label>' +
      '<input id="child" name="child" autocomplete="name" maxlength="120" value="' + esc(answers.child || '') + '" placeholder="مثلاً آرش رضایی"></div>' +
      '<div class="field"><label for="phone">شماره همراه پدر یا مادر</label>' +
      '<input id="phone" name="phone" inputmode="tel" autocomplete="tel" maxlength="14" value="' + esc(answers.phone || '') + '" placeholder="09123456789"></div>' +
      '<p class="err" id="err" hidden role="alert"></p>' +
      '<div class="actions"><button class="btn btn-primary" data-next>ادامه</button>' +
      '<button class="btn btn-ghost" data-back>بازگشت</button></div></div>';
    return;
  }

  if(s.kind === 'sports'){
    stage.innerHTML = '<div class="step"><h2>کودک تا الان چه ورزش‌هایی رو تجربه کرده؟</h2>' +
      '<p class="hint">می‌توانید چند مورد را انتخاب کنید. اگر موردی نبوده، «هیچ‌کدام» را بزنید.</p>' +
      '<div class="opts multi">' + SPORTS.map((o, i) =>
        '<label class="opt"><input type="checkbox" name="sports" value="' + esc(o) + '"' +
        ((answers.sports || []).includes(o) ? ' checked' : '') + '><span>' + esc(o) + '</span></label>').join('') +
      '</div><p class="err" id="err" hidden role="alert"></p>' +
      '<div class="actions"><button class="btn btn-primary" data-next>ادامه</button>' +
      '<button class="btn btn-ghost" data-back>بازگشت</button></div></div>';
    return;
  }

  stage.innerHTML = '<div class="step"><h2>' + (s.n ? 'سؤال ' + fa(s.n) + '. ' : '') + esc(s.q) + '</h2>' +
    '<p class="hint">یک گزینه را انتخاب کنید؛ نزدیک‌ترین حالت به رفتار معمول فرزندتان.</p>' +
    '<div class="opts">' + s.opts.map((o, i) =>
      '<label class="opt"><input type="radio" name="' + s.name + '" value="' + i + '"' +
      (answers[s.name] === i ? ' checked' : '') + '><span>' + esc(o) + '</span></label>').join('') +
    '</div><p class="err" id="err" hidden role="alert"></p>' +
    '<div class="actions">' + (at === steps.length - 1
      ? '<button class="btn btn-primary" data-send>ثبت و پایان ارزیابی</button>'
      : '<button class="btn btn-primary" data-next>سؤال بعدی</button>') +
    '<button class="btn btn-ghost" data-back>بازگشت</button></div></div>';
}

function fail(msg){
  const box = document.getElementById('err');
  box.textContent = msg; box.hidden = false;
}

function collect(){
  const s = steps[at];
  if(s.kind === 'who'){
    const child = document.getElementById('child').value.trim();
    const phone = document.getElementById('phone').value
      .replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
      .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d))
      .replace(/\D/g, '');
    if(child.length < 3) return fail('لطفاً نام و نام خانوادگی فرزندتان را کامل بنویسید.'), false;
    if(!/^09\d{9}$/.test(phone)) return fail('شماره همراه باید با ۰۹ شروع شود و ۱۱ رقم باشد.'), false;
    answers.child = child; answers.phone = phone;
    return true;
  }
  if(s.kind === 'sports'){
    answers.sports = [...stage.querySelectorAll('input[name=sports]:checked')].map(i => i.value);
    if(!answers.sports.length) return fail('اگر ورزشی را تجربه نکرده، گزینه «هیچ‌کدام» را انتخاب کنید.'), false;
    return true;
  }
  if(s.kind === 'pick'){
    const hit = stage.querySelector('input[name="' + s.name + '"]:checked');
    if(!hit) return fail('لطفاً یکی از گزینه‌ها را انتخاب کنید.'), false;
    answers[s.name] = Number(hit.value);
    return true;
  }
  return true;
}

function list(title, items, tone){
  if(!items || !items.length) return '';
  return '<h3>' + title + '</h3><ul class="chips ' + tone + '">' +
    items.map(t => '<li>' + esc(t) + '</li>').join('') + '</ul>';
}

function report(r){
  return '<div class="step rep">' +
    '<div class="done" style="padding:0 0 8px"><div class="tick"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></div>' +
    '<h2 style="font-size:21px">متشکریم از همراهی شما</h2>' +
    '<p>پاسخ‌های شما ثبت شد و نتیجه برای مربی ارسال شد. گزارش اولیه فرزندتان را در ادامه می‌بینید.</p></div>' +

    '<div class="rep-head"><div class="dial" style="--deg:' + (r.score / 8 * 360) + 'deg">' +
      '<b>' + fa(r.score) + '</b><small>از ۸</small></div>' +
      '<div><p class="kick">گزارش ارزیابی اولیه مهارت‌های حرکتی فرزند شما</p>' +
      '<h2>' + esc(r.title) + '</h2><p class="tag">' + esc(r.tagline) + ' · ' + esc(r.range) + '</p></div></div>' +

    r.body.map(p => '<p>' + esc(p) + '</p>').join('') +

    list('نقاط قوت فرزند شما', r.strengths, 'good') +
    list('مهارت‌های در حال پیشرفت', r.developing, 'work') +
    list('اولویت‌های تمرینی', r.priorities, '') +

    '<div class="coach"><b>پیشنهاد مربی علی</b><p>' + esc(r.coach) + '</p></div>' +

    '<div class="track"><p class="kick">مسیر آموزشی پیشنهادی برای فرزند شما</p>' +
      '<h3>' + esc(r.track.name) + '</h3><p>' + esc(r.track.why) + '</p>' +
      '<a class="btn" target="_blank" rel="noopener" href="' + esc(r.track.url) + '">' +
      '<svg width="21" height="21" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3l-3 14.2c-.2 1-.8 1.3-1.7.8l-4.6-3.4-2.2 2.1c-.3.3-.5.5-1 .5l.3-5 9-8.1c.4-.3-.1-.5-.6-.2L7 10.6l-4.9-1.5c-1-.3-1-1 .2-1.5l19.2-7.4c.9-.3 1.6.2 1.3 1.5z"/></svg>' +
      'ثبت‌نام در مسیر ' + esc(r.track.name) + '</a>' +
      '<p class="track-note">با زدن این دکمه، پیام ثبت‌نام همراه با اطلاعات فرزندتان در تلگرام مربی آماده می‌شود؛ فقط کافی است آن را بفرستید.</p></div>' +

    '<p class="rep-foot">این گزارش یک ارزیابی اولیه بر اساس گزارش والدین است و پیشنهاد مسیر، یک راهنمای آموزشی است؛ هیچ کودکی به دلیل امتیاز پایین از دوره‌ها محروم نمی‌شود.</p>' +
    '<p class="sig" style="text-align:center">با علی‌آپ‌فیت، هر روز یک قدم به رشد و توانمندی بیشتر نزدیک‌تر می‌شیم.</p></div>';
}

async function send(button){
  button.disabled = true;
  try{
    const response = await fetch(@json(route('assessment.submit')), {
      method: 'POST',
      headers: {'Content-Type': 'application/json', 'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
      body: JSON.stringify(answers)
    });
    const result = await response.json().catch(() => ({}));
    if(!response.ok) throw new Error(result.message || 'ثبت ارزیابی انجام نشد. دوباره تلاش کنید.');
    prog.hidden = true;
    stage.innerHTML = report(result.report);
    window.scrollTo({top: 0, behavior: 'smooth'});
  }catch(error){
    button.disabled = false;
    fail(error.message || 'ارتباط با سرور برقرار نشد؛ لطفاً دوباره تلاش کنید.');
  }
}

stage.addEventListener('click', e => {
  const next = e.target.closest('[data-next]'), back = e.target.closest('[data-back]'), go = e.target.closest('[data-send]');
  if(back){ at--; render(); window.scrollTo({top: 0, behavior: 'smooth'}); return; }
  if(go){ if(collect()) send(go); return; }
  if(next){ if(collect()){ at++; render(); window.scrollTo({top: 0, behavior: 'smooth'}); } }
});
stage.addEventListener('change', e => {
  if(e.target.type === 'radio'){ const box = document.getElementById('err'); if(box) box.hidden = true; }
});
stage.addEventListener('keydown', e => {
  if(e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'checkbox'){
    e.preventDefault();
    const b = stage.querySelector('[data-next],[data-send]');
    if(b) b.click();
  }
});
render();
</script>
</body>
</html>
