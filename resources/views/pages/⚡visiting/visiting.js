const visitingPage = $wire.$el;

visitingPage.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;

    const link = event.target.closest('a[href^="#visiting-category-"]');
    const targetId = link?.getAttribute('href')?.slice(1);
    const section = targetId ? document.getElementById(targetId) : null;

    if (!link || !section) return;

    event.preventDefault();
    window.history.pushState(null, '', link.hash);
    section.scrollIntoView({
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
        block: 'start',
    });
});