<?php
/**
 * Lurnixe Health - 6-Step Member Registration Wizard (Phase 2)
 * Preserves existing admin/ajax/add-member.php backend endpoint.
 */
$page_title = "Add Member";
require_once __DIR__ . '/includes/header.php';
$csrf = get_csrf_token();
$settings = lx_get_settings($pdo);
$default_years = max(1, min(5, intval($settings['card_default_validity_years'] ?? 1)));
?>

<div class="adm-page-head">
    <div>
        <h1>Register New Member</h1>
        <p>Guided 6-step enrollment workflow with photo preview, family linking, and instant card generation.</p>
    </div>
    <a href="members.php" class="adm-shortcut"><i class="fa-solid fa-arrow-left"></i> Back to Members</a>
</div>

<!-- 6-Step Progress Stepper -->
<div class="adm-stepper" role="tablist" aria-label="Registration steps">
    <button type="button" class="adm-step-tab is-active" data-step-go="1"><span class="num">1</span><span>Personal</span></button>
    <button type="button" class="adm-step-tab" data-step-go="2"><span class="num">2</span><span>Address</span></button>
    <button type="button" class="adm-step-tab" data-step-go="3"><span class="num">3</span><span>Health</span></button>
    <button type="button" class="adm-step-tab" data-step-go="4"><span class="num">4</span><span>Family</span></button>
    <button type="button" class="adm-step-tab" data-step-go="5"><span class="num">5</span><span>Membership</span></button>
    <button type="button" class="adm-step-tab" data-step-go="6"><span class="num">6</span><span>Review</span></button>
</div>

