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

  const mapRoot = document.querySelector(".b-city-genplan__map");
  const mapCanvas = document.querySelector("[data-city-map-canvas]");
  const mapInner = document.querySelector("#map-inner");
  const mapPlan = document.querySelector("[data-city-map-plan]");
  const mapPlanEl = document.querySelector("[data-city-map-plan-map]");
  const mapPlanBack = document.querySelector("[data-city-plan-back]");
  let mapScale = 1;
  const setMapScale = (next) => {
    if (!mapCanvas) return;
    mapScale = Math.min(1.6, Math.max(1, next));
    mapCanvas.style.transform = `scale(${mapScale})`;
  };

  let cityPlanLeaflet = null;
  let cityPlanReset = null;
  let cityPlanResize = null;
  const initCityPlanMap = () => {
    if (cityPlanLeaflet || !mapPlanEl || !window.L) return;
    const imgPath = mapPlanEl.getAttribute("data-img-path") || "img/original/map";
    const layer = L.tileLayer(`${imgPath}/{z}/{x}x{y}.jpg?v=${window.TILE_VERSION || ""}`, {
      minZoom: 3,
      maxZoom: 7,
      attribution: "",
      touchZoom: false,
      doubleClickZoom: false,
      tms: false,
    });
    let tooltipL = null;
    let cityPlanMap = null;
    let cityPlanPointsLayer = null;
    let cityPlanTippy = [];
    const destroyPlanTippy = () => {
      cityPlanTippy.forEach((instance) => instance && instance.destroy());
      cityPlanTippy = [];
    };
    const initPlanTippy = () => {
      if (!mapPlanEl || !window.client || !window.client.initTippyPointsMap) return;
      window.client.initTippyPointsMap(mapPlanEl);
      cityPlanTippy = Array.from(mapPlanEl.querySelectorAll("[data-point-map]"))
        .map((el) => el._tippy)
        .filter(Boolean);
    };
    const showQuarterPoints = (quarterId) => {
      if (!cityPlanMap) return;
      destroyPlanTippy();
      if (cityPlanPointsLayer) {
        cityPlanMap.removeLayer(cityPlanPointsLayer);
        cityPlanPointsLayer = null;
      }
      const points = (window.pointsData || []).filter(
        (point) => Number(point.quarter_id) === Number(quarterId),
      );
      if (!points.length) return;
      cityPlanPointsLayer = L.layerGroup(
        points.map((point) => {
          const icon = L.divIcon({
            iconSize: [56, 56],
            iconAnchor: [34, 34],
            html: point.html,
          });
          return L.marker(point.coordinates, { icon });
        }),
      ).addTo(cityPlanMap);
      initPlanTippy();
    };
    const showPlanTooltip = (e) => {
      const props = e.target.feature.properties || {};
      const { name, caption, image_url } = props;
      const { min_price, houses_count, parkings_count } = props.summary || {};
      const isSoldOut = Number(houses_count) === 0 && Number(parkings_count) === 0;

      tooltipL = L.tooltip({
        permanent: true,
        direction: "top",
        opacity: 1,
        arrow: false,
      })
        .setContent(
          `<div class="b-tooltip-plan">
            <div class="b-tooltip-plan__left">
              ${!caption ? "" : `<span class="b-tooltip-plan__caption">${caption.replace(/^./, caption[0].toUpperCase())}</span>`}
              <span class="b-title-5 b-tooltip-plan__mod">${name ? name.replace(/^./, name[0].toUpperCase()) : ""}</span>
              ${
                isSoldOut
                  ? `<span class="b-tooltip-plan__sold">Продано</span>`
                  : `<div class="b-tooltip-plan__wrap">
                      <span class="b-tooltip-plan__label">В продаже:</span>
                      ${min_price != null && Number(min_price) > 0 ? `<span class="b-tooltip-plan__price">от ${Number(min_price).toLocaleString("ru-RU")}$</span>` : ""}
                      <div class="b-tooltip-plan__grid">
                        <div class="b-tooltip-plan__item">
                          <span class="b-tooltip-plan__item-name">Дома</span>
                          <span class="b-tooltip-plan__item-value">${houses_count ?? 0}</span>
                        </div>
                        <div class="b-tooltip-plan__item">
                          <span class="b-tooltip-plan__item-name">Паркинги</span>
                          <span class="b-tooltip-plan__item-value">${parkings_count ?? 0}</span>
                        </div>
                      </div>
                    </div>`
              }
            </div>
            <div class="b-tooltip-plan__right">
              ${image_url ? `<img class="b-tooltip-plan__img" src="${image_url}" alt="">` : `<img class="b-tooltip-plan__img" src="https://placehold.co/69x101" alt="">`}
            </div>
          </div>`,
        )
        .setLatLng(e.latlng)
        .openOn(cityPlanMap);
    };

    const geoJSON = L.geoJSON(window.quartersData || [], {
      style: {
        fillColor: "white",
        weight: 2,
        opacity: 1,
        color: "white",
        fillOpacity: 0.48,
        className: "b-s-plan-map__item",
      },
      coordsToLatLng: (latlng) => latlng,
      onEachFeature: (feature, layer) => {
        layer.on({
          mouseover: showPlanTooltip,
          mouseout: () => cityPlanMap.closeTooltip(tooltipL),
          click: (e) => {
            const quarterId = e.target.feature && e.target.feature.properties
              ? e.target.feature.properties.id
              : null;
            cityPlanMap.fitBounds(e.target.getBounds());
            cityPlanMap.closeTooltip(tooltipL);
            if (quarterId != null) showQuarterPoints(quarterId);
            if (mapPlan) mapPlan.classList.add("js-act");
          },
        });
      },
    });

    cityPlanMap = L.map(mapPlanEl, {
      zoomSnap: 0.1,
      doubleClickZoom: false,
      layers: [layer, geoJSON],
    }).setView([0, 0], 3);

    const southWest = cityPlanMap.unproject([0, 4444], cityPlanMap.getMaxZoom());
    const northEast = cityPlanMap.unproject([12000, 0], cityPlanMap.getMaxZoom());
    const bounds = L.latLngBounds(southWest, northEast);
    cityPlanMap.setMaxBounds(bounds);
    cityPlanMap.scrollWheelZoom.disable();

    const getCoverZoom = () => {
      const cover = cityPlanMap.getBoundsZoom(bounds, true) + 0.1;
      return Math.ceil(cover * 2) / 2;
    };
    const zoom = getCoverZoom();
    cityPlanMap.setMinZoom(zoom);
    cityPlanMap.setView([83, -120], zoom);
    cityPlanLeaflet = cityPlanMap;
    window.cityPlanMap = cityPlanMap;
    cityPlanReset = () => {
      cityPlanMap.closeTooltip(tooltipL);
      destroyPlanTippy();
      if (cityPlanPointsLayer) {
        cityPlanMap.removeLayer(cityPlanPointsLayer);
        cityPlanPointsLayer = null;
      }
      cityPlanMap.setView([83, -120], cityPlanMap.getMinZoom());
    };
    cityPlanResize = () => {
      const nextMinZoom = getCoverZoom();
      const currentZoom = cityPlanMap.getZoom();
      cityPlanMap.setMinZoom(nextMinZoom);
      if (currentZoom < nextMinZoom) {
        cityPlanMap.setView([83, -120], nextMinZoom);
      }
    };
    cityPlanMap.invalidateSize();
  };

  const setCityMapOverview = (overview) => {
    if (mapRoot) mapRoot.classList.toggle("_overview", overview);
    if (mapCanvas) mapCanvas.classList.toggle("_hidden", overview);
    if (mapInner) mapInner.classList.toggle("_hidden", overview);
    if (mapPlan) mapPlan.classList.toggle("_active", overview);
    if (overview) setMapPanel(false);
    if (!overview) return;
    initCityPlanMap();
    if (cityPlanLeaflet) {
      requestAnimationFrame(() => cityPlanLeaflet.invalidateSize());
    }
  };

  if (mapPlanBack) {
    mapPlanBack.addEventListener("click", () => {
      if (!cityPlanLeaflet || !mapPlan || !mapPlan.classList.contains("_active")) return;
      mapPlan.classList.remove("js-act");
      if (cityPlanReset) cityPlanReset();
    });
  }

  document.querySelectorAll("[data-city-map-tab]").forEach((tab) => {
    tab.addEventListener("click", () => {
      document
        .querySelectorAll("[data-city-map-tab]")
        .forEach((item) => item.classList.toggle("_active", item === tab));
      setCityMapOverview(tab.getAttribute("data-city-map-tab") === "overview");
    });
  });

  const zoomOut = document.querySelector("[data-city-map-zoom-out]");
  const zoomIn = document.querySelector("[data-city-map-zoom-in]");
  const isOverviewMap = () => Boolean(mapPlan && mapPlan.classList.contains("_active"));
  if (zoomOut) {
    zoomOut.addEventListener("click", () => {
      if (cityPlanLeaflet && isOverviewMap()) {
        cityPlanLeaflet.zoomOut();
        return;
      }
      setMapScale(mapScale - 0.15);
    });
  }
  if (zoomIn) {
    zoomIn.addEventListener("click", () => {
      if (cityPlanLeaflet && isOverviewMap()) {
        cityPlanLeaflet.zoomIn();
        return;
      }
      setMapScale(mapScale + 0.15);
    });
  }

  window.addEventListener("resize", () => {
    if (!cityPlanLeaflet || !isOverviewMap()) return;
    cityPlanLeaflet.invalidateSize();
    if (cityPlanResize) cityPlanResize();
  });

  const cityToggle = document.querySelector("[data-city-map-cityhouses]");
  const infraToggle = document.querySelector("[data-city-map-infra]");
  const currentHouseNumber = (mapRoot ? mapRoot.dataset.cityCurrentHouse : "").trim();
  const infrastructureCategories = new Map(
    (window.CityInfrastructureCategories || []).map((category) => [String(category.id), category])
  );

  const getMarkerPoint = (icon) =>
    icon.querySelector(".b-s-choose-housing__point-link, .b-s-territory-pointer");

  const syncMapMarkers = () => {
    if (!mapInner) return;

    const showCities = Boolean(cityToggle && cityToggle.checked);
    const showInfra = Boolean(infraToggle && infraToggle.checked);

    mapInner.querySelectorAll(".leaflet-marker-icon").forEach((icon) => {
      const point = getMarkerPoint(icon);
      if (!point) return;

      const isHouse = point.classList.contains("b-s-choose-housing__point-link");
      const isInfra = point.classList.contains("b-s-territory-pointer");
      const mod = (point.getAttribute("data-mod") || "").trim();
      const isCurrent = isHouse && currentHouseNumber !== "" && mod === currentHouseNumber;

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

  const applyInfrastructureIcons = () => {
    if (!mapInner) return;

    mapInner.querySelectorAll(".b-s-territory-pointer").forEach((point) => {
      if (point.dataset.cityInfraIconApplied) return;

      let categoryId = point.getAttribute("data-infrastructure-category-id");
      if (!categoryId) {
        const groupObjects = point.getAttribute("data-group-objects");
        if (groupObjects) {
          try {
            const objects = JSON.parse(groupObjects.replace(/&#39;/g, "'"));
            const objectWithCategory = objects.find((item) => item.infrastructure_category_id);
            if (objectWithCategory) {
              categoryId = objectWithCategory.infrastructure_category_id;
            }
          } catch (error) {
            categoryId = "";
          }
        }
      }

      const category = categoryId ? infrastructureCategories.get(String(categoryId)) : null;
      const imageUrl = category
        ? category.image_base64 || category.image_url
        : point.getAttribute("data-image");

      if (category && category.color) {
        point.style.background = category.color;
      }

      if (!imageUrl) return;

      const image = document.createElement("img");
      image.className = "b-s-territory-pointer__img";
      image.src = imageUrl;
      image.alt = "";
      point.replaceChildren(image);
      point.dataset.cityInfraIconApplied = "1";
    });
  };

  const syncMapContent = () => {
    syncMapMarkers();
    applyInfrastructureIcons();
  };

  if (cityToggle) cityToggle.addEventListener("change", syncMapMarkers);
  if (infraToggle) infraToggle.addEventListener("change", syncMapMarkers);
  setTimeout(syncMapContent, 0);
  window.addEventListener("load", syncMapContent);

  const markerPane = mapInner ? mapInner.querySelector(".leaflet-marker-pane") : null;
  if (markerPane && "MutationObserver" in window) {
    new MutationObserver(syncMapContent).observe(markerPane, { childList: true });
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
    document.querySelectorAll('.b-city-range[data-range="true"]').forEach((range) => {
      const sliderEl = range.querySelector("[data-range-slide]");
      if (!sliderEl || !sliderEl.noUiSlider) return;
      const slider = sliderEl.noUiSlider;
      const minValueEl = range.querySelector('[data-range="text_value_1"]');
      const maxValueEl = range.querySelector('[data-range="text_value_2"]');
      if (!minValueEl || !maxValueEl) return;
      const hiddenMin = range.querySelector('[data-range="input_1"]');
      const hiddenMax = range.querySelector('[data-range="input_2"]');
      const isPrice = !!range.closest(".b-city-filter__field._price");
      const format = (value) =>
        isPrice
          ? String(Math.round(value)).replace(/\B(?=(\d{3})+(?!\d))/g, " ")
          : String(Math.round(value));
      const isEditable = (el) => el instanceof HTMLInputElement;
      const updateWidth = (el) => {
        if (!isEditable(el)) return;
        const length = Math.max(el.value.length, 1);
        el.style.width = `${length + 0.5}ch`;
      };
      const getLimits = () => {
        const current = slider.get();
        const values = Array.isArray(current) ? current : [current];
        const currentMin = Math.round(parseFloat(values[0]));
        const currentMax = Math.round(parseFloat(values[1] ?? values[0]));
        const dataMin = parseFloat(range.dataset.min);
        const dataMax = parseFloat(range.dataset.max);
        const min = Number.isFinite(dataMin) ? Math.round(dataMin) : currentMin;
        const max = Number.isFinite(dataMax) ? Math.round(dataMax) : currentMax;
        return { currentMin, currentMax, min, max };
      };
      const getHandleValue = (handle) => {
        const current = slider.get();
        const values = Array.isArray(current) ? current : [current];
        return Math.round(parseFloat(values[handle] ?? values[0]));
      };
      let editingEl = null;
      const setDisplay = (el, value) => {
        if (el === editingEl && isEditable(el)) return;
        if (isEditable(el)) {
          el.value = format(value);
          updateWidth(el);
        } else {
          el.textContent = format(value);
        }
      };
      const syncFromSlider = (values) => {
        const current = Array.isArray(values) ? values : slider.get();
        const normalized = Array.isArray(current) ? current : [current];
        setDisplay(minValueEl, normalized[0]);
        setDisplay(maxValueEl, normalized[1] ?? normalized[0]);
        if (hiddenMin) hiddenMin.value = Math.round(parseFloat(normalized[0]));
        if (hiddenMax) hiddenMax.value = Math.round(parseFloat(normalized[1] ?? normalized[0]));
      };
      const commitValue = (el, handle) => {
        const { currentMin, currentMax, min, max } = getLimits();
        const fallback = handle === 0 ? currentMin : currentMax;
        const digits = el.value.replace(/\D/g, "");
        let value = digits === "" ? fallback : parseInt(digits, 10);
        if (!Number.isFinite(value)) value = fallback;
        let nextValues;
        if (handle === 0) {
          const normalized = Math.min(Math.max(value, min), currentMax);
          el.value = format(normalized);
          nextValues = [normalized, currentMax];
          if (hiddenMin) hiddenMin.value = normalized;
        } else {
          const normalized = Math.min(Math.max(value, currentMin), max);
          el.value = format(normalized);
          nextValues = [currentMin, normalized];
          if (hiddenMax) hiddenMax.value = normalized;
        }
        updateWidth(el);
        slider.set(nextValues, false);
      };
      const setupValueInput = (el, handle) => {
        if (isEditable(el)) {
          el.value = format(getHandleValue(handle));
          updateWidth(el);
        } else {
          el.textContent = format(getHandleValue(handle));
        }
        if (!isEditable(el)) return;
        const field = el.closest(".b-city-range__field");
        if (field) {
          field.addEventListener("click", (event) => {
            if (event.target === el) return;
            el.focus();
          });
        }
        el.addEventListener("focus", () => {
          editingEl = el;
          requestAnimationFrame(() => {
            if (document.activeElement === el) el.select();
          });
        });
        el.addEventListener("input", () => {
          const digits = el.value.replace(/\D/g, "");
          if (digits !== el.value) el.value = digits;
          updateWidth(el);
          if (digits === "") return;
          const typed = parseInt(digits, 10);
          if (!Number.isFinite(typed)) return;
          const { currentMin, currentMax, min, max } = getLimits();
          if (handle === 0) {
            if (typed < min || typed > currentMax) return;
            if (hiddenMin) hiddenMin.value = typed;
            slider.set([typed, currentMax], false);
          } else {
            if (typed < currentMin || typed > max) return;
            if (hiddenMax) hiddenMax.value = typed;
            slider.set([currentMin, typed], false);
          }
        });
        el.addEventListener("keydown", (event) => {
          if (event.key === "Enter") {
            event.preventDefault();
            el.blur();
          } else if (event.key === "Escape") {
            event.preventDefault();
            el.value = format(getHandleValue(handle));
            updateWidth(el);
            el.blur();
          }
        });
        el.addEventListener("blur", () => {
          commitValue(el, handle);
          if (editingEl === el) editingEl = null;
        });
      };

      setupValueInput(minValueEl, 0);
      setupValueInput(maxValueEl, 1);
      slider.on("update", syncFromSlider);

      if (isPrice) {
        const priceField = range.closest(".b-city-filter__field._price");
        const currencyDropdown = priceField ? priceField.querySelector(".b-city-currency") : null;
        const currencyInput = currencyDropdown ? currencyDropdown.querySelector('input[name="currency"]') : null;
        const currencyLabel = priceField ? priceField.querySelector(".b-city-filter__label") : null;
        const currencyLinks = currencyDropdown
          ? Array.from(currencyDropdown.querySelectorAll(".b-dropdown__link[data-value]"))
          : [];
        const applyCurrency = (currency) => {
          const link = currencyLinks.find((item) => item.dataset.value === currency);
          if (!link) return;
          const nextBoundsMin = parseFloat(link.dataset.min);
          const nextBoundsMax = parseFloat(link.dataset.max);
          if (!Number.isFinite(nextBoundsMin) || !Number.isFinite(nextBoundsMax)) return;

          const oldBoundsMin = parseFloat(range.dataset.min);
          const oldBoundsMax = parseFloat(range.dataset.max);
          const current = slider.get();
          const currentMin = parseFloat(current[0]);
          const currentMax = parseFloat(current[1] ?? current[0]);
          let nextMin = nextBoundsMin;
          let nextMax = nextBoundsMax;
          if (
            Number.isFinite(oldBoundsMin) &&
            Number.isFinite(oldBoundsMax) &&
            oldBoundsMax > oldBoundsMin &&
            Number.isFinite(currentMin) &&
            Number.isFinite(currentMax)
          ) {
            const scale = (nextBoundsMax - nextBoundsMin) / (oldBoundsMax - oldBoundsMin);
            nextMin = Math.round(nextBoundsMin + (currentMin - oldBoundsMin) * scale);
            nextMax = Math.round(nextBoundsMin + (currentMax - oldBoundsMin) * scale);
            nextMin = Math.min(Math.max(nextMin, nextBoundsMin), nextBoundsMax);
            nextMax = Math.min(Math.max(nextMax, nextMin), nextBoundsMax);
          }

          range.dataset.min = String(nextBoundsMin);
          range.dataset.max = String(nextBoundsMax);
          range.dataset.minStart = String(nextMin);
          range.dataset.maxStart = String(nextMax);
          slider.updateOptions({ range: { min: [nextBoundsMin], max: [nextBoundsMax] } }, false);
          slider.set([nextMin, nextMax], false);
          syncFromSlider([nextMin, nextMax]);
          if (currencyLabel && link.dataset.label) {
            currencyLabel.textContent = link.dataset.label;
          }
        };
        if (currencyInput) {
          currencyInput.addEventListener("change", () => applyCurrency(currencyInput.value));
        }
      }
    });
  });
})();
