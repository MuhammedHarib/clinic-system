<?php
// ============================================================
// TASK 3 — appointment.php
// Self-submit form, validation, error display, retain values

// Name: Muhammad Harib
// Roll No: 232201069

// ============================================================

$errors   = [];
$success  = false;
$submitted= false;

// ── Allowed doctors list ──────────────────────────────────
$doctors = [
    'Dr. Ayesha Malik'       => 'Cardiologist',
    'Dr. Tariq Hussain'      => 'General Physician',
    'Dr. Sana Nawaz'         => 'Dermatologist',
    'Dr. Omar Farooq'        => 'Orthopedic Surgeon',
    'Dr. Zara Khan'          => 'Neurologist',
    'Dr. Bilal Chaudhry'     => 'Pediatrician',
    'Dr. Nadia Rehman'       => 'Gynecologist',
];

// ── Persist form values ───────────────────────────────────
$patientName = '';
$apptDate    = '';
$apptTime    = '';
$doctor      = '';
$reason      = '';
$apptType    = 'In-person';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appt'])) {
    $submitted   = true;
    $patientName = trim($_POST['patient_name'] ?? '');
    $apptDate    = trim($_POST['appt_date']    ?? '');
    $apptTime    = trim($_POST['appt_time']    ?? '');
    $doctor      = trim($_POST['doctor']       ?? '');
    $reason      = trim($_POST['reason']       ?? '');
    $apptType    = trim($_POST['appt_type']    ?? 'In-person');

    // ── VALIDATION ───────────────────────────────────────
    // 1. Name ≥ 3 characters
    if (empty($patientName)) {
        $errors[] = 'Patient name is required.';
    } elseif (strlen($patientName) < 3) {
        $errors[] = 'Patient name must be at least 3 characters long.';
    }

    // 2. Date must not be in the past
    if (empty($apptDate)) {
        $errors[] = 'Appointment date is required.';
    } else {
        $today    = new DateTime('today');
        $selected = new DateTime($apptDate);
        if ($selected < $today) {
            $errors[] = 'Appointment date cannot be in the past. Please select today or a future date.';
        }
    }

    // 3. Time required
    if (empty($apptTime)) {
        $errors[] = 'Appointment time is required.';
    }

    // 4. Doctor required
    if (empty($doctor) || !array_key_exists($doctor, $doctors)) {
        $errors[] = 'Please select a valid doctor.';
    }

    // 5. Reason ≤ 200 characters
    if (empty($reason)) {
        $errors[] = 'Please describe the reason for your visit.';
    } elseif (strlen($reason) > 200) {
        $errors[] = 'Reason for visit must not exceed 200 characters (currently ' . strlen($reason) . ').';
    }

    // ── SUCCESS ──────────────────────────────────────────
    if (empty($errors)) {
        $success = true;
        // Generate confirmation number
        $confirmNum = 'APT-' . strtoupper(substr(str_replace(' ', '', $patientName), 0, 3)) . rand(10000, 99999);
    }
}

$pageTitle  = 'Book Appointment';
$activePage = 'appointment';
$breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> Book Appointment';
include 'includes/header.php';
?>

<div style="max-width:680px;">

<?php if ($success): ?>
  <!-- ── Success card ── -->
  <div class="card">
    <div class="success-hero">
      <div class="success-icon">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
      </div>
      <h2>Appointment Booked!</h2>
      <p>Your appointment has been successfully scheduled.</p>
      <div class="ref-number"><?php echo htmlspecialchars($confirmNum); ?></div>
      <p style="font-size:.78rem;color:var(--muted);">Confirmation Number</p>
    </div>
    <div class="card-body" style="padding-top:0;">
      <div style="background:var(--background);border-radius:var(--radius-sm);border:1px solid var(--border);overflow:hidden;">
        <table class="summary-table">
          <tr><td>Patient</td>       <td><strong><?php echo htmlspecialchars($patientName); ?></strong></td></tr>
          <tr><td>Doctor</td>        <td><?php echo htmlspecialchars($doctor); ?> <span class="badge badge-indigo" style="margin-left:6px;font-size:.65rem;"><?php echo htmlspecialchars($doctors[$doctor]); ?></span></td></tr>
          <tr><td>Date</td>          <td><?php echo date('D, d M Y', strtotime($apptDate)); ?></td></tr>
          <tr><td>Time</td>          <td><?php echo date('h:i A', strtotime($apptTime)); ?></td></tr>
          <tr><td>Type</td>          <td><?php echo htmlspecialchars($apptType); ?></td></tr>
          <tr><td>Reason</td>        <td><?php echo htmlspecialchars($reason); ?></td></tr>
        </table>
      </div>
      <div class="flex-gap" style="margin-top:20px;justify-content:center;">
        <a href="appointment.php" class="btn btn-secondary">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12l7-7 7 7"/></svg>
          Book Another
        </a>
        <a href="index.php" class="btn btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
          Dashboard
        </a>
      </div>
    </div>
  </div>

