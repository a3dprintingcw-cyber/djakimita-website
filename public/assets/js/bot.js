// Dj'aki mi ta! helper bot (free, no AI): a chat bubble with the cactus mascot, buttons and a search box.
// Answers come from /bot.php. Loaded on every public page (layout.php and the countdown page).
(function () {
  if (window.__djkBot) return;
  window.__djkBot = true;
  var lang = (document.documentElement.getAttribute('lang') || 'en').slice(0, 3).replace(/[^a-z]/g, '');
  if (['en', 'nl', 'pap'].indexOf(lang) < 0) lang = 'en';
  var W = null, open = false;

  var css = '' +
    // Kadi himself (cut out, no background) stands in the corner, coming up from the bottom edge
    '#djk-bot-btn{position:fixed;right:10px;bottom:0;z-index:80;width:auto;height:128px;padding:0;border:0;background:none;cursor:pointer;' +
    'filter:drop-shadow(0 6px 14px rgba(0,0,0,.35));transform-origin:50% 100%;transition:transform .2s;animation:djkPeek .6s ease-out}' +
    '#djk-bot-btn img{height:100%;width:auto;display:block}' +
    '#djk-bot-btn:hover{transform:rotate(-4deg) scale(1.05)}#djk-bot-btn:active{transform:scale(.96)}' +
    '#djk-bot-btn.open{transform:translateY(18px) scale(.9)}' +
    '@keyframes djkPeek{from{transform:translateY(100%)}to{transform:translateY(0)}}' +
    '@keyframes djkWave{0%,100%{transform:rotate(0)}25%{transform:rotate(-6deg)}75%{transform:rotate(5deg)}}' +
    '#djk-bot-btn.wave{animation:djkWave .9s ease-in-out 2}' +
    '#djk-bot-tip{position:fixed;right:118px;bottom:84px;z-index:80;background:#fff;color:#12301a;font:600 14px/1.3 system-ui,sans-serif;padding:10px 14px;border-radius:14px 14px 4px 14px;box-shadow:0 6px 20px rgba(0,0,0,.18);cursor:pointer}' +
    '#djk-bot{position:fixed;right:18px;bottom:138px;z-index:81;width:370px;max-width:calc(100vw - 24px);height:560px;max-height:calc(100vh - 120px);background:#f6f8f3;border-radius:22px;' +
    'box-shadow:0 18px 50px rgba(0,0,0,.3);display:none;flex-direction:column;overflow:hidden;font:15px/1.45 system-ui,-apple-system,sans-serif;color:#1d2b20}' +
    '#djk-bot.on{display:flex}' +
    '#djk-bot .hd{display:flex;align-items:center;gap:10px;padding:12px 14px;background:linear-gradient(135deg,#123d16,#2f8f3a);color:#fff}' +
    '#djk-bot .hd img{width:42px;height:42px;border-radius:50%;border:2px solid #fff;object-fit:cover}' +
    '#djk-bot .hd b{display:block;font-size:15.5px}#djk-bot .hd small{opacity:.85;font-size:12.5px}' +
    '#djk-bot .hd button{margin-left:auto;background:none;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer;padding:4px 8px}' +
    '#djk-bot .msgs{flex:1;overflow-y:auto;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;padding:14px 12px;display:flex;flex-direction:column;gap:10px}' +
    '#djk-bot .row{display:flex;gap:8px;align-items:flex-end}#djk-bot .row.me{justify-content:flex-end}' +
    '#djk-bot .av{width:30px;height:30px;border-radius:50%;object-fit:cover;flex:none}' +
    '#djk-bot .bub{background:#fff;border-radius:16px 16px 16px 4px;padding:10px 12px;max-width:86%;box-shadow:0 1px 3px rgba(0,0,0,.08);white-space:pre-line}' +
    '#djk-bot .me .bub{background:#2f8f3a;color:#fff;border-radius:16px 16px 4px 16px}' +
    '#djk-bot .bub b.t{display:block;margin-bottom:4px;color:#12301a}' +
    '#djk-bot .hello{width:100%;border-radius:14px;margin-bottom:8px;display:block}' +
    '#djk-bot .chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}' +
    '#djk-bot .chips button,#djk-bot .chips a{font:600 13.5px system-ui,sans-serif;border:1.5px solid #2f8f3a;color:#1c5a1d;background:#fff;border-radius:999px;padding:6px 11px;cursor:pointer;text-decoration:none}' +
    '#djk-bot .chips a.go{background:#2f8f3a;color:#fff}' +
    '#djk-bot .pc{display:flex;gap:8px;align-items:center;background:#f6f8f3;border-radius:12px;padding:6px;margin-top:6px;text-decoration:none;color:inherit}' +
    '#djk-bot .pc img{width:46px;height:46px;border-radius:9px;object-fit:cover;background:#dfe8da}' +
    '#djk-bot .pc span{font-weight:600;font-size:14px}#djk-bot .pc em{display:block;font-style:normal;color:#9a6c00;font-size:12.5px;font-weight:700}' +
    '#djk-bot form{display:flex;gap:8px;padding:10px;background:#fff;border-top:1px solid #e3e9de}' +
    '#djk-bot input{flex:1;border:1.5px solid #cfdcc9;border-radius:999px;padding:10px 14px;font:16px system-ui,sans-serif;outline:none}' +
    'html.djk-bot-lock,html.djk-bot-lock body{overflow:hidden!important;overscroll-behavior:none}' +
    '#djk-bot{overscroll-behavior:contain}' +
    '#djk-bot input:focus{border-color:#2f8f3a}' +
    '#djk-bot form button{border:0;background:#2f8f3a;color:#fff;border-radius:999px;width:44px;font-size:18px;cursor:pointer}' +
    '#djk-bot .dots{display:inline-block;letter-spacing:2px;color:#8a978c}' +
    '@media (max-width:480px){#djk-bot-btn{height:104px;right:4px}#djk-bot{right:8px;left:8px;width:auto;bottom:108px;height:calc(100vh - 128px)}#djk-bot-tip{right:96px;bottom:66px}}';
  var st = document.createElement('style'); st.textContent = css; document.head.appendChild(st);

  var btn = document.createElement('button');
  btn.id = 'djk-bot-btn'; btn.type = 'button'; btn.setAttribute('aria-label', 'Kadi, the Dj\'aki mi ta! helper');
  btn.innerHTML = '<picture><source srcset="/assets/img/bot/kadi.webp" type="image/webp"><img src="/assets/img/bot/kadi.png" alt=""></picture>';
  setTimeout(function () { if (!open) { btn.classList.add('wave'); setTimeout(function () { btn.classList.remove('wave'); }, 2000); } }, 2600);
  document.body.appendChild(btn);

  var tip = null;
  try {
    if (!sessionStorage.getItem('djk_bot_tip')) {
      tip = document.createElement('div'); tip.id = 'djk-bot-tip';
      tip.textContent = { en: 'Questions? Ask Kadi! 🌵', nl: 'Vragen? Vraag het Kadi! 🌵', pap: 'Pregunta? Puntra Kadi! 🌵' }[lang];
      setTimeout(function () { if (tip && !open) document.body.appendChild(tip); }, 2500);
      tip.onclick = toggle;
    }
  } catch (e) {}

  var box = document.createElement('div'); box.id = 'djk-bot'; box.setAttribute('role', 'dialog');
  box.innerHTML = '<div class="hd"><img src="/assets/img/bot/face.jpg" alt="Kadi"><div><b></b><small></small></div><button type="button" aria-label="Close">×</button></div>' +
    '<div class="msgs" aria-live="polite"></div><form><input type="text" maxlength="120" autocomplete="off"><button type="submit" aria-label="Send">➤</button></form>';
  document.body.appendChild(box);
  var msgs = box.querySelector('.msgs'), input = box.querySelector('input');
  box.querySelector('.hd button').onclick = toggle;
  btn.onclick = toggle;

  function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }
  function scroll() { msgs.scrollTop = msgs.scrollHeight; }

  function botRow(html) {
    var r = document.createElement('div'); r.className = 'row';
    r.innerHTML = '<img class="av" src="/assets/img/bot/face.jpg" alt=""><div class="bub">' + html + '</div>';
    msgs.appendChild(r); scroll(); return r;
  }
  function meRow(text) {
    var r = document.createElement('div'); r.className = 'row me';
    r.innerHTML = '<div class="bub">' + esc(text) + '</div>'; msgs.appendChild(r); scroll();
  }
  function topics() {
    return '<div class="chips">' +
      [['prices', W.prices], ['how', W.how], ['partners', W.partners], ['family', W.family], ['points', W.points], ['more', W.more]]
        .map(function (t) { return '<button type="button" data-t="' + t[0] + '">' + esc(t[1]) + '</button>'; }).join('') + '</div>';
  }
  function cardHtml(c) {
    var h = '';
    if (c.title) h += '<b class="t">' + esc(c.title) + '</b>';
    if (c.text) h += esc(c.text);
    (c.partners || []).forEach(function (p) {
      h += '<a class="pc" href="' + esc(p.url) + '"><img src="' + esc(p.img) + '" alt="" loading="lazy"><span>' + esc(p.name) + (p.deal ? '<em>' + esc(p.deal) + '</em>' : '') + '</span></a>';
    });
    var chips = (c.chips || []).map(function (x) {
      return '<button type="button"' + (x.t ? ' data-t="' + esc(x.t) + '"' : ' data-q="' + esc(x.q) + '"') + '>' + esc(x.label) + '</button>';
    }).join('');
    var links = (c.links || []).map(function (l) { return '<a class="go" href="' + esc(l[1]) + '">' + esc(l[0]) + '</a>'; }).join('');
    if (chips || links) h += '<div class="chips">' + chips + links + '</div>';
    return h;
  }
  function ask(t, q, label) {
    if (label) meRow(label);
    var wait = botRow('<span class="dots">● ● ●</span>');
    fetch('/bot.php?lang=' + lang + (t ? '&t=' + encodeURIComponent(t) : '') + (q ? '&q=' + encodeURIComponent(q) : ''), { credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        wait.remove();
        var cards = (d && d.cards) || [];
        if (!cards.length) cards = [{ text: W.nothing, links: [[W.contact, '/contact.php']] }];
        cards.forEach(function (c) { botRow(cardHtml(c)); });
        botRow('<b class="t">' + esc(W.topics) + '</b>' + topics());
      })
      .catch(function () { wait.remove(); botRow(esc(W.nothing)); });
  }
  msgs.addEventListener('click', function (e) {
    var b = e.target.closest('button[data-t],button[data-q]');
    if (!b) return;
    ask(b.getAttribute('data-t') || '', b.getAttribute('data-q') || '', b.textContent);
  });
  box.querySelector('form').addEventListener('submit', function (e) {
    e.preventDefault();
    var q = input.value.trim(); if (!q) return;
    input.value = ''; ask('', q, q);
  });

  function start() {
    box.querySelector('.hd b').textContent = W.title;
    box.querySelector('.hd small').textContent = W.online;
    input.placeholder = W.search;
    botRow('<img class="hello" src="/assets/img/bot/hello.jpg?v=2" alt="Kadi">' + esc(W.hello) + topics());
  }
  // While Kadi is open on a phone, the page behind stays where it is
  var lockY = 0, small = function () { return window.matchMedia('(max-width: 640px)').matches; };
  function lockPage(on) {
    var b = document.body, h = document.documentElement;
    if (on && small()) {
      lockY = window.scrollY || 0;
      h.classList.add('djk-bot-lock');
      b.style.position = 'fixed'; b.style.top = -lockY + 'px'; b.style.left = '0'; b.style.right = '0'; b.style.width = '100%';
    } else if (!on && h.classList.contains('djk-bot-lock')) {
      h.classList.remove('djk-bot-lock');
      b.style.position = ''; b.style.top = ''; b.style.left = ''; b.style.right = ''; b.style.width = '';
      var hs = h.style.scrollBehavior; h.style.scrollBehavior = 'auto'; window.scrollTo(0, lockY); h.style.scrollBehavior = hs;
    }
  }
  // Touch moves outside the chat list don't scroll the page either
  box.addEventListener('touchmove', function (e) { if (!e.target.closest('.msgs')) e.preventDefault(); }, { passive: false });
  function toggle() {
    open = !open;
    box.classList.toggle('on', open);
    btn.classList.toggle('open', open);
    lockPage(open);
    if (tip) { tip.remove(); tip = null; try { sessionStorage.setItem('djk_bot_tip', '1'); } catch (e) {} }
    if (open && !W) {
      fetch('/bot.php?t=hello&lang=' + lang, { credentials: 'same-origin' }).then(function (r) { return r.json(); })
        .then(function (d) { W = d.words; start(); if (!small()) input.focus(); })
        .catch(function () { W = { title: 'Kadi', online: '', search: '', hello: 'Bon bini!', nothing: 'Please send us a message.', contact: 'Contact', topics: '', prices: 'Prices', how: 'How?', partners: 'Partners', family: 'Accounts', points: 'Points', more: 'More' }; start(); });
    } else if (open && !small()) { input.focus(); }
  }
})();
