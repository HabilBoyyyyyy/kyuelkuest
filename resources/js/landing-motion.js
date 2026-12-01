const SCRAMBLE_CHARS = "0123456789ABCDEF_SELECT";

function clamp01(val) {
    return Math.max(0, Math.min(1, val));
}

function readSkyColors() {
    const isDark =
        document.documentElement.getAttribute("data-theme") === "dark";
    return isDark
        ? {
              bgTop: "#0e0e10",
              bgMid: "#17171a",
              bgEnd: "#0e0e10",
              wash: "rgba(255, 138, 61, 0.14)",
              starPrimary: [255, 210, 63],
              starSecondary: [63, 213, 222],
          }
        : {
              bgTop: "#ffffff",
              bgMid: "#eeeef0",
              bgEnd: "#ffffff",
              wash: "rgba(255, 138, 61, 0.10)",
              starPrimary: [117, 87, 0],
              starSecondary: [10, 102, 110],
          };
}

function createMulberry32(seed) {
    let a = seed >>> 0;
    return function next() {
        a = (a + 0x6d2b79f5) | 0;
        let t = Math.imul(a ^ (a >>> 15), 1 | a);
        t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
        return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
}

function mountLandingSky(canvas) {
    const ctx = canvas.getContext("2d");
    if (!ctx) return () => {};

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    let palette = readSkyColors();
    let stars = [];
    let vw = 0;
    let vh = 0;
    let docHeight = 3200;
    let dpr = 1;
    let rafId = 0;
    let pointerX = 0.5;
    let pointerY = 0.3;

    const buildStars = () => {
        docHeight = Math.max(
            document.documentElement.scrollHeight,
            window.innerHeight * 2.5,
        );
        const rng = createMulberry32(20261130);
        const targetPool = Math.min(260, Math.max(120, Math.round(vw * 0.14)));
        const nextStars = [];

        // Rejection sampling: dense in the hero (u near 0), smoothly decreasing down the page (u -> 1)
        for (let i = 0; i < targetPool * 2.2; i++) {
            const u = rng();
            const densityWeight = Math.pow(Math.max(0, 1 - u * 0.96), 1.75);
            if (rng() > densityWeight * 0.95 + 0.04) continue;

            const isDriftDot = rng() < 0.36;
            nextStars.push({
                nx: rng(),
                y: u * docHeight,
                u,
                radius: isDriftDot ? 1.4 + rng() * 1.6 : 3.2 + rng() * 4.5,
                isDot: isDriftDot,
                secondary: rng() < 0.24,
                phase: rng() * Math.PI * 2,
                speed: 0.7 + rng() * 1.1,
                parallax: 0.86 + rng() * 0.26,
                driftSpeed: 4 + rng() * 8,
                baseAlpha: (0.28 + rng() * 0.52) * Math.max(0.08, 1 - u * 0.88),
            });
        }

        stars = nextStars;
    };

    const resize = () => {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        vw = window.innerWidth;
        vh = window.innerHeight;
        canvas.width = Math.floor(vw * dpr);
        canvas.height = Math.floor(vh * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        buildStars();
        render(performance.now());
    };

    const drawSparkle = (x, y, r, color, alpha) => {
        if (alpha <= 0.01) return;
        ctx.fillStyle = `rgba(${color[0]}, ${color[1]}, ${color[2]}, ${alpha.toFixed(3)})`;
        ctx.beginPath();
        ctx.moveTo(x, y - r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.quadraticCurveTo(x, y, x, y + r);
        ctx.quadraticCurveTo(x, y, x - r, y);
        ctx.quadraticCurveTo(x, y, x, y - r);
        ctx.fill();
    };

    const drawDot = (x, y, r, color, alpha) => {
        if (alpha <= 0.01) return;
        ctx.fillStyle = `rgba(${color[0]}, ${color[1]}, ${color[2]}, ${alpha.toFixed(3)})`;
        ctx.beginPath();
        ctx.arc(x, y, r, 0, Math.PI * 2);
        ctx.fill();
    };

    const render = (now) => {
        if (!canvas.isConnected) return;

        const scrollY = window.scrollY || 0;
        const maxScroll = Math.max(1, docHeight - vh);
        const scrollRatio = clamp01(scrollY / maxScroll);
        const t = reducedMotion ? 0 : now * 0.001;

        ctx.clearRect(0, 0, vw, vh);

        // Global scroll-based fade factor so stars soften cleanly as you reach the footer
        const pageFade = 1 - scrollRatio * 0.72;

        for (let i = 0; i < stars.length; i++) {
            const s = stars[i];
            const driftOffset =
                s.isDot && !reducedMotion
                    ? -((t * s.driftSpeed + s.phase * 15) % 64)
                    : 0;
            const sy =
                s.y - scrollY * s.parallax + driftOffset + (pointerY - 0.5) * 8;

            if (sy < -24 || sy > vh + 24) continue;

            const sx = s.nx * vw + (pointerX - 0.5) * (s.parallax - 1) * 32;
            const twinkle = reducedMotion
                ? 0.75
                : 0.42 + 0.58 * (0.5 + 0.5 * Math.sin(t * s.speed + s.phase));
            const alpha = s.baseAlpha * twinkle * pageFade;
            const color = s.secondary
                ? palette.starSecondary
                : palette.starPrimary;

            if (s.isDot) {
                drawDot(sx, sy, s.radius, color, alpha);
            } else {
                const scale = reducedMotion ? 1 : 0.72 + 0.28 * twinkle;
                drawSparkle(sx, sy, s.radius * scale, color, alpha);
            }
        }
    };

    const loop = (now) => {
        if (!canvas.isConnected) return;
        render(now);
        rafId = requestAnimationFrame(loop);
    };

    const onPointerMove = (e) => {
        if (!vw || !vh) return;
        pointerX = e.clientX / vw;
        pointerY = e.clientY / vh;
    };

    const themeObserver = new MutationObserver(() => {
        palette = readSkyColors();
        if (reducedMotion) render(performance.now());
    });
    themeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ["data-theme"],
    });

    const resizeObserver = new ResizeObserver(() => {
        docHeight = Math.max(
            document.documentElement.scrollHeight,
            window.innerHeight * 2.5,
        );
        buildStars();
        if (reducedMotion) render(performance.now());
    });
    resizeObserver.observe(document.body);

    window.addEventListener("resize", resize, { passive: true });
    if (!reducedMotion) {
        window.addEventListener("pointermove", onPointerMove, {
            passive: true,
        });
    } else {
        window.addEventListener("scroll", () => render(performance.now()), {
            passive: true,
        });
    }

    resize();
    if (!reducedMotion) {
        rafId = requestAnimationFrame(loop);
    }

    return () => {
        if (rafId) cancelAnimationFrame(rafId);
        themeObserver.disconnect();
        resizeObserver.disconnect();
        window.removeEventListener("resize", resize);
        window.removeEventListener("pointermove", onPointerMove);
    };
}

function runScramble(el) {
    const target = el.dataset.scramble || el.textContent?.trim() || "";
    if (!target) return;

    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        el.textContent = target;
        return;
    }

    if (el._scrambleTimer) {
        window.clearInterval(el._scrambleTimer);
    }

    let step = 0;
    const total = Math.max(8, target.length * 2);
    el._scrambleTimer = window.setInterval(() => {
        if (!el.isConnected) {
            window.clearInterval(el._scrambleTimer);
            return;
        }
        step++;
        const settled = Math.floor((step / total) * target.length);
        let next = "";
        for (let i = 0; i < target.length; i++) {
            const ch = target[i];
            if (i < settled || ch === " " || ch === "/" || ch === "·") {
                next += ch;
            } else {
                next += SCRAMBLE_CHARS[(i * 5 + step) % SCRAMBLE_CHARS.length];
            }
        }
        el.textContent = next;
        if (step >= total) {
            el.textContent = target;
            window.clearInterval(el._scrambleTimer);
            el._scrambleTimer = null;
        }
    }, 26);
}

