document.addEventListener("submit", (event) => {
    const form = event.target.closest("._form");

    if (!form) {
        return;
    }

    event.preventDefault();
    sendForm(form);
});

async function sendForm(form) {
    clearFormErrors(form);
    form.querySelectorAll("[data-form-delivery-error]").forEach((element) => element.remove());

    const submit = form.querySelector('[type="submit"], .js-submit');
    if (submit) {
        submit.classList.add("loading");
    }

    const headers = { "X-Requested-With": "XMLHttpRequest" };
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        headers["X-CSRF-Token"] = csrfToken.getAttribute("content");
    }

    const afterSuccess = form.getAttribute("data-after_success") || false;
    const clickTimeout = Number(form.getAttribute("data-timeout")) || 4000;
    const successPopup = form.getAttribute("data-success_popup") || false;

    const formData = new FormData(form);

    const telContainers = form.querySelectorAll('[data-js-tel="true"]');
    telContainers.forEach((container) => {
        const input = container.querySelector('[data-input-tel="true"]');
        if (!input) return;

        const phoneData = window.getPhoneData
            ? window.getPhoneData(input)
            : null;

        if (phoneData && phoneData.isValid) {
            const countryCode = phoneData.country;
            const cleanPhone = phoneData.phone;

            let formattedPhone;

            if (countryCode === "+375") {
                const phoneDigits = cleanPhone.padStart(9, "0");
                const part1 = phoneDigits.substring(0, 2);
                const part2 = phoneDigits.substring(2, 5);
                const part3 = phoneDigits.substring(5, 7);
                const part4 = phoneDigits.substring(7, 9);
                formattedPhone = `${countryCode} (${part1}) ${part2}-${part3}-${part4}`;
            } else if (countryCode === "+7") {
                const phoneDigits = cleanPhone.padStart(10, "0");
                const part1 = phoneDigits.substring(0, 3);
                const part2 = phoneDigits.substring(3, 6);
                const part3 = phoneDigits.substring(6, 8);
                const part4 = phoneDigits.substring(8, 10);
                formattedPhone = `${countryCode} (${part1}) ${part2}-${part3}-${part4}`;
            } else {
                formattedPhone = phoneData.fullNumber;
            }

            formData.delete(input.name);
            formData.append(input.name, formattedPhone);
        }
    });

    fetch(form.getAttribute("action"), {
        method: "POST",
        body: formData,
        headers,
    })
        .then((response) => {
            if (response.ok) {
                return response.json();
            }

            return response.json().then((responseData) => {
                if (responseData.errors) {
                    let errorShown = false;

                    for (const key in responseData.errors) {
                        const error = responseData.errors[key];
                        const errorMessage =
                            typeof error === "string" ? error : error[0];
                        const field = form.querySelector(`[name="${key}"]`);

                        if (field) {
                            field.classList.add("error");
                            if (errorMessage) {
                                field.insertAdjacentHTML(
                                    "afterend",
                                    `<div class="_err">${errorMessage}</div>`,
                                );
                                errorShown = true;
                            }
                        }
                    }

                    if (!errorShown) {
                        const firstError =
                            responseData.message ||
                            responseData.errors[
                                Object.keys(responseData.errors)[0]
                            ][0];
                        alertError.show(firstError);
                        return Promise.reject(firstError);
                    }
                } else if (responseData.message) {
                    return Promise.reject(responseData.message);
                }

                return Promise.reject(
                    responseData.message || responseData.error || "Ошибка",
                );
            });
        })
        .then((response) => {
            form.querySelectorAll('.zg-marketing-consent input[type="checkbox"]').forEach((input) => { input.checked = false; });
            if (!form.classList.contains("b-feedback")
                && window.ZGCookieConsent
                && window.ZGCookieConsent.allows("analytics")) {
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({ event: "formSuccess" });
            }

            if (form.getAttribute("data-reset") === "1") {
                form.reset();
                if (window.resetPhoneFields) {
                    window.resetPhoneFields(form);
                }
            }

            if (response.refresh || form.getAttribute("data-refresh") === "1") {
                window.location.reload();
            }

            if (afterSuccess && window[afterSuccess](form, response)) {
                return true;
            }

            if (response.href) {
                if (!response.timeout) {
                    window.location.href = response.href;
                } else {
                    if (successPopup) {
                        imPopup.close("");
                        imPopup.open(successPopup);
                    } else {
                        showSuccessMessage(form, response);
                    }

                    setTimeout(() => {
                        window.location.href = response.href;
                    }, response.timeout);
                }
            } else if (response.message_html) {
                const message = form.querySelector("._message");
                if (message) {
                    message.innerHTML = response.message_html;
                } else {
                    showErrorMessage(form, response.message);
                }
            } else {
                if (successPopup) {
                    imPopup.close("");
                    imPopup.open(successPopup);
                } else {
                    showSuccessMessage(form, response);
                }

                if (form.getAttribute("data-redirect")) {
                    window.location.href = form.getAttribute("data-redirect");
                }

                setTimeout(() => {
                    if (form.getAttribute("data-click")) {
                        document
                            .querySelector(form.getAttribute("data-click"))
                            .click();
                    } else if (document.querySelector(".b-popup__close")) {
                        document.querySelector(".b-popup__close").click();
                    }
                }, clickTimeout);
            }

            if (submit) {
                submit.classList.remove("loading");
            }
        })
        .catch((error) => {
            if (["/forms/care", "/forms/callback", "/forms/callback_short"].includes(new URL(form.action, location.href).pathname)) {
                const message = document.createElement("div");
                message.setAttribute("data-form-delivery-error", "true");
                message.setAttribute("role", "alert");
                message.style.cssText = "margin:12px 0;padding:12px;border:1px solid currentColor;border-radius:8px;";
                message.textContent = typeof error === "string" ? error : "Не удалось отправить заявку. Пожалуйста, свяжитесь с нами по телефону.";
                form.appendChild(message);
            }
            alertError.show(typeof error === "string" ? error : "Ошибка");
            console.log(error);

            if (submit) {
                submit.classList.remove("loading");
            }
        });
}

function clearFormErrors(form) {
    form.querySelectorAll("._err").forEach((error) => error.remove());
    form.querySelectorAll(".error").forEach((field) =>
        field.classList.remove("error"),
    );
}

function showErrorMessage(form, message) {
    alertError.show(typeof message === "object" ? message[0] : message);
}

function showSuccessMessage(form, response) {
    alertSuccess.show(response.message);
}

function setRoistatVisitCookieToJivo() {
    if (!window.ZGCookieConsent || !window.ZGCookieConsent.allows("functional") || !window.ZGCookieConsent.allows("analytics") || typeof window.jivo_api === "undefined") return;
    const roistatCookie = getCookie("roistat_visit");

    if (roistatCookie) {
        jivo_api.setUserToken(roistatCookie);
    } else {
        setTimeout(setRoistatVisitCookieToJivo, 500);
    }
}

function jivo_onLoadCallback() {
    setRoistatVisitCookieToJivo();
}

document.addEventListener("zg:cookie-consent", function (event) {
    if (event.detail.functional && event.detail.analytics) {
        setRoistatVisitCookieToJivo();
    }
});

// ==================== ПРЕЛОАДЕР ====================

function showPreloader() {
    const loading = document.getElementById("loading");
    if (loading) {
        loading.style.display = "block";
    }
}

function hidePreloader() {
    const loading = document.getElementById("loading");
    if (loading) {
        loading.style.display = "none";
    }
}

// ==================== ОСНОВНЫЕ ОБРАБОТЧИКИ ====================

