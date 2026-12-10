<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration</title>
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="assets/script.js" defer></script>
</head>
<body>
  <main class="page-shell">
    <section class="intro">
      <div class="eyebrow">ONLINE APPLICATION PORTAL</div>
      <h1>Let’s get you <span>registered.</span></h1>
      <p>Complete the application form below. Please check your details before submitting.</p>
      <div class="intro-note"><span class="note-icon">✓</span> Simple, secure and easy to complete</div>
    </section>

    <section class="form-card">
      <div class="card-heading">
        <div><div class="section-kicker">APPLICATION FORM</div><h2>Personal details</h2></div>
        <span class="required-note">* Required fields</span>
      </div>

      <form id="registrationForm" action="submit.php" method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

        <div class="form-grid">
          <div class="field">
            <label for="full_name">Full name <b>*</b></label>
            <input id="full_name" name="full_name" type="text" placeholder="Enter your full name" required maxlength="100">
            <small class="error"></small>
          </div>
          <div class="field">
            <label for="email">Email address <b>*</b></label>
            <input id="email" name="email" type="email" placeholder="name@example.com" required maxlength="150">
            <small class="error"></small>
          </div>
          <div class="field">
            <label for="phone">Phone number <b>*</b></label>
            <input id="phone" name="phone" type="tel" placeholder="10-digit mobile number" required maxlength="15">
            <small class="error"></small>
          </div>
          <div class="field">
            <label for="dob">Date of birth <b>*</b></label>
            <input id="dob" name="dob" type="date" required>
            <small class="error"></small>
          </div>
          <div class="field">
            <label for="gender">Gender</label>
            <select id="gender" name="gender">
              <option value="">Select an option</option>
              <option>Female</option><option>Male</option><option>Non-binary</option><option>Prefer not to say</option>
            </select>
          </div>
          <div class="field">
            <label for="course">Applying for <b>*</b></label>
            <select id="course" name="course" required>
              <option value="">Choose an option</option>
              <option>Undergraduate Programme</option>
              <option>Postgraduate Programme</option>
              <option>Certificate Course</option>
              <option>Other</option>
            </select>
            <small class="error"></small>
          </div>
          <div class="field full">
            <label for="address">Address <b>*</b></label>
            <textarea id="address" name="address" rows="3" placeholder="House number, street, city, state and PIN code" required maxlength="500"></textarea>
            <small class="error"></small>
          </div>
          <div class="field full">
            <label for="message">Additional information <span class="optional">(Optional)</span></label>
            <textarea id="message" name="message" rows="3" placeholder="Anything else you would like us to know?" maxlength="1000"></textarea>
          </div>
        </div>

        <label class="consent"><input type="checkbox" id="agree" name="agree" value="yes" required> <span>I confirm that the information provided is accurate. <b>*</b></span></label>
        <small class="error consent-error"></small>

        <button class="submit-btn" type="submit">Submit application <span>→</span></button>
        <p class="form-footnote">Your information will be displayed on the confirmation page after successful submission.</p>
      </form>
    </section>
    <footer>Online Application Portal <span>•</span> Demo project</footer>
  </main>
</body>
</html>
