<?php
// ============================================================
// TASK 4 — schedule.php
// Doctor array, getDoctorsByDay(), Wednesday filter, avg fee
// ============================================================
// Name: Muhammad Harib
// Roll No: 232201069

// ── Doctors data array ────────────────────────────────────
$doctors = [
    [
        'id'         => 1,
        'name'       => 'Dr. Ayesha Malik',
        'specialty'  => 'Cardiologist',
        'days'       => ['Monday','Wednesday','Friday'],
        'time'       => '9:00 AM – 1:00 PM',
        'fee'        => 2500,
        'experience' => 14,
        'status'     => 'Available',
    ],
    [
        'id'         => 2,
        'name'       => 'Dr. Tariq Hussain',
        'specialty'  => 'General Physician',
        'days'       => ['Monday','Tuesday','Wednesday','Thursday','Saturday'],
        'time'       => '10:00 AM – 2:00 PM',
        'fee'        => 1200,
        'experience' => 20,
        'status'     => 'Available',
    ],
    [
        'id'         => 3,
        'name'       => 'Dr. Sana Nawaz',
        'specialty'  => 'Dermatologist',
        'days'       => ['Tuesday','Thursday','Saturday'],
        'time'       => '2:00 PM – 6:00 PM',
        'fee'        => 2000,
        'experience' => 9,
        'status'     => 'Available',
    ],
    [
        'id'         => 4,
        'name'       => 'Dr. Omar Farooq',
        'specialty'  => 'Orthopedic Surgeon',
        'days'       => ['Wednesday','Friday'],
        'time'       => '11:00 AM – 3:00 PM',
        'fee'        => 3000,
        'experience' => 17,
        'status'     => 'Available',
    ],
    [
        'id'         => 5,
        'name'       => 'Dr. Zara Khan',
        'specialty'  => 'Neurologist',
        'days'       => ['Monday','Thursday','Saturday'],
        'time'       => '9:00 AM – 12:00 PM',
        'fee'        => 2800,
        'experience' => 11,
        'status'     => 'On Leave',
    ],
    [
        'id'         => 6,
        'name'       => 'Dr. Bilal Chaudhry',
        'specialty'  => 'Pediatrician',
        'days'       => ['Monday','Tuesday','Wednesday','Friday'],
        'time'       => '3:00 PM – 7:00 PM',
        'fee'        => 1500,
        'experience' => 8,
        'status'     => 'Available',
    ],
    [
        'id'         => 7,
        'name'       => 'Dr. Nadia Rehman',
        'specialty'  => 'Gynecologist',
        'days'       => ['Tuesday','Wednesday','Thursday','Saturday'],
        'time'       => '10:00 AM – 1:00 PM',
        'fee'        => 2200,
        'experience' => 13,
        'status'     => 'Available',
    ],
];

// ── Function: filter doctors by day ──────────────────────
function getDoctorsByDay(array $doctors, string $day): array {
    return array_filter($doctors, function ($doc) use ($day) {
        return in_array($day, $doc['days']);
    });
}

// ── Function: calculate average fee ──────────────────────
function getAverageFee(array $doctors): float {
    if (empty($doctors)) return 0;
    $total = array_sum(array_column($doctors, 'fee'));
    return $total / count($doctors);
}

// ── Wednesday doctors & average ──────────────────────────
$wednesdayDoctors = getDoctorsByDay($doctors, 'Wednesday');
$avgFeeAll        = getAverageFee($doctors);
$avgFeeWed        = getAverageFee($wednesdayDoctors);
$totalAvailable   = count(array_filter($doctors, fn($d) => $d['status'] === 'Available'));

// ── Selected day filter ───────────────────────────────────
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
$selectedDay = isset($_GET['day']) && in_array($_GET['day'], $days) ? $_GET['day'] : '';
$filteredDoctors = $selectedDay ? getDoctorsByDay($doctors, $selectedDay) : $doctors;

$pageTitle  = 'Doctor Schedule';
$activePage = 'schedule';
$breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> Doctor Schedule';
include 'includes/header.php';
?>

