// Kamar piksel: ketuk benda untuk membuka cerita. Soal singkat dan pad beat ada di dalamnya.
(() => {
  document.documentElement.classList.add('on');
  const dialogs = [...document.querySelectorAll('dialog')];
  document.querySelectorAll('[data-open]').forEach((button) => button.addEventListener('click', () => {
    document.getElementById(button.dataset.open).showModal();
  }));
  // Benda SVG juga bisa dibuka lewat keyboard.
  document.querySelectorAll('.iso [tabindex]').forEach((g) => g.addEventListener('keydown', (event) => {
    if (event.key !== 'Enter' && event.key !== ' ') return;
    event.preventDefault();
    g.dispatchEvent(new MouseEvent('click'));
  }));
  // HP: mulai dari tengah kamar; tombol untuk melihat seluruhnya sekaligus.
  const room = document.querySelector('.room'), pan = room.querySelector('.pan'), zoom = room.querySelector('.zoom');
  const center = () => { pan.scrollLeft = (pan.scrollWidth - pan.clientWidth) / 2; };
  zoom.hidden = false;
  zoom.addEventListener('click', () => {
    const whole = room.classList.toggle('whole');
    zoom.textContent = whole ? 'Perbesar' : 'Lihat semuanya';
    center();
  });
  center();
  addEventListener('resize', center);
  // Pindah tempat: Kamar, Kelas, Teras.
  const areas = room.querySelector('.areas'), scenes = [...pan.querySelectorAll('.iso')];
  areas.hidden = false;
  areas.querySelectorAll('[data-go]').forEach((button) => button.addEventListener('click', () => {
    scenes.forEach((scene) => scene.toggleAttribute('hidden', scene.dataset.area !== button.dataset.go));
    areas.querySelectorAll('[data-go]').forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
    center();
  }));
  // Penghitung kenalan: berapa cerita yang sudah dibuka pengunjung.
  const total = dialogs.length, counter = document.getElementById('found');
  let found = new Set();
  try { found = new Set(JSON.parse(localStorage.getItem('pd-found') || '[]').filter((id) => document.getElementById(id))); } catch (x) {}
  const showFound = () => { counter.textContent = found.size >= total ? '★ Sudah kenal semua!' : `Kenalan ${found.size}/${total}`; };
  document.querySelectorAll('[data-open]').forEach((button) => button.addEventListener('click', () => {
    found.add(button.dataset.open); showFound();
    try { localStorage.setItem('pd-found', JSON.stringify([...found])); } catch (x) {}
  }));
  showFound();
  const lamp = document.getElementById('lamp');
  lamp.addEventListener('click', () => {
    const off = document.documentElement.classList.toggle('hush');
    document.body.classList.toggle('hush', off);
    lamp.setAttribute('aria-pressed', String(off));
    document.querySelector('.hint').textContent = off ? 'Mode hening. Ketuk lampu untuk menyalakan.' : 'Geser dan ketuk benda. Ketuk lampu untuk mode hening.';
  });
  dialogs.forEach((d) => d.addEventListener('click', (event) => {
    if (event.target === d || event.target.closest('[data-close]')) d.close();
  }));
  if (innerWidth <= 700) document.querySelector('.hint').textContent = 'Geser dan ketuk benda. Ketuk lampu untuk mode hening.';
  // Jendela mengikuti siang atau malam di tempat pengunjung.
  const hour = new Date().getHours();
  if (hour >= 6 && hour < 18) document.documentElement.classList.add('day');

  // Soal hitung singkat.
  let key, streak = 0;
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
    if (Number(value) === key) { out.textContent = 'Benar! Satu lagi?'; streak++; ask(); }
    else { out.textContent = 'Belum tepat. Pelan-pelan, kalikan dulu.'; streak = 0; }
    document.getElementById('streak').textContent = streak > 1 ? `Benar beruntun: ${streak}` : '';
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
    if (!document.getElementById('d-radio').open || event.repeat || event.ctrlKey || event.metaKey || event.altKey || event.target.tagName === 'INPUT') return;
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
  const stop = () => { clearInterval(timer); timer = null; document.body.classList.remove('playing'); loop.textContent = '▶ Putar beat'; loop.setAttribute('aria-pressed', 'false'); };
  loop.addEventListener('click', () => {
    if (timer) return stop();
    ready(); nextTime = context.currentTime + 0.05; step = 0; timer = setInterval(schedule, 40); document.body.classList.add('playing');
    loop.textContent = '■ Hentikan'; loop.setAttribute('aria-pressed', 'true');
  });
  document.addEventListener('visibilitychange', () => { if (document.hidden && timer) stop(); });
})();