document.addEventListener("click", (event) => {
    const loadMoreButton = event.target.closest(".js-load-more");
    if (loadMoreButton) {
        event.preventDefault();
        loadMore(loadMoreButton);
        return;
    }

    const apartmentSort = event.target.closest(".js-apartments-sort");
    if (apartmentSort) {
        event.preventDefault();
        changeApartmentsFilterSort(apartmentSort);
        return;
    }

    const specialSort = event.target.closest(".js-special-sort-filter");
    if (specialSort) {
        event.preventDefault();
        toggleSpecialSortFilter(specialSort);
        return;
    }

    if (window.location.pathname.startsWith("/immovables/")) {
        const searchSort = event.target.closest(".js-search-sort");
        if (searchSort) {
            event.preventDefault();
            changeSearchSort(searchSort);
        }
    }
});

document.addEventListener("change", (event) => {
    const apartmentFilter = event.target.closest(".js-apartment-type-form");
    if (apartmentFilter) {
        showPreloader();
        setTimeout(() => {
            filterApartmentTypes(apartmentFilter);
        }, 50);
    }
});

document.addEventListener("DOMContentLoaded", () => {
    initApartmentFilters();

    if (!window.location.pathname.startsWith("/immovables/")) {
        return;
    }

    setSortFromURL();
});

// ==================== ФУНКЦИИ ФИЛЬТРАЦИИ КВАРТИР ====================

function initApartmentFilters() {
    const form = document.querySelector(".js-apartment-type-form");
    if (!form) {
        return;
    }

    if (typeof filterDataJson === "undefined") {
        return;
    }

    setTimeout(() => {
        showPreloader();
        setTimeout(() => {
            filterApartmentTypes(form);
        }, 50);
    }, 100);
}

function filterApartmentTypes(form) {
    if (typeof filterDataJson === "undefined") {
        hidePreloader();
        return;
    }

    const apartmentsData = Array.isArray(filterDataJson)
        ? filterDataJson
        : Object.values(filterDataJson);

    if (!apartmentsData || apartmentsData.length === 0) {
        hidePreloader();
        return;
    }

    const formData = new FormData(form);

    const rooms = formData.getAll("rooms[]");
    const priceMin = parseFloat(formData.get("price_min")) || 0;
    const priceMax = parseFloat(formData.get("price_max")) || Infinity;
    const squareMin = parseFloat(formData.get("square_min")) || 0;
    const squareMax = parseFloat(formData.get("square_max")) || Infinity;
    const specialOffer = parseInt(formData.get("special_offer")) || 0;
    const sortField = formData.get("sort_field");
    const sortOrder = formData.get("sort_order");

    const filteredApartments = filterApartments(
        apartmentsData,
        rooms,
        priceMin,
        priceMax,
        squareMin,
        squareMax,
        specialOffer,
    );

    const filteredIds = filteredApartments.map((apartment) => apartment.id);

    const cards = document.querySelectorAll(".b-property-card");

    cards.forEach((card) => {
        card.classList.add("dnone");
    });

    cards.forEach((card) => {
        const detailBtn = card.querySelector(".b-btn[data-id]");
        if (!detailBtn) return;

        const cardId = parseInt(detailBtn.getAttribute("data-id"));
        const shouldShow = filteredIds.includes(cardId);
        if (shouldShow) {
            card.classList.remove("dnone");
        }
    });

    if (sortField && sortOrder) {
        sortApartments(apartmentsData, sortField, sortOrder);
    }

    setTimeout(() => {
        hidePreloader();
    }, 100);
}

function sortApartments(apartmentsData, sortField, sortOrder) {
    const apartments = [...apartmentsData];

    apartments.sort((left, right) => {
        if (sortField === "price") {
            const leftHidden = left.price === null;
            const rightHidden = right.price === null;
            if (leftHidden !== rightHidden) return leftHidden ? 1 : -1;
            if (leftHidden && rightHidden) return 0;
        }
        const leftVal = Number(left[sortField]) || 0;
        const rightVal = Number(right[sortField]) || 0;
        return sortOrder === "asc" ? leftVal - rightVal : rightVal - leftVal;
    });

    apartments.forEach((apartment, index) => {
        const card = document.querySelector(
            `.b-property-card .b-btn[data-id="${apartment.id}"]`,
        );
        if (card) {
            const cardElement = card.closest(".b-property-card");
            if (cardElement) {
                cardElement.style.order = index;
            }
        }
    });
}

function filterApartments(
    apartmentsData,
    rooms,
    priceMin,
    priceMax,
    squareMin,
    squareMax,
    specialOffer,
) {
    const selectedRooms = rooms.length ? rooms.map(Number) : [];

    return apartmentsData.filter((apartment) => {
        const roomsMatch =
            selectedRooms.length === 0 ||
            selectedRooms.includes(Number(apartment.rooms));
        const priceMatch =
            apartment.price === null ||
            (apartment.price >= priceMin && apartment.price <= priceMax);
        const squareMatch =
            apartment.square >= squareMin && apartment.square <= squareMax;
        const specialMatch =
            specialOffer === 0 || apartment.special_offer === 1;

        return roomsMatch && priceMatch && squareMatch && specialMatch;
    });
}

// ==================== ФУНКЦИИ УПРАВЛЕНИЯ ФИЛЬТРАМИ ====================

function changeApartmentsFilterSort(sortLink) {
    const form = document.querySelector(".js-apartment-type-form");
    const inputField = form?.querySelector('[name="sort_field"]');
    const inputOrder = form?.querySelector('[name="sort_order"]');
    if (!form || !inputField || !inputOrder) {
        return;
    }

    if (sortLink.classList.contains("js-act")) {
        sortLink.setAttribute(
            "data-sort",
            sortLink.getAttribute("data-sort") === "desc" ? "asc" : "desc",
        );
    } else {
        document
            .querySelectorAll(".js-apartments-sort")
            .forEach((link) => link.classList.remove("js-act"));
        sortLink.classList.add("js-act");
    }

    inputField.value = sortLink.getAttribute("data-field");
    inputOrder.value = sortLink.getAttribute("data-sort");

    showPreloader();
    inputField.dispatchEvent(new Event("change", { bubbles: true }));
}

function toggleSpecialSortFilter(sortLink) {
    const input = document.querySelector(
        '.js-apartment-type-form [name="special_offer"]',
    );
    if (!input) {
        return;
    }

    const active = sortLink.classList.toggle("js-act");
    input.value = active ? "1" : "0";

    showPreloader();
    input.dispatchEvent(new Event("change", { bubbles: true }));
}

// ==================== ОСТАЛЬНЫЕ ФУНКЦИИ ====================

function changeSearchSort(sortLink) {
    const dropdown = sortLink.closest(".b-dropdown[data-sort-by]");
    const inputText = dropdown?.querySelector(".b-dropdown__input-text");
    const hiddenInput = dropdown?.querySelector('input[type="hidden"]');

    if (inputText) {
        inputText.textContent = sortLink.textContent.trim();
    }
    if (hiddenInput) {
        hiddenInput.value = sortLink.getAttribute("data-value");
    }

    const url = new URL(window.location.href);
    url.searchParams.set("sort_field", sortLink.getAttribute("data-field"));
    url.searchParams.set("sort_order", sortLink.getAttribute("data-sort"));
    window.location.href = url.toString();
}

function setSortFromURL() {
    const urlParams = new URLSearchParams(window.location.search);
    const sortField = urlParams.get("sort_field");
    const sortOrder = urlParams.get("sort_order");

    if (!sortField || !sortOrder) {
        return;
    }

    const sortElement = document.querySelector(
        `.js-search-sort[data-field="${sortField}"][data-sort="${sortOrder}"]`,
    );
    if (!sortElement) {
        return;
    }

    const dropdown = sortElement.closest(".b-dropdown[data-sort-by]");
    const inputText = dropdown?.querySelector(".b-dropdown__input-text");
    const hiddenInput = dropdown?.querySelector('input[type="hidden"]');

    if (inputText) {
        inputText.textContent = sortElement.textContent.trim();
    }
    if (hiddenInput) {
        hiddenInput.value = sortElement.getAttribute("data-value");
    }
    sortElement.classList.add("js-act");
}