<?php else: ?>

  <!-- ── Error alerts ── -->
  <?php if ($submitted && !empty($errors)): ?>
  <div class="alert alert-error">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
    <div class="alert-content">
      <div class="alert-title">Please fix <?php echo count($errors); ?> error<?php echo count($errors) > 1 ? 's' : ''; ?>:</div>
      <ul><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
    </div>
  </div>
  <?php endif; ?>

  <!-- ── Appointment form ── -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01M12 14h.01M16 14h.01"/></svg>
          Book an Appointment
        </div>
        <div class="card-subtitle">All fields marked <span style="color:var(--error);">*</span> are required</div>
      </div>
    </div>

    <div class="card-body">
      <!-- Self-submit: action="" posts to the same page -->
      <form action="" method="POST" novalidate>

        <div class="form-group">
          <label class="form-label" for="patient_name">Patient Full Name <span class="required">*</span></label>
          <input type="text" class="form-control <?php echo ($submitted && strlen($patientName) < 3) ? 'error' : ''; ?>"
                 id="patient_name" name="patient_name"
                 placeholder="Enter full name (min. 3 characters)"
                 value="<?php echo htmlspecialchars($patientName); ?>"
                 maxlength="100" required>
          <div class="form-hint">Minimum 3 characters required</div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="appt_date">Appointment Date <span class="required">*</span></label>
            <input type="date" class="form-control <?php echo ($submitted && empty($apptDate)) ? 'error' : ''; ?>"
                   id="appt_date" name="appt_date"
                   value="<?php echo htmlspecialchars($apptDate); ?>"
                   min="<?php echo date('Y-m-d'); ?>" required>
          </div>
          <div class="form-group">
            <label class="form-label" for="appt_time">Appointment Time <span class="required">*</span></label>
            <select class="form-control <?php echo ($submitted && empty($apptTime)) ? 'error' : ''; ?>"
                    id="appt_time" name="appt_time" required>
              <option value="">Select time slot</option>
              <?php
              $slots = ['09:00','09:30','10:00','10:30','11:00','11:30','14:00','14:30','15:00','15:30','16:00','16:30','17:00','17:30'];
              foreach ($slots as $slot):
              ?>
              <option value="<?php echo $slot; ?>" <?php echo ($apptTime === $slot) ? 'selected' : ''; ?>>
                <?php echo date('h:i A', strtotime($slot)); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="doctor">Select Doctor <span class="required">*</span></label>
          <select class="form-control <?php echo ($submitted && empty($doctor)) ? 'error' : ''; ?>"
                  id="doctor" name="doctor" required>
            <option value="">Choose a doctor</option>
            <?php foreach ($doctors as $dName => $dSpec): ?>
            <option value="<?php echo htmlspecialchars($dName); ?>" <?php echo ($doctor === $dName) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($dName); ?> — <?php echo htmlspecialchars($dSpec); ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Appointment Type</label>
          <div class="radio-group">
            <?php foreach (['In-person','Telemedicine','Home Visit'] as $type): ?>
            <label class="radio-option">
              <input type="radio" name="appt_type" value="<?php echo $type; ?>"
                     <?php echo ($apptType === $type) ? 'checked' : ''; ?>>
              <?php echo $type; ?>
            </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="reason">Reason for Visit <span class="required">*</span></label>
          <textarea class="form-control <?php echo ($submitted && (empty($reason) || strlen($reason) > 200)) ? 'error' : ''; ?>"
                    id="reason" name="reason"
                    placeholder="Briefly describe your symptoms or reason for the appointment…"
                    rows="3" maxlength="200"
                    data-maxlen="200"><?php echo htmlspecialchars($reason); ?></textarea>
          <div class="flex-between" style="margin-top:4px;">
            <div class="form-hint">Maximum 200 characters</div>
            <span id="reason_count" style="font-size:.75rem;color:var(--muted);"><?php echo strlen($reason); ?> / 200</span>
          </div>
        </div>

        <div class="card-footer" style="margin:-28px;margin-top:8px;border-radius:0 0 var(--radius-lg) var(--radius-lg);">
          <a href="index.php" class="btn btn-ghost">Cancel</a>
          <button type="submit" name="book_appt" class="btn btn-primary btn-lg">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
            Confirm Appointment
          </button>
        </div>

      </form>
    </div>
  </div>

<?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
