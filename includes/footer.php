<footer class="site-footer">
    <div class="site-container footer-grid">
        <div>
            <h3>DreamLift Academy</h3>
            <p>Smart coaching management system for students, fees, courses, notes, events and notices.</p>
        </div>

        <div>
            <h4>Quick Links</h4>
            <a href="courses.php">Courses</a>
            <a href="teachers.php">Teachers</a>
            <a href="events.php">Events</a>
            <a href="notices.php">Notices</a>
        </div>

        <div>
            <h4>Contact</h4>
            <p>Bhilai, Chhattisgarh</p>
            <p>+91 9876543210</p>
            <p>dreamliftacademy@gmail.com</p>
        </div>
    </div>

    <div class="footer-bottom">
        © <?php echo date("Y"); ?> DreamLift Academy. All Rights Reserved.
    </div>
</footer>

<script>
const toggle = document.getElementById("menuToggle");
const nav = document.getElementById("mainNav");

if (toggle && nav) {
    toggle.addEventListener("click", () => {
        nav.classList.toggle("active");

        if (nav.classList.contains("active")) {
            toggle.innerHTML = "×";
        } else {
            toggle.innerHTML = "☰";
        }
    });

    document.querySelectorAll(".main-nav a").forEach((link) => {
        link.addEventListener("click", () => {
            nav.classList.remove("active");
            toggle.innerHTML = "☰";
        });
    });
}
</script>

<script src="public/assets/js/home-animation.js?v=2"></script>
</body>
</html>