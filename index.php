<?php
// ============================================================
// TASK 1 — index.php
// PHP variables, dynamic calculations, conditional open/closed

// Name: Muhammad Harib
// Roll No: 232201069

// ============================================================

// ── Clinic variables ──────────────────────────────────────
$clinicName       = "City Care Clinic";
$clinicSpecialty  = "General & Family Medicine";
$establishedYear  = 2009;
$currentYear      = (int) date('Y');
$yearsRunning     = $currentYear - $establishedYear;         // dynamic calculation
$consultationFee  = 1200.00;                                  // float (PKR)
$isVerified       = true;                                     // boolean
$totalPatients    = 4382;                                     // int
$totalDoctors     = 7;
$todayAppointments= 23;
$avgRating        = 4.8;

// ── Open/Closed logic ─────────────────────────────────────
$currentHour = (int) date('G');           // 0–23, 24h format
$currentDay  = date('N');                  // 1=Mon … 7=Sun
$openHour    = 8;
$closeHour   = 20;                         // 8 AM – 8 PM, Mon–Sat
$isOpen = ($currentDay >= 1 && $currentDay <= 6)
       && ($currentHour >= $openHour && $currentHour < $closeHour);

// ── Patient age category helper (used later too) ──────────
function getAgeCategory(int $age): string {
    if ($age < 13)       return 'Child';
    elseif ($age < 18)   return 'Teenager';
    elseif ($age < 60)   return 'Adult';
    else                  return 'Senior';
}

// ── Page meta ─────────────────────────────────────────────
$pageTitle  = 'Dashboard';
$activePage = 'index';
$breadcrumb = '<a href="index.php">Home</a>';
include 'includes/header.php';
?>

<!-- ── Hero banner ──────────────────────────────────────── -->
<div class="clinic-hero">
  <div class="clinic-hero-content">
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:12px;">
      <h1><?php echo htmlspecialchars($clinicName); ?></h1>
      <?php if ($isOpen): ?>
        <span class="badge badge-open" style="font-size:.75rem;padding:5px 14px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/></svg>
          OPEN
        </span>
      <?php else: ?>
        <span class="badge badge-closed" style="font-size:.75rem;padding:5px 14px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/></svg>
          CLOSED
        </span>
      <?php endif; ?>
    </div>
    <p>
      <?php echo htmlspecialchars($clinicSpecialty); ?> &bull;
      Serving the community since <?php echo $establishedYear; ?> &mdash;
      that&rsquo;s <strong style="color:#e0e7ff;"><?php echo $yearsRunning; ?> years</strong> of trusted healthcare.
    </p>
    <div style="margin-top:16px;display:flex;flex-wrap:wrap;gap:10px;">
      <span style="background:rgba(255,255,255,.12);color:#e0e7ff;border-radius:20px;padding:5px 14px;font-size:.8rem;font-weight:600;">
        Hours: Mon–Sat, 8 AM – 8 PM
      </span>
      <span style="background:rgba(255,255,255,.12);color:#e0e7ff;border-radius:20px;padding:5px 14px;font-size:.8rem;font-weight:600;">
        Consultation: PKR <?php echo number_format($consultationFee, 0); ?>
      </span>
      <?php if ($isVerified): ?>
      <span style="background:rgba(34,197,94,.2);color:#86efac;border-radius:20px;padding:5px 14px;font-size:.8rem;font-weight:600;">
        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:middle;margin-right:3px;"><path d="M9 12l2 2 4-4"/><path d="M12 2l2 2.5h3l1 3 2.5 1.5-1 3 1 3-2.5 1.5-1 3h-3L12 22l-2-2.5H7l-1-3-2.5-1.5 1-3-1-3L6 9.5l1-3h3z"/></svg>
        Verified Clinic
      </span>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ── Status alert ──────────────────────────────────────── -->
<?php if ($isOpen): ?>
  <div class="alert alert-success" data-auto-dismiss>
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
    <div class="alert-content">
      <div class="alert-title">Clinic is currently open</div>
      We are accepting walk-ins and appointments. Closing at <strong><?php echo $closeHour; ?>:00</strong> today.
    </div>
  </div>
<?php else: ?>
  <div class="alert alert-warning" data-auto-dismiss>
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
    <div class="alert-content">
      <div class="alert-title">Clinic is currently closed</div>
      <?php echo ($currentDay == 7) ? 'We are closed on Sundays.' : 'We open Monday–Saturday, 8 AM to 8 PM.'; ?>
      For emergencies please call our hotline.
    </div>
  </div>
<?php endif; ?>

<!-- ── Stats grid ──────────────────────────────────────── -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-info">
      <div class="stat-label">Total Patients</div>
      <div class="stat-value"><?php echo number_format($totalPatients); ?></div>
      <div class="stat-sub">Registered &amp; active</div>
    </div>
    <div class="stat-icon indigo">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-info">
      <div class="stat-label">Active Doctors</div>
      <div class="stat-value"><?php echo $totalDoctors; ?></div>
      <div class="stat-sub">Specialists on staff</div>
    </div>
    <div class="stat-icon cyan">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/><path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"/><path d="M12 3v6"/></svg>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-info">
      <div class="stat-label">Today&rsquo;s Appointments</div>
      <div class="stat-value"><?php echo $todayAppointments; ?></div>
      <div class="stat-sub"><?php echo date('l, d M Y'); ?></div>
    </div>
    <div class="stat-icon green">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-info">
      <div class="stat-label">Patient Rating</div>
      <div class="stat-value"><?php echo $avgRating; ?></div>
      <div class="stat-sub">Out of 5.0 &mdash; Excellent</div>
    </div>
    <div class="stat-icon amber">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
    </div>
  </div>
</div>

<!-- ── Quick info grid ─────────────────────────────────── -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

  <!-- Clinic information -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
          Clinic Information
        </div>
        <div class="card-subtitle">Key details about our facility</div>
      </div>
    </div>
    <div class="card-body" style="padding-top:12px;">
      <ul class="info-list">
        <li>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          <span><strong>Address:</strong> 14-C, Blue Area, Islamabad, Pakistan</span>
        </li>
        <li>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.22 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.13 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 16z"/></svg>
          <span><strong>Phone:</strong> +92-51-1234567</span>
        </li>
        <li>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
          <span><strong>Email:</strong> info@citycareclinic.pk</span>
        </li>
        <li>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
          <span><strong>Hours:</strong> Mon–Sat &nbsp; 8:00 AM – 8:00 PM</span>
        </li>
        <li>
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17 5.8 21.3l2.4-7.4L2 9.4h7.6z"/></svg>
          <span><strong>Established:</strong> <?php echo $establishedYear; ?> (<?php echo $yearsRunning; ?> years of service)</span>
        </li>
      </ul>
    </div>
  </div>

  <!-- Quick links -->
  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>
          Quick Actions
        </div>
        <div class="card-subtitle">Navigate to key system modules</div>
      </div>
    </div>
    <div class="card-body">
      <div style="display:flex;flex-direction:column;gap:10px;">
        <a href="register.php" class="btn btn-primary" style="justify-content:flex-start;gap:12px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
          Register a New Patient
        </a>
        <a href="appointment.php" class="btn btn-secondary" style="justify-content:flex-start;gap:12px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
          Book an Appointment
        </a>
        <a href="schedule.php" class="btn btn-ghost" style="justify-content:flex-start;gap:12px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/><path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"/><path d="M12 3v6"/></svg>
          View Doctor Schedule
        </a>
        <a href="step1.php" class="btn btn-ghost" style="justify-content:flex-start;gap:12px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          Patient Intake Form
        </a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
