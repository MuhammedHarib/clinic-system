<?php
// ============================================================
// TASK 6 — step2.php
// Multi-step intake form — Step 2: Medical Information
// Back button pre-fills Step 1 values via session

// Name: Muhammad Harib
// Roll No: 232201069 

// ============================================================
session_start();

// Must have completed step 1
if (empty($_SESSION['intake_step1'])) {
    header('Location: step1.php');
    exit;
}

$errors    = [];
$submitted = false;

// ── Handle form submission ───────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['step2_submit'])) {
    $submitted    = true;
    $height       = (float) trim($_POST['height']       ?? 0);
    $weight       = (float) trim($_POST['weight']       ?? 0);
    $bloodGroup   = trim($_POST['blood_group']           ?? '');
    $allergies    = trim($_POST['allergies']             ?? '');
    $medHistory   = trim($_POST['medical_history']       ?? '');
    $currentMeds  = trim($_POST['current_medications']   ?? '');
    $chiefComplaint = trim($_POST['chief_complaint']     ?? '');

    // Validation
    if ($height <= 0 || $height > 300)   $errors[] = 'Please enter a valid height in cm (e.g. 170).';
    if ($weight <= 0 || $weight > 500)   $errors[] = 'Please enter a valid weight in kg (e.g. 70).';
    if (empty($chiefComplaint))          $errors[] = 'Chief complaint / reason for visit is required.';

    if (empty($errors)) {
        $_SESSION['intake_step2'] = [
            'height'              => $height,
            'weight'              => $weight,
            'blood_group'         => htmlspecialchars($bloodGroup),
            'allergies'           => htmlspecialchars($allergies),
            'medical_history'     => htmlspecialchars($medHistory),
            'current_medications' => htmlspecialchars($currentMeds),
            'chief_complaint'     => htmlspecialchars($chiefComplaint),
        ];
        header('Location: step3.php');
        exit;
    }
} else {
    // Pre-fill from session if navigating back or page error
    $height         = $_SESSION['intake_step2']['height']              ?? '';
    $weight         = $_SESSION['intake_step2']['weight']              ?? '';
    $bloodGroup     = $_SESSION['intake_step2']['blood_group']         ?? '';
    $allergies      = $_SESSION['intake_step2']['allergies']           ?? '';
    $medHistory     = $_SESSION['intake_step2']['medical_history']     ?? '';
    $currentMeds    = $_SESSION['intake_step2']['current_medications'] ?? '';
    $chiefComplaint = $_SESSION['intake_step2']['chief_complaint']     ?? '';
}

$pageTitle  = 'Patient Intake — Step 2';
$activePage = 'step1';
$breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> Intake Form <span class="breadcrumb-sep">›</span> Step 2';
include 'includes/header.php';
?>

<div style="max-width:680px;">

  <!-- Step indicator -->
  <div class="step-indicator">
    <div class="step-item completed">
      <div class="step-circle">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <div class="step-label">Personal Info</div>
    </div>
    <div class="step-connector completed"></div>
    <div class="step-item active">
      <div class="step-circle">2</div>
      <div class="step-label">Medical Info</div>
    </div>
    <div class="step-connector"></div>
    <div class="step-item">
      <div class="step-circle">3</div>
      <div class="step-label">Review & Submit</div>
    </div>
  </div>

  <!-- Info: Patient name from step 1 -->
  <div class="alert alert-info" style="margin-bottom:20px;">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    <div class="alert-content">
      Filling medical information for:
      <strong><?php echo htmlspecialchars($_SESSION['intake_step1']['first_name'] . ' ' . $_SESSION['intake_step1']['last_name']); ?></strong>
      &mdash; Age <?php echo $_SESSION['intake_step1']['age']; ?>
    </div>
  </div>

  <!-- Error alerts -->
  <?php if ($submitted && !empty($errors)): ?>
  <div class="alert alert-error">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
    <div class="alert-content">
      <div class="alert-title">Please fix these errors:</div>
      <ul><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
    </div>
  </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="M12 11v6M9 14h6"/></svg>
          Medical Information
        </div>
        <div class="card-subtitle">Step 2 of 3 — Health details & chief complaint</div>
      </div>
      <span class="badge badge-indigo">Step 2 / 3</span>
    </div>

    <div class="card-body">
      <form action="step2.php" method="POST" novalidate>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="height">Height (cm) <span class="required">*</span></label>
            <input type="number" class="form-control" id="height" name="height"
                   value="<?php echo htmlspecialchars((string)$height); ?>"
                   placeholder="e.g. 175" min="50" max="300" step="0.1" required>
            <div class="form-hint">Enter height in centimeters</div>
          </div>
          <div class="form-group">
            <label class="form-label" for="weight">Weight (kg) <span class="required">*</span></label>
            <input type="number" class="form-control" id="weight" name="weight"
                   value="<?php echo htmlspecialchars((string)$weight); ?>"
                   placeholder="e.g. 70" min="1" max="500" step="0.1" required>
            <div class="form-hint">Enter weight in kilograms</div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="blood_group">Blood Group</label>
            <select class="form-control" id="blood_group" name="blood_group">
              <option value="">Unknown</option>
              <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
              <option value="<?php echo $bg; ?>" <?php echo ($bloodGroup === $bg) ? 'selected' : ''; ?>><?php echo $bg; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="allergies">Known Allergies</label>
            <input type="text" class="form-control" id="allergies" name="allergies"
                   value="<?php echo htmlspecialchars($allergies); ?>"
                   placeholder="e.g. Penicillin, Aspirin (or None)" maxlength="150">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="chief_complaint">Chief Complaint / Reason for Visit <span class="required">*</span></label>
          <textarea class="form-control" id="chief_complaint" name="chief_complaint"
                    placeholder="Describe your main symptoms or reason for visiting…"
                    rows="3" maxlength="300"><?php echo htmlspecialchars($chiefComplaint); ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="medical_history">Past Medical History</label>
          <textarea class="form-control" id="medical_history" name="medical_history"
                    placeholder="e.g. Diabetes (2018), Hypertension — or 'None'"
                    rows="2" maxlength="400"><?php echo htmlspecialchars($medHistory); ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="current_medications">Current Medications</label>
          <textarea class="form-control" id="current_medications" name="current_medications"
                    placeholder="e.g. Metformin 500mg daily — or 'None'"
                    rows="2" maxlength="300"><?php echo htmlspecialchars($currentMeds); ?></textarea>
        </div>

        <div class="card-footer" style="margin:-28px;margin-top:8px;border-radius:0 0 var(--radius-lg) var(--radius-lg);">
          <!-- Back button: preserves step 1 session data, goes back -->
          <a href="step1.php" class="btn btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back
          </a>
          <button type="submit" name="step2_submit" class="btn btn-primary btn-lg">
            Review Summary
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </button>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