function runCountUp(el) {
    const target = Number(el.dataset.countUp || 0);
    const suffix = el.dataset.countSuffix || "";
    const decimals = Number(el.dataset.countDecimals || 0);

    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        el.textContent = `${target.toFixed(decimals)}${suffix}`;
        return;
    }

    if (el._countRaf) cancelAnimationFrame(el._countRaf);

    const start = performance.now();
    const duration = 520;

    const step = (now) => {
        const t = clamp01((now - start) / duration);
        const eased = 1 - Math.pow(1 - t, 3);
        const val = target * eased;
        el.textContent = `${val.toFixed(decimals)}${suffix}`;
        if (t < 1) {
            el._countRaf = requestAnimationFrame(step);
        } else {
            el.textContent = `${target.toFixed(decimals)}${suffix}`;
            el._countRaf = null;
        }
    };

    el._countRaf = requestAnimationFrame(step);
}

function mountScrollChoreography(root) {
    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    const header = document.getElementById("site-header");
    const progressBar = root.querySelector("[data-scroll-progress]");
    const heroArt = root.querySelector("[data-hero-art]");
    const heroCopy = root.querySelector("[data-hero-copy]");
    const scrollCue = root.querySelector("[data-scroll-cue]");
    const revealItems = Array.from(root.querySelectorAll("[data-reveal]"));
    const drawPaths = Array.from(root.querySelectorAll("[data-draw-path]"));
    const scrubBands = Array.from(root.querySelectorAll("[data-scroll-band]"));

    drawPaths.forEach((path) => {
        if (typeof path.getTotalLength === "function") {
            const len = path.getTotalLength();
            path.dataset.pathLen = String(len);
            path.style.strokeDasharray = `${len}`;
            path.style.strokeDashoffset = reducedMotion ? "0" : `${len}`;
        }
    });

    if (reducedMotion) {
        revealItems.forEach((el) => {
            el.dataset.in = "true";
        });
        return () => {};
    }

    let lastY = window.scrollY || 0;
    let direction = "down";
    let tickScheduled = false;

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const el = entry.target;
                if (entry.isIntersecting) {
                    const rect = entry.boundingClientRect;
                    const fromTop =
                        direction === "up" &&
                        rect.top < window.innerHeight * 0.4;
                    el.dataset.from = fromTop ? "top" : "bottom";
                    el.dataset.in = "true";

                    el.querySelectorAll("[data-scramble]").forEach(runScramble);
                    el.querySelectorAll("[data-count-up]").forEach(runCountUp);
                    if (el.hasAttribute("data-scramble")) runScramble(el);
                    if (el.hasAttribute("data-count-up")) runCountUp(el);
                } else {
                    const rect = entry.boundingClientRect;
                    el.dataset.from = rect.top > 0 ? "bottom" : "top";
                    el.dataset.in = "false";
                }
            });
        },
        {
            threshold: 0.01,
            rootMargin: "48px 0px -24px 0px",
        },
    );

    revealItems.forEach((el) => {
        el.dataset.in = "false";
        el.dataset.from = "bottom";
        io.observe(el);
    });

    const updateScrollFrames = () => {
        tickScheduled = false;
        const y = window.scrollY || 0;
        if (Math.abs(y - lastY) > 1) {
            direction = y >= lastY ? "down" : "up";
            lastY = y;
        }

        const vh = window.innerHeight || 900;
        const maxScroll = Math.max(
            1,
            document.documentElement.scrollHeight - vh,
        );
        const progress = clamp01(y / maxScroll);

        if (header) {
            header.toggleAttribute("data-scrolled", y > 12);
        }
        if (progressBar) {
            progressBar.style.transform = `scaleX(${progress.toFixed(4)})`;
        }

        // Hero depth parallax when scrolling down/up without cutting the SVG bounds
        const heroP = clamp01(y / (vh * 0.9));
        if (heroCopy) {
            heroCopy.style.transform = `translate3d(0, ${(heroP * -24).toFixed(1)}px, 0)`;
            heroCopy.style.opacity = `${(1 - heroP * 0.4).toFixed(3)}`;
        }
        if (heroArt) {
            heroArt.style.transform = `translate3d(0, ${(heroP * -16).toFixed(1)}px, 0)`;
            heroArt.style.opacity = `${(1 - heroP * 0.25).toFixed(3)}`;
        }
        if (scrollCue) {
            scrollCue.style.opacity = `${clamp01(1 - heroP * 3.2).toFixed(3)}`;
        }

        // Continuous bidirectional scroll progress (--sp) on bands and SVG stroke drawing
        scrubBands.forEach((band) => {
            const rect = band.getBoundingClientRect();
            const sp = clamp01((vh - rect.top) / (vh + rect.height));
            band.style.setProperty("--sp", sp.toFixed(4));

            band.querySelectorAll("[data-draw-path]").forEach((path) => {
                const len = Number(path.dataset.pathLen || 0);
                if (!len) return;
                const start = Number(path.dataset.drawStart ?? 0.14);
                const end = Number(path.dataset.drawEnd ?? 0.72);
                const drawP = clamp01(
                    (sp - start) / Math.max(0.01, end - start),
                );
                path.style.strokeDashoffset = (len * (1 - drawP)).toFixed(2);
            });
        });
    };

    const onScroll = () => {
        if (!tickScheduled) {
            tickScheduled = true;
            requestAnimationFrame(updateScrollFrames);
        }
    };

    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll, { passive: true });
    updateScrollFrames();

    return () => {
        io.disconnect();
        window.removeEventListener("scroll", onScroll);
        window.removeEventListener("resize", onScroll);
    };
}

