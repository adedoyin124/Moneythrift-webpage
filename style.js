const menuToggle = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");

function closeMenu() {
    if (!menuToggle || !navLinks) return;

    menuToggle.classList.remove("is-open");
    navLinks.classList.remove("is-open");
    menuToggle.setAttribute("aria-expanded", "false");
    menuToggle.setAttribute("aria-label", "Open navigation menu");
}

function openMenu() {
    if (!menuToggle || !navLinks) return;

    menuToggle.classList.add("is-open");
    navLinks.classList.add("is-open");
    menuToggle.setAttribute("aria-expanded", "true");
    menuToggle.setAttribute("aria-label", "Close navigation menu");
}

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", () => {
        const isOpen = menuToggle.getAttribute("aria-expanded") === "true";

        if (isOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    navLinks.addEventListener("click", (event) => {
        if (event.target.closest("a")) {
            closeMenu();
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && menuToggle.getAttribute("aria-expanded") === "true") {
            closeMenu();
            menuToggle.focus();
        }
    });

    window.addEventListener("resize", () => {
        if (window.innerWidth > 900) {
            closeMenu();
        }
    });
}

(function initStoryboard() {
    const heroEl = document.querySelector(".mt-hero");
    if (!heroEl) return;

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reduceMotion) document.documentElement.classList.add("reduced-motion");

    const scenes = Array.from(heroEl.querySelectorAll(".scene"));
    const tlItems = Array.from(heroEl.querySelectorAll(".tl-item"));
    const tlFills = tlItems.map((item) => item.querySelector(".tl-fill"));
    const playBtn = heroEl.querySelector(".play-pause");
    const duration = 4200;
    let current = 0;
    let playing = !reduceMotion;
    let timerId = null;

    if (!scenes.length || !tlItems.length || !playBtn) return;

    const data = {
        totalSavings: parseInt(heroEl.dataset.totalSavings, 10) || 128400,
        weeklyTrend: parseInt(heroEl.dataset.weeklyTrend, 10) || 12,
        payoutPercent: parseInt(heroEl.dataset.payoutPercent, 10) || 78
    };

    const pauseIcon = '<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="4" y="3" width="6" height="18" rx="1.5"/><rect x="14" y="3" width="6" height="18" rx="1.5"/></svg>';
    const playIcon = '<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 4l15 8-15 8V4z"/></svg>';

    function get(selector) {
        return heroEl.querySelector(selector);
    }

    function drawStroke(el, fullLen) {
        if (!el) return;

        if (reduceMotion) {
            el.style.transition = "none";
            el.style.strokeDashoffset = "0";
            return;
        }

        el.style.transition = "none";
        el.style.strokeDashoffset = fullLen;
        void el.getBoundingClientRect();

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                el.style.transition = "stroke-dashoffset 1.6s cubic-bezier(.22,.8,.28,1)";
                el.style.strokeDashoffset = "0";
            });
        });
    }

    function slideIn(el, delay) {
        if (!el) return;

        if (reduceMotion) {
            el.style.transition = "none";
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
            return;
        }

        el.style.transition = "none";
        el.style.opacity = "0";
        el.style.transform = "translateY(28px)";
        void el.getBoundingClientRect();

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                el.style.transition = `opacity 600ms ease ${delay}ms, transform 600ms cubic-bezier(.22,.8,.28,1) ${delay}ms`;
                el.style.opacity = "1";
                el.style.transform = "translateY(0)";
            });
        });
    }

    function fillBar(el, pct) {
        if (!el) return;

        if (reduceMotion) {
            el.style.transition = "none";
            el.style.width = `${pct}%`;
            return;
        }

        el.style.transition = "none";
        el.style.width = "0%";
        void el.getBoundingClientRect();

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                el.style.transition = "width 1.4s cubic-bezier(.22,.8,.28,1)";
                el.style.width = `${pct}%`;
            });
        });
    }

    function tweenScene3() {
        const ring = get("#pctRing");
        const pctNum = get("#pctNum");
        const amtFigure = get("#amtFigure");
        const amtTrend = get("#amtTrend");
        const fullLen = 515;

        if (!ring || !pctNum || !amtFigure || !amtTrend) return;

        if (reduceMotion) {
            ring.style.transition = "none";
            ring.style.strokeDashoffset = "0";
            pctNum.textContent = "100%";
            amtFigure.innerHTML = `&#8358;${data.totalSavings.toLocaleString()}`;
            amtTrend.textContent = `+${data.weeklyTrend}%`;
            return;
        }

        ring.style.transition = "none";
        ring.style.strokeDashoffset = fullLen;
        void ring.getBoundingClientRect();

        const animationDuration = 2200;
        let start = null;

        function tick(timestamp) {
            if (!start) start = timestamp;

            const progress = Math.min((timestamp - start) / animationDuration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);

            ring.style.strokeDashoffset = (fullLen * (1 - eased)).toFixed(1);
            pctNum.textContent = `${Math.round(eased * 100)}%`;
            amtFigure.innerHTML = `&#8358;${Math.round(eased * data.totalSavings).toLocaleString()}`;
            amtTrend.textContent = `+${Math.round(eased * data.weeklyTrend)}%`;

            if (progress < 1) requestAnimationFrame(tick);
        }

        requestAnimationFrame(tick);
    }

    const sceneInit = {
        1: () => {
            drawStroke(get("#commRing"), 628);
            drawStroke(get("#commPentagon"), 510);
        },
        2: () => tweenScene3(),
        3: () => {
            slideIn(get("#cardBalance"), 0);
            slideIn(get("#cardGroups"), 120);
            slideIn(get("#cardPayout"), 240);
            window.setTimeout(() => fillBar(get("#payoutFill"), data.payoutPercent), 520);
        },
        4: () => drawStroke(get("#finaleRing"), 540)
    };

    function setSceneVisual(index) {
        scenes.forEach((scene, sceneIndex) => {
            scene.classList.toggle("active", sceneIndex === index);
        });

        tlItems.forEach((item, itemIndex) => {
            item.classList.toggle("current", itemIndex === index);
            item.setAttribute("aria-selected", itemIndex === index ? "true" : "false");

            const fill = tlFills[itemIndex];
            if (!fill) return;

            fill.style.transition = "none";
            fill.style.width = itemIndex < index ? "100%" : "0%";
        });

        void document.body.offsetWidth;

        if (playing) {
            const currentFill = tlFills[index];

            if (currentFill) {
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        currentFill.style.transition = `width ${duration}ms linear`;
                        currentFill.style.width = "100%";
                    });
                });
            }
        }

        const init = sceneInit[index];
        if (init) init();
    }

    function goTo(index) {
        window.clearTimeout(timerId);
        current = (index + scenes.length) % scenes.length;
        setSceneVisual(current);

        if (playing) {
            timerId = window.setTimeout(() => goTo(current + 1), duration);
        }
    }

    function togglePlay() {
        playing = !playing;
        playBtn.setAttribute("aria-label", playing ? "Pause storyboard playback" : "Play storyboard playback");
        playBtn.innerHTML = playing ? pauseIcon : playIcon;

        if (playing) {
            goTo(current);
            return;
        }

        window.clearTimeout(timerId);
        const currentFill = tlFills[current];

        if (currentFill) {
            const width = getComputedStyle(currentFill).width;
            currentFill.style.transition = "none";
            currentFill.style.width = width;
        }
    }

    tlItems.forEach((item, index) => {
        item.addEventListener("click", () => goTo(index));
    });

    playBtn.addEventListener("click", togglePlay);
    playBtn.innerHTML = playing ? pauseIcon : playIcon;
    playBtn.setAttribute("aria-label", playing ? "Pause storyboard playback" : "Play storyboard playback");

    goTo(0);
})();

// Future-ready if you want controls later

document.addEventListener("DOMContentLoaded", () => {
    const track = document.querySelector(".testimonial-track");

    track.addEventListener("mouseenter", () => {
        track.style.animationPlayState = "paused";
    });

    track.addEventListener("mouseleave", () => {
        track.style.animationPlayState = "running";
    });
});

const items = document.querySelectorAll(".FAQ-item");

items.forEach(item => {
    item.addEventListener("click", () => {
        // close others (optional, makes it cleaner)
        items.forEach(el => {
            if (el !== item) el.classList.remove("active");
        });

        item.classList.toggle("active");
    });
});