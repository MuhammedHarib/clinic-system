<?php
// ============================================================
// TASK 5 — report.php
// Uppercase name, clean text regex, medicine list,
// word count, color-coded status badge, timestamp


// Name: Muhammad Harib
// Roll No: 232201069
// ============================================================

// ── Sample patient report data ────────────────────────────
$patientRaw = [
    'name'      => 'muhammed harib',
    'age'       => 22,
    'gender'    => 'Male',
    'doctor'    => 'Dr. Tariq Hussain',
    'date'      => '2025-04-15',
    'diagnosis' => 'Acute Viral Respiratory Tract Infection',
    'notes'     => "Patient  presented   with  high  fever!!!  and   severe  sore  throat...  
                    Recommended    bed rest  for  3   days!!!  and  increased  fluid  intake.  
                    Follow-up   appointment   scheduled   if  symptoms   persist  beyond  one  week!!!",
    'medicines' => [
        'Paracetamol 500mg – Twice daily after meals',
        'Amoxicillin 250mg – Three times daily for 5 days',
        'Chlorphenamine 4mg – Once at night before sleep',
        'Vitamin C 1000mg – Once daily in the morning',
        'Saline nasal spray – As required for congestion',
    ],
    'status'    => 'Stable',     // Stable | Critical | Recovering | Discharged
    'bp'        => '118/76',
    'temp'      => '101.2°F',
    'weight'    => '70 kg',
    'height'    => '5\'10"',
];

// ── 1. Uppercase patient name ─────────────────────────────
$patientName = strtoupper($patientRaw['name']);

// ── 2. Clean notes text using regex ───────────────────────
$rawNotes = $patientRaw['notes'];
// Remove multiple spaces → single space
$cleanedNotes = preg_replace('/\s+/', ' ', $rawNotes);
// Remove repeated punctuation (!!!  ...) → single punctuation
$cleanedNotes = preg_replace('/([!?.,:;]){2,}/', '$1', $cleanedNotes);
// Trim whitespace
$cleanedNotes = trim($cleanedNotes);

// ── 3. Word count of cleaned notes ───────────────────────
$wordCount = str_word_count($cleanedNotes);

// ── 4. Status badge class ─────────────────────────────────
function getStatusBadge(string $status): array {
    return match(strtolower($status)) {
        'stable'     => ['class' => 'badge-green',  'icon' => '#22c55e'],
        'critical'   => ['class' => 'badge-red',    'icon' => '#ef4444'],
        'recovering' => ['class' => 'badge-amber',  'icon' => '#f59e0b'],
        'discharged' => ['class' => 'badge-indigo', 'icon' => '#4f46e5'],
        default      => ['class' => 'badge-gray',   'icon' => '#6b7280'],
    };
}
$statusBadge = getStatusBadge($patientRaw['status']);

// ── 5. Timestamp ──────────────────────────────────────────
$generatedAt = date('D, d M Y \a\t h:i:s A');

$pageTitle  = 'Patient Report';
$activePage = 'report';
$breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> Patient Report';
include 'includes/header.php';
?>