<!-- ── Stats row ─────────────────────────────────────────── -->
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px;">
  <div class="stat-card">
    <div class="stat-info">
      <div class="stat-label">Total Doctors</div>
      <div class="stat-value"><?php echo count($doctors); ?></div>
      <div class="stat-sub">On roster</div>
    </div>
    <div class="stat-icon indigo">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-info">
      <div class="stat-label">Available Now</div>
      <div class="stat-value"><?php echo $totalAvailable; ?></div>
      <div class="stat-sub">Active doctors</div>
    </div>
    <div class="stat-icon green">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-info">
      <div class="stat-label">Avg. Fee (All)</div>
      <div class="stat-value">PKR <?php echo number_format($avgFeeAll, 0); ?></div>
      <div class="stat-sub">Per consultation</div>
    </div>
    <div class="stat-icon amber">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="1" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-info">
      <div class="stat-label">Wednesday Doctors</div>
      <div class="stat-value"><?php echo count($wednesdayDoctors); ?></div>
      <div class="stat-sub">Avg PKR <?php echo number_format($avgFeeWed, 0); ?></div>
    </div>
    <div class="stat-icon cyan">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
    </div>
  </div>
</div>

<!-- ── Wednesday highlight ─────────────────────────────── -->
<div class="alert alert-info" style="margin-bottom:24px;">
  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
  <div class="alert-content">
    <div class="alert-title">Wednesday Schedule</div>
    <?php
    $wedNames = array_column(array_values($wednesdayDoctors), 'name');
    echo implode(', ', array_map('htmlspecialchars', $wedNames));
    ?> &mdash; average consultation fee: <strong>PKR <?php echo number_format($avgFeeWed, 0); ?></strong>
  </div>
</div>

<!-- ── Day filter ─────────────────────────────────────────── -->
<div class="card" style="margin-bottom:24px;">
  <div class="card-body" style="padding:16px 20px;">
    <div class="flex-gap">
      <span style="font-size:.82rem;font-weight:600;color:var(--muted);">Filter by day:</span>
      <a href="schedule.php" class="btn btn-sm <?php echo $selectedDay === '' ? 'btn-primary' : 'btn-ghost'; ?>">All</a>
      <?php foreach ($days as $d): ?>
      <a href="schedule.php?day=<?php echo urlencode($d); ?>" class="btn btn-sm <?php echo $selectedDay === $d ? 'btn-primary' : 'btn-ghost'; ?>">
        <?php echo $d; ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ── Full schedule table ─────────────────────────────── -->
<div class="card">
  <div class="card-header">
    <div>
      <div class="card-title">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/><path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"/><path d="M12 3v6"/></svg>
        <?php echo $selectedDay ? htmlspecialchars($selectedDay) . ' Schedule' : 'Full Doctor Schedule'; ?>
      </div>
      <div class="card-subtitle">
        Showing <?php echo count($filteredDoctors); ?> doctor<?php echo count($filteredDoctors) !== 1 ? 's' : ''; ?>
      </div>
    </div>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Doctor</th>
          <th>Specialty</th>
          <th>Available Days</th>
          <th>Timing</th>
          <th>Fee (PKR)</th>
          <th>Experience</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($filteredDoctors as $doc): ?>
        <tr>
          <td style="color:var(--muted);font-weight:600;"><?php echo $doc['id']; ?></td>
          <td>
            <div style="font-weight:600;color:var(--text);"><?php echo htmlspecialchars($doc['name']); ?></div>
          </td>
          <td><span class="badge badge-indigo"><?php echo htmlspecialchars($doc['specialty']); ?></span></td>
          <td>
            <div style="display:flex;flex-wrap:wrap;gap:4px;">
              <?php foreach ($doc['days'] as $day): ?>
              <span class="badge <?php echo $day === 'Wednesday' ? 'badge-cyan' : 'badge-gray'; ?>" style="font-size:.65rem;">
                <?php echo substr($day, 0, 3); ?>
              </span>
              <?php endforeach; ?>
            </div>
          </td>
          <td style="font-size:.82rem;color:var(--text-secondary);"><?php echo htmlspecialchars($doc['time']); ?></td>
          <td style="font-weight:600;color:var(--text);"><?php echo number_format($doc['fee']); ?></td>
          <td style="color:var(--text-secondary);"><?php echo $doc['experience']; ?> yrs</td>
          <td>
            <?php if ($doc['status'] === 'Available'): ?>
              <span class="badge badge-green"><?php echo $doc['status']; ?></span>
            <?php else: ?>
              <span class="badge badge-amber"><?php echo htmlspecialchars($doc['status']); ?></span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="5" style="font-weight:700;">
            Average Consultation Fee
            <?php if ($selectedDay): ?>
              (<?php echo htmlspecialchars($selectedDay); ?>)
            <?php endif; ?>
          </td>
          <td style="font-weight:700;color:var(--primary);">
            PKR <?php echo number_format(getAverageFee(array_values($filteredDoctors)), 0); ?>
          </td>
          <td colspan="2"></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
