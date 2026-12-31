<?php
/**
 * Lurnixe Health — Simplified 4-Step Add Member Wizard (Phase 3)
 * Fast, comfortable registration: Personal → Additional → Family & Membership → Review & Save.
 */
$page_title = "Add Member";
require_once __DIR__ . '/includes/header.php';
$csrf = get_csrf_token();
$settings = lx_get_settings($pdo);
$default_years = max(1, min(5, intval($settings['card_default_validity_years'] ?? 1)));
?>

<div class="adm-page-head">
    <div>
        <h1>Add Member</h1>
        <p>Complete registration in 4 quick steps, then immediately view, download, or print the card.</p>
    </div>
    <a href="members.php" class="adm-shortcut"><i class="fa-solid fa-arrow-left"></i> Back to Members</a>
</div>

<div class="adm-stepper" style="grid-template-columns: repeat(4, minmax(0, 1fr));" role="tablist" aria-label="Registration steps">
    <button type="button" class="adm-step-tab is-active" data-step-go="1"><span class="num">1</span><span>Personal Details</span></button>
    <button type="button" class="adm-step-tab" data-step-go="2"><span class="num">2</span><span>Additional Details</span></button>
    <button type="button" class="adm-step-tab" data-step-go="3"><span class="num">3</span><span>Family &amp; Membership</span></button>
    <button type="button" class="adm-step-tab" data-step-go="4"><span class="num">4</span><span>Review &amp; Save</span></button>
</div>