function mountTiltCards(root) {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        return () => {};
    }

    const cards = Array.from(root.querySelectorAll("[data-tilt-card]"));
    const cleanups = [];

    cards.forEach((card) => {
        const onMove = (event) => {
            const rect = card.getBoundingClientRect();
            if (!rect.width || !rect.height) return;
            const px = (event.clientX - rect.left) / rect.width - 0.5;
            const py = (event.clientY - rect.top) / rect.height - 0.5;
            card.style.setProperty("--rx", `${(-py * 5).toFixed(2)}deg`);
            card.style.setProperty("--ry", `${(px * 5).toFixed(2)}deg`);
        };
        const onLeave = () => {
            card.style.setProperty("--rx", "0deg");
            card.style.setProperty("--ry", "0deg");
        };

        card.addEventListener("pointermove", onMove, { passive: true });
        card.addEventListener("pointerleave", onLeave, { passive: true });
        cleanups.push(() => {
            card.removeEventListener("pointermove", onMove);
            card.removeEventListener("pointerleave", onLeave);
        });
    });

    return () => cleanups.forEach((fn) => fn());
}

function mountWorkbenchDemo(root) {
    const demo = root.querySelector("#sql-demo");
    if (!demo) return () => {};

    let scenarios = {};
    try {
        const scriptEl = root.querySelector("#landing-scenarios");
        const raw = scriptEl?.textContent || demo.dataset.scenarios || "{}";
        scenarios = JSON.parse(raw);
    } catch {
        scenarios = {};
    }

    const tabs = Array.from(demo.querySelectorAll("[data-demo-tab]"));
    const featureTriggers = Array.from(
        root.querySelectorAll("[data-feature-trigger]"),
    );
    const runBtn = demo.querySelector("#run-demo");
    const fileLabel = demo.querySelector("[data-demo-file]");
    const codeLines = demo.querySelector("[data-demo-code]");
    const metaLabel = demo.querySelector("[data-demo-meta]");
    const thead = demo.querySelector("[data-demo-head]");
    const tbody = demo.querySelector("[data-demo-body]");
    const matchText = demo.querySelector("[data-demo-match]");

    let currentKey = Object.keys(scenarios)[0] || "sandbox";
    let scanTimer = null;

    const triggerExecutionAnimation = () => {
        demo.dataset.state = "idle";
        void demo.offsetWidth;
        delete demo.dataset.state;

        const lines = Array.from(
            codeLines?.querySelectorAll("[data-sql-line]") || [],
        );
        lines.forEach((line) => line.classList.remove("is-scanning"));

        if (scanTimer) window.clearInterval(scanTimer);

        if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
            let idx = 0;
            const stepScan = () => {
                lines.forEach((l, i) =>
                    l.classList.toggle("is-scanning", i === idx),
                );
                idx++;
                if (idx > lines.length) {
                    window.clearInterval(scanTimer);
                    scanTimer = null;
                    lines.forEach((l) => l.classList.remove("is-scanning"));
                }
            };
            stepScan();
            scanTimer = window.setInterval(stepScan, 110);
        }

        const msCounter = demo.querySelector("[data-demo-ms]");
        if (msCounter) {
            runCountUp(msCounter);
        }
    };

    const selectScenario = (key) => {
        const sc = scenarios[key];
        if (!sc) return;
        currentKey = key;

        tabs.forEach((tab) => {
            const active = tab.dataset.demoTab === key;
            tab.setAttribute("aria-selected", active ? "true" : "false");
            tab.classList.toggle("is-active", active);
        });

        featureTriggers.forEach((trigger) => {
            trigger.classList.toggle(
                "is-active",
                trigger.dataset.featureTrigger === key,
            );
        });

        if (fileLabel) fileLabel.textContent = sc.file;
        if (codeLines) codeLines.innerHTML = sc.codeHtml;
        if (metaLabel) metaLabel.innerHTML = sc.metaHtml;
        if (thead) thead.innerHTML = sc.headHtml;
        if (tbody) tbody.innerHTML = sc.bodyHtml;
        if (matchText) matchText.textContent = sc.match;

        triggerExecutionAnimation();
    };

    tabs.forEach((tab) => {
        tab.addEventListener("click", () =>
            selectScenario(tab.dataset.demoTab),
        );
    });

    featureTriggers.forEach((trigger) => {
        trigger.addEventListener("click", () =>
            selectScenario(trigger.dataset.featureTrigger),
        );
    });

    if (runBtn) {
        runBtn.addEventListener("click", () => triggerExecutionAnimation());
    }

    const backTopBtn = root.querySelector("[data-back-to-top]");
    if (backTopBtn) {
        backTopBtn.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: window.matchMedia("(prefers-reduced-motion: reduce)")
                    .matches
                    ? "auto"
                    : "smooth",
            });
        });
    }

    selectScenario(currentKey);

    return () => {
        if (scanTimer) window.clearInterval(scanTimer);
    };
}

