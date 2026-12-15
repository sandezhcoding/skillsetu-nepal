document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.getElementById('toggleMotionBtn');
  const replayBtn = document.getElementById('replayDhanushBtn');

  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      const paused = document.body.classList.toggle('animations-paused');
      toggleBtn.innerHTML = paused
        ? '<i class="bi bi-play-circle me-1"></i>Resume Motion'
        : '<i class="bi bi-pause-circle me-1"></i>Pause Motion';
      toggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
    });
  }

  if (replayBtn) {
    replayBtn.addEventListener('click', function () {
      document.body.classList.remove('animations-paused');
      const animated = document.querySelectorAll('.hanuman-sky-layer, .dhanush-energy, .dhanush-arrow-group, .dhanush-trail');
      animated.forEach(el => {
        el.style.animation = 'none';
        void el.offsetWidth;
        el.style.animation = '';
      });
    });
  }
});
