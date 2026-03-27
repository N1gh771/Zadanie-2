const menu = document.querySelector('.menu');
const nav = document.getElementById('navigationMain');
const navigationLinks = document.querySelectorAll('.navigationList a');

function toggleMenu() {
    nav.classList.toggle('active');
}

menu.addEventListener('click', toggleMenu);

navigationLinks.forEach(link => {
    link.addEventListener('click', () => {
        nav.classList.remove('active');
    });
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', e => {
        e.preventDefault();
        document.querySelector(anchor.getAttribute('href'))?.scrollIntoView({
            behavior: 'smooth'
        });
    });
});