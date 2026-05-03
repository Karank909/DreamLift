// DreamLift Academy Home Page Animations

document.addEventListener("DOMContentLoaded", function () {
    const revealItems = document.querySelectorAll(
        ".section-title, .stat-card, .home-course-card, .home-topper-card, .home-teacher-card, .notice-item, .home-cta-box"
    );

    revealItems.forEach((item) => {
        item.classList.add("reveal");
    });

    const revealOnScroll = () => {
        revealItems.forEach((item) => {
            const itemTop = item.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;

            if (itemTop < windowHeight - 80) {
                item.classList.add("show");
            }
        });
    };

    revealOnScroll();

    window.addEventListener("scroll", revealOnScroll);
});