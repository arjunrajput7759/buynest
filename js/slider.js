(function () {
  const track = document.querySelector("[data-slider-track]");
  const dotsWrap = document.querySelector("[data-slider-dots]");
  const btnPrev = document.querySelector("[data-slider-prev]");
  const btnNext = document.querySelector("[data-slider-next]");

  if (!track) return;

  const slides = function () {
    return Array.prototype.slice.call(track.querySelectorAll(".slide-card"));
  };

  let index = 0;
  let slideCount = 0;
  let autoplayId = null;

  function carouselRadius() {
    const w = window.innerWidth || 1024;
    if (w < 480) return 185;
    if (w < 720) return 240;
    if (w < 1024) return 300;
    return 360;
  }

  function startAutoplay() {
    if (autoplayId) clearInterval(autoplayId);
    autoplayId = null;
    if (slideCount > 1 && !document.hidden) {
      autoplayId = window.setInterval(function () {
        step(1);
      }, 5200);
    }
  }

  function layoutSlides() {
    const list = slides();
    slideCount = list.length;
    if (!slideCount) return;

    const radius = carouselRadius();
    const angleStep = 360 / slideCount;
    list.forEach(function (el, i) {
      el.style.transform = "rotateY(" + i * angleStep + "deg) translateZ(" + radius + "px)";
    });

    if (dotsWrap) {
      dotsWrap.innerHTML = "";
      for (let i = 0; i < slideCount; i++) {
        const b = document.createElement("button");
        b.type = "button";
        b.setAttribute("aria-label", "Go to slide " + (i + 1));
        (function (j) {
          b.addEventListener("click", function () {
            index = j;
            updateSlider();
          });
        })(i);
        dotsWrap.appendChild(b);
      }
    }
    updateSlider();
    startAutoplay();
  }

  function updateSlider() {
    if (!slideCount) return;
    const radius = carouselRadius();
    const angleStep = 360 / slideCount;
    track.style.transform = "translateZ(-" + radius + "px) rotateY(" + -index * angleStep + "deg)";
    if (dotsWrap) {
      Array.prototype.forEach.call(dotsWrap.children, function (dot, i) {
        dot.setAttribute("aria-current", i === index ? "true" : "false");
      });
    }
  }

  function step(delta) {
    if (!slideCount) return;
    index = (index + delta + slideCount) % slideCount;
    updateSlider();
  }

  if (btnPrev) btnPrev.addEventListener("click", function () { step(-1); });
  if (btnNext) btnNext.addEventListener("click", function () { step(1); });

  let startX = null;
  const stage = track.parentElement;
  if (stage) {
    stage.addEventListener("pointerdown", function (e) {
      startX = e.clientX;
    });
    stage.addEventListener("pointerup", function (e) {
      if (startX == null) return;
      const dx = e.clientX - startX;
      startX = null;
      if (dx > 40) step(-1);
      else if (dx < -40) step(1);
    });
  }

  document.addEventListener("visibilitychange", function () {
    if (document.hidden) {
      if (autoplayId) clearInterval(autoplayId);
      autoplayId = null;
    } else {
      startAutoplay();
    }
  });

  let resizeTimer;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimer);
    resizeTimer = window.setTimeout(function () {
      if (!slideCount) return;
      index = Math.min(index, slideCount - 1);
      layoutSlides();
    }, 120);
  });

  layoutSlides();
})();
