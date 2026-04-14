<?php
// ============================================================
// TASK 6 — step3.php
// Multi-step intake form — Step 3: Review, BMI, Confirm
// Destroy session on confirm, generate reference number

// Name: Muhammad Harib
// Roll No: 232201069 

// ============================================================
session_start();

// Must have completed both steps
if (empty($_SESSION['intake_step1']) || empty($_SESSION['intake_step2'])) {
    header('Location: step1.php');
    exit;
}

$confirmed = false;
$refNumber = '';

// ── Handle confirm submission ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_submit'])) {
    // Generate random reference number before destroying session
    $s1        = $_SESSION['intake_step1'];
    $initials  = strtoupper(substr($s1['first_name'], 0, 1) . substr($s1['last_name'], 0, 1));
    $refNumber = 'INT-' . $initials . '-' . rand(10000, 99999);

    // Destroy session data (all intake data cleared)
    session_unset();
    session_destroy();

    $confirmed = true;
}

// ── Load session data for summary ─────────────────────────
$s1 = $_SESSION['intake_step1'] ?? [];
$s2 = $_SESSION['intake_step2'] ?? [];

// ── BMI Calculation ───────────────────────────────────────
$height = (float)($s2['height'] ?? 0); // cm
$weight = (float)($s2['weight'] ?? 0); // kg

$bmi        = 0;
$bmiClass   = 'N/A';
$bmiNote    = '';
$bmiColor   = '#6b7280';

if ($height > 0 && $weight > 0) {
    $heightM = $height / 100;               // convert cm → metres
    $bmi     = round($weight / ($heightM * $heightM), 1);

    // WHO BMI classification
    if ($bmi < 18.5) {
        $bmiClass = 'Underweight';
        $bmiNote  = 'BMI below healthy range. Nutritional assessment recommended.';
        $bmiColor = '#0891b2';
    } elseif ($bmi < 25) {
        $bmiClass = 'Normal Weight';
        $bmiNote  = 'BMI is within the healthy range. Maintain current lifestyle.';
        $bmiColor = '#16a34a';
    } elseif ($bmi < 30) {
        $bmiClass = 'Overweight';
        $bmiNote  = 'BMI is above healthy range. Diet and activity changes may help.';
        $bmiColor = '#d97706';
    } else {
        $bmiClass = 'Obese';
        $bmiNote  = 'BMI is significantly elevated. Please consult your doctor.';
        $bmiColor = '#dc2626';
    }
}

$pageTitle  = 'Patient Intake — Review';
$activePage = 'step1';
$breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> Intake Form <span class="breadcrumb-sep">›</span> Review';
include 'includes/header.php';
?>

<div style="max-width:720px;">

<?php if ($confirmed): ?>
  <!-- ── SUCCESS SCREEN ── -->
  <div class="card">
    <div class="success-hero">
      <div class="success-icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"/><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17 5.8 21.3l2.4-7.4L2 9.4h7.6z"/></svg>
      </div>
      <h2>Intake Form Submitted!</h2>
      <p>Your patient intake has been recorded. Please bring this reference number to the clinic.</p>
      <div class="ref-number"><?php echo htmlspecialchars($refNumber); ?></div>
      <p style="font-size:.78rem;color:var(--muted);">Reference Number — please note this down</p>
    </div>
    <div class="card-footer" style="justify-content:center;gap:12px;">
      <a href="index.php" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
        Back to Dashboard
      </a>
      <a href="step1.php" class="btn btn-secondary">New Intake Form</a>
    </div>
  </div>