function mountPathExplorer(root) {
    const panel = root.querySelector("#level-panel");
    const dataEl = root.querySelector("#landing-levels");
    if (!panel || !dataEl) return () => {};

    let levels = [];
    try {
        levels = JSON.parse(dataEl.textContent || "[]");
    } catch {
        levels = [];
    }
    if (!levels.length) return () => {};

    const triggers = Array.from(root.querySelectorAll("[data-level-trigger]"));
    const orderEl = panel.querySelector("[data-level-order]");
    const statusEl = panel.querySelector("[data-level-status]");
    const titleEl = panel.querySelector("[data-level-title]");
    const descEl = panel.querySelector("[data-level-desc]");
    const chipsEl = panel.querySelector("[data-level-chips]");
    const fileEl = panel.querySelector("[data-level-file]");
    const codeEl = panel.querySelector("[data-level-code]");

    const selectLevel = (index) => {
        const item = levels[index];
        if (!item) return;

        triggers.forEach((btn, idx) => {
            const active = idx === index;
            btn.classList.toggle("is-active", active);
            btn.setAttribute("aria-selected", active ? "true" : "false");
        });

        panel.dataset.state = "switching";
        void panel.offsetWidth;

        if (orderEl) orderEl.textContent = `${item.order} / 05`;
        if (statusEl) {
            statusEl.textContent = item.statusLabel;
            statusEl.className = `text-xs font-semibold ${item.isPublished ? "text-success" : "text-text-muted"}`;
        }
        if (titleEl) titleEl.textContent = item.title;
        if (descEl) descEl.textContent = item.description;
        if (fileEl) fileEl.textContent = item.file;
        if (codeEl) codeEl.innerHTML = item.codeHtml;
        if (chipsEl) {
            chipsEl.innerHTML = item.chips
                .map(
                    (c) =>
                        `<code class="rounded-md border border-border bg-surface px-2.5 py-1 font-mono text-xs text-text">${c}</code>`,
                )
                .join("");
        }

        delete panel.dataset.state;
    };

    triggers.forEach((btn, idx) => {
        btn.addEventListener("click", () => selectLevel(idx));
    });

    selectLevel(0);

    return () => {};
}

