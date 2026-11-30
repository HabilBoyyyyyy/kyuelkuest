const BAYER_4X4 = [
    0 / 16,
    8 / 16,
    2 / 16,
    10 / 16,
    12 / 16,
    4 / 16,
    14 / 16,
    6 / 16,
    3 / 16,
    11 / 16,
    1 / 16,
    9 / 16,
    15 / 16,
    7 / 16,
    13 / 16,
    5 / 16,
];

const GLYPHS = "0123456789abcdef_.:/psql";
const activeCleanups = new Set();

function parseColor(cssColor) {
    const probe = document.createElement("span");
    probe.style.color = cssColor;
    probe.style.display = "none";
    document.body.appendChild(probe);
    const computed = getComputedStyle(probe).color;
    probe.remove();

    const match = computed.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/i);
    if (!match) return [128, 128, 128];
    return [Number(match[1]), Number(match[2]), Number(match[3])];
}

function mixRgb(a, b, t) {
    return [
        Math.round(a[0] + (b[0] - a[0]) * t),
        Math.round(a[1] + (b[1] - a[1]) * t),
        Math.round(a[2] + (b[2] - a[2]) * t),
    ];
}

function readStagePalette() {
    const styles = getComputedStyle(document.documentElement);
    const surface = parseColor(
        styles.getPropertyValue("--color-surface").trim() || "#f7f7f8",
    );
    const border = parseColor(
        styles.getPropertyValue("--color-border").trim() || "#dedee3",
    );
    const secondary = parseColor(
        styles.getPropertyValue("--color-secondary").trim() || "#0a666e",
    );
    const isDark =
        document.documentElement.getAttribute("data-theme") === "dark";

    return {
        base: surface,
        ink: mixRgb(surface, border, isDark ? 0.55 : 0.65),
        accent: mixRgb(surface, secondary, isDark ? 0.18 : 0.14),
    };
}

function mountDitherCanvas(canvas) {
    const ctx = canvas.getContext("2d", { alpha: false });
    if (!ctx) return () => {};

    const stage = canvas.closest("[data-auth-stage]") || canvas.parentElement;
    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    let palette = readStagePalette();
    let pointerX = 0.55;
    let pointerY = 0.45;
    let targetX = 0.55;
    let targetY = 0.45;
    let width = 0;
    let height = 0;
    let frameId = 0;
    let startTime = performance.now();
    let lastDraw = 0;

    const pixelSize = 4;

    const resize = () => {
        const rect = canvas.getBoundingClientRect();
        width = Math.max(1, Math.floor(rect.width / pixelSize));
        height = Math.max(1, Math.floor(rect.height / pixelSize));
        canvas.width = width;
        canvas.height = height;
        renderFrame(performance.now());
    };

    const renderFrame = (now) => {
        if (!canvas.isConnected) return;

        pointerX += (targetX - pointerX) * 0.08;
        pointerY += (targetY - pointerY) * 0.08;

        const t = reducedMotion ? 0 : (now - startTime) * 0.00045;
        const img = ctx.createImageData(width, height);
        const data = img.data;

        for (let y = 0; y < height; y++) {
            const ny = y / height;
            const yMod = (y & 3) << 2;

            for (let x = 0; x < width; x++) {
                const nx = x / width;
                const dx = nx - pointerX;
                const dy = ny - pointerY;
                const dist = Math.sqrt(dx * dx + dy * dy);

                const wave =
                    Math.sin(nx * 5.2 + t + Math.cos(ny * 3.8 - t * 0.7)) *
                        0.5 +
                    Math.cos((nx - ny) * 4.4 - t * 0.8) * 0.35 +
                    Math.exp(-dist * 4.2) * 0.32;

                const value = Math.max(0, Math.min(1, (wave + 0.7) * 0.48));
                const threshold = BAYER_4X4[yMod + (x & 3)];

                let rgb = palette.base;
                if (value > threshold + 0.24) {
                    rgb = palette.accent;
                } else if (value > threshold) {
                    rgb = palette.ink;
                }

                const idx = (y * width + x) * 4;
                data[idx] = rgb[0];
                data[idx + 1] = rgb[1];
                data[idx + 2] = rgb[2];
                data[idx + 3] = 255;
            }
        }

        ctx.putImageData(img, 0, 0);
    };

    const tick = (now) => {
        if (!canvas.isConnected) {
            cleanup();
            return;
        }
        if (now - lastDraw >= 45) {
            lastDraw = now;
            renderFrame(now);
        }
        frameId = requestAnimationFrame(tick);
    };

    const onPointerMove = (event) => {
        if (!stage) return;
        const rect = stage.getBoundingClientRect();
        if (!rect.width || !rect.height) return;
        targetX = (event.clientX - rect.left) / rect.width;
        targetY = (event.clientY - rect.top) / rect.height;
    };

    const observer = new ResizeObserver(resize);
    observer.observe(canvas);

    const themeObserver = new MutationObserver(() => {
        palette = readStagePalette();
        renderFrame(performance.now());
    });
    themeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ["data-theme"],
    });

    if (stage && !reducedMotion) {
        stage.addEventListener("pointermove", onPointerMove, { passive: true });
    }

    resize();
    if (!reducedMotion) {
        frameId = requestAnimationFrame(tick);
    }

    const cleanup = () => {
        if (frameId) cancelAnimationFrame(frameId);
        observer.disconnect();
        themeObserver.disconnect();
        if (stage) {
            stage.removeEventListener("pointermove", onPointerMove);
        }
    };

    return cleanup;
}

