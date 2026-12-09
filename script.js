
document.addEventListener('DOMContentLoaded', () => {

    // Mobile navigation
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('open');

            toggle.setAttribute('aria-expanded', String(open));
            toggle.textContent = open ? '✕' : '☰';
        });

        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                nav.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.textContent = '☰';
            });
        });
    }

    // Interactive skills
    const skills = window.PORTFOLIO_SKILLS || [];
    const buttons = document.querySelectorAll('.skill-button');
    const title = document.getElementById('skill-title');
    const description = document.getElementById('skill-description');

    buttons.forEach(button => {
        button.addEventListener('click', () => {
            const item = skills[Number(button.dataset.skill)];

            if (!item) return;

            buttons.forEach(b => b.classList.remove('active'));
            button.classList.add('active');

            if (title) title.textContent = item.title;
            if (description) description.textContent = item.description;
        });
    });

    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', event => {
            const target = document.querySelector(link.getAttribute('href'));

            if (target) {
                event.preventDefault();

                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

});
