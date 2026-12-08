// Dunia piksel yang bergerak mengikuti guliran, plus soal singkat dan pad beat.
(() => {
  document.documentElement.classList.add('on');
  const canvas = document.getElementById('world');
  const g = canvas.getContext('2d');
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const stops = [...document.querySelectorAll('.stop')];
  const links = [...document.querySelectorAll('.route a')];
  let W, H, scale, pos = 0, shown = 0, travelled = 0, lastY = scrollY;

  const resize = () => {
    // Ukuran mengikuti kotak kanvas: layar penuh di laptop, bagian atas di HP.
    const cw = canvas.clientWidth, ch = canvas.clientHeight;
    scale = Math.max(2, Math.floor(Math.min(cw / 130, ch / (innerWidth <= 700 ? 85 : 170))));
    W = canvas.width = Math.ceil(cw / scale);
    H = canvas.height = Math.ceil(ch / scale);
  };
  const box = (x, y, w, h, c) => { g.fillStyle = c; g.fillRect(Math.round(x), Math.round(y), w, h); };
  const mix = (a, b, t) => 'rgb(' + a.map((v, i) => Math.round(v + (b[i] - v) * t)) + ')';
  // Warna langit tiap pos: pagi, siang, sore, senja, malam.
  const skies = [[255,170,140],[110,190,255],[90,160,240],[255,130,100],[90,60,140],[16,14,48]];

  const wheel = (x, y, a) => {
    for (let i = 0; i < 16; i++) box(x + Math.cos(i / 16 * 6.283) * 6, y + Math.sin(i / 16 * 6.283) * 6, 2, 2, '#14102b');
    box(x + Math.cos(a) * 3, y + Math.sin(a) * 3, 2, 2, '#fff'); box(x - Math.cos(a) * 3, y - Math.sin(a) * 3, 2, 2, '#fff');
  };
  const rider = (x, y, a) => {
    wheel(x, y, a); wheel(x + 20, y, a);
    for (let i = 0; i < 9; i++) { box(x + i, y - i, 2, 2, '#ff7aa2'); box(x + 20 - i, y - i, 2, 2, '#ff7aa2'); }
    box(x + 8, y - 9, 6, 2, '#ff7aa2');
    const leg = Math.round(Math.sin(a) * 2);
    box(x + 8, y - 12, 7, 3, '#25316b'); box(x + 12, y - 10 + leg, 3, 8, '#25316b');
    box(x + 7, y - 21, 7, 10, '#397cff'); box(x + 13, y - 18, 7, 3, '#397cff');
    box(x + 9, y - 28, 7, 7, '#f2c09a'); box(x + 8, y - 30, 9, 3, '#14102b'); box(x + 8, y - 28, 3, 5, '#ffd866');
  };

  // Bangunan khas tiap pos; x adalah posisi di layar, y garis tanah.
  const scenes = [
    (x, y) => { box(x, y - 30, 3, 30, '#6b4a3a'); box(x - 12, y - 42, 27, 12, '#ffd866'); box(x - 8, y - 37, 19, 2, '#14102b'); },
    (x, y) => { box(x - 26, y - 46, 52, 36, '#8a5a3a'); box(x - 23, y - 43, 46, 30, '#1f5c45'); box(x - 18, y - 10, 3, 10, '#8a5a3a'); box(x + 15, y - 10, 3, 10, '#8a5a3a');
      g.fillStyle = '#e8fff0'; g.font = '8px monospace'; g.fillText('a²+b²', x - 18, y - 32); g.fillText('π≈3,14', x - 16, y - 20); },
    (x, y, t) => { box(x - 24, y - 22, 48, 22, '#3a3360'); box(x - 19, y - 17, 12, 12, '#ff7aa2'); box(x + 7, y - 17, 12, 12, '#ff7aa2'); box(x - 15, y - 13, 4, 4, '#14102b'); box(x + 11, y - 13, 4, 4, '#14102b'); box(x - 14, y - 28, 28, 3, '#3a3360');
      for (let i = 0; i < 3; i++) { const up = (t / 60 + i * 13) % 30; box(x - 14 + i * 13, y - 34 - up, 3, 3, '#fff'); box(x - 12 + i * 13, y - 40 - up, 1, 7, '#fff'); } },
    (x, y) => { for (let i = -2; i <= 2; i++) { const h = 24 + (i & 1) * 10; box(x + i * 17, y - 10, 3, 10, '#6b4a3a'); for (let k = 0; k < h; k += 4) box(x + i * 17 - 7 + k / 6, y - 10 - k - 4, 17 - Math.round(k / 3), 4, '#2f8f5b'); } },
    (x, y) => { box(x - 24, y - 48, 48, 48, '#6b4a3a'); const c = ['#ff7aa2', '#8be9fd', '#ffd866', '#7ee787', '#b49cff'];
      for (let r = 0; r < 3; r++) for (let i = 0; i < 10; i++) box(x - 21 + i * 4.3, y - 44 + r * 15 + (i * 7 + r) % 3, 3, 11 - (i * 7 + r) % 3, c[(i + r * 2) % 5]); },
    (x, y) => { box(x - 22, y - 30, 44, 30, '#4a3a70'); for (let k = 0; k < 14; k++) box(x - 27 + k * 2, y - 31 - k, 54 - k * 4, 1, '#ff7aa2'); box(x - 15, y - 22, 12, 11, '#ffd866'); box(x - 10, y - 22, 2, 11, '#4a3a70'); box(x + 5, y - 18, 10, 18, '#2b2455'); }
  ];

  const draw = (t) => {
    // Posisi dihaluskan supaya kayuhan terasa mengalir.
    shown += (pos - shown) * (calm ? 1 : 0.08);
    const i = Math.min(4, Math.floor(shown)), f = Math.min(1, shown - i);
    box(0, 0, W, H, mix(skies[i], skies[i + 1], f));
    const night = Math.max(0, (shown - 3) / 2);
    g.globalAlpha = night;
    for (let s = 0; s < 70; s++) box((s * 47) % W, (s * 29) % (H * 0.6), 1, 1, '#fff');
    g.globalAlpha = 1;
    box(W * 0.75, H * 0.12 + shown * H * 0.07, 14, 14, night > 0.4 ? '#e8e6ff' : '#fff2a8');
    const ground = H - 24, run = shown * W * 1.6;
    for (const [speed, base, amp, color] of [[0.15, 40, 18, '#0003'], [0.4, 20, 12, '#0005']])
      for (let x = 0; x < W; x += 4) { const h = base + Math.round((Math.sin((x + run * speed) / 31) + Math.sin((x + run * speed) / 13) / 2) * amp / 2); box(x, ground - h, 4, h, color); }
    scenes.forEach((scene, n) => { const x = W * 0.74 + (n - shown) * W * 1.6; if (x > -60 && x < W + 60) scene(x, ground, calm ? 0 : t); });
    box(0, ground, W, 4, '#7ee787'); box(0, ground + 4, W, 20, '#2b2455');
    for (let x = -(run % 24); x < W; x += 24) box(x, ground + 13, 12, 2, '#ffd866');
    rider(Math.round(W * 0.2), ground - 7, run / 7);
    if (!calm) requestAnimationFrame(draw);
  };

  const update = () => {
    let n = 0;
    while (n < stops.length - 1 && scrollY >= stops[n + 1].offsetTop) n++;
    const next = stops[n + 1];
    pos = next ? n + (scrollY - stops[n].offsetTop) / (next.offsetTop - stops[n].offsetTop) : n;
    if (scrollY + innerHeight >= document.documentElement.scrollHeight - 2) pos = stops.length - 1;
    links.forEach((a, k) => a.classList.toggle('on', k === Math.round(pos)));
    travelled += Math.abs(scrollY - lastY); lastY = scrollY;
    document.getElementById('distance').textContent = (travelled / 2000).toFixed(1).replace('.', ',');
    if (calm) requestAnimationFrame(draw);
  };
  addEventListener('scroll', update, { passive: true });
  addEventListener('resize', () => { resize(); update(); });
  resize(); update(); shown = pos; requestAnimationFrame(draw);

  // Soal hitung singkat.
  let key;
  const rand = (a, b) => a + Math.floor(Math.random() * (b - a + 1));
  const ask = () => {
    const a = rand(3, 12), b = rand(3, 12), c = rand(2, 20);
    key = a * b + c;
    document.getElementById('question').textContent = `${a} × ${b} + ${c} = ?`;
    document.getElementById('answer').value = '';
  };
  document.getElementById('quiz').addEventListener('submit', (event) => {
    event.preventDefault();
    const value = document.getElementById('answer').value.trim(), out = document.getElementById('result');
    if (value === '') return;
    if (Number(value) === key) { out.textContent = 'Benar! Satu lagi?'; ask(); }
    else out.textContent = 'Belum tepat. Pelan-pelan, kalikan dulu.';
  });
  ask();

  // Pad beat: bunyi disintesis di peramban, hanya setelah diketuk.
  const Audio = window.AudioContext || window.webkitAudioContext;
  const loop = document.getElementById('loop');
  if (!Audio) { loop.hidden = true; document.querySelector('.pads').hidden = true; return; }
  let context, timer, step = 0, nextTime = 0;
  const stepLength = 60 / 88 / 4;
  const ready = () => { context = context || new Audio(); context.resume(); };
  const tone = (time, from, to, length, volume, type) => {
    const osc = context.createOscillator();
    const gain = context.createGain();
    osc.type = type;
    osc.frequency.setValueAtTime(from, time);
    osc.frequency.exponentialRampToValueAtTime(to, time + length);
    gain.gain.setValueAtTime(volume, time);
    gain.gain.exponentialRampToValueAtTime(0.001, time + length);
    osc.connect(gain).connect(context.destination);
    osc.start(time);
    osc.stop(time + length);
  };

  const sounds = {
    kick: (at) => tone(at, 140, 45, 0.25, 0.5, 'sine'),
    snare: (at) => tone(at, 320, 120, 0.12, 0.25, 'triangle'),
    hat: (at) => tone(at, 7000, 5000, 0.04, 0.05, 'square'),
    bass: (at) => tone(at, 65, 50, 0.5, 0.25, 'triangle'),
  };
  const hit = (button) => {
    ready(); sounds[button.dataset.pad](context.currentTime);
    button.classList.add('hit'); setTimeout(() => button.classList.remove('hit'), 120);
  };
  const pads = [...document.querySelectorAll('[data-pad]')];
  pads.forEach((b) => b.addEventListener('click', () => hit(b)));
  addEventListener('keydown', (event) => {
    if (event.repeat || event.ctrlKey || event.metaKey || event.altKey || event.target.tagName === 'INPUT') return;
    const n = 'asdf'.indexOf(event.key.toLowerCase());
    if (event.key.length === 1 && n >= 0) hit(pads[n]);
  });
  const schedule = () => {
    while (nextTime < context.currentTime + 0.15) {
      const i = step % 16;
      if (i === 0 || i === 7 || i === 10) sounds.kick(nextTime);
      if (i === 4 || i === 12) sounds.snare(nextTime);
      if (i % 2 === 0) sounds.hat(nextTime);
      if (i === 0 || i === 8) sounds.bass(nextTime);
      nextTime += stepLength; step++;
    }
  };
  const stop = () => { clearInterval(timer); timer = null; loop.textContent = '▶ Putar beat'; loop.setAttribute('aria-pressed', 'false'); };
  loop.addEventListener('click', () => {
    if (timer) return stop();
    ready(); nextTime = context.currentTime + 0.05; step = 0; timer = setInterval(schedule, 40);
    loop.textContent = '■ Hentikan'; loop.setAttribute('aria-pressed', 'true');
  });
  document.addEventListener('visibilitychange', () => { if (document.hidden && timer) stop(); });
})();
