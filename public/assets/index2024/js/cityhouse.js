(function () {
  const header = document.querySelector(".l-header");
  const subnav = document.querySelector("[data-city-nav]");
  const getOffset = () => {
    const headerH = header ? header.getBoundingClientRect().height : 0;
    const subnavH = subnav ? subnav.getBoundingClientRect().height : 0;
    return headerH + subnavH;
  };

  // Sub navigation dropdown
  const drop = document.querySelector("[data-city-nav-drop]");
  if (drop) {
    const btn = drop.querySelector("[data-city-nav-drop-btn]");
    const setOpen = (open) => {
      drop.classList.toggle("_open", open);
      btn.setAttribute("aria-expanded", String(open));
    };
    if (btn) {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        setOpen(!drop.classList.contains("_open"));
      });
    }
    document.addEventListener("click", (e) => {
      if (!drop.contains(e.target)) setOpen(false);
    });
    const isDropDesktop = () => window.matchMedia("(min-width: 1024px)").matches;
    drop.addEventListener("mouseenter", () => {
      if (isDropDesktop()) setOpen(true);
    });
    drop.addEventListener("mouseleave", () => {
      if (isDropDesktop()) setOpen(false);
    });
    drop.addEventListener("focusin", () => {
      if (isDropDesktop()) setOpen(true);
    });
    drop.addEventListener("focusout", (e) => {
      if (isDropDesktop() && !drop.contains(e.relatedTarget)) setOpen(false);
    });
  }

  // Smooth anchor scroll with sticky offset
  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener("click", (e) => {
      const id = link.getAttribute("href");
      if (!id || id === "#") return;
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      if (drop) {
        drop.classList.remove("_open");
        const btn = drop.querySelector("[data-city-nav-drop-btn]");
        if (btn) btn.setAttribute("aria-expanded", "false");
      }
      const top = target.getBoundingClientRect().top + window.pageYOffset - getOffset() - 8;
      window.scrollTo({ top, behavior: "smooth" });
    });
  });

  // Subnav active state
  const navLinks = Array.from(document.querySelectorAll("[data-city-nav-link]"));
  const navSections = navLinks
    .map((link) => {
      const id = link.getAttribute("href");
      return { link, target: document.querySelector(id) };
    })
    .filter((item) => item.target);

  const dropBtn = document.querySelector("[data-city-nav-drop-btn]");
  const featuresSection = document.querySelector("#features");
  const setActiveNav = (activeLink, activeDrop = false) => {
    navLinks.forEach((link) => link.classList.toggle("_active", link === activeLink));
    if (dropBtn) dropBtn.classList.toggle("_active", activeDrop);
  };

  navLinks.forEach((link) => {
    link.addEventListener("click", () => setActiveNav(link));
  });
  if (dropBtn) {
    dropBtn.addEventListener("click", () => setActiveNav(null, true));
  }
  document.querySelectorAll(".b-city-nav__drop-link").forEach((link) => {
    link.addEventListener("click", () => setActiveNav(null, true));
  });

  let navTicking = false;
  const updateNavOnScroll = () => {
    if (navTicking) return;
    navTicking = true;
    requestAnimationFrame(() => {
      navTicking = false;
      const marker = getOffset() + 120;
      if (
        featuresSection &&
        featuresSection.getBoundingClientRect().top <= marker &&
        featuresSection.getBoundingClientRect().bottom > marker
      ) {
        setActiveNav(null, true);
        return;
      }
      let current = navSections[0];
      navSections.forEach((item) => {
        if (item.target.getBoundingClientRect().top <= marker) current = item;
      });
      if (current) setActiveNav(current.link);
    });
  };
  window.addEventListener("scroll", updateNavOnScroll, { passive: true });

  // Galleries
  document.querySelectorAll("[data-city-gallery]").forEach((gallery) => {
    const track = gallery.querySelector("[data-city-gallery-track]");
    const slides = Array.from(track ? track.children : []);
    if (!track || slides.length === 0) return;

    const currentEl = gallery.querySelector("[data-city-gallery-current]");
    const totalEl = gallery.querySelector("[data-city-gallery-total]");
    const prevBtn = gallery.querySelector("[data-city-gallery-prev]");
    const nextBtn = gallery.querySelector("[data-city-gallery-next]");
    const pad = (n) => String(n).padStart(2, "0");
    let current = 0;

    if (totalEl) totalEl.textContent = pad(slides.length);

    const setCurrent = (index) => {
      current = (index + slides.length) % slides.length;
      if (currentEl) currentEl.textContent = pad(current + 1);
    };

    const scrollToIndex = (index) => {
      const slide = slides[(index + slides.length) % slides.length];
      const left =
        slide.getBoundingClientRect().left -
        track.getBoundingClientRect().left +
        track.scrollLeft;
      track.scrollTo({ left, behavior: "smooth" });
      setCurrent(index);
    };

    if (prevBtn) prevBtn.addEventListener("click", () => scrollToIndex(current - 1));
    if (nextBtn) nextBtn.addEventListener("click", () => scrollToIndex(current + 1));

    let scrollTimer;
    track.addEventListener(
      "scroll",
      () => {
        window.clearTimeout(scrollTimer);
        scrollTimer = window.setTimeout(() => {
          const trackLeft = track.getBoundingClientRect().left;
          let closest = 0;
          let min = Infinity;
          slides.forEach((slide, index) => {
            const distance = Math.abs(slide.getBoundingClientRect().left - trackLeft);
            if (distance < min) {
              min = distance;
              closest = index;
            }
          });
          setCurrent(closest);
        }, 80);
      },
      { passive: true }
    );
  });

  // Mobile features accordion
  const features = Array.from(document.querySelectorAll("[data-city-feature]"));
  const isMobile = () => window.matchMedia("(max-width: 1023px)").matches;

  const setFeatureOpen = (feature, open) => {
    feature.classList.toggle("_open", open);
    const toggle = feature.querySelector("[data-city-feature-toggle]");
    if (toggle) toggle.setAttribute("aria-expanded", String(open));
  };

  features.forEach((feature) => {
    const toggle = feature.querySelector("[data-city-feature-toggle]");
    if (!toggle) return;
    toggle.addEventListener("click", () => {
      if (!isMobile()) return;
      const willOpen = !feature.classList.contains("_open");
      features.forEach((item) => setFeatureOpen(item, false));
      setFeatureOpen(feature, willOpen);
    });
  });

  // Desktop feature navigation
  const featureNavBtns = Array.from(document.querySelectorAll("[data-city-feature-nav]"));
  const setFeatureNavActive = (id) => {
    featureNavBtns.forEach((btn) =>
      btn.classList.toggle("_active", btn.getAttribute("data-city-feature-nav") === id)
    );
  };

  featureNavBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const id = btn.getAttribute("data-city-feature-nav");
      const target = document.getElementById(id);
      if (!target) return;
      setFeatureNavActive(id);
      const top = target.getBoundingClientRect().top + window.pageYOffset - getOffset() - 24;
      window.scrollTo({ top, behavior: "smooth" });
    });
  });

  let featureTicking = false;
  const updateFeatureNavOnScroll = () => {
    if (featureTicking || isMobile()) return;
    featureTicking = true;
    requestAnimationFrame(() => {
      featureTicking = false;
      const marker = getOffset() + 120;
      let currentId = features[0] ? features[0].id : null;
      features.forEach((feature) => {
        if (feature.getBoundingClientRect().top <= marker) currentId = feature.id;
      });
      if (currentId) setFeatureNavActive(currentId);
    });
  };
  window.addEventListener("scroll", updateFeatureNavOnScroll, { passive: true });

  // Genplan
  const mapPanel = document.querySelector("[data-city-map-panel]");
  const mapPanelClose = document.querySelector("[data-city-map-panel-close]");
  const mapPanelOpen = document.querySelector("[data-city-map-panel-open]");
  const setMapPanel = (open) => {
    if (!mapPanel) return;
    mapPanel.classList.toggle("_open", open);
  };
  if (mapPanelClose) mapPanelClose.addEventListener("click", () => setMapPanel(false));
  if (mapPanelOpen) mapPanelOpen.addEventListener("click", () => setMapPanel(true));

  document.querySelectorAll("[data-city-map-tab]").forEach((tab) => {
    tab.addEventListener("click", () => {
      document
        .querySelectorAll("[data-city-map-tab]")
        .forEach((item) => item.classList.toggle("_active", item === tab));
    });
  });

  const genplanMap = document.querySelector(".b-city-genplan__map");
  const currentHouse = (genplanMap ? genplanMap.dataset.cityCurrentHouse : "").trim();
  const cityToggle = document.querySelector("[data-city-map-cityhouses]");
  const infraToggle = document.querySelector("[data-city-map-infra]");

  const getMarkerPoint = (icon) =>
    icon.querySelector(".b-s-choose-housing__point-link, .b-s-territory-pointer");

  const syncMapMarkers = () => {
    if (!genplanMap) return;

    const showCities = Boolean(cityToggle && cityToggle.checked);
    const showInfra = Boolean(infraToggle && infraToggle.checked);

    genplanMap.querySelectorAll(".leaflet-marker-icon").forEach((icon) => {
      const point = getMarkerPoint(icon);
      if (!point) return;

      const isHouse = point.classList.contains("b-s-choose-housing__point-link");
      const isInfra = point.classList.contains("b-s-territory-pointer");
      const mod = (point.getAttribute("data-mod") || "").trim();
      const isCurrent = isHouse && currentHouse !== "" && mod === currentHouse;

      let visible = true;
      if (isCurrent) {
        visible = true;
      } else if (isHouse) {
        visible = showCities;
      } else if (isInfra) {
        visible = showInfra;
      }

      icon.style.display = visible ? "" : "none";
    });
  };

  if (cityToggle) cityToggle.addEventListener("change", syncMapMarkers);
  if (infraToggle) infraToggle.addEventListener("change", syncMapMarkers);
  setTimeout(syncMapMarkers, 0);
  window.addEventListener("load", syncMapMarkers);

  const markerPane = genplanMap ? genplanMap.querySelector(".leaflet-marker-pane") : null;
  if (markerPane && "MutationObserver" in window) {
    new MutationObserver(syncMapMarkers).observe(markerPane, { childList: true });
  }


  const formatsGrid = document.querySelector("[data-city-format-slider]");
  if (formatsGrid) {
    const formatsMq = window.matchMedia("(max-width: 1023px)");
    let formatsTimer = null;
    let formatsResumeTimer = null;
    let formatsCurrent = 0;

    const getFormatSlides = () => Array.from(formatsGrid.children);
    const getNearestFormatSlide = () => {
      const slides = getFormatSlides();
      if (!slides.length) return 0;
      const gridLeft = formatsGrid.getBoundingClientRect().left;
      let nearest = 0;
      let minDistance = Infinity;
      slides.forEach((slide, index) => {
        const distance = Math.abs(slide.getBoundingClientRect().left - gridLeft);
        if (distance < minDistance) {
          minDistance = distance;
          nearest = index;
        }
      });
      return nearest;
    };
    const scrollToFormatSlide = (index) => {
      const slides = getFormatSlides();
      if (!slides.length) return;
      const nextIndex = (index + slides.length) % slides.length;
      const slide = slides[nextIndex];
      const left =
        formatsGrid.scrollLeft +
        slide.getBoundingClientRect().left -
        formatsGrid.getBoundingClientRect().left;
      formatsGrid.scrollTo({ left, behavior: "smooth" });
      formatsCurrent = nextIndex;
    };
    const startFormatsAutoplay = () => {
      if (formatsTimer || !formatsMq.matches) return;
      formatsTimer = window.setInterval(() => {
        formatsCurrent = getNearestFormatSlide();
        scrollToFormatSlide(formatsCurrent + 1);
      }, 3000);
    };
    const stopFormatsAutoplay = () => {
      if (formatsTimer) {
        window.clearInterval(formatsTimer);
        formatsTimer = null;
      }
    };
    const syncFormatsSlider = () => {
      if (formatsMq.matches) {
        startFormatsAutoplay();
      } else {
        stopFormatsAutoplay();
        formatsGrid.scrollTo({ left: 0 });
      }
    };

    if (formatsMq.addEventListener) {
      formatsMq.addEventListener("change", syncFormatsSlider);
    } else {
      formatsMq.addListener(syncFormatsSlider);
    }

    formatsGrid.addEventListener(
      "scroll",
      () => {
        formatsCurrent = getNearestFormatSlide();
      },
      { passive: true }
    );

    ["touchstart", "pointerdown", "wheel"].forEach((eventName) => {
      formatsGrid.addEventListener(
        eventName,
        () => {
          stopFormatsAutoplay();
          window.clearTimeout(formatsResumeTimer);
          formatsResumeTimer = window.setTimeout(startFormatsAutoplay, 6000);
        },
        { passive: true }
      );
    });

    syncFormatsSlider();
  }

  window.addEventListener("load", () => {
    const priceRange = document.querySelector(
      ".b-city-filter__field._price .b-city-range"
    );
    if (!priceRange) return;
    const sliderEl = priceRange.querySelector("[data-range-slide]");
    if (!sliderEl || !sliderEl.noUiSlider) return;
    const format = (value) =>
      String(Math.round(value)).replace(/\B(?=(\d{3})+(?!\d))/g, " ");
    const first = priceRange.querySelector('[data-range="text_value_1"]');
    const second = priceRange.querySelector('[data-range="text_value_2"]');
    const initial = sliderEl.noUiSlider.get();
    if (first) first.textContent = format(initial[0]);
    if (second) second.textContent = format(initial[1]);
    sliderEl.noUiSlider.on("update", (values) => {
      if (first) first.textContent = format(values[0]);
      if (second) second.textContent = format(values[1]);
    });
  });
})();
