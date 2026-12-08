// Beat hip-hop sederhana buatan sendiri (disintesis di peramban), hanya berbunyi bila diketuk.
(() => {
  const button = document.getElementById('beat');
  const Audio = window.AudioContext || window.webkitAudioContext;
  if (!button || !Audio) return;
  button.hidden = false;
  let context, timer, step = 0, nextTime = 0;
  const stepLength = 60 / 88 / 4;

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

  const schedule = () => {
    while (nextTime < context.currentTime + 0.15) {
      const i = step % 16;
      if (i === 0 || i === 7 || i === 10) tone(nextTime, 140, 45, 0.25, 0.5, 'sine');
      if (i === 4 || i === 12) tone(nextTime, 320, 120, 0.12, 0.25, 'triangle');
      if (i % 2 === 0) tone(nextTime, 7000, 5000, 0.04, 0.04, 'square');
      if (i === 0 || i === 8) tone(nextTime, step % 32 < 16 ? 55 : 65, 50, 0.5, 0.2, 'triangle');
      nextTime += stepLength;
      step++;
    }
  };

  const stop = () => {
    clearInterval(timer);
    timer = null;
    context?.suspend();
    button.textContent = '▶ Putar beat';
    button.setAttribute('aria-pressed', 'false');
    document.getElementById('hiphop').classList.remove('playing');
  };

  button.addEventListener('click', () => {
    if (timer) return stop();
    context = context || new Audio();
    context.resume();
    nextTime = context.currentTime + 0.05;
    step = 0;
    timer = setInterval(schedule, 40);
    button.textContent = '■ Hentikan';
    button.setAttribute('aria-pressed', 'true');
    document.getElementById('hiphop').classList.add('playing');
  });
  document.addEventListener('visibilitychange', () => { if (document.hidden && timer) stop(); });
})();
