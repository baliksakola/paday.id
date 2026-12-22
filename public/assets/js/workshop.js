(() => {
  'use strict';
  const menuContent = {
    profile: { number: '01 / SADEL', title: 'Profil & CV', symbol: '⌂', description: 'Kenali Dani (Dayang), guru matematika dan Wakil Kepala Sekolah Bidang Sarana Prasarana di SMKS Budi Mandiri Tanjungsari. Bagian ini akan memuat profil, pengalaman, pendidikan, dan keahlian.' },
    portfolio: { number: '02 / RANGKA', title: 'Portofolio', symbol: '▱', description: 'Kumpulan proyek website, aplikasi, eksperimen digital, dan karya yang pernah dirakit. Setiap proyek nantinya memiliki halaman detail.' },
    blog: { number: '03 / LAMPU DEPAN', title: 'Blog & Materi Matematika', symbol: '✳', description: 'Ruang berbagi materi matematika, latihan soal, catatan pembelajaran, dan tulisan tentang pendidikan serta teknologi.' },
    portal: { number: '04 / RODA', title: 'Portal Link & Aplikasi', symbol: '◎', description: 'Satu tempat untuk menemukan aplikasi, tools, portal sekolah, dan tautan penting yang dikelola atau digunakan Dayang.' },
    contact: { number: '05 / BEL', title: 'Kontak', symbol: '♧', description: 'Kanal untuk menghubungi Dayang, menyampaikan pertanyaan, atau mengajak berkolaborasi.' }
  };
  const dialog = document.getElementById('menuDialog');
  const title = document.getElementById('dialogTitle');
  const eyebrow = document.getElementById('dialogEyebrow');
  const description = document.getElementById('dialogDescription');
  const symbol = document.getElementById('dialogSymbol');
  const close = document.getElementById('dialogClose');
  const hotspots = [...document.querySelectorAll('.hotspot')];
  let audioContext = null;
  let soundEnabled = false;

  function openMenu(key) {
    const item = menuContent[key];
    if (!item || !dialog) return;
    eyebrow.textContent = item.number;
    title.textContent = item.title;
    description.textContent = item.description;
    symbol.textContent = item.symbol;
    hotspots.forEach(node => node.classList.toggle('active', node.dataset.menu === key));
    if (typeof dialog.showModal === 'function') dialog.showModal();
    else dialog.setAttribute('open', '');
  }
  document.querySelectorAll('[data-menu]').forEach(control => {
    control.addEventListener('click', () => openMenu(control.dataset.menu));
    if (control.classList.contains('hotspot')) {
      control.addEventListener('keydown', event => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          openMenu(control.dataset.menu);
        }
      });
    }
  });
  function closeDialog() {
    if (dialog && dialog.open) dialog.close();
    hotspots.forEach(node => node.classList.remove('active'));
  }
  close?.addEventListener('click', closeDialog);
  dialog?.addEventListener('click', event => {
    if (event.target === dialog) closeDialog();
  });
  dialog?.addEventListener('close', () => hotspots.forEach(node => node.classList.remove('active')));

  const soundToggle = document.getElementById('soundToggle');
  const soundState = soundToggle?.querySelector('.sound-state');
  soundToggle?.addEventListener('click', () => {
    soundEnabled = !soundEnabled;
    soundToggle.setAttribute('aria-pressed', soundEnabled ? 'true' : 'false');
    if (soundState) soundState.textContent = soundEnabled ? 'ON' : 'OFF';
    if (!soundEnabled && audioContext) audioContext.suspend().catch(() => {});
    if (soundEnabled && audioContext && audioContext.state === 'suspended') audioContext.resume().catch(() => {});
  });

  function ringBell() {
    if (!soundEnabled) return;
    try {
      const AudioCtx = window.AudioContext || window.webkitAudioContext;
      if (!AudioCtx) return;
      audioContext ||= new AudioCtx();
      if (audioContext.state === 'suspended') audioContext.resume();
      const now = audioContext.currentTime;
      [880, 1320].forEach((frequency, index) => {
        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();
        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(frequency, now);
        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.exponentialRampToValueAtTime(index ? 0.12 : 0.16, now + 0.012);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.7);
        oscillator.connect(gain);
        gain.connect(audioContext.destination);
        oscillator.start(now);
        oscillator.stop(now + 0.72);
      });
    } catch (_) { /* Audio is optional; navigation must still work. */ }
  }
  document.querySelectorAll('.hotspot[data-menu="contact"]').forEach(control => {
    control.addEventListener('click', ringBell);
  });
  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();
})();