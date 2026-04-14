<?php
// ============================================================
// TASK 2 — process_register.php
// Sanitize POST, validate, display confirmation card

// Name: Muhammad Harib
// Roll No: 232201069

// ============================================================

// Redirect if accessed directly without POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit'])) {
    header('Location: register.php');
    exit;
}

// ── Age category helper ──────────────────────────────────
function getAgeCategory(int $age): string {
    if ($age < 13)       return 'Child';
    elseif ($age < 18)   return 'Teenager';
    elseif ($age < 60)   return 'Adult';
    else                  return 'Senior';
}

function getAgeBadgeClass(string $cat): string {
    return match($cat) {
        'Child'    => 'badge-cyan',
        'Teenager' => 'badge-indigo',
        'Adult'    => 'badge-green',
        'Senior'   => 'badge-amber',
        default    => 'badge-gray',
    };
}

// ── Collect & sanitize inputs ────────────────────────────
$firstName    = htmlspecialchars(trim($_POST['first_name']    ?? ''));
$lastName     = htmlspecialchars(trim($_POST['last_name']     ?? ''));
$age          = (int) trim($_POST['age']                      ?? 0);
$gender       = htmlspecialchars(trim($_POST['gender']        ?? ''));
$dob          = htmlspecialchars(trim($_POST['dob']           ?? ''));
$email        = htmlspecialchars(trim($_POST['email']         ?? ''));
$phone        = htmlspecialchars(trim($_POST['phone']         ?? ''));
$address      = htmlspecialchars(trim($_POST['address']       ?? ''));
$bloodGroup   = htmlspecialchars(trim($_POST['blood_group']   ?? ''));
$maritalStatus= htmlspecialchars(trim($_POST['marital_status']?? ''));
$allergies    = htmlspecialchars(trim($_POST['allergies']     ?? ''));

// ── Validation ───────────────────────────────────────────
$errors = [];

if (empty($firstName))                $errors[] = 'First name is required.';
if (empty($lastName))                 $errors[] = 'Last name is required.';
if ($age < 1 || $age > 120)          $errors[] = 'Please enter a valid age (1–120).';
if (empty($gender))                   $errors[] = 'Gender is required.';
if (empty($email))                    $errors[] = 'Email address is required.';
elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL))
                                      $errors[] = 'Please enter a valid email address.';
if (empty($phone))                    $errors[] = 'Phone number is required.';

// ── If errors, go back ───────────────────────────────────
if (!empty($errors)):
    $pageTitle  = 'Register Patient';
    $activePage = 'register';
    $breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> <a href="register.php">Register Patient</a><span class="breadcrumb-sep">›</span> Error';
    include 'includes/header.php';
?>
<div style="max-width:720px;">
  <div class="alert alert-error">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
    <div class="alert-content">
      <div class="alert-title">Please fix the following errors:</div>
      <ul><?php foreach ($errors as $e): ?><li><?php echo $e; ?></li><?php endforeach; ?></ul>
    </div>
  </div>
  <div class="flex-gap">
    <a href="register.php" class="btn btn-primary">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Go Back &amp; Fix
    </a>
  </div>
</div>
<?php
    include 'includes/footer.php';
    exit;
endif;

// ── Compute derived values ───────────────────────────────
$ageCategory = getAgeCategory($age);
$badgeClass  = getAgeBadgeClass($ageCategory);
$patientId   = 'CCC-' . strtoupper(substr($firstName, 0, 2)) . rand(1000, 9999);
$registeredAt= date('D, d M Y \a\t h:i A');

// ── Page setup ───────────────────────────────────────────
$pageTitle  = 'Registration Confirmed';
$activePage = 'register';
$breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> <a href="register.php">Register Patient</a><span class="breadcrumb-sep">›</span> Confirmed';
include 'includes/header.php';
?>

<div style="max-width:640px;margin:0 auto;">

  <!-- Success header -->
  <div class="success-hero" style="padding-bottom:24px;">
    <div class="success-icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"/><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17 5.8 21.3l2.4-7.4L2 9.4h7.6z"/></svg>
    </div>
    <h2>Patient Registered Successfully!</h2>
    <p>The patient has been added to the City Care Clinic system.</p>
    <div class="ref-number"><?php echo htmlspecialchars($patientId); ?></div>
    <p style="font-size:.78rem;color:var(--muted);">Patient ID — keep this for reference</p>
  </div>

  <!-- Confirmation card -->
  <div class="card confirm-card" style="max-width:100%;">
    <div class="card-header">
      <div class="card-title">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        Patient Details
      </div>
      <span class="badge <?php echo $badgeClass; ?>"><?php echo $ageCategory; ?></span>
    </div>
    <div class="card-body" style="padding:0 28px;">

      <div class="confirm-row">
        <span class="confirm-key">Full Name</span>
        <span class="confirm-value"><strong><?php echo $firstName . ' ' . $lastName; ?></strong></span>
      </div>
      <div class="confirm-row">
        <span class="confirm-key">Age</span>
        <span class="confirm-value"><?php echo $age; ?> years &mdash; <em><?php echo $ageCategory; ?></em></span>
      </div>
      <div class="confirm-row">
        <span class="confirm-key">Gender</span>
        <span class="confirm-value"><?php echo $gender; ?></span>
      </div>
      <?php if (!empty($dob)): ?>
      <div class="confirm-row">
        <span class="confirm-key">Date of Birth</span>
        <span class="confirm-value"><?php echo date('d M Y', strtotime($dob)); ?></span>
      </div>
      <?php endif; ?>
      <div class="confirm-row">
        <span class="confirm-key">Email</span>
        <span class="confirm-value"><?php echo $email; ?></span>
      </div>
      <div class="confirm-row">
        <span class="confirm-key">Phone</span>
        <span class="confirm-value"><?php echo $phone; ?></span>
      </div>
      <?php if (!empty($address)): ?>
      <div class="confirm-row">
        <span class="confirm-key">Address</span>
        <span class="confirm-value"><?php echo $address; ?></span>
      </div>
      <?php endif; ?>
      <?php if (!empty($bloodGroup)): ?>
      <div class="confirm-row">
        <span class="confirm-key">Blood Group</span>
        <span class="confirm-value"><span class="badge badge-red"><?php echo $bloodGroup; ?></span></span>
      </div>
      <?php endif; ?>
      <?php if (!empty($maritalStatus)): ?>
      <div class="confirm-row">
        <span class="confirm-key">Marital Status</span>
        <span class="confirm-value"><?php echo $maritalStatus; ?></span>
      </div>
      <?php endif; ?>
      <?php if (!empty($allergies)): ?>
      <div class="confirm-row">
        <span class="confirm-key">Allergies</span>
        <span class="confirm-value"><?php echo $allergies; ?></span>
      </div>
      <?php endif; ?>
      <div class="confirm-row">
        <span class="confirm-key">Registered At</span>
        <span class="confirm-value"><?php echo $registeredAt; ?></span>
      </div>

    </div>
    <div class="card-footer">
      <a href="register.php" class="btn btn-ghost btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
        Register Another
      </a>
      <a href="appointment.php" class="btn btn-primary btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
        Book Appointment
      </a>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
