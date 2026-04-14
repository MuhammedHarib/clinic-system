<?php
// ============================================================
// TASK 6 — step1.php
// Multi-step intake form — Step 1: Personal Information

// Name: Muhammad Harib
// Roll No: 232201069

// ============================================================
session_start();

$errors = [];
$submitted = false;

// ── Handle form submission ───────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step1_submit'])) {
    $submitted = true;

    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name']  ?? '');
    $age       = (int) trim($_POST['age']  ?? 0);
    $gender    = trim($_POST['gender']     ?? '');
    $phone     = trim($_POST['phone']      ?? '');
    $email     = trim($_POST['email']      ?? '');
    $address   = trim($_POST['address']    ?? '');

    // Validation
    if (empty($firstName))               $errors[] = 'First name is required.';
    if (empty($lastName))                $errors[] = 'Last name is required.';
    if ($age < 1 || $age > 120)          $errors[] = 'Please enter a valid age.';
    if (empty($gender))                  $errors[] = 'Gender is required.';
    if (empty($phone))                   $errors[] = 'Phone number is required.';
    if (empty($email))                   $errors[] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
                                         $errors[] = 'Enter a valid email address.';

    if (empty($errors)) {
        // Save to session
        $_SESSION['intake_step1'] = [
            'first_name' => htmlspecialchars($firstName),
            'last_name'  => htmlspecialchars($lastName),
            'age'        => $age,
            'gender'     => htmlspecialchars($gender),
            'phone'      => htmlspecialchars($phone),
            'email'      => htmlspecialchars($email),
            'address'    => htmlspecialchars($address),
        ];
        // Proceed to step 2
        header('Location: step2.php');
        exit;
    }
} else {
    // Pre-fill from session if going back
    $firstName = $_SESSION['intake_step1']['first_name'] ?? '';
    $lastName  = $_SESSION['intake_step1']['last_name']  ?? '';
    $age       = $_SESSION['intake_step1']['age']        ?? '';
    $gender    = $_SESSION['intake_step1']['gender']     ?? '';
    $phone     = $_SESSION['intake_step1']['phone']      ?? '';
    $email     = $_SESSION['intake_step1']['email']      ?? '';
    $address   = $_SESSION['intake_step1']['address']    ?? '';
}

$pageTitle  = 'Patient Intake — Step 1';
$activePage = 'step1';
$breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> Intake Form <span class="breadcrumb-sep">›</span> Step 1';
include 'includes/header.php';
?>

<div style="max-width:680px;">

  <!-- Step indicator -->
  <div class="step-indicator">
    <div class="step-item active">
      <div class="step-circle">1</div>
      <div class="step-label">Personal Info</div>
    </div>
    <div class="step-connector"></div>
    <div class="step-item">
      <div class="step-circle">2</div>
      <div class="step-label">Medical Info</div>
    </div>
    <div class="step-connector"></div>
    <div class="step-item">
      <div class="step-circle">3</div>
      <div class="step-label">Review & Submit</div>
    </div>
  </div>

  <!-- Error alerts -->
  <?php if ($submitted && !empty($errors)): ?>
  <div class="alert alert-error">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
    <div class="alert-content">
      <div class="alert-title">Please correct these errors:</div>
      <ul><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
    </div>
  </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Personal Information
        </div>
        <div class="card-subtitle">Step 1 of 3 — Basic patient details</div>
      </div>
      <span class="badge badge-indigo">Step 1 / 3</span>
    </div>

    <div class="card-body">
      <form action="step1.php" method="POST" novalidate>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="first_name">First Name <span class="required">*</span></label>
            <input type="text" class="form-control" id="first_name" name="first_name"
                   value="<?php echo htmlspecialchars($firstName); ?>"
                   placeholder="e.g. Muhammed" required maxlength="60">
          </div>
          <div class="form-group">
            <label class="form-label" for="last_name">Last Name <span class="required">*</span></label>
            <input type="text" class="form-control" id="last_name" name="last_name"
                   value="<?php echo htmlspecialchars($lastName); ?>"
                   placeholder="e.g. Harib" required maxlength="60">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="age">Age <span class="required">*</span></label>
            <input type="number" class="form-control" id="age" name="age"
                   value="<?php echo htmlspecialchars((string)$age); ?>"
                   placeholder="e.g. 22" min="1" max="120" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="gender">Gender <span class="required">*</span></label>
            <select class="form-control" id="gender" name="gender" required>
              <option value="">Select gender</option>
              <?php foreach (['Male','Female','Prefer not to say'] as $g): ?>
              <option value="<?php echo $g; ?>" <?php echo ($gender === $g) ? 'selected' : ''; ?>><?php echo $g; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="phone">Phone Number <span class="required">*</span></label>
            <input type="tel" class="form-control" id="phone" name="phone"
                   value="<?php echo htmlspecialchars($phone); ?>"
                   placeholder="03XX-XXXXXXX" required maxlength="20">
          </div>
          <div class="form-group">
            <label class="form-label" for="email">Email Address <span class="required">*</span></label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>"
                   placeholder="you@email.com" required maxlength="100">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="address">Address</label>
          <textarea class="form-control" id="address" name="address"
                    placeholder="House/Street, City" rows="2" maxlength="200"><?php echo htmlspecialchars($address); ?></textarea>
        </div>

        <div class="card-footer" style="margin:-28px;margin-top:8px;border-radius:0 0 var(--radius-lg) var(--radius-lg);">
          <a href="index.php" class="btn btn-ghost">Cancel</a>
          <button type="submit" name="step1_submit" class="btn btn-primary btn-lg">
            Next Step
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