<?php else: ?>

  <!-- ── STEP INDICATOR ── -->
  <div class="step-indicator">
    <div class="step-item completed">
      <div class="step-circle">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <div class="step-label">Personal Info</div>
    </div>
    <div class="step-connector completed"></div>
    <div class="step-item completed">
      <div class="step-circle">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <div class="step-label">Medical Info</div>
    </div>
    <div class="step-connector completed"></div>
    <div class="step-item active">
      <div class="step-circle">3</div>
      <div class="step-label">Review & Submit</div>
    </div>
  </div>

  <div class="alert alert-warning">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
    <div class="alert-content">
      <div class="alert-title">Review carefully before confirming</div>
      Please verify all information. Once submitted, you will need to fill out a new form to make changes.
    </div>
  </div>

  <!-- ── Personal Info Summary ── -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <div class="card-title">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        Personal Information
      </div>
      <a href="step1.php" class="btn btn-ghost btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Edit
      </a>
    </div>
    <div class="card-body" style="padding:0;">
      <table class="summary-table">
        <tr><td>Full Name</td>  <td><strong><?php echo htmlspecialchars($s1['first_name'] . ' ' . $s1['last_name']); ?></strong></td></tr>
        <tr><td>Age</td>        <td><?php echo htmlspecialchars((string)$s1['age']); ?> years</td></tr>
        <tr><td>Gender</td>     <td><?php echo htmlspecialchars($s1['gender']); ?></td></tr>
        <tr><td>Phone</td>      <td><?php echo htmlspecialchars($s1['phone']); ?></td></tr>
        <tr><td>Email</td>      <td><?php echo htmlspecialchars($s1['email']); ?></td></tr>
        <?php if (!empty($s1['address'])): ?>
        <tr><td>Address</td>    <td><?php echo htmlspecialchars($s1['address']); ?></td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>

  <!-- ── Medical Info Summary ── -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <div class="card-title">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="M12 11v6M9 14h6"/></svg>
        Medical Information
      </div>
      <a href="step2.php" class="btn btn-ghost btn-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Edit
      </a>
    </div>
    <div class="card-body" style="padding:0 28px 0;">
      <table class="summary-table">
        <tr><td>Height</td>         <td><?php echo htmlspecialchars((string)$s2['height']); ?> cm</td></tr>
        <tr><td>Weight</td>         <td><?php echo htmlspecialchars((string)$s2['weight']); ?> kg</td></tr>
        <?php if (!empty($s2['blood_group'])): ?>
        <tr><td>Blood Group</td>    <td><span class="badge badge-red"><?php echo htmlspecialchars($s2['blood_group']); ?></span></td></tr>
        <?php endif; ?>
        <?php if (!empty($s2['allergies'])): ?>
        <tr><td>Allergies</td>      <td><?php echo htmlspecialchars($s2['allergies']); ?></td></tr>
        <?php endif; ?>
        <tr><td>Chief Complaint</td><td><strong><?php echo htmlspecialchars($s2['chief_complaint']); ?></strong></td></tr>
        <?php if (!empty($s2['medical_history'])): ?>
        <tr><td>Medical History</td><td><?php echo htmlspecialchars($s2['medical_history']); ?></td></tr>
        <?php endif; ?>
        <?php if (!empty($s2['current_medications'])): ?>
        <tr><td>Current Meds</td>   <td><?php echo htmlspecialchars($s2['current_medications']); ?></td></tr>
        <?php endif; ?>
      </table>

      <!-- ── BMI Display ── -->
      <?php if ($bmi > 0): ?>
      <div class="bmi-display" style="margin:20px 0;">
        <div class="bmi-value" style="color:<?php echo $bmiColor; ?>;"><?php echo $bmi; ?></div>
        <div class="bmi-info">
          <div class="bmi-label">Body Mass Index (BMI)</div>
          <div class="bmi-class" style="color:<?php echo $bmiColor; ?>;"><?php echo $bmiClass; ?></div>
          <div class="bmi-note"><?php echo htmlspecialchars($bmiNote); ?></div>
          <div style="font-size:.72rem;color:var(--muted);margin-top:6px;">
            Formula: weight(kg) ÷ height(m)² &nbsp;&bull;&nbsp; <?php echo $weight; ?>kg ÷ <?php echo round($height/100, 2); ?>m² = <?php echo $bmi; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- ── Confirm button ── -->
  <div class="card">
    <div class="card-body" style="padding:24px 28px;">
      <form action="step3.php" method="POST">
        <div class="flex-between">
          <div style="flex:1;">
            <div style="font-weight:700;color:var(--text);margin-bottom:4px;">Ready to submit?</div>
            <div style="font-size:.85rem;color:var(--muted);">Clicking confirm will finalize and submit the intake form. Session data will be cleared after submission.</div>
          </div>
          <div class="flex-gap">
            <a href="step2.php" class="btn btn-ghost">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
              Back
            </a>
            <button type="submit" name="confirm_submit" class="btn btn-primary btn-lg">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              Confirm & Submit
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

<?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
