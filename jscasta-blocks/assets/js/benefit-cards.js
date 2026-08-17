(() => {
  const cards = Array.from(document.querySelectorAll(".jscasta-benefit-card"));

  if (!cards.length) {
    return;
  }

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const mobileViewport = window.matchMedia("(max-width: 782px), (hover: none)");
  let observer;

  const disconnect = () => {
    if (observer) {
      observer.disconnect();
      observer = undefined;
    }
  };

  const configure = () => {
    disconnect();
    cards.forEach((card) => card.classList.remove("is-in-view"));

    if (reducedMotion.matches) {
      cards.forEach((card) => card.classList.add("is-in-view"));
      return;
    }

    if (!mobileViewport.matches) {
      return;
    }

    if (!("IntersectionObserver" in window)) {
      cards.forEach((card) => card.classList.add("is-in-view"));
      return;
    }

    observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          entry.target.classList.toggle("is-in-view", entry.isIntersecting);
        });
      },
      {
        rootMargin: "-12% 0px -18%",
        threshold: 0.35,
      }
    );

    cards.forEach((card) => observer.observe(card));
  };

  reducedMotion.addEventListener?.("change", configure);
  mobileViewport.addEventListener?.("change", configure);
  configure();
})();
