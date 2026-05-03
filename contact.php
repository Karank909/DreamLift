<?php include "includes/header.php"; ?>

<?php
$success = "";
$error = "";

if(isset($_POST['send'])){
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    $query = "INSERT INTO contact_messages (name, email, phone, subject, message)
              VALUES ('$name', '$email', '$phone', '$subject', '$message')";

    if(mysqli_query($conn, $query)){
        $success = "Your message has been sent successfully. Our team will contact you soon.";
    } else {
        $error = "Message could not be sent.";
    }
}
?>

<section class="page-banner contact-banner">
    <div class="site-container">
        <h1>Contact DreamLift Academy</h1>
        <p>Have questions about courses, admission or fees? We are here to help.</p>
    </div>
</section>

<section class="public-section contact-premium-section">
    <div class="site-container">

        <div class="contact-premium-grid">

            <div class="contact-left-panel">
                <span class="hero-badge">Get In Touch</span>
                <h2>Talk to our academy team</h2>
                <p>
                    Fill the enquiry form or contact us directly. We will guide you about courses,
                    batches, fee structure and admission process.
                </p>

                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <strong>📍 Address</strong>
                        <span>Bhilai, Chhattisgarh</span>
                    </div>

                    <div class="contact-info-item">
                        <strong>📞 Phone</strong>
                        <span>+91 9876543210</span>
                    </div>

                    <div class="contact-info-item">
                        <strong>✉️ Email</strong>
                        <span>dreamliftacademy@gmail.com</span>
                    </div>

                    <div class="contact-info-item">
                        <strong>⏰ Timing</strong>
                        <span>Monday to Saturday, 8:00 AM - 7:00 PM</span>
                    </div>
                </div>

                <div class="contact-note-box">
                    <strong>Quick Response</strong>
                    <p>For urgent admission or fee related queries, please call directly during working hours.</p>
                </div>
            </div>

            <div class="contact-form-card premium-contact-form">

                <h2>Send Enquiry</h2>
                <p>Submit your details and we will contact you shortly.</p>

                <?php if($success != ""){ ?>
                    <div class="alert-success"><?php echo $success; ?></div>
                <?php } ?>

                <?php if($error != ""){ ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php } ?>

                <form method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Your Name</label>
                            <input type="text" name="name" placeholder="Enter your name" required>
                        </div>

                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" placeholder="Enter phone number" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Enter email address">
                    </div>

                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" placeholder="Admission enquiry / Fee details" required>
                    </div>

                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" rows="6" placeholder="Write your message..." required></textarea>
                    </div>

                    <button name="send" class="btn-primary">Send Message</button>
                </form>
            </div>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>