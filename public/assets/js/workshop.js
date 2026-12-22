(() => {
  'use strict';
  const destinations = {
    profile: 'profile.php',
    portfolio: 'portfolio.php',
    blog: 'blog.php',
    portal: 'portal.php',
    contact: 'contact.php'
  };
  const hotspots = [...document.querySelectorAll('.hotspot')];
  let audioContext = null;
  let soundEnabled = false;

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
    } catch (_) { /* Sound is optional; navigation must still work. */ }
  }

  function navigate(key, isBikeBell = false) {
    const destination = destinations[key];
    if (!destination) return;
    if (key === 'contact' && isBikeBell) {
      ringBell();
      window.setTimeout(() => { window.location.href = destination; }, soundEnabled ? 180 : 0);
      return;
    }
    window.location.href = destination;
  }

  document.querySelectorAll('[data-menu]').forEach(control => {
    control.addEventListener('click', () => {
      const isBikeBell = control.classList.contains('hotspot') && control.dataset.menu === 'contact';
      navigate(control.dataset.menu, isBikeBell);
    });
    if (control.classList.contains('hotspot')) {
      control.addEventListener('keydown', event => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          const isBikeBell = control.dataset.menu === 'contact';
          navigate(control.dataset.menu, isBikeBell);
        }
      });
    }
  });

  const soundToggle = document.getElementById('soundToggle');
  const soundState = soundToggle?.querySelector('.sound-state');
  soundToggle?.addEventListener('click', () => {
    soundEnabled = !soundEnabled;
    soundToggle.setAttribute('aria-pressed', soundEnabled ? 'true' : 'false');
    if (soundState) soundState.textContent = soundEnabled ? 'ON' : 'OFF';
    if (!soundEnabled && audioContext) audioContext.suspend().catch(() => {});
    if (soundEnabled && audioContext && audioContext.state === 'suspended') audioContext.resume().catch(() => {});
  });

  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();
})();