function loadMore(button) {
    button.classList.add("loading");
    const url = button.getAttribute("href") || button.getAttribute("data-href");
    const csrfToken = document.querySelector('meta[name="csrf-token"]');

    fetch(url, {
        method: "POST",
        headers: {
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-Token": csrfToken?.getAttribute("content") || "",
        },
    })
        .then((response) => {
            if (response.ok) {
                return response.json();
            }
            return response
                .json()
                .then((data) =>
                    Promise.reject(data.message || data.error || "Ошибка"),
                );
        })
        .then((response) => {
            document
                .querySelector(".js-ajax-list")
                ?.insertAdjacentHTML("beforeend", response.html);

            if (response.next_url) {
                button.setAttribute("data-href", response.next_url);
                const paginationInfo = document.querySelector(
                    ".js-pagination-info",
                );
                if (response.show_str && paginationInfo) {
                    paginationInfo.innerHTML = response.show_str;
                }
                button.classList.remove("loading");
            } else {
                button.remove();
            }
        })
        .catch((error) => {
            button.classList.remove("loading");
            alertError.show(error);
        });
}

// ==================== КАЛЕНДАРЬ ====================

function initEventsCalendar() {
    let currentDate = new Date();
    let selectedDate = new Date();

    selectedDate = new Date(currentDate);

    const monthTitle = document.querySelector(".b-calendar__month-title");
    const calendarGrid = document.querySelector(".b-calendar__calendar-grid");
    const prevMonthBtn = document.getElementById("prevMonthBtn");
    const nextMonthBtn = document.getElementById("nextMonthBtn");
    const navButtons = document.querySelector(".b-calendar__nav-buttons");
    const eventsSlider = document.querySelector(".b-calendar__events-slider");
    const sliderContainer = document.querySelector(
        ".b-calendar__events-slider-container",
    );

    if (!calendarGrid || !eventsSlider || !sliderContainer) return;

    let isDragging = false;
    let startX;
    let startY;
    let currentTranslateX = 0;
    let startTranslateX = 0;
    let startTime = 0;
    let velocity = 0;
    let lastX = 0;
    let lastTime = 0;
    let animationFrame = null;
    let dragDistance = 0;
    let isHorizontalDrag = false;

    let touchStartX = 0;
    let touchStartY = 0;
    let touchStartTime = 0;
    let isSwiping = false;
    let initialScrollLeft = 0;

    const SWIPE_THRESHOLD = 100;
    const EDGE_THRESHOLD = 5;
    const MAX_OVERSCROLL = 50;

    const weekdaysShort = ["ВС", "ПН", "ВТ", "СР", "ЧТ", "ПТ", "СБ"];

    let isMobile = window.matchMedia("(max-width: 1024px)").matches;

    let eventsData = {};

    async function fetchEvents() {
        try {
            const response = await fetch("/api/events");
            const data = await response.json();

            eventsData = {};

            if (data.data) {
                Object.keys(data.data).forEach((dateKey) => {
                    const [day, month, year] = dateKey.split("-");
                    const formattedDate = `${year}-${month}-${day}`;

                    eventsData[formattedDate] = data.data[dateKey].map(
                        (event) => ({
                            time: event.time || "00:00",
                            name: event.title || "Без названия",
                            description:
                                event.description?.replace(/<[^>]*>/g, "") ||
                                "",
                            location: "Зеленая Гавань",
                            image:
                                event.image_url ||
                                "https://placehold.co/456x342/4CAF50/FFFFFF?text=Событие",
                            id: event.id,
                            slug: event.slug,
                            article_url: event.article_url,
                            house_url: event.house_url,
                            custom_link: event.custom_link,
                        }),
                    );
                });
            }

            renderCalendar(currentDate);
            renderFutureEvents(selectedDate);
        } catch (error) {
            console.error("Ошибка загрузки событий:", error);
            eventsData = {};
            renderCalendar(currentDate);
            renderFutureEvents(selectedDate);
        }
    }

    function applyResponsiveStyles() {
        isMobile = window.matchMedia("(max-width: 1024px)").matches;

        if (calendarGrid) {
            if (isMobile) {
                calendarGrid.style.display = "flex";
                calendarGrid.style.flexWrap = "nowrap";
                calendarGrid.style.overflowX = "auto";
                calendarGrid.style.WebkitOverflowScrolling = "touch";
                calendarGrid.style.scrollBehavior = "auto";
                calendarGrid.style.gap = "4px";
                calendarGrid.style.scrollbarWidth = "none";
                calendarGrid.style.msOverflowStyle = "none";

                const style = document.createElement("style");
                style.innerHTML = `
        .b-calendar__calendar-grid::-webkit-scrollbar {
          display: none;
        }
      `;
                document.head.appendChild(style);
            } else {
                calendarGrid.style.display = "";
                calendarGrid.style.flexWrap = "";
                calendarGrid.style.overflowX = "";
                calendarGrid.style.WebkitOverflowScrolling = "";
                calendarGrid.style.scrollBehavior = "";
            }
        }

        if (navButtons) {
            navButtons.style.display = isMobile ? "none" : "flex";
        }
    }

    function goToNextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar(currentDate, true);

        setTimeout(() => {
            if (calendarGrid && isMobile) {
                calendarGrid.scrollLeft = 0;
            }
        }, 50);
    }

    function goToPrevMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar(currentDate, true);

        setTimeout(() => {
            if (calendarGrid && isMobile) {
                calendarGrid.scrollLeft = calendarGrid.scrollWidth;
            }
        }, 50);
    }

    applyResponsiveStyles();

    currentDate = new Date();
    selectedDate = new Date(currentDate);

    fetchEvents().then(() => {
        setTimeout(() => {
            scrollToSelectedDate();
        }, 100);
    });

    initSliderDrag();

    window.addEventListener("resize", () => {
        applyResponsiveStyles();
    });

    if (prevMonthBtn) {
        prevMonthBtn.addEventListener("click", (e) => {
            e.preventDefault();
            goToPrevMonth();
        });
    }

    if (nextMonthBtn) {
        nextMonthBtn.addEventListener("click", (e) => {
            e.preventDefault();
            goToNextMonth();
        });
    }

    if (calendarGrid) {
        calendarGrid.addEventListener("touchstart", handleTouchStart, {
            passive: false,
        });
        calendarGrid.addEventListener("touchmove", handleTouchMove, {
            passive: false,
        });
        calendarGrid.addEventListener("touchend", handleTouchEnd, {
            passive: false,
        });
    }

    function handleTouchStart(e) {
        if (!isMobile) return;

        const touch = e.touches[0];
        touchStartX = touch.clientX;
        touchStartY = touch.clientY;
        touchStartTime = Date.now();
        initialScrollLeft = calendarGrid.scrollLeft;
        isSwiping = false;

        calendarGrid.style.scrollBehavior = "auto";
    }

    function handleTouchMove(e) {
        if (!isMobile) return;

        const touch = e.touches[0];
        const currentX = touch.clientX;
        const currentY = touch.clientY;

        const deltaX = currentX - touchStartX;
        const deltaY = currentY - touchStartY;

        if (
            !isSwiping &&
            Math.abs(deltaX) > Math.abs(deltaY) &&
            Math.abs(deltaX) > 10
        ) {
            isSwiping = true;
        }

        if (!isSwiping) return;

        e.preventDefault();

        const scrollLeft = calendarGrid.scrollLeft;
        const scrollWidth = calendarGrid.scrollWidth;
        const clientWidth = calendarGrid.clientWidth;

        const atLeftEdge = scrollLeft <= 0;
        const atRightEdge = scrollLeft + clientWidth >= scrollWidth - 1;

        if (atLeftEdge && deltaX > 0) {
            const resistance = Math.min(deltaX / 3, MAX_OVERSCROLL);
            calendarGrid.style.transform = `translateX(${resistance}px)`;
        } else if (atRightEdge && deltaX < 0) {
            const resistance = Math.min(-deltaX / 3, MAX_OVERSCROLL);
            calendarGrid.style.transform = `translateX(-${resistance}px)`;
        } else {
            calendarGrid.scrollLeft = initialScrollLeft - deltaX;
            calendarGrid.style.transform = "none";
        }
    }

    function handleTouchEnd(e) {
        if (!isMobile) return;

        const touch = e.changedTouches[0];
        const endX = touch.clientX;
        const endY = touch.clientY;

        const deltaX = endX - touchStartX;
        const deltaY = Math.abs(endY - touchStartY);
        const deltaTime = Date.now() - touchStartTime;

        calendarGrid.style.transform = "none";

        if (!isSwiping || deltaY > Math.abs(deltaX)) {
            return;
        }

        const scrollLeft = calendarGrid.scrollLeft;
        const scrollWidth = calendarGrid.scrollWidth;
        const clientWidth = calendarGrid.clientWidth;

        const atLeftEdge = scrollLeft <= EDGE_THRESHOLD;
        const atRightEdge =
            scrollLeft + clientWidth >= scrollWidth - EDGE_THRESHOLD;

        const isQuickSwipe = deltaTime < 300 && Math.abs(deltaX) > 50;
        const isLongSwipe = Math.abs(deltaX) > SWIPE_THRESHOLD;

        if (atLeftEdge && deltaX > 0 && (isQuickSwipe || isLongSwipe)) {
            animateMonthTransition("prev");
        } else if (atRightEdge && deltaX < 0 && (isQuickSwipe || isLongSwipe)) {
            animateMonthTransition("next");
        } else {
            snapToEdge();
        }

        isSwiping = false;
    }

    function animateMonthTransition(direction) {
        calendarGrid.style.transition = "transform 0.2s ease";

        if (direction === "prev") {
            calendarGrid.style.transform = "translateX(50px)";
        } else {
            calendarGrid.style.transform = "translateX(-50px)";
        }

        setTimeout(() => {
            calendarGrid.style.transition = "none";
            calendarGrid.style.transform = "none";

            if (direction === "prev") {
                goToPrevMonth();
            } else {
                goToNextMonth();
            }
        }, 150);
    }

    function snapToEdge() {
        const scrollLeft = calendarGrid.scrollLeft;
        const scrollWidth = calendarGrid.scrollWidth;
        const clientWidth = calendarGrid.clientWidth;

        calendarGrid.style.scrollBehavior = "smooth";

        if (scrollLeft < EDGE_THRESHOLD) {
            calendarGrid.scrollTo({ left: 0, behavior: "smooth" });
        } else if (scrollLeft + clientWidth > scrollWidth - EDGE_THRESHOLD) {
            calendarGrid.scrollTo({ left: scrollWidth, behavior: "smooth" });
        }

        setTimeout(() => {
            calendarGrid.style.scrollBehavior = "auto";
        }, 300);
    }

    function scrollToSelectedDate() {
        if (!calendarGrid || !isMobile) return;

        const selectedCell = document.querySelector(
            ".b-calendar__date-cell.selected",
        );
        if (!selectedCell) return;

        const containerWidth = calendarGrid.clientWidth;
        const cellOffset = selectedCell.offsetLeft;
        const cellWidth = selectedCell.offsetWidth;

        const scrollPosition = cellOffset - containerWidth / 2 + cellWidth / 2;

        calendarGrid.style.scrollBehavior = "smooth";
        calendarGrid.scrollTo({ left: scrollPosition, behavior: "smooth" });

        setTimeout(() => {
            calendarGrid.style.scrollBehavior = "auto";
        }, 300);
    }

    function renderCalendar(date, isMonthChange = false) {
        const year = date.getFullYear();
        const month = date.getMonth();

        const monthNames = [
            "Январь",
            "Февраль",
            "Март",
            "Апрель",
            "Май",
            "Июнь",
            "Июль",
            "Август",
            "Сентябрь",
            "Октябрь",
            "Ноябрь",
            "Декабрь",
        ];

        if (monthTitle) {
            monthTitle.textContent = `${monthNames[month]}`;
        }

        const lastDay = new Date(year, month + 1, 0);
        const daysInMonth = lastDay.getDate();

        if (calendarGrid) {
            calendarGrid.innerHTML = "";
        } else {
            return;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        for (let day = 1; day <= daysInMonth; day++) {
            const cellDate = new Date(year, month, day);
            cellDate.setHours(0, 0, 0, 0);

            const dateString = formatDate(year, month, day);
            const isPast = cellDate < today;
            const hasEvent = checkHasEvent(dateString);
            const isSelected = isSameDate(cellDate, selectedDate);

            const dayOfWeek = cellDate.getDay();
            const weekdayName = weekdaysShort[dayOfWeek];

            const cell = document.createElement("div");
            cell.className = "b-calendar__date-cell";
            if (isPast) cell.classList.add("past");
            if (hasEvent) cell.classList.add("has-event");
            if (isSelected) cell.classList.add("selected");

            cell.innerHTML = `
      <div class="b-calendar__date-weekday">${weekdayName}</div>
      <div class="b-calendar__date-number">${day}</div>
    `;

            cell.addEventListener("click", () => {
                selectedDate = new Date(year, month, day);
                renderCalendar(currentDate);
                renderFutureEvents(selectedDate);

                setTimeout(() => {
                    scrollToSelectedDate();
                }, 50);
            });

            calendarGrid.appendChild(cell);
        }

        setTimeout(() => {
            if (calendarGrid) {
                if (isMonthChange && isMobile) {
                    calendarGrid.scrollLeft = 0;
                }
                calendarGrid.style.transform = "none";
                calendarGrid.style.transition = "none";
            }
        }, 50);
    }

    function checkHasEvent(dateString) {
        return eventsData.hasOwnProperty(dateString);
    }

    function formatDate(year, month, day) {
        return `${year}-${String(month + 1).padStart(2, "0")}-${String(day).padStart(2, "0")}`;
    }

    function isSameDate(date1, date2) {
        return (
            date1.getFullYear() === date2.getFullYear() &&
            date1.getMonth() === date2.getMonth() &&
            date1.getDate() === date2.getDate()
        );
    }

    function getEventsFromDate(startDate) {
        const events = [];
        const currentDate = new Date(startDate);
        const endDate = new Date(startDate);
        endDate.setMonth(endDate.getMonth() + 2);

        while (currentDate <= endDate) {
            const dateString = formatDate(
                currentDate.getFullYear(),
                currentDate.getMonth(),
                currentDate.getDate(),
            );

            if (eventsData[dateString]) {
                eventsData[dateString].forEach((event) => {
                    events.push({
                        ...event,
                        eventDate: new Date(currentDate),
                        dateString: dateString,
                        formattedDate: formatDisplayDate(currentDate),
                    });
                });
            }

            currentDate.setDate(currentDate.getDate() + 1);
        }

        return events;
    }

    function formatDisplayDate(date) {
        const day = String(date.getDate()).padStart(2, "0");
        const month = String(date.getMonth() + 1).padStart(2, "0");
        return `${day}.${month}`;
    }

    function renderFutureEvents(date) {
        const events = getEventsFromDate(date);

        if (!eventsSlider) return;

        eventsSlider.innerHTML = "";

        if (events.length === 0) {
            eventsSlider.innerHTML = `
      <div class="b-calendar__no-events">
        <p>На ближайшие дни событий не запланировано</p>
      </div>
    `;
            disableScroll();
            return;
        }

        events.sort((a, b) => a.eventDate - b.eventDate);

        events.forEach((event) => {
            const card = document.createElement("div");
            card.className = "b-calendar__event-card";

            const description = event.description.replace(/<[^>]*>/g, "");

            const hasCustomLink =
                event.custom_link && event.custom_link !== null;
            const hasArticleUrl =
                event.article_url && event.article_url !== null;
            const hasHouseUrl = event.house_url && event.house_url !== null;

            const hasAnyLink = hasCustomLink || hasArticleUrl || hasHouseUrl;

            const hasMultipleLinks =
                (hasCustomLink && hasHouseUrl) ||
                (hasArticleUrl && hasHouseUrl) ||
                (hasArticleUrl && hasCustomLink);

            let buttonHtml = "";

            if (!hasMultipleLinks) {
                if (hasAnyLink) {
                    let buttonHref = "";
                    if (hasCustomLink) {
                        buttonHref = event.custom_link;
                    } else if (hasArticleUrl) {
                        buttonHref = event.article_url;
                    } else if (hasHouseUrl) {
                        buttonHref = event.house_url;
                    }
                    buttonHtml = `<a class="b-calendar__event-btn" href="${buttonHref}">Подробнее</a>`;
                } else {
                    buttonHtml = `<a class="b-calendar__event-btn im-popup-link" href="/popups/callback">Записаться</a>`;
                }
            }

            const timeHtml =
                event.time && event.time !== "00:00"
                    ? `<span class="b-calendar__event-time">${event.time}</span>`
                    : "";

            card.innerHTML = `
      <div class="b-calendar__img-wrap">
        <div class="b-calendar__caption">
          <span class="b-calendar__event-date-badge">${event.formattedDate}</span>
          ${timeHtml}
        </div>
        <img class="b-calendar__img" src="${event.image}" alt="${event.name}">
      </div>
      <div class="b-calendar__event-info-wrap">
        <div class="b-calendar__event-name">${event.name}</div>
        <div class="b-calendar__event-description">${description.substring(0, 100)}${description.length > 100 ? "..." : ""}</div>
        ${buttonHtml}
      </div>
    `;
            eventsSlider.appendChild(card);
        });

        checkScrollAvailability();

        currentTranslateX = 0;
        eventsSlider.style.transform = `translateX(${currentTranslateX}px)`;
    }

    function checkScrollAvailability() {
        if (!sliderContainer || !eventsSlider) return;

        const containerWidth = sliderContainer.offsetWidth;
        const contentWidth = eventsSlider.scrollWidth;

        if (contentWidth <= containerWidth) {
            disableScroll();
        } else {
            enableScroll();
        }
    }

    function disableScroll() {
        if (!sliderContainer) return;

        sliderContainer.style.cursor = "default";
        sliderContainer.style.pointerEvents = "none";

        sliderContainer.removeEventListener("mousedown", startDrag);
        sliderContainer.removeEventListener("mousemove", drag);
        sliderContainer.removeEventListener("mouseup", endDrag);
        sliderContainer.removeEventListener("mouseleave", endDrag);
        sliderContainer.removeEventListener("touchstart", startDrag);
        sliderContainer.removeEventListener("touchmove", drag);
        sliderContainer.removeEventListener("touchend", endDrag);
        sliderContainer.removeEventListener("touchcancel", endDrag);
    }

    function enableScroll() {
        if (!sliderContainer) return;

        sliderContainer.style.cursor = "grab";
        sliderContainer.style.pointerEvents = "auto";

        initSliderDrag();
    }

    function initSliderDrag() {
        if (!sliderContainer) return;

        sliderContainer.removeEventListener("mousedown", startDrag);
        sliderContainer.removeEventListener("mousemove", drag);
        sliderContainer.removeEventListener("mouseup", endDrag);
        sliderContainer.removeEventListener("mouseleave", endDrag);
        sliderContainer.removeEventListener("touchstart", startDrag);
        sliderContainer.removeEventListener("touchmove", drag);
        sliderContainer.removeEventListener("touchend", endDrag);
        sliderContainer.removeEventListener("touchcancel", endDrag);

        sliderContainer.addEventListener("mousedown", startDrag);
        sliderContainer.addEventListener("mousemove", drag);
        sliderContainer.addEventListener("mouseup", endDrag);
        sliderContainer.addEventListener("mouseleave", endDrag);

        sliderContainer.addEventListener("touchstart", startDrag, {
            passive: false,
        });
        sliderContainer.addEventListener("touchmove", drag, { passive: false });
        sliderContainer.addEventListener("touchend", endDrag);
        sliderContainer.addEventListener("touchcancel", endDrag);

        window.addEventListener("dragstart", (e) => e.preventDefault());
    }

    function startDrag(e) {
        if (!sliderContainer || !eventsSlider) return;

        const containerWidth = sliderContainer.offsetWidth;
        const contentWidth = eventsSlider.scrollWidth;

        if (contentWidth <= containerWidth) {
            return;
        }

        const clientX = e.type.startsWith("touch")
            ? e.touches[0].clientX
            : e.clientX;
        const clientY = e.type.startsWith("touch")
            ? e.touches[0].clientY
            : e.clientY;

        isDragging = true;
        startX = clientX;
        startY = clientY;
        lastX = clientX;
        startTranslateX = currentTranslateX;
        startTime = Date.now();
        lastTime = startTime;
        velocity = 0;
        dragDistance = 0;
        isHorizontalDrag = false;

        sliderContainer.classList.add("active");
        eventsSlider.classList.add("dragging");
        eventsSlider.style.transition = "none";

        if (animationFrame) {
            cancelAnimationFrame(animationFrame);
            animationFrame = null;
        }
    }

    function drag(e) {
        if (!isDragging || !eventsSlider || !sliderContainer) return;

        const clientX = e.type.startsWith("touch")
            ? e.touches[0].clientX
            : e.clientX;
        const clientY = e.type.startsWith("touch")
            ? e.touches[0].clientY
            : e.clientY;

        const deltaX = Math.abs(clientX - startX);
        const deltaY = Math.abs(clientY - startY);

        if (deltaY > deltaX && deltaY > 10) {
            isDragging = false;
            eventsSlider.classList.remove("dragging");
            sliderContainer.classList.remove("active");
            eventsSlider.style.transition = "";
            return;
        }

        if (deltaX > deltaY || deltaX > 5) {
            e.preventDefault();

            const now = Date.now();
            const deltaTime = now - lastTime;

            if (deltaTime > 0) {
                const deltaXMove = clientX - lastX;
                velocity = velocity * 0.7 + (deltaXMove / deltaTime) * 0.3;
            }

            const deltaXFromStart = clientX - startX;
            dragDistance = Math.abs(deltaXFromStart);

            let newTranslateX = startTranslateX + deltaXFromStart;

            const maxScroll =
                eventsSlider.scrollWidth - sliderContainer.offsetWidth;

            if (newTranslateX > 0) {
                const overshoot = newTranslateX;
                newTranslateX = Math.tanh(overshoot / 300) * 20;
            } else if (newTranslateX < -maxScroll) {
                const overshoot = -newTranslateX - maxScroll;
                newTranslateX = -maxScroll - Math.tanh(overshoot / 300) * 20;
            }

            currentTranslateX = newTranslateX;
            eventsSlider.style.transform = `translateX(${currentTranslateX}px)`;

            lastX = clientX;
            lastTime = now;
        }
    }

    function endDrag(e) {
        if (!isDragging || !eventsSlider || !sliderContainer) return;

        isDragging = false;
        sliderContainer.classList.remove("active");
        eventsSlider.classList.remove("dragging");

        const maxScroll =
            eventsSlider.scrollWidth - sliderContainer.offsetWidth;

        if (dragDistance < 30) {
            if (currentTranslateX > 0) {
                currentTranslateX = 0;
            } else if (currentTranslateX < -maxScroll) {
                currentTranslateX = -maxScroll;
            }

            eventsSlider.style.transition = "transform 0.2s ease";
            eventsSlider.style.transform = `translateX(${currentTranslateX}px)`;

            setTimeout(() => {
                if (!isDragging) {
                    eventsSlider.style.transition = "";
                }
            }, 200);
            return;
        }

        if (Math.abs(velocity) > 0.02) {
            applyInertia(velocity);
        } else {
            if (currentTranslateX > 0) {
                currentTranslateX = 0;
            } else if (currentTranslateX < -maxScroll) {
                currentTranslateX = -maxScroll;
            }

            eventsSlider.style.transition =
                "transform 0.3s cubic-bezier(0.25, 0.1, 0.25, 1)";
            eventsSlider.style.transform = `translateX(${currentTranslateX}px)`;

            setTimeout(() => {
                if (!isDragging) {
                    eventsSlider.style.transition = "";
                }
            }, 300);
        }
    }

    function applyInertia(initialVelocity) {
        if (!eventsSlider || !sliderContainer) return;

        const friction = 0.85;
        const minVelocity = 0.002;
        let vel = initialVelocity * 5;
        let lastTime = performance.now();

        const maxScroll =
            eventsSlider.scrollWidth - sliderContainer.offsetWidth;

        function inertiaAnimation() {
            const now = performance.now();
            const deltaTime = Math.min(32, now - lastTime);
            lastTime = now;

            vel *= Math.pow(friction, deltaTime / 16);
            currentTranslateX += vel * (deltaTime / 16) * 8;

            if (currentTranslateX > 0) {
                currentTranslateX = 0;
                vel = 0;
            } else if (currentTranslateX < -maxScroll) {
                currentTranslateX = -maxScroll;
                vel = 0;
            }

            eventsSlider.style.transform = `translateX(${currentTranslateX}px)`;

            if (Math.abs(vel) > minVelocity) {
                animationFrame = requestAnimationFrame(inertiaAnimation);
            } else {
                animationFrame = null;
                eventsSlider.style.transition = "";
            }
        }

        if (animationFrame) {
            cancelAnimationFrame(animationFrame);
        }
        animationFrame = requestAnimationFrame(inertiaAnimation);
    }

    window.addEventListener("resize", () => {
        checkScrollAvailability();
        if (!eventsSlider || !sliderContainer) return;

        const maxScroll =
            eventsSlider.scrollWidth - sliderContainer.offsetWidth;
        if (currentTranslateX > 0) {
            currentTranslateX = 0;
        } else if (currentTranslateX < -maxScroll) {
            currentTranslateX = -maxScroll;
        }
        eventsSlider.style.transform = `translateX(${currentTranslateX}px)`;
    });

    setInterval(fetchEvents, 5 * 60 * 1000);
}

