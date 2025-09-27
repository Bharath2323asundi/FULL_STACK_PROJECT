
//////////// BANNER SLIDER ////////////////////
let flag = 0;

function controller(x){
    flag = flag + x;
    slideshow(flag);
    
}

slideshow(flag);

function slideshow(num){
    let slides = document.getElementsByClassName('slide');

    if(num == slides.length){
        flag = 0;
        num = 0;

    }
    if(num < 0){
        flag = slides.length-1;
        num = slides.length-1;
    }

    for(let y of slides){
        y.style.display = "none";
    }
    
    slides[num].style.display = "block";
} 

function checklogout() {
    return confirm('Are you sure you want to logout?');
}

// Smooth scroll for navbar links
document.querySelectorAll('.navbar ul.links li a').forEach(link => {
    link.addEventListener('click', function (e) {
        const targetId = this.getAttribute('href');

        // Only handle smooth scroll for internal section links (#...)
        if (targetId && targetId.startsWith('#')) {
            e.preventDefault();

            const menuLinks = document.querySelector('.navbar ul.links');
            if (menuLinks.classList.contains('active')) {
                menuLinks.classList.remove('active');
            }

            const targetSection = document.querySelector(targetId);
            if (targetSection) {
                targetSection.scrollIntoView({ behavior: 'smooth' });
            }
        }
        // Else (like login.php / logout.php) → normal navigation works
    });
});

// Menu open and close toggle for mobile
const menuOpenIcon = document.querySelector('.menu_open i');
const menuCloseIcon = document.querySelector('.menu_close i');
const navLinks = document.querySelector('.navbar ul.links');

menuOpenIcon.addEventListener('click', () => {
    navLinks.classList.add('active');
});

menuCloseIcon.addEventListener('click', () => {
    navLinks.classList.remove('active');
});