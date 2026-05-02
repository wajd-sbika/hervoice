// HerVoice — main.js

// Menu burger mobile
function toggleMenu() {
    document.getElementById('navMobile').classList.toggle('open');
}

// Animation compteurs
function animateCounters() {
    document.querySelectorAll('[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count);
        let current = 0;
        const step = Math.ceil(target / 50);
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current.toLocaleString('fr-FR');
            if (current >= target) clearInterval(timer);
        }, 30);
    });
}

// Animation barres de progression
function animateBars() {
    document.querySelectorAll('.bar-fill[data-width]').forEach(bar => {
        setTimeout(() => {
            bar.style.width = bar.dataset.width;
        }, 300);
    });
}

// Intersection Observer pour déclencher les animations
function setupObservers() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                if (entry.target.classList.contains('stats-bar')) animateCounters();
                if (entry.target.classList.contains('bars-section')) animateBars();
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll('.stats-bar, .bars-section').forEach(el => observer.observe(el));
}

// Filtres témoignages (côté client)
function setupFilters() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const cat = this.dataset.cat;
            // Redirection avec paramètre
            const url = new URL(window.location.href);
            if (cat === 'all') {
                url.searchParams.delete('cat');
            } else {
                url.searchParams.set('cat', cat);
            }
            url.searchParams.delete('page');
            window.location.href = url.toString();
        });
    });
}

// Flash messages auto-hide
function setupAlerts() {
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            alert.style.transition = 'opacity .4s, transform .4s';
            setTimeout(() => alert.remove(), 400);
        }, 4000);
    });
}

// Init
document.addEventListener('DOMContentLoaded', () => {
    setupObservers();
    setupFilters();
    setupAlerts();
});