<div class="table-card">
    <form id="addMemberWizard" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">

        <!-- STEP 1: Personal Details -->
        <section class="wiz-pane" data-step="1">
            <h2 class="fs-5 fw-bold mb-3">Step 1 — Personal Details</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="w_name" class="form-control" required placeholder="e.g. Ananya Verma">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Gender <span class="text-danger">*</span></label>
                    <select name="gender" id="w_gender" class="form-select" required>
                        <option value="">Select</option>
                        <option value="Female">Female</option>
                        <option value="Male">Male</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Date of Birth <span class="text-danger">*</span></label>
                    <input type="date" name="dob" id="w_dob" class="form-control" required>
                    <div class="form-text" id="w_age_out">Age updates automatically.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Mobile Number <span class="text-danger">*</span></label>
                    <input type="tel" name="mobile" id="w_mobile" class="form-control" maxlength="10" pattern="[0-9]{10}" required placeholder="10-digit number">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Email Address (optional)</label>
                    <input type="email" name="email" id="w_email" class="form-control" placeholder="name@example.com">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Photograph (optional, JPG/PNG)</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="file" name="photo" id="w_photo" class="form-control" accept="image/jpeg,image/png">
                        <div id="w_photo_preview" style="width:46px;height:52px;border-radius:8px;border:1.5px solid #1C8EA6;background:#EFF8FC;display:grid;place-items:center;overflow:hidden;flex-shrink:0;color:#073B4C;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- STEP 2: Additional Details (Address + Health + Emergency) -->
        <section class="wiz-pane d-none" data-step="2">
            <h2 class="fs-5 fw-bold mb-3">Step 2 — Additional Details</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Address <span class="text-danger">*</span></label>
                    <input type="text" name="address_line1" id="w_addr1" class="form-control" required placeholder="House / Street / Locality">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">City <span class="text-danger">*</span></label>
                    <input type="text" name="city" id="w_city" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">State <span class="text-danger">*</span></label>
                    <input type="text" name="state" id="w_state" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold">PIN Code <span class="text-danger">*</span></label>
                    <input type="text" name="pincode" id="w_pincode" class="form-control" maxlength="10" required>
                </div>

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
                    <input type="text" name="allergies" id="w_allergies" class="form-control" placeholder="Known allergies if any">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Relevant Health Notes (optional)</label>
                    <input type="text" name="health_info" id="w_hinfo" class="form-control" placeholder="Optional notes">
                </div>
            </div>
        </section>

        <!-- STEP 3: Family & Membership -->
        <section class="wiz-pane d-none" data-step="3">
            <h2 class="fs-5 fw-bold mb-3">Step 3 — Family &amp; Membership</h2>
            <div class="row g-3 mb-4 pb-3 border-bottom">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Member ID</label>
                    <input type="text" class="form-control bg-light" value="Generated automatically on save" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Validity Duration</label>
                    <select name="validity" id="w_validity" class="form-select">
                        <?php for ($y = 1; $y <= 5; $y++): ?>
                            <option value="<?php echo $y; ?>" <?php echo $default_years === $y ? 'selected' : ''; ?>><?php echo $y; ?> Year<?php echo $y > 1 ? 's' : ''; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex flex-column justify-content-end pb-1">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="w_paid" name="payment_status" value="1">
                        <label class="form-check-label small fw-semibold" for="w_paid">Payment Received</label>
                    </div>
                    <div class="form-text mt-1" id="w_paid_hint">Unchecked saves as <strong>Payment Pending</strong>.</div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <h3 class="fs-6 fw-bold mb-0">Linked Family Members (optional)</h3>
                <button type="button" class="btn btn-sm btn-outline-primary" id="addFamilyRowBtn"><i class="fa-solid fa-plus me-1"></i> Add Family Member</button>
            </div>
            <div id="familyRows" class="d-grid gap-2"></div>
            <p class="small text-muted mt-2 mb-0" id="familyEmptyNote">No dependents added. You can continue without adding family members.</p>
        </section>

        <!-- STEP 4: Review & Save -->
        <section class="wiz-pane d-none" data-step="4">
            <h2 class="fs-5 fw-bold mb-3">Step 4 — Review &amp; Save</h2>
            <div id="wizSummary" class="p-3 rounded-3 border bg-light small mb-3"></div>
            <div id="wizError" class="alert alert-danger d-none"></div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success px-4 fw-semibold" data-after="members"><i class="fa-solid fa-check me-1"></i> Save Member</button>
                <button type="submit" class="btn btn-primary px-4 fw-semibold" data-after="card"><i class="fa-solid fa-id-card me-1"></i> Save &amp; View Card</button>
            </div>
        </section>

        <div class="d-flex justify-content-between align-items-center pt-4 mt-4 border-top">
            <button type="button" class="btn btn-outline-secondary" id="wizPrev" disabled><i class="fa-solid fa-arrow-left me-1"></i> Previous</button>
            <span class="small text-muted fw-semibold" id="wizCounter">Step 1 of 4</span>
            <button type="button" class="btn btn-primary" id="wizNext">Next <i class="fa-solid fa-arrow-right ms-1"></i></button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let step = 1, famIdx = 0, afterSave = 'members', submitting = false;
    const total = 4;
    const panes = document.querySelectorAll('.wiz-pane');
    const tabs = document.querySelectorAll('[data-step-go]');
    const prevBtn = document.getElementById('wizPrev');
    const nextBtn = document.getElementById('wizNext');
    const counter = document.getElementById('wizCounter');

    function esc(s) { return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
    function showStep(n) {
        step = Math.max(1, Math.min(total, n));
        panes.forEach(p => p.classList.toggle('d-none', Number(p.dataset.step) !== step));
        tabs.forEach(t => {
            const s = Number(t.dataset.stepGo);
            t.classList.toggle('is-active', s === step);
            t.classList.toggle('is-done', s < step);
        });
        prevBtn.disabled = step === 1;
        nextBtn.classList.toggle('d-none', step === total);
        counter.textContent = 'Step ' + step + ' of ' + total;
        if (step === total) {
            const g = id => (document.getElementById(id)?.value || '').trim() || '—';
            const paid = !!document.getElementById('w_paid')?.checked;
            const yrs = parseInt(document.getElementById('w_validity')?.value || '1', 10) || 1;
            const expDate = new Date();
            expDate.setFullYear(expDate.getFullYear() + yrs);
            const expStr = expDate.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            const dobVal = document.getElementById('w_dob')?.value || '';
            const ageTxt = (document.getElementById('w_age_out')?.textContent || '').replace('Age updates automatically.', '').trim();
            const photoImg = document.querySelector('#w_photo_preview img');
            const initials = (g('w_name') === '—' ? '?' : g('w_name').split(/\s+/).slice(0,2).map(w => w[0]).join('').toUpperCase());
            const photoHtml = photoImg
                ? `<img src="${photoImg.src}" alt="Uploaded member photo" style="width:92px;height:106px;object-fit:cover;object-position:center 20%;border-radius:12px;border:2px solid #1C8EA6;">`
                : `<div style="width:92px;height:106px;border-radius:12px;border:2px solid #1C8EA6;background:#EFF8FC;color:#073B4C;display:grid;place-items:center;font-size:1.8rem;font-weight:800;">${esc(initials)}</div>`;
            const payBadge = paid
                ? '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i>Payment Received</span>'
                : '<span class="badge bg-warning-subtle text-dark border border-warning rounded-pill px-2 py-1"><i class="fa-solid fa-clock me-1"></i>Payment Pending</span>';

            const famRows = Array.from(document.querySelectorAll('#familyRows .fam-row'));
            const famListHtml = famRows.length
                ? famRows.map(r => {
                    const ins = r.querySelectorAll('input, select');
                    return `<li class="mb-1"><strong>${esc(ins[0]?.value || '—')}</strong> — ${esc(ins[1]?.value || '—')} (${esc(ins[2]?.value || '—')}, ${esc(ins[3]?.value || '—')})</li>`;
                }).join('')
                : '<span class="text-muted">None added</span>';

            document.getElementById('wizSummary').innerHTML = `
                <div class="d-flex flex-column flex-sm-row gap-3 align-items-start">
                    <div class="flex-shrink-0 text-center">
                        ${photoHtml}
                        <div class="small text-muted mt-1">${photoImg ? 'Uploaded Photo' : 'No Photo'}</div>
                    </div>
                    <div class="row g-2 flex-grow-1">
                        <div class="col-md-6"><strong>Full Name:</strong> ${esc(g('w_name'))}</div>
                        <div class="col-md-6"><strong>Member ID:</strong> <span class="text-muted">Generated automatically on save</span></div>
                        <div class="col-md-4"><strong>Gender:</strong> ${esc(g('w_gender'))}</div>
                        <div class="col-md-4"><strong>Date of Birth:</strong> ${esc(dobVal || '—')}${ageTxt ? ' (' + esc(ageTxt) + ')' : ''}</div>
                        <div class="col-md-4"><strong>Blood Group:</strong> <span class="text-danger fw-bold">${esc(g('w_blood'))}</span></div>
                        <div class="col-md-4"><strong>Mobile:</strong> ${esc(g('w_mobile'))}</div>
                        <div class="col-md-8"><strong>Email:</strong> ${esc(g('w_email'))}</div>
                        <div class="col-12"><strong>Address:</strong> ${esc(g('w_addr1'))}, ${esc(g('w_city'))}, ${esc(g('w_state'))} ${esc(g('w_pincode'))}</div>
                        <div class="col-md-6"><strong>Emergency Contact:</strong> ${esc(g('w_ename'))} (${esc(g('w_emob'))})</div>
                        <div class="col-md-6"><strong>Allergies:</strong> ${esc(g('w_allergies'))}</div>
                        <div class="col-12"><strong>Health Notes:</strong> ${esc(g('w_hinfo'))}</div>
                        <div class="col-md-4"><strong>Validity:</strong> ${yrs} year(s) (thru ${esc(expStr)})</div>
                        <div class="col-md-4"><strong>Status on Save:</strong> ${paid ? '<span class="text-success fw-semibold">Active</span>' : '<span class="text-warning-emphasis fw-semibold">Pending Payment (Inactive)</span>'}</div>
                        <div class="col-md-4"><strong>Payment:</strong> ${payBadge}</div>
                        <div class="col-12 pt-2 border-top"><strong>Family Members (${famRows.length}):</strong> ${famRows.length ? '<ul class="mb-0 mt-1 ps-3">' + famListHtml + '</ul>' : famListHtml}</div>
                    </div>
                </div>`;
        }
    }

    tabs.forEach(t => t.addEventListener('click', () => showStep(Number(t.dataset.stepGo))));
    prevBtn.addEventListener('click', () => showStep(step - 1));
    nextBtn.addEventListener('click', () => {
        const curPane = document.querySelector('.wiz-pane[data-step="' + step + '"]');
        for (const el of curPane.querySelectorAll('[required]')) {
            if (!el.checkValidity()) { el.reportValidity(); return; }
        }
        showStep(step + 1);
    });

    document.getElementById('w_dob').addEventListener('change', function () {
        if (!this.value) return;
        const d = new Date(this.value), now = new Date();
        let age = now.getFullYear() - d.getFullYear();
        if (now.getMonth() < d.getMonth() || (now.getMonth() === d.getMonth() && now.getDate() < d.getDate())) age--;
        document.getElementById('w_age_out').textContent = age >= 0 ? 'Age: ' + age + ' years' : 'Check date of birth';
    });

    document.getElementById('w_paid').addEventListener('change', function () {
        document.getElementById('w_paid_hint').innerHTML = this.checked
            ? 'Checked saves as <strong class="text-success">Payment Received</strong>.'
            : 'Unchecked saves as <strong>Payment Pending</strong>.';
    });

    document.getElementById('w_photo').addEventListener('change', function () {
        const file = this.files[0];
        const box = document.getElementById('w_photo_preview');
        if (!file) { box.innerHTML = '<i class="fa-solid fa-user"></i>'; return; }
        if (file.size > 2 * 1024 * 1024) { alert('Photo must be 2MB or smaller.'); this.value = ''; return; }
        const r = new FileReader();
        r.onload = e => { box.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;">'; };
        r.readAsDataURL(file);
    });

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
        if (submitting) return;
        submitting = true;
        const errBox = document.getElementById('wizError');
        errBox.classList.add('d-none');
        if (typeof showLoader === 'function') showLoader();
        try {
            const res = await fetch('ajax/add-member.php', { method: 'POST', body: new FormData(this) });
            const json = await res.json();
            if (typeof hideLoader === 'function') hideLoader();
            if (json.success) {
                window.location.href = (afterSave === 'card' && json.member_id)
                    ? 'generate-card.php?id=' + encodeURIComponent(json.member_id)
                    : 'members.php?success=1';
            } else {
                submitting = false;
                errBox.textContent = json.message || 'Could not save member.';
                errBox.classList.remove('d-none');
            }
        } catch (err) {
            submitting = false;
            if (typeof hideLoader === 'function') hideLoader();
            errBox.textContent = 'Request failed. Please check all required fields and try again.';
            errBox.classList.remove('d-none');
        }
    });
});
</script>