<div class="table-card">
    <form id="addMemberWizard" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">

        <!-- STEP 1: Personal -->
        <section class="wiz-pane" data-step="1">
            <h2 class="fs-5 fw-bold mb-3">Step 1 — Personal Information</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="w_name" class="form-control" required placeholder="e.g. Aarav Rajesh Sharma">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Gender <span class="text-danger">*</span></label>
                    <select name="gender" id="w_gender" class="form-select" required>
                        <option value="">Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Date of Birth <span class="text-danger">*</span></label>
                    <input type="date" name="dob" id="w_dob" class="form-control" required>
                    <div class="form-text" id="w_age_out">Age calculated automatically.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Mobile Number <span class="text-danger">*</span></label>
                    <input type="tel" name="mobile" id="w_mobile" class="form-control" maxlength="10" pattern="[0-9]{10}" required placeholder="10-digit number">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Alternate Mobile</label>
                    <input type="tel" name="alt_mobile" id="w_alt_mobile" class="form-control" maxlength="10" placeholder="Optional 10-digit number">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Email Address</label>
                    <input type="email" name="email" id="w_email" class="form-control" placeholder="name@example.com">
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Member Photograph (JPG/PNG, max 2MB)</label>
                    <input type="file" name="photo" id="w_photo" class="form-control" accept="image/jpeg,image/png">
                    <div class="form-text">Portrait photo recommended for best CR80 card alignment.</div>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <div id="w_photo_preview" style="width:72px;height:82px;border-radius:10px;border:1.5px dashed #b9ccd5;background:#f7fafb;display:grid;place-items:center;overflow:hidden;color:#506873;">
                        <i class="fa-solid fa-user fs-4"></i>
                    </div>
                    <span class="small text-muted">Live photo preview</span>
                </div>
            </div>
        </section>

        <!-- STEP 2: Address -->
        <section class="wiz-pane d-none" data-step="2">
            <h2 class="fs-5 fw-bold mb-3">Step 2 — Address Information</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Address Line 1 <span class="text-danger">*</span></label>
                    <input type="text" name="address_line1" id="w_addr1" class="form-control" required placeholder="House / Street / Locality">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Address Line 2</label>
                    <input type="text" name="address_line2" id="w_addr2" class="form-control" placeholder="Landmark (optional)">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">City <span class="text-danger">*</span></label>
                    <input type="text" name="city" id="w_city" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">State <span class="text-danger">*</span></label>
                    <input type="text" name="state" id="w_state" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Postal / PIN Code <span class="text-danger">*</span></label>
                    <input type="text" name="pincode" id="w_pincode" class="form-control" maxlength="10" required>
                </div>
            </div>
        </section>

        <!-- STEP 3: Health -->
        <section class="wiz-pane d-none" data-step="3">
            <h2 class="fs-5 fw-bold mb-3">Step 3 — Health &amp; Emergency Contact</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Blood Group <span class="text-danger">*</span></label>
                    <select name="blood_group" id="w_blood" class="form-select" required>
                        <option value="">Select</option>
                        <?php foreach (['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                            <option value="<?php echo $bg; ?>"><?php echo $bg; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Emergency Contact Name <span class="text-danger">*</span></label>
                    <input type="text" name="emergency_name" id="w_ename" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Emergency Phone <span class="text-danger">*</span></label>
                    <input type="tel" name="emergency_mobile" id="w_emob" class="form-control" maxlength="10" pattern="[0-9]{10}" required placeholder="10-digit number">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Allergies (optional)</label>
                    <textarea name="allergies" id="w_allergies" class="form-control" rows="2" placeholder="Known allergies if provided"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Relevant Health Information (optional)</label>
                    <textarea name="health_info" id="w_hinfo" class="form-control" rows="2" placeholder="Conditions or notes"></textarea>
                </div>
            </div>
        </section>

        <!-- STEP 4: Family Members -->
        <section class="wiz-pane d-none" data-step="4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h2 class="fs-5 fw-bold mb-0">Step 4 — Linked Family Members</h2>
                    <p class="small text-muted mb-0">Optional: add spouse, children, or parents under this primary card.</p>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addFamilyRowBtn"><i class="fa-solid fa-plus me-1"></i> Add Family Member</button>
            </div>
            <div id="familyRows" class="d-grid gap-2"></div>
            <p class="small text-muted mt-2 mb-0" id="familyEmptyNote">No family members added yet. You can skip this step or add dependents later from Edit Member.</p>
        </section>

        <!-- STEP 5: Membership -->
        <section class="wiz-pane d-none" data-step="5">
            <h2 class="fs-5 fw-bold mb-3">Step 5 — Membership Details</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Member ID</label>
                    <input type="text" class="form-control bg-light" value="Auto-generated on save (LFC...)" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Validity Duration</label>
                    <select name="validity" id="w_validity" class="form-select">
                        <?php for ($y = 1; $y <= 5; $y++): ?>
                            <option value="<?php echo $y; ?>" <?php echo $default_years === $y ? 'selected' : ''; ?>><?php echo $y; ?> Year<?php echo $y > 1 ? 's' : ''; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Payment Status</label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" id="w_paid" name="payment_status" checked>
                        <label class="form-check-label small fw-semibold" for="w_paid">Payment Received</label>
                    </div>
                </div>
            </div>
        </section>

        <!-- STEP 6: Review & Save -->
        <section class="wiz-pane d-none" data-step="6">
            <h2 class="fs-5 fw-bold mb-3">Step 6 — Review &amp; Save</h2>
            <div id="wizSummary" class="p-3 rounded-3 border bg-light small mb-3"></div>
            <div id="wizError" class="alert alert-danger d-none"></div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success px-4 fw-semibold" data-after="members"><i class="fa-solid fa-check me-1"></i> Save Member</button>
                <button type="submit" class="btn btn-primary px-4 fw-semibold" data-after="card"><i class="fa-solid fa-id-card me-1"></i> Save &amp; Preview Card</button>
            </div>
        </section>

        <!-- Wizard Controls -->
        <div class="d-flex justify-content-between align-items-center pt-4 mt-4 border-top">
            <button type="button" class="btn btn-outline-secondary" id="wizPrev" disabled><i class="fa-solid fa-arrow-left me-1"></i> Previous</button>
            <span class="small text-muted fw-semibold" id="wizCounter">Step 1 of 6</span>
            <button type="button" class="btn btn-primary" id="wizNext">Next <i class="fa-solid fa-arrow-right ms-1"></i></button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let step = 1;
    let famIdx = 0;
    let afterSave = 'members';
    const panes = document.querySelectorAll('.wiz-pane');
    const tabs = document.querySelectorAll('[data-step-go]');
    const prevBtn = document.getElementById('wizPrev');
    const nextBtn = document.getElementById('wizNext');
    const counter = document.getElementById('wizCounter');

    function showStep(n) {
        step = Math.max(1, Math.min(6, n));
        panes.forEach(p => p.classList.toggle('d-none', Number(p.dataset.step) !== step));
        tabs.forEach(t => {
            const s = Number(t.dataset.stepGo);
            t.classList.toggle('is-active', s === step);
            t.classList.toggle('is-done', s < step);
        });
        prevBtn.disabled = step === 1;
        nextBtn.classList.toggle('d-none', step === 6);
        counter.textContent = 'Step ' + step + ' of 6';
        if (step === 6) renderSummary();
    }

    function renderSummary() {
        const g = id => (document.getElementById(id)?.value || '').trim() || '—';
        const famCnt = document.querySelectorAll('#familyRows .fam-row').length;
        document.getElementById('wizSummary').innerHTML = `
            <div class="row g-2">
                <div class="col-md-4"><strong>Name:</strong> ${esc(g('w_name'))}</div>
                <div class="col-md-4"><strong>Mobile:</strong> ${esc(g('w_mobile'))}</div>
                <div class="col-md-4"><strong>DOB / Gender:</strong> ${esc(g('w_dob'))} (${esc(g('w_gender'))})</div>
                <div class="col-md-4"><strong>Blood Group:</strong> ${esc(g('w_blood'))}</div>
                <div class="col-md-4"><strong>Emergency:</strong> ${esc(g('w_ename'))} (${esc(g('w_emob'))})</div>
                <div class="col-md-4"><strong>Validity:</strong> ${esc(g('w_validity'))} year(s)</div>
                <div class="col-md-8"><strong>Address:</strong> ${esc(g('w_addr1'))}, ${esc(g('w_city'))}, ${esc(g('w_state'))} ${esc(g('w_pincode'))}</div>
                <div class="col-md-4"><strong>Family Members:</strong> ${famCnt}</div>
            </div>`;
    }
    function esc(s) { return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

    tabs.forEach(t => t.addEventListener('click', () => showStep(Number(t.dataset.stepGo))));
    prevBtn.addEventListener('click', () => showStep(step - 1));
    nextBtn.addEventListener('click', () => {
        const curPane = document.querySelector('.wiz-pane[data-step="' + step + '"]');
        const reqs = curPane.querySelectorAll('[required]');
        for (const el of reqs) {
            if (!el.checkValidity()) { el.reportValidity(); return; }
        }
        showStep(step + 1);
    });

    // Auto age calculation
    document.getElementById('w_dob').addEventListener('change', function () {
        if (!this.value) return;
        const d = new Date(this.value), now = new Date();
        let age = now.getFullYear() - d.getFullYear();
        const m = now.getMonth() - d.getMonth();
        if (m < 0 || (m === 0 && now.getDate() < d.getDate())) age--;
        document.getElementById('w_age_out').textContent = age >= 0 ? 'Calculated age: ' + age + ' years' : 'Check date of birth';
    });

    // Photo preview
    document.getElementById('w_photo').addEventListener('change', function () {
        const file = this.files[0];
        const box = document.getElementById('w_photo_preview');
        if (!file) { box.innerHTML = '<i class="fa-solid fa-user fs-4"></i>'; return; }
        if (file.size > 2 * 1024 * 1024) { alert('Photo must be 2MB or smaller.'); this.value = ''; return; }
        const r = new FileReader();
        r.onload = e => { box.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;">'; };
        r.readAsDataURL(file);
    });

    // Family rows
    document.getElementById('addFamilyRowBtn').addEventListener('click', function () {
        const idx = famIdx++;
        const row = document.createElement('div');
        row.className = 'fam-row row g-2 align-items-end p-2 border rounded-3 bg-light';
        row.innerHTML = `
            <div class="col-md-4"><label class="form-label small fw-bold mb-1">Name</label><input type="text" name="family[${idx}][name]" class="form-control form-control-sm" required></div>
            <div class="col-md-3"><label class="form-label small fw-bold mb-1">Relation</label><input type="text" name="family[${idx}][relation]" class="form-control form-control-sm" placeholder="Spouse / Child" required></div>
            <div class="col-md-2"><label class="form-label small fw-bold mb-1">DOB</label><input type="date" name="family[${idx}][dob]" class="form-control form-control-sm" required></div>
            <div class="col-md-2"><label class="form-label small fw-bold mb-1">Blood</label><select name="family[${idx}][blood_group]" class="form-select form-select-sm"><option>O+</option><option>A+</option><option>B+</option><option>AB+</option><option>O-</option><option>A-</option><option>B-</option><option>AB-</option></select></div>
            <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger w-100 rm-fam"><i class="fa-solid fa-xmark"></i></button></div>`;
        row.querySelector('.rm-fam').addEventListener('click', () => {
            row.remove();
            document.getElementById('familyEmptyNote').classList.toggle('d-none', document.querySelectorAll('#familyRows .fam-row').length > 0);
        });
        document.getElementById('familyRows').appendChild(row);
        document.getElementById('familyEmptyNote').classList.add('d-none');
    });

    document.querySelectorAll('button[data-after]').forEach(b => b.addEventListener('click', () => { afterSave = b.dataset.after; }));

    document.getElementById('addMemberWizard').addEventListener('submit', async function (e) {
        e.preventDefault();
        const errBox = document.getElementById('wizError');
        errBox.classList.add('d-none');
        const fd = new FormData(this);
        if (typeof showLoader === 'function') showLoader();
        try {
            const res = await fetch('ajax/add-member.php', { method: 'POST', body: fd });
            const json = await res.json();
            if (typeof hideLoader === 'function') hideLoader();
            if (json.success) {
                if (afterSave === 'card' && json.member_id) {
                    window.location.href = 'generate-card.php?id=' + encodeURIComponent(json.member_id);
                } else {
                    window.location.href = 'members.php?success=1';
                }
            } else {
                errBox.textContent = json.message || 'Could not save member.';
                errBox.classList.remove('d-none');
            }
        } catch (err) {
            if (typeof hideLoader === 'function') hideLoader();
            errBox.textContent = 'Request failed. Please check fields and try again.';
            errBox.classList.remove('d-none');
        }
    });
});
</script>