function mountNoiseCanvas(canvas) {
    const ctx = canvas.getContext("2d", { alpha: true });
    if (!ctx) return () => {};

    const tile = document.createElement("canvas");
    const size = 160;
    tile.width = size;
    tile.height = size;
    const tileCtx = tile.getContext("2d");
    if (!tileCtx) return () => {};

    const img = tileCtx.createImageData(size, size);
    const data = img.data;
    let seed = 0x9e3779b9;

    for (let i = 0; i < data.length; i += 4) {
        seed = (seed + 0x6d2b79f5) | 0;
        let t = Math.imul(seed ^ (seed >>> 15), 1 | seed);
        t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
        const lum = ((t ^ (t >>> 14)) >>> 0) % 255;

        data[i] = lum;
        data[i + 1] = lum;
        data[i + 2] = lum;
        data[i + 3] = 11;
    }

    tileCtx.putImageData(img, 0, 0);

    const drawPattern = () => {
        const rect = canvas.getBoundingClientRect();
        canvas.width = Math.max(1, Math.floor(rect.width));
        canvas.height = Math.max(1, Math.floor(rect.height));
        const pattern = ctx.createPattern(tile, "repeat");
        if (!pattern) return;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = pattern;
        ctx.fillRect(0, 0, canvas.width, canvas.height);
    };

    const observer = new ResizeObserver(drawPattern);
    observer.observe(canvas);
    drawPattern();

    return () => observer.disconnect();
}

function runDecryptReveal(el) {
    const target = el.dataset.decrypt || el.textContent || "";
    if (!target) return () => {};

    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        el.textContent = target;
        return () => {};
    }

    let step = 0;
    const totalSteps = Math.max(10, target.length);
    const timer = window.setInterval(() => {
        if (!el.isConnected) {
            window.clearInterval(timer);
            return;
        }

        step++;
        const settled = Math.floor((step / totalSteps) * target.length);
        let nextText = "";

        for (let i = 0; i < target.length; i++) {
            const ch = target[i];
            if (i < settled || ch === " " || ch === "·") {
                nextText += ch;
            } else {
                nextText += GLYPHS[(i * 7 + step) % GLYPHS.length];
            }
        }

        el.textContent = nextText;

        if (step >= totalSteps) {
            el.textContent = target;
            window.clearInterval(timer);
        }
    }, 24);

    return () => window.clearInterval(timer);
}

function initAuthStages() {
    for (const cleanup of activeCleanups) {
        cleanup();
    }
    activeCleanups.clear();

    document.querySelectorAll("[data-auth-dither]").forEach((canvas) => {
        if (canvas instanceof HTMLCanvasElement) {
            activeCleanups.add(mountDitherCanvas(canvas));
        }
    });

    document.querySelectorAll("[data-auth-noise]").forEach((canvas) => {
        if (canvas instanceof HTMLCanvasElement) {
            activeCleanups.add(mountNoiseCanvas(canvas));
        }
    });

    document.querySelectorAll("[data-decrypt]").forEach((el) => {
        activeCleanups.add(runDecryptReveal(el));
    });
}

export function registerAuthStage() {
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAuthStages, {
            once: true,
        });
    } else {
        initAuthStages();
    }

    document.addEventListener("livewire:navigated", initAuthStages);
}