function mountLocaleScrollSave(root) {
    const forms = Array.from(root.querySelectorAll("form[data-locale-form]"));
    const cleanups = [];

    forms.forEach((form) => {
        const onSubmit = () => {
            sessionStorage.setItem(
                "kyuelkuest-restore-scroll",
                String(window.scrollY || 0),
            );
        };
        form.addEventListener("submit", onSubmit);
        cleanups.push(() => form.removeEventListener("submit", onSubmit));
    });

    return () => cleanups.forEach((fn) => fn());
}

function toSinglePlaySvg(rawSvg) {
    let out = rawSvg
        .replace(/6s linear infinite/g, "6s linear 1 forwards")
        .replace(
            /animation-iteration-count:\s*infinite/g,
            "animation-iteration-count:1;animation-fill-mode:forwards",
        );

    out = out.replace(
        /<(animate|animateTransform|animateMotion)\b([^>]*)>/g,
        (full, tag, attrs) => {
            if (attrs.includes('attributeName="stroke-dashoffset"')) {
                return full;
            }

            const nextAttrs = attrs.replace(
                /repeatCount="indefinite"/g,
                'repeatCount="1" fill="freeze"',
            );

            return `<${tag}${nextAttrs}>`;
        },
    );

    return out;
}

function mountHeroAlternator(root) {
    const stage = root.querySelector("[data-hero-stage]");
    const slides = Array.from(root.querySelectorAll("[data-hero-slide]"));
    if (!stage || slides.length < 2) return () => {};

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;
    // Query Loop completes at 3.40s (+0.85s -> 4.25s); Data Flow at 3.90s (+0.78s -> 4.68s);
    // Error-to-Mastery at 4.40s (+0.80s -> 5.20s); Clue Scanner at 3.50s (+0.85s -> 4.35s).
    // All exit glides (0.45s) finish cleanly before each SVG's internal loop-reset fade.
    const SLIDE_HOLD_MS = [4250, 4680, 5200, 4350];
    const LEAVE_CLEANUP_MS = 480;

    const originalSrcMap = new WeakMap();
    const svgTextCache = new Map();
    const slideBlobUrls = new WeakMap();

    slides.forEach((slide) => {
        slide.querySelectorAll("img").forEach((img) => {
            const rawSrc = img.getAttribute("src") || img.src;
            if (rawSrc) {
                originalSrcMap.set(img, rawSrc);
            }
        });
    });

    let activeIndex = 0;
    let rafId = 0;
    let leaveTimer = null;
    let turnStart = performance.now();
    let switching = false;
    let epoch = 0;
    let destroyed = false;

    const getVisibleImg = (slide) => {
        const imgs = Array.from(slide.querySelectorAll("img"));
        return (
            imgs.find(
                (img) => window.getComputedStyle(img).display !== "none",
            ) ||
            imgs[0] ||
            null
        );
    };

    const getOrigSrc = (img) => {
        if (!img) return null;
        return originalSrcMap.get(img) || img.getAttribute("src") || img.src;
    };

    const fetchSvgText = (url) => {
        if (!url) return Promise.resolve(null);
        if (!svgTextCache.has(url)) {
            svgTextCache.set(
                url,
                fetch(url, { credentials: "same-origin" })
                    .then((res) => (res.ok ? res.text() : null))
                    .catch(() => null),
            );
        }
        return svgTextCache.get(url);
    };

    const revokeSlideBlob = (slide, specificUrl = null) => {
        const current = slideBlobUrls.get(slide);
        if (specificUrl) {
            URL.revokeObjectURL(specificUrl);
            if (current === specificUrl) {
                slideBlobUrls.delete(slide);
            }
            return;
        }
        if (current) {
            URL.revokeObjectURL(current);
            slideBlobUrls.delete(slide);
        }
    };

    const createFreshSlideUrl = async (slide) => {
        const img = getVisibleImg(slide);
        const origSrc = getOrigSrc(img);
        if (!img || !origSrc) return null;

        const rawSvg = await fetchSvgText(origSrc);
        if (!rawSvg || destroyed) return null;

        const blob = new Blob([toSinglePlaySvg(rawSvg)], {
            type: "image/svg+xml",
        });
        return { img, origSrc, blobUrl: URL.createObjectURL(blob) };
    };

    const preloadVisibleVariants = () => {
        slides.forEach((slide) => {
            const url = getOrigSrc(getVisibleImg(slide));
            if (url) void fetchSvgText(url);
        });
    };

    const switchToSlide = async (nextIndex, myEpoch) => {
        if (
            switching ||
            destroyed ||
            myEpoch !== epoch ||
            nextIndex === activeIndex
        ) {
            return;
        }
        switching = true;

        const prevSlide = slides[activeIndex];
        const nextSlide = slides[nextIndex];
        if (!prevSlide || !nextSlide) {
            switching = false;
            return;
        }

        const stalePrevBlob = slideBlobUrls.get(prevSlide) || null;
        let freshPayload = null;

        try {
            freshPayload = await createFreshSlideUrl(nextSlide);
            if (destroyed || myEpoch !== epoch) {
                if (freshPayload?.blobUrl) {
                    URL.revokeObjectURL(freshPayload.blobUrl);
                }
                return;
            }

            if (freshPayload) {
                const { img, origSrc, blobUrl } = freshPayload;
                originalSrcMap.set(img, origSrc);
                img.src = blobUrl;
                slideBlobUrls.set(nextSlide, blobUrl);

                try {
                    await img.decode();
                } catch {
                    // Proceed smoothly with freshly assigned SVG even if decode throws
                }
            }

            if (destroyed || myEpoch !== epoch || !stage.isConnected) {
                if (freshPayload?.blobUrl) {
                    revokeSlideBlob(nextSlide, freshPayload.blobUrl);
                }
                return;
            }

            if (leaveTimer) {
                window.clearTimeout(leaveTimer);
                leaveTimer = null;
            }

            // Force deterministic left-to-right clip reveal from initial hidden state
            nextSlide.dataset.state = "hidden";
            void nextSlide.offsetWidth;

            prevSlide.dataset.state = "leaving";
            nextSlide.dataset.state = "active";

            activeIndex = nextIndex;
            turnStart = performance.now();
            preloadVisibleVariants();

            leaveTimer = window.setTimeout(() => {
                if (prevSlide.dataset.state === "leaving") {
                    prevSlide.dataset.state = "hidden";
                }
                if (stalePrevBlob) {
                    revokeSlideBlob(prevSlide, stalePrevBlob);
                }
            }, LEAVE_CLEANUP_MS);
        } catch {
            // Leave current state intact on unexpected failure
        } finally {
            if (myEpoch === epoch) {
                switching = false;
            }
        }
    };

    const restartCurrentSlideFromBeginning = async () => {
        const myEpoch = ++epoch;
        switching = true;
        turnStart = performance.now();

        try {
            const activeSlide = slides[activeIndex];
            if (!activeSlide || destroyed) return;

            const oldBlob = slideBlobUrls.get(activeSlide) || null;
            const payload = await createFreshSlideUrl(activeSlide);
            if (!payload || destroyed || myEpoch !== epoch) {
                if (payload?.blobUrl) URL.revokeObjectURL(payload.blobUrl);
                return;
            }

            const { img, origSrc, blobUrl } = payload;
            originalSrcMap.set(img, origSrc);
            img.src = blobUrl;
            slideBlobUrls.set(activeSlide, blobUrl);

            try {
                await img.decode();
            } catch {
                // Continue smoothly
            }

            if (destroyed || myEpoch !== epoch) {
                revokeSlideBlob(activeSlide, blobUrl);
                return;
            }

            if (oldBlob && oldBlob !== blobUrl) {
                URL.revokeObjectURL(oldBlob);
            }

            turnStart = performance.now();
        } finally {
            if (myEpoch === epoch) {
                switching = false;
            }
        }
    };

    const step = (now) => {
        if (destroyed || !stage.isConnected) return;

        if (!switching && document.visibilityState === "visible") {
            const elapsed = now - turnStart;
            const targetHold = SLIDE_HOLD_MS[activeIndex] ?? SLIDE_HOLD_MS[0];
            if (elapsed >= targetHold) {
                void switchToSlide((activeIndex + 1) % slides.length, epoch);
            }
        }

        rafId = requestAnimationFrame(step);
    };

    const resolveInitialStartTime = (firstImg) => {
        if (!firstImg) return performance.now();
        const url = firstImg.currentSrc || firstImg.src;
        if (url && typeof performance.getEntriesByName === "function") {
            const entries = performance.getEntriesByName(url);
            const last = entries[entries.length - 1];
            if (
                last &&
                typeof last.responseEnd === "number" &&
                last.responseEnd > 0
            ) {
                return last.responseEnd;
            }
        }
        return performance.now();
    };

    let initialImgListener = null;

    const boot = () => {
        if (destroyed || reducedMotion) return;

        const firstSlide = slides[0];
        const firstImg = getVisibleImg(firstSlide);
        preloadVisibleVariants();

        const beginLoop = (initialStart) => {
            if (destroyed) return;
            const age = performance.now() - initialStart;

            if (age > 1200) {
                void restartCurrentSlideFromBeginning();
            } else {
                turnStart = initialStart;
            }

            if (!rafId) {
                rafId = requestAnimationFrame(step);
            }
        };

        if (firstImg && !firstImg.complete) {
            initialImgListener = {
                el: firstImg,
                fn: () => {
                    initialImgListener = null;
                    beginLoop(performance.now());
                },
            };
            firstImg.addEventListener("load", initialImgListener.fn, {
                once: true,
            });
        } else {
            beginLoop(resolveInitialStartTime(firstImg));
        }
    };

    const onVisibilityChange = () => {
        if (destroyed || reducedMotion) return;
        if (document.visibilityState === "visible") {
            void restartCurrentSlideFromBeginning();
        }
    };

    const themeObserver = new MutationObserver(() => {
        if (destroyed || reducedMotion) return;
        preloadVisibleVariants();
        void restartCurrentSlideFromBeginning();
    });

    const breakpointQuery = window.matchMedia("(min-width: 40rem)");
    const onBreakpointChange = () => {
        if (destroyed || reducedMotion) return;
        preloadVisibleVariants();
        void restartCurrentSlideFromBeginning();
    };

    if (!reducedMotion) {
        document.addEventListener("visibilitychange", onVisibilityChange);
        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ["data-theme"],
        });
        if (typeof breakpointQuery.addEventListener === "function") {
            breakpointQuery.addEventListener("change", onBreakpointChange);
        }
        boot();
    }

    return () => {
        destroyed = true;
        epoch += 1;
        if (rafId) cancelAnimationFrame(rafId);
        if (leaveTimer) window.clearTimeout(leaveTimer);
        if (initialImgListener) {
            initialImgListener.el.removeEventListener(
                "load",
                initialImgListener.fn,
            );
        }
        slides.forEach((slide) => revokeSlideBlob(slide));
        document.removeEventListener("visibilitychange", onVisibilityChange);
        themeObserver.disconnect();
        if (typeof breakpointQuery.removeEventListener === "function") {
            breakpointQuery.removeEventListener("change", onBreakpointChange);
        }
    };
}

let activeLandingCleanup = null;

function initLandingMotion() {
    if (activeLandingCleanup) {
        activeLandingCleanup();
        activeLandingCleanup = null;
    }

    const root = document.querySelector("[data-landing-root]");
    if (!root) return;

    const cleanups = [];
    const sky = root.querySelector("[data-landing-sky]");
    if (sky instanceof HTMLCanvasElement) {
        cleanups.push(mountLandingSky(sky));
    }

    cleanups.push(mountHeroAlternator(root));
    cleanups.push(mountScrollChoreography(root));
    cleanups.push(mountTiltCards(root));
    cleanups.push(mountWorkbenchDemo(root));
    cleanups.push(mountPathExplorer(root));
    cleanups.push(mountLocaleScrollSave(root));

    activeLandingCleanup = () => cleanups.forEach((fn) => fn());
}

export function registerLandingMotion() {
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initLandingMotion, {
            once: true,
        });
    } else {
        initLandingMotion();
    }

    document.addEventListener("livewire:navigated", initLandingMotion);
}