document.addEventListener("DOMContentLoaded", initEventsCalendar);

// ==================== БЕСКОНЕЧНАЯ ЗАГРУЗКА КАРТОЧЕК ====================
function initInfiniteScroll() {
    const listContainer = document.getElementById("apartments-list");
    const loadingElement = document.querySelector(
        "[data-infinite-scroll-loader]",
    );

    if (!listContainer) {
        return;
    }

    let isLoading = false;
    let hasNextPage = true;
    let currentPage = 2;
    let baseUrl = window.location.pathname;
    let scrollThrottleTimeout = null;
    let maxPages = 30;

    function getCsrfToken() {
        const token = document.querySelector('meta[name="csrf-token"]');
        return token ? token.getAttribute("content") : "";
    }

    function getPageUrl(page) {
        const url = new URL(window.location.origin + baseUrl);
        const currentParams = new URLSearchParams(window.location.search);
        currentParams.forEach((value, key) => {
            if (key !== "page") {
                url.searchParams.set(key, value);
            }
        });
        url.searchParams.set("page", page);
        return url.toString();
    }

    function showLoader() {
        if (loadingElement) {
            loadingElement.style.display = "block";
        }
    }

    function hideLoader() {
        if (loadingElement) {
            loadingElement.style.display = "none";
            const preloader = loadingElement.querySelector("[data-preloader]");
            if (preloader) {
                preloader.classList.remove("preloader-error");
            }
            const text = loadingElement.querySelector("[data-loader-text]");
            if (text) {
                text.textContent = "Загружаем ещё варианты...";
                text.style.color = "#4a6244";
            }
        }
    }

    async function loadNextPage() {
        if (isLoading || !hasNextPage || currentPage > maxPages) {
            return;
        }

        const url = getPageUrl(currentPage);
        isLoading = true;

        showLoader();

        try {
            const response = await fetch(url, {
                method: "GET",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-Token": getCsrfToken(),
                    Accept: "application/json",
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const html = await response.text();
            const tempDiv = document.createElement("div");
            tempDiv.innerHTML = html;

            const newCards = tempDiv.querySelectorAll(".b-property-card");

            if (newCards.length === 0) {
                hasNextPage = false;
                hideLoader();
                return;
            }

            newCards.forEach((card) => {
                card.style.opacity = "0";
                card.style.transition = "none";
                listContainer.appendChild(card);
            });

            currentPage++;

            setTimeout(() => {
                newCards.forEach((card) => {
                    card.style.transition = "opacity 0.3s ease";
                    card.style.opacity = "1";
                });
            }, 50);

            setTimeout(() => {
                if (typeof window.loadImageSwitcher === "function") {
                    window.loadImageSwitcher();
                }
                if (typeof window.initDropdowns === "function") {
                    window.initDropdowns();
                }
                if (typeof window.updateCurrencyForNewCards === "function") {
                    window.updateCurrencyForNewCards();
                }
            }, 50);

            setTimeout(() => {
                hideLoader();
            }, 500);
        } catch (error) {
            console.error("Ошибка загрузки карточек:", error);
            hasNextPage = false;

            if (loadingElement) {
                const preloader =
                    loadingElement.querySelector("[data-preloader]");
                if (preloader) {
                    preloader.classList.add("preloader-error");
                }
                const text = loadingElement.querySelector("[data-loader-text]");
                if (text) {
                    text.textContent =
                        "Ошибка загрузки. Попробуйте обновить страницу.";
                    text.style.color = "#ff6b6b";
                }
            }
            hideLoader();
        } finally {
            isLoading = false;

            if (!hasNextPage) {
                window.removeEventListener("scroll", checkScroll);
            }
        }
    }

    function checkScroll() {
        if (scrollThrottleTimeout) {
            return;
        }

        scrollThrottleTimeout = setTimeout(() => {
            scrollThrottleTimeout = null;

            if (!hasNextPage || isLoading) {
                return;
            }

            const listRect = listContainer.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            const threshold = 300;

            const listBottom = listRect.top + listRect.height;
            const visibleBottom = windowHeight;

            if (listBottom <= visibleBottom + threshold) {
                loadNextPage();
            }
        }, 200);
    }

    window.addEventListener("scroll", checkScroll);
    window.addEventListener("resize", checkScroll);

    setTimeout(() => {
        checkScroll();
    }, 500);

    return {
        loadNextPage,
        hasNextPage: () => hasNextPage,
        isLoading: () => isLoading,
        reset: () => {
            hasNextPage = true;
            isLoading = false;
            currentPage = 2;
            hideLoader();
        },
    };
}

document.addEventListener("DOMContentLoaded", function () {
    if (document.getElementById("apartments-list")) {
        initInfiniteScroll();
    }
});

// ==================== Кнопка поделиться ===================
document.addEventListener("DOMContentLoaded", function () {
    var shareElements = document.querySelectorAll("[data-share-link]");

    shareElements.forEach(function (element) {
        element.addEventListener("click", function (e) {
            e.preventDefault();

            var link = this.getAttribute("data-share-link");

            if (!link) {
                alertError.show("Ссылка не найдена");
                return;
            }

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard
                    .writeText(link)
                    .then(function () {
                        alertSuccess.show("Ссылка скопирована!");
                    })
                    .catch(function () {
                        fallbackCopy(link);
                    });
            } else {
                fallbackCopy(link);
            }
        });
    });
});

function fallbackCopy(text) {
    try {
        var textarea = document.createElement("textarea");
        textarea.value = text;
        textarea.style.position = "fixed";
        textarea.style.opacity = "0";
        textarea.style.left = "-9999px";
        textarea.setAttribute("readonly", "");
        document.body.appendChild(textarea);
        textarea.select();

        var successful = document.execCommand("copy");
        document.body.removeChild(textarea);

        if (successful) {
            alertSuccess.show("Ссылка скопирована!");
        } else {
            alertError.show("Не удалось скопировать ссылку");
        }
    } catch (err) {
        alertError.show("Не удалось скопировать ссылку");
    }
}

// ==================== Избранное и сравнение ====================
document.addEventListener("DOMContentLoaded", function () {
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    function updateCounter(selector, value) {
        document.querySelectorAll(selector).forEach((el) => {
            el.textContent = value;
            el.style.display = Number(value) > 0 ? "" : "none";

            if (Number(value) > 0) {
                el.classList.add("is-updated");
                setTimeout(() => el.classList.remove("is-updated"), 600);
            } else {
                el.classList.remove("is-updated");
            }
        });
    }

    function updateCountersFromResponse(data, context) {
        if (typeof data.favorite_count !== "undefined") {
            updateCounter("[data-js-fav-count]", data.favorite_count);
        }
        if (typeof data.compare_count !== "undefined") {
            updateCounter("[data-js-compare-count]", data.compare_count);
        }

        if (
            typeof data.favorite_count === "undefined" &&
            typeof data.compare_count === "undefined" &&
            typeof data.count !== "undefined"
        ) {
            if (context === "favorite") {
                updateCounter("[data-js-fav-count]", data.count);
            } else if (context === "compare") {
                updateCounter("[data-js-compare-count]", data.count);
            }
        }
    }

    function toggleAction(url, element) {
        fetch(url, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
            credentials: "same-origin",
        })
            .then((response) => response.json())
            .then((data) => {
                element.classList.toggle("act");

                const isComparison = element.hasAttribute(
                    "data-js-add-comparison",
                );

                updateCountersFromResponse(
                    data,
                    isComparison ? "compare" : "favorite",
                );

                if (isComparison) {
                    const isActive = element.classList.contains("act");
                    const message = isActive
                        ? 'Квартира добавлена в сравнение. <a href="/compare" style="color: #4CAF50; text-decoration: underline; font-weight: bold;">Перейти</a>'
                        : 'Квартира удалена из сравнения. <a href="/compare" style="color: #f44336; text-decoration: underline; font-weight: bold;">Перейти</a>';

                    showCustomNotification(message);
                } else {
                    if (data.message) {
                        alertSuccess.show(data.message);
                    } else {
                        const isActive = element.classList.contains("act");
                        alertSuccess.show(
                            isActive
                                ? "Добавлено в избранное"
                                : "Удалено из избранного",
                        );
                    }
                }
            })
            .catch((error) => {
                console.error("Ошибка:", error);
                alertError.show("Произошла ошибка");
            });
    }

    function showCustomNotification(html) {
        var alertArea = document.querySelector("#alert-area");
        var alertBox = document.createElement("DIV");
        var alertContent = document.createElement("DIV");
        var alertClose = document.createElement("A");

        alertContent.classList.add("alert-content");
        alertContent.innerHTML = html;
        alertClose.classList.add("alert-close");
        alertClose.setAttribute("href", "#");
        alertBox.classList.add("alert-box", "alert-gray");
        alertBox.appendChild(alertContent);
        alertBox.appendChild(alertClose);
        alertArea.appendChild(alertBox);

        alertClose.addEventListener("click", function (event) {
            event.preventDefault();
            alertBox.classList.add("alert-hide");
            setTimeout(function () {
                alertBox.parentNode.removeChild(alertBox);
            }, 500);
        });

        setTimeout(function () {
            alertBox.classList.add("alert-hide");
            setTimeout(function () {
                alertBox.parentNode.removeChild(alertBox);
            }, 500);
        }, 5000);
    }

    function showPreloader(container) {
        let preloader = container.querySelector(".b-comparison__preloader");
        if (!preloader) {
            preloader = document.createElement("div");
            preloader.className = "b-comparison__preloader";
            preloader.style.cssText = `
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                background: rgba(255,255,255,0.9);
                z-index: 100;
                border-radius: 8px;
            `;

            preloader.innerHTML = `
                <div style="width: 50px; height: 50px; position: relative;">
                    <div style="position: absolute; width: 100%; height: 100%; border: 4px solid #f3f3f3; border-top: 4px solid #4a6244; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                </div>
                <p style="margin-top: 15px; color: #4a6244; font-weight: 500;">Загрузка...</p>
            `;

            const style = document.createElement("style");
            style.textContent = `
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
                .b-comparison__preloader .preloader-error {
                    border-color: #ff6b6b !important;
                }
            `;
            document.head.appendChild(style);

            container.style.position = "relative";
            container.appendChild(preloader);
        }
        preloader.style.display = "flex";
    }

    function hidePreloader(container) {
        const preloader = container.querySelector(".b-comparison__preloader");
        if (preloader) {
            preloader.style.display = "none";
        }
    }

    function removeFromComparison(url, element) {
        const apartmentId = element.dataset.apartmentId;
        const container = document.querySelector(
            '[data-js-sort-container="true"]',
        );
        if (container) {
            showPreloader(container);
        }

        fetch(url, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
            credentials: "same-origin",
        })
            .then((response) => response.json())
            .then((data) => {
                updateCountersFromResponse(data, "compare");

                if (data.message) {
                    showCustomNotification(
                        data.message +
                            ' <a href="/compare" style="color: #4CAF50; text-decoration: underline; font-weight: bold;">Перейти</a>',
                    );
                }

                const th = element.closest(
                    "th.b-comparison__cell--flat-header",
                );
                if (!th) {
                    if (container) hidePreloader(container);
                    return;
                }

                const flatId = th.dataset.flat;
                const table = th.closest(".b-comparison__table");
                if (!table) {
                    if (container) hidePreloader(container);
                    return;
                }

                const elementsToRemove = table.querySelectorAll(
                    `[data-flat="${flatId}"]`,
                );

                const columnWrapper = document.createElement("div");
                columnWrapper.className = "b-comparison__column-wrapper";

                elementsToRemove.forEach((el) => {
                    const wrapper = document.createElement("div");
                    wrapper.className = "b-comparison__column-item";
                    el.parentNode.insertBefore(wrapper, el);
                    wrapper.appendChild(el);
                    columnWrapper.appendChild(wrapper);
                });

                columnWrapper.style.cssText = `
                    display: flex;
                    flex-direction: column;
                    opacity: 1;
                    transition: all 0.3s ease;
                `;

                setTimeout(() => {
                    columnWrapper.style.opacity = "0";
                    columnWrapper.style.transform = "scale(0.8)";
                    columnWrapper.style.width = "0";
                    columnWrapper.style.overflow = "hidden";
                    columnWrapper.style.margin = "0";
                    columnWrapper.style.padding = "0";
                }, 50);

                setTimeout(() => {
                    elementsToRemove.forEach((el) => {
                        el.remove();
                    });
                    columnWrapper.remove();

                    updateSwitchNumbers(table);

                    const remainingHeaders = table.querySelectorAll(
                        ".b-comparison__cell--flat-header",
                    );

                    if (remainingHeaders.length === 0) {
                        if (container) {
                            hidePreloader(container);
                            showEmptyMessage(container);
                        }
                        showCustomNotification(
                            'Все квартиры удалены из сравнения. <a href="/compare" style="color: #f44336; text-decoration: underline; font-weight: bold;">Перейти</a>',
                        );
                    } else {
                        if (container) hidePreloader(container);
                        showCustomNotification(
                            'Квартира удалена из сравнения. <a href="/compare" style="color: #f44336; text-decoration: underline; font-weight: bold;">Перейти</a>',
                        );
                    }

                    if (
                        typeof window.initFavAndCompareHandlers === "function"
                    ) {
                        window.initFavAndCompareHandlers();
                    }

                    const checkbox = document.getElementById("diff");
                    if (checkbox && checkbox.checked) {
                        if (typeof updateDiffRows === "function") {
                            updateDiffRows(table);
                        }
                    }
                }, 400);
            })
            .catch((error) => {
                console.error("Ошибка:", error);
                alertError.show("Не удалось удалить квартиру из сравнения");
                if (container) hidePreloader(container);
            });
    }

    function updateSwitchNumbers(table) {
        const headers = table.querySelectorAll(
            ".b-comparison__cell--flat-header",
        );
        headers.forEach((header, index) => {
            const switchValue = header.querySelector(
                ".b-comparison__switch-value",
            );
            if (switchValue) {
                const total = headers.length;
                switchValue.textContent = `${index + 1}/${total}`;
            }

            const prevBtn = header.querySelector(
                ".b-comparison__switch-btn:first-child",
            );
            const nextBtn = header.querySelector(
                ".b-comparison__switch-btn:last-child",
            );

            if (prevBtn) {
                if (index === 0) {
                    prevBtn.classList.add("--disabled");
                } else {
                    prevBtn.classList.remove("--disabled");
                }
            }

            if (nextBtn) {
                if (index === headers.length - 1) {
                    nextBtn.classList.add("--disabled");
                } else {
                    nextBtn.classList.remove("--disabled");
                }
            }
        });
    }

    function showEmptyMessage(container) {
        const existingMessage = container.querySelector(
            ".b-comparison__empty-message",
        );
        if (existingMessage) existingMessage.remove();

        const wrapper = container.querySelector(".b-comparison__wrapper");
        const scroll = container.querySelector(".b-comparison__scroll");
        const table = container.querySelector(".b-comparison__table");

        if (wrapper) wrapper.style.display = "none";
        if (scroll) scroll.style.display = "none";
        if (table) table.style.display = "none";

        const emptyMessage = document.createElement("div");
        emptyMessage.className = "b-comparison__empty-message";
        emptyMessage.innerHTML = `
            <p style="font-size: 20px; color: #333; margin-bottom: 30px;">Нет квартир для сравнения</p>
            <button class="b-btn b-btn_lg b-btn_brand" type="button">Выбрать квартиру</button>
        `;
        emptyMessage.style.cssText = `
            text-align: center;
            padding: 60px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #fff;
            border-radius: 8px;
        `;

        container.appendChild(emptyMessage);

        const button = emptyMessage.querySelector(".b-btn");
        if (button) {
            button.addEventListener("click", function () {
                window.location.href = "/realty-search";
            });
        }
    }

    function initFavAndCompareHandlers() {
        document
            .querySelectorAll(
                '[data-js-add-fav="true"]:not([data-listener-added])',
            )
            .forEach((element) => {
                element.setAttribute("data-listener-added", "true");
                element.addEventListener("click", function (e) {
                    e.preventDefault();
                    const id = this.dataset.apartmentId;
                    if (id) toggleAction(`/favorites/${id}/toggle`, this);
                });
            });

        document
            .querySelectorAll(
                '[data-js-add-comparison="true"]:not([data-listener-added])',
            )
            .forEach((element) => {
                element.setAttribute("data-listener-added", "true");
                element.addEventListener("click", function (e) {
                    e.preventDefault();
                    const id = this.dataset.apartmentId;
                    if (id) toggleAction(`/compare/${id}/toggle`, this);
                });
            });

        document
            .querySelectorAll(
                '[data-js-comp-delete="true"]:not([data-listener-added])',
            )
            .forEach((element) => {
                element.setAttribute("data-listener-added", "true");
                element.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const id = this.dataset.apartmentId;
                    if (id) removeFromComparison(`/compare/${id}/toggle`, this);
                });
            });
    }

    initFavAndCompareHandlers();
    window.initFavAndCompareHandlers = initFavAndCompareHandlers;

    const container = document.querySelector('[data-js-sort-container="true"]');
    if (container) {
        const table = container.querySelector(".b-comparison__table");
        if (table) {
            const headers = table.querySelectorAll(
                ".b-comparison__cell--flat-header",
            );
            if (headers.length === 0) {
                showEmptyMessage(container);
            }
        }
    }
});

