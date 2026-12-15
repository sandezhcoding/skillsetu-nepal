document.addEventListener('DOMContentLoaded', function () {
  // Live slider readout updates on Student Skills page
  document.querySelectorAll('.skill-range-input').forEach(function (slider) {
    const out = document.getElementById(slider.dataset.outputId);
    if (out) {
      slider.addEventListener('input', function () {
        out.textContent = slider.value + '%';
      });
    }
  });
});
