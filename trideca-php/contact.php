<?php
$page_title = 'Contact';
$page_heading = 'Trideca';
include 'includes/header.php';
?>
<main>
  <h2>Contact us</h2>
  <p>Questions about Trideca? Talk to us.</p>
  <p><strong>Email:</strong> hello@trideca.example<br><strong>Phone:</strong> 0712 345 678<br><strong>Office:</strong> Moi Avenue, Nairobi.</p>
  <p>This form is not saved yet. To reach us, call or email us at the details above.</p>
  <section class="form-card">
  <form>
    <label for="name">Your name</label>
    <input id="name" name="name" type="text" required>
    <label for="email">Your email</label>
    <input id="email" name="email" type="email" required>
    <label for="message">Message</label>
    <textarea id="message" name="message" rows="4" required></textarea>
    <button type="submit">Send message</button>
  </form>
  </section>
</main>

<?php include 'includes/aside.php'; ?>
<?php include 'includes/footer.php'; ?>
