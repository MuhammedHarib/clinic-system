<?php
// ============================================================
// TASK 2 — register.php
// Patient registration form

// Name: Muhammad Harib
// Roll No: 232201069
// ============================================================
$pageTitle  = 'Register Patient';
$activePage = 'register';
$breadcrumb = '<a href="index.php">Home</a><span class="breadcrumb-sep">›</span> Register Patient';
include 'includes/header.php';
?>

<div style="max-width:720px;">

  <div class="card">
    <div class="card-header">
      <div>
        <div class="card-title">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
          New Patient Registration
        </div>
        <div class="card-subtitle">Complete the form below to register a new patient</div>
      </div>
      <span class="badge badge-indigo">Step 1 of 1</span>
    </div>

    <div class="card-body">
      <form action="process_register.php" method="POST" novalidate>

        <!-- Personal Information -->
        <div style="margin-bottom:24px;">
          <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--border);">
            Personal Information
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="first_name">First Name <span class="required">*</span></label>
              <input type="text" class="form-control" id="first_name" name="first_name"
                     placeholder="e.g. Muhammed" required maxlength="60">
            </div>
            <div class="form-group">
              <label class="form-label" for="last_name">Last Name <span class="required">*</span></label>
              <input type="text" class="form-control" id="last_name" name="last_name"
                     placeholder="e.g. Harib" required maxlength="60">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="age">Age <span class="required">*</span></label>
              <input type="number" class="form-control" id="age" name="age"
                     placeholder="e.g. 25" min="1" max="120" required>
              <div class="form-hint">Age determines patient category (Child / Teenager / Adult / Senior)</div>
            </div>
            <div class="form-group">
              <label class="form-label" for="gender">Gender <span class="required">*</span></label>
              <select class="form-control" id="gender" name="gender" required>
                <option value="">Select gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Prefer not to say">Prefer not to say</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="dob">Date of Birth</label>
            <input type="date" class="form-control" id="dob" name="dob"
                   max="<?php echo date('Y-m-d'); ?>">
          </div>
        </div>

        <!-- Contact Information -->
        <div style="margin-bottom:24px;">
          <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--border);">
            Contact Information
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="email">Email Address <span class="required">*</span></label>
              <input type="email" class="form-control" id="email" name="email"
                     placeholder="patient@email.com" required maxlength="100">
            </div>
            <div class="form-group">
              <label class="form-label" for="phone">Phone Number <span class="required">*</span></label>
              <input type="tel" class="form-control" id="phone" name="phone"
                     placeholder="03XX-XXXXXXX" required maxlength="20">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="address">Address</label>
            <textarea class="form-control" id="address" name="address"
                      placeholder="House/Street, City, Pakistan" rows="2" maxlength="200"></textarea>
          </div>
        </div>

        <!-- Medical Information -->
        <div style="margin-bottom:24px;">
          <div style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--border);">
            Medical Information
          </div>

          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="blood_group">Blood Group</label>
              <select class="form-control" id="blood_group" name="blood_group">
                <option value="">Unknown</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="marital_status">Marital Status</label>
              <select class="form-control" id="marital_status" name="marital_status">
                <option value="">Select</option>
                <option value="Single">Single</option>
                <option value="Married">Married</option>
                <option value="Divorced">Divorced</option>
                <option value="Widowed">Widowed</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="allergies">Known Allergies</label>
            <input type="text" class="form-control" id="allergies" name="allergies"
                   placeholder="e.g. Penicillin, Peanuts (or 'None')" maxlength="150">
          </div>
        </div>

        <div class="card-footer" style="margin:-28px;margin-top:8px;border-radius:0 0 var(--radius-lg) var(--radius-lg);">
          <a href="index.php" class="btn btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Cancel
          </a>
          <button type="submit" name="submit" class="btn btn-primary btn-lg">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Register Patient
          </button>
        </div>

      </form>
    </div>
  </div>

</div>

<?php include 'includes/footer.php'; ?>
