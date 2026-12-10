<?php
session_start();

function clean($value) {
    return trim((string)($value ?? ''));
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(403);
    exit('Invalid form session. Please go back and submit the form again.');
}

$data = [
    'Full name' => clean($_POST['full_name'] ?? ''),
    'Email address' => clean($_POST['email'] ?? ''),
    'Phone number' => clean($_POST['phone'] ?? ''),
    'Date of birth' => clean($_POST['dob'] ?? ''),
    'Gender' => clean($_POST['gender'] ?? '') ?: 'Not provided',
    'Applying for' => clean($_POST['course'] ?? ''),
    'Address' => clean($_POST['address'] ?? ''),
    'Additional information' => clean($_POST['message'] ?? '') ?: 'Not provided'
];

$errors = [];
if ($data['Full name'] === '') $errors[] = 'Full name is required.';
if (!filter_var($data['Email address'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[0-9+\-\s()]{7,15}$/', $data['Phone number'])) $errors[] = 'Enter a valid phone number.';
$date = DateTime::createFromFormat('Y-m-d', $data['Date of birth']);
if (!$date || $date->format('Y-m-d') !== $data['Date of birth'] || $date > new DateTime('today')) $errors[] = 'Enter a valid date of birth.';
if ($data['Applying for'] === '') $errors[] = 'Please select a programme.';
if ($data['Address'] === '') $errors[] = 'Address is required.';
if (($_POST['agree'] ?? '') !== 'yes') $errors[] = 'Please confirm that your information is accurate.';

if ($errors) {
    http_response_code(422);
    ?>
    <!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Check your application</title><link rel="stylesheet" href="assets/style.css"></head>
    <body><main class="page-shell result-shell"><section class="result-card">
      <div class="status-icon error-icon">!</div><div class="section-kicker">SUBMISSION NOT COMPLETE</div><h1>Please check your details</h1>
      <p class="result-lead">We couldn’t process the application yet:</p><ul class="error-list"><?php foreach ($errors as $error): ?><li><?php echo e($error); ?></li><?php endforeach; ?></ul>
      <a class="back-btn" href="index.php">← Return to form</a>
    </section></main></body></html>
    <?php
    exit;
}

$applicationId = 'APP-' . strtoupper(bin2hex(random_bytes(3)));
$submittedAt = date('d M Y, h:i A');
unset($_SESSION['csrf_token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application submitted</title><link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="page-shell result-shell">
    <section class="result-card">
      <div class="status-icon">✓</div>
      <div class="section-kicker">APPLICATION RECEIVED</div>
      <h1>Thank you, <?php echo e($data['Full name']); ?>!</h1>
      <p class="result-lead">Your application has been submitted successfully. Here is a formatted copy of the information you provided.</p>
      <div class="application-meta"><div><span>APPLICATION ID</span><strong><?php echo e($applicationId); ?></strong></div><div><span>SUBMITTED ON</span><strong><?php echo e($submittedAt); ?></strong></div></div>
      <h2 class="details-title">Application summary</h2>
      <div class="details-list">
        <?php foreach ($data as $label => $value): ?>
          <div class="detail-row"><div class="detail-label"><?php echo e($label); ?></div><div class="detail-value"><?php echo nl2br(e($value)); ?></div></div>
        <?php endforeach; ?>
      </div>
      <div class="actions"><button class="print-btn" onclick="window.print()">Print application</button><a class="back-btn" href="index.php">New application</a></div>
      <p class="disclaimer">Demo application: details are displayed for this submission and are not stored in a database or emailed.</p>
    </section>
  </main>
</body>
</html>