//===== Sync parking SVG size with image =====//
(function () {
    "use strict";

    function syncSvgSizeWithImage(img, svg) {
        if (!img || !svg) return;

        const apply = () => {
            const w = img.naturalWidth;
            const h = img.naturalHeight;

            if (!w || !h) return;

            const currentW = parseFloat(svg.getAttribute("width"));
            const currentH = parseFloat(svg.getAttribute("height"));
            const currentVB = svg.getAttribute("viewBox");
            const targetVB = `0 0 ${w} ${h}`;

            if (currentW === w && currentH === h && currentVB === targetVB)
                return;

            svg.setAttribute("width", w);
            svg.setAttribute("height", h);
            svg.setAttribute("viewBox", targetVB);

            if (!svg.hasAttribute("preserveAspectRatio")) {
                svg.setAttribute("preserveAspectRatio", "xMidYMid meet");
            }
        };

        if (img.complete && img.naturalWidth) {
            apply();
        } else {
            img.addEventListener("load", apply, { once: true });
            img.addEventListener(
                "error",
                () => {
                    console.warn(
                        "Не удалось загрузить изображение для синхронизации SVG:",
                        img.src,
                    );
                },
                { once: true },
            );
        }
    }

    function initParkingSvgSync(root = document) {
        const images = root.querySelectorAll(
            'img[data-get-img-size="parking"]',
        );
        if (!images.length) return;

        images.forEach((img) => {
            const wrapper =
                img.closest("[data-parking-wrapper]") || img.parentElement;
            const svg = wrapper?.querySelector(
                'svg[data-svg-resize="parking"]',
            );
            if (!svg) return;

            if (img.dataset.svgSyncDone === "true") return;
            img.dataset.svgSyncDone = "true";

            syncSvgSizeWithImage(img, svg);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", () =>
            initParkingSvgSync(),
        );
    } else {
        initParkingSvgSync();
    }

    const observer = new MutationObserver((mutations) => {
        let shouldInit = false;

        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (node.nodeType !== 1) return;

                if (
                    node.matches &&
                    node.matches('img[data-get-img-size="parking"]')
                ) {
                    shouldInit = true;
                } else if (
                    node.querySelectorAll &&
                    node.querySelector('img[data-get-img-size="parking"]')
                ) {
                    shouldInit = true;
                }
            });

            if (
                mutation.type === "attributes" &&
                mutation.attributeName === "src" &&
                mutation.target.matches &&
                mutation.target.matches('img[data-get-img-size="parking"]')
            ) {
                mutation.target.dataset.svgSyncDone = "";
                shouldInit = true;
            }
        });

        if (shouldInit) {
            setTimeout(() => initParkingSvgSync(), 50);
        }
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true,
        attributes: true,
        attributeFilter: ["src"],
    });

    window.initParkingSvgSync = initParkingSvgSync;
})();
//===== Sync parking SVG size with image END =====//