<div style="max-width:800px;">

  <!-- ── Report header card ── -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <div>
        <div class="card-title">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/><line x1="10" x2="8" y1="9" y2="9"/></svg>
          Medical Report
        </div>
        <div class="card-subtitle">Generated: <?php echo $generatedAt; ?></div>
      </div>
      <div class="flex-gap">
        <span class="badge <?php echo $statusBadge['class']; ?>" style="font-size:.78rem;padding:5px 14px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="<?php echo $statusBadge['icon']; ?>"><circle cx="12" cy="12" r="10"/></svg>
          <?php echo htmlspecialchars($patientRaw['status']); ?>
        </span>
        <button onclick="printPage()" class="btn btn-ghost btn-sm">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
          Print
        </button>
      </div>
    </div>

    <!-- Patient info table -->
    <div class="card-body" style="padding:0;">
      <div style="display:grid;grid-template-columns:1fr 1fr;">
        <div style="padding:20px 28px;border-right:1px solid var(--border);">
          <div class="report-section-title">Patient Information</div>
          <table class="summary-table" style="font-size:.875rem;">
            <tr>
              <td>Name</td>
              <!-- Task 5: Uppercase name displayed -->
              <td><strong style="font-size:1rem;letter-spacing:.04em;color:var(--primary);"><?php echo htmlspecialchars($patientName); ?></strong></td>
            </tr>
            <tr><td>Age</td>     <td><?php echo $patientRaw['age']; ?> years</td></tr>
            <tr><td>Gender</td>  <td><?php echo htmlspecialchars($patientRaw['gender']); ?></td></tr>
            <tr><td>Doctor</td>  <td><?php echo htmlspecialchars($patientRaw['doctor']); ?></td></tr>
            <tr><td>Date</td>    <td><?php echo date('d M Y', strtotime($patientRaw['date'])); ?></td></tr>
            <tr><td>Diagnosis</td><td><strong><?php echo htmlspecialchars($patientRaw['diagnosis']); ?></strong></td></tr>
          </table>
        </div>
        <div style="padding:20px 28px;">
          <div class="report-section-title">Vitals</div>
          <table class="summary-table" style="font-size:.875rem;">
            <tr><td>Blood Pressure</td><td><strong><?php echo htmlspecialchars($patientRaw['bp']); ?></strong></td></tr>
            <tr><td>Temperature</td>   <td><?php echo htmlspecialchars($patientRaw['temp']); ?></td></tr>
            <tr><td>Weight</td>        <td><?php echo htmlspecialchars($patientRaw['weight']); ?></td></tr>
            <tr><td>Height</td>        <td><?php echo htmlspecialchars($patientRaw['height']); ?></td></tr>
            <tr><td>Status</td>
              <td>
                <span class="badge <?php echo $statusBadge['class']; ?>">
                  <?php echo htmlspecialchars($patientRaw['status']); ?>
                </span>
              </td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Notes comparison card ── -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <div class="card-title">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Doctor's Notes — Regex Text Processing
      </div>
    </div>
    <div class="card-body">

      <div class="form-row">
        <!-- Raw notes -->
        <div>
          <div class="report-section-title">Raw Input (Before Regex)</div>
          <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:var(--radius-sm);padding:14px;font-size:.85rem;color:var(--error-text);line-height:1.8;font-family:'Courier New',monospace;white-space:pre-wrap;word-break:break-word;">
<?php echo htmlspecialchars($rawNotes); ?>
          </div>
        </div>
        <!-- Cleaned notes -->
        <div>
          <div class="report-section-title">Cleaned Output (After Regex)</div>
          <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:var(--radius-sm);padding:14px;font-size:.85rem;color:var(--success-text);line-height:1.8;">
            <?php echo htmlspecialchars($cleanedNotes); ?>
          </div>
          <div style="margin-top:10px;display:flex;gap:10px;flex-wrap:wrap;">
            <span class="badge badge-indigo">
              <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/></svg>
              <?php echo $wordCount; ?> words
            </span>
            <span class="badge badge-green">Spaces normalized</span>
            <span class="badge badge-green">Punctuation cleaned</span>
          </div>
        </div>
      </div>

      <!-- Regex explanation -->
      <div style="margin-top:16px;background:var(--background);border-radius:var(--radius-sm);padding:14px;border:1px solid var(--border);">
        <div class="report-section-title" style="margin-bottom:10px;">Regex Rules Applied</div>
        <div style="display:flex;flex-direction:column;gap:8px;font-size:.82rem;">
          <div style="display:flex;align-items:center;gap:10px;">
            <code style="background:#e0e7ff;color:var(--primary);padding:2px 8px;border-radius:4px;font-size:.75rem;">/\s+/</code>
            <span style="color:var(--text-secondary);">→ Collapses multiple whitespace/newlines into a single space</span>
          </div>
          <div style="display:flex;align-items:center;gap:10px;">
            <code style="background:#e0e7ff;color:var(--primary);padding:2px 8px;border-radius:4px;font-size:.75rem;">/([!?.,:;]){2,}/</code>
            <span style="color:var(--text-secondary);">→ Reduces repeated punctuation to a single character</span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- ── Prescription medicines ── -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <div class="card-title">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>
        Prescribed Medicines
      </div>
      <span class="badge badge-indigo"><?php echo count($patientRaw['medicines']); ?> medications</span>
    </div>
    <div class="card-body">
      <!-- Numbered list generated from array -->
      <ol class="medicine-list">
        <?php foreach ($patientRaw['medicines'] as $medicine): ?>
        <li><?php echo htmlspecialchars($medicine); ?></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>

  <!-- ── Report footer / timestamp ── -->
  <div class="card">
    <div class="card-body" style="padding:16px 24px;">
      <div class="flex-between">
        <div style="display:flex;align-items:center;gap:8px;font-size:.8rem;color:var(--muted);">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          Report generated on <strong style="color:var(--text);"><?php echo $generatedAt; ?></strong>
        </div>
        <div style="display:flex;gap:10px;">
          <a href="report.php" class="btn btn-ghost btn-sm">Refresh</a>
          <a href="index.php" class="btn btn-primary btn-sm">Dashboard</a>
        </div>
      </div>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
