const counters = $wire.$el.querySelectorAll("span[data-target]");
const animationFrames = new Set();
const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return;

        counterObserver.unobserve(target);
        const value = Number(target.dataset.target);

        if (!Number.isFinite(value) || value < 0 || !Number.isInteger(value)) {
            console.error("Invalid count-up target:", target.dataset.target);
            return;
        }

        if (reducedMotion.matches) {
            target.textContent = `${value} +`;
            return;
        }

        let start;
        const animate = (time) => {
            if (start === undefined) start = time;
            const progress = Math.min((time - start) / 1500, 1);
            target.textContent = `${Math.floor(value * progress)} +`;

            if (progress < 1) {
                const frame = requestAnimationFrame((nextTime) => {
                    animationFrames.delete(frame);
                    animate(nextTime);
                });
                animationFrames.add(frame);
            }
        };

        animate(performance.now());
    });
});

counters.forEach((counter) => counterObserver.observe(counter));

document.addEventListener("livewire:navigating", () => {
    counterObserver.disconnect();
    animationFrames.forEach((frame) => cancelAnimationFrame(frame));
}, { once: true });

const gridEl = $wire.$el.querySelector("#countdown-grid");

if (gridEl) {
    const targetDate = new Date(gridEl.dataset.countdownDate).getTime();
    const daysEl = gridEl.querySelector("#days");
    const hoursEl = gridEl.querySelector("#hours");
    const minutesEl = gridEl.querySelector("#minutes");
    const secondsEl = gridEl.querySelector("#seconds");
    const finishedEl = $wire.$el.querySelector("#countdown-finished");

    function updateValue(el, newValue) {
        const formatted = String(newValue).padStart(2, "0");
        if (el.textContent !== formatted) {
            el.textContent = formatted;
            el.classList.add("scale-105");
            setTimeout(() => el.classList.remove("scale-105"), 180);
        }
    }

    if (!Number.isFinite(targetDate)) {
        console.error("Invalid countdown date:", gridEl.dataset.countdownDate);
    } else {
        function updateCountdown() {
            const distance = targetDate - Date.now();

            if (distance <= 0) {
                clearInterval(timer);
                updateValue(daysEl, 0);
                updateValue(hoursEl, 0);
                updateValue(minutesEl, 0);
                updateValue(secondsEl, 0);
                finishedEl.classList.remove("hidden");
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor(
                (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60),
            );
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            updateValue(daysEl, days);
            updateValue(hoursEl, hours);
            updateValue(minutesEl, minutes);
            updateValue(secondsEl, seconds);
        }

        const timer = setInterval(updateCountdown, 1000);
        updateCountdown();
        document.addEventListener("livewire:navigating", () => clearInterval(timer), { once: true });
    }
}
