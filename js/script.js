// 3D Parallax Tilt Effect for Hero Card
const heroCard = document.getElementById('heroCard');

if (heroCard) {
    document.addEventListener('mousemove', (e) => {
        let xAxis = (window.innerWidth / 2 - e.pageX) / 25;
        let yAxis = (window.innerHeight / 2 - e.pageY) / 25;
        heroCard.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
    });

    // Reset position on mouse leave
    document.addEventListener('mouseleave', () => {
        heroCard.style.transform = `rotateY(0deg) rotateX(0deg)`;
    });
}

// Mobile Menu Toggle
const hamburger = document.querySelector('.hamburger');
const navLinks = document.querySelector('.nav-links');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
}

// Add-To-Cart Toast Trigger
const cartBtns = document.querySelectorAll('.add-cart-btn');
const toast = document.getElementById('toast');

cartBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        toast.classList.add('show');
        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    });
});