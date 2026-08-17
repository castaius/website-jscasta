(() => {
  const carouselSelector = ".jscasta-client-carousel";
  const sourceSelector = ".jscasta-client-carousel__source";
  const cloneSelector = "[data-jscasta-carousel-clone]";
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  const removeIds = (element) => {
    element.removeAttribute("id");
    element.querySelectorAll("[id]").forEach((child) => child.removeAttribute("id"));
  };

  const configure = (carousel) => {
    const viewport = carousel.querySelector(".jscasta-client-carousel__viewport");
    const track = carousel.querySelector(".jscasta-client-carousel__track");
    const source = carousel.querySelector(sourceSelector);

    if (!viewport || !track || !source) {
      return;
    }

    track.querySelectorAll(cloneSelector).forEach((clone) => clone.remove());
    carousel.classList.remove("is-animated");
    track.style.removeProperty("--jscasta-client-carousel-distance");
    track.style.removeProperty("--jscasta-client-carousel-duration");

    if (reducedMotion.matches) {
      return;
    }

    const sourceWidth = source.getBoundingClientRect().width;

    if (!sourceWidth) {
      return;
    }

    const cloneCount = Math.max(2, Math.ceil(viewport.clientWidth / sourceWidth) + 1);

    for (let index = 0; index < cloneCount; index += 1) {
      const clone = source.cloneNode(true);
      clone.classList.remove("jscasta-client-carousel__source");
      clone.classList.add("jscasta-client-carousel__clone");
      clone.setAttribute("data-jscasta-carousel-clone", "");
      clone.setAttribute("aria-hidden", "true");
      clone.inert = true;
      removeIds(clone);
      clone.querySelectorAll("img").forEach((image) => image.setAttribute("alt", ""));
      track.appendChild(clone);
    }

    const duration = Math.min(44, Math.max(32, sourceWidth / 60));
    track.style.setProperty("--jscasta-client-carousel-distance", `${sourceWidth}px`);
    track.style.setProperty("--jscasta-client-carousel-duration", `${duration}s`);
    window.requestAnimationFrame(() => carousel.classList.add("is-animated"));
  };

  const initialize = () => {
    const carousels = [...document.querySelectorAll(carouselSelector)];

    if (!carousels.length) {
      return;
    }

    let resizeFrame;
    const refresh = () => {
      window.cancelAnimationFrame(resizeFrame);
      resizeFrame = window.requestAnimationFrame(() => {
        carousels.forEach(configure);
      });
    };

    carousels.forEach(configure);

    if ("ResizeObserver" in window) {
      const observer = new ResizeObserver(refresh);
      carousels.forEach((carousel) => observer.observe(carousel));
    } else {
      window.addEventListener("resize", refresh, { passive: true });
    }

    if (document.fonts?.ready) {
      document.fonts.ready.then(refresh);
    }

    if (typeof reducedMotion.addEventListener === "function") {
      reducedMotion.addEventListener("change", refresh);
    } else {
      reducedMotion.addListener(refresh);
    }
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initialize, { once: true });
  } else {
    initialize();
  }
})();
