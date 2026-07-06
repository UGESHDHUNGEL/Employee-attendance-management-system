<div style="display: flex; flex-direction: column; gap: 1.5rem;">

    <!-- ── Leave Stats Summary ── -->
    <div class="stats-grid">
        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div>
                    <p class="stat-title">Total Requests</p>
                    <p class="stat-value total"><?= htmlspecialchars($leave_stats['total']) ?></p>
                </div>
                <div class="stat-icon-box total">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay: 0.05s">
            <div class="stat-header">
                <div>
                    <p class="stat-title">Pending</p>
                    <p class="stat-value pending"><?= htmlspecialchars($leave_stats['pending']) ?></p>
                </div>
                <div class="stat-icon-box pending">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay: 0.1s">
            <div class="stat-header">
                <div>
                    <p class="stat-title">Approved</p>
                    <p class="stat-value approved"><?= htmlspecialchars($leave_stats['approved']) ?></p>
                </div>
                <div class="stat-icon-box approved">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="stat-card animate-fade-in" style="animation-delay: 0.15s">
            <div class="stat-header">
                <div>
                    <p class="stat-title">Rejected</p>
                    <p class="stat-value rejected"><?= htmlspecialchars($leave_stats['rejected']) ?></p>
                </div>
                <div class="stat-icon-box rejected">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="leaves-layout">

        <!-- ── Leave Application Form (Employee) ── -->
        <?php if (!$is_admin): ?>
        <div class="leaves-sidebar">
            <div class="panel animate-fade-in-delay" style="padding: 1.5rem;">
                <h3 class="panel-title" style="margin-bottom: 1.25rem;">
                    <svg class="panel-title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Apply for Leave
                </h3>

                <form method="POST" action="leaves.php" style="display: flex; flex-direction: column; gap: 1rem;" id="leaveForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                    <input type="hidden" name="action" value="apply">

                    <div class="form-group">
                        <label for="leave_type" class="form-label">Leave Type</label>
                        <select name="leave_type" id="leave_type" required class="form-input">
                            <option value="">Select type...</option>
                            <option value="sick">Sick Leave</option>
                            <option value="casual">Casual Leave</option>
                            <option value="annual">Annual Leave</option>
                            <option value="emergency">Emergency Leave</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" name="start_date" id="start_date" required class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" name="end_date" id="end_date" required class="form-input">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reason" class="form-label">Reason</label>
                        <textarea name="reason" id="reason" required rows="3" placeholder="Describe your reason for leave..." class="form-input" style="resize: none;"></textarea>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 0.5rem;">
                        <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Submit Request
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- ── Leave Requests Table ── -->
        <div class="leaves-main <?= $is_admin ? 'full' : '' ?>">
            <div class="panel animate-fade-in-delay-2">
                <div class="panel-header">
                    <div class="leaves-table-header">
                        <h3 class="panel-title">
                            <svg class="panel-title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            <?php if ($is_admin): ?>All Leave Requests<?php else: ?>My Leave History<?php endif; ?>
                        </h3>

                        <!-- Filters -->
                        <form method="GET" action="leaves.php" class="leave-filters" id="filterForm">
                            <select name="status" onchange="this.form.submit()" class="leave-filter-select">
                                <option value="">All Status</option>
                                <option value="pending" <?= ($filter_status ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= ($filter_status ?? '') == 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="rejected" <?= ($filter_status ?? '') == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                            <select name="type" onchange="this.form.submit()" class="leave-filter-select">
                                <option value="">All Types</option>
                                <option value="sick" <?= ($filter_type ?? '') == 'sick' ? 'selected' : '' ?>>Sick</option>
                                <option value="casual" <?= ($filter_type ?? '') == 'casual' ? 'selected' : '' ?>>Casual</option>
                                <option value="annual" <?= ($filter_type ?? '') == 'annual' ? 'selected' : '' ?>>Annual</option>
                                <option value="emergency" <?= ($filter_type ?? '') == 'emergency' ? 'selected' : '' ?>>Emergency</option>
                                <option value="other" <?= ($filter_type ?? '') == 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                            <?php if ($is_admin): ?>
                            <input type="text" name="search" value="<?= htmlspecialchars($filter_search ?? '') ?>" placeholder="Search employee..." class="leave-filter-search">
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <?php if ($is_admin): ?><th>Employee</th><?php endif; ?>
                                <th>Type</th>
                                <th>Period</th>
                                <th>Days</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <?php if ($is_admin): ?><th>Actions</th><?php endif; ?>
                                <?php if (!$is_admin): ?><th>Remarks</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($leaves)): ?>
                            <tr>
                                <td colspan="<?= $is_admin ? 7 : 6 ?>" style="text-align: center; padding: 2.5rem 1.5rem; color: var(--slate-400);">
                                    <svg style="width: 2.5rem; height: 2.5rem; color: var(--slate-300); margin: 0 auto 0.5rem auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    No leave requests found.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($leaves as $leave): ?>
                            <tr id="leave-row-<?= htmlspecialchars($leave['id']) ?>">
                                <?php if ($is_admin): ?><td style="font-weight: 500; color: var(--slate-700);"><?= htmlspecialchars($leave['full_name']) ?></td><?php endif; ?>
                                <td>
                                    <?php
                                    $bg_class = 'badge-slate';
                                    if ($leave['leave_type'] == 'sick') $bg_class = 'badge-error';
                                    elseif ($leave['leave_type'] == 'casual') $bg_class = 'badge-info';
                                    elseif ($leave['leave_type'] == 'annual') $bg_class = 'badge-royal';
                                    elseif ($leave['leave_type'] == 'emergency') $bg_class = 'badge-warning';
                                    ?>
                                    <span class="badge <?= $bg_class ?>">
                                        <?= htmlspecialchars(ucfirst($leave['leave_type'])) ?>
                                    </span>
                                </td>
                                <td style="white-space: nowrap;"><?= date("M d", strtotime($leave['start_date'])) ?> — <?= date("M d, Y", strtotime($leave['end_date'])) ?></td>
                                <td style="font-weight: 500;"><?= htmlspecialchars($leave['total_days']) ?></td>
                                <td class="truncate-reason" title="<?= htmlspecialchars($leave['reason']) ?>"><?= htmlspecialchars($leave['reason']) ?></td>
                                <td id="leave-status-<?= htmlspecialchars($leave['id']) ?>">
                                    <?php if ($leave['status'] == 'pending'): ?>
                                        <span class="badge badge-warning" style="display: inline-flex; align-items: center; gap: 0.25rem;">
                                            <span style="width: 0.25rem; height: 0.25rem; border-radius: 50%; background-color: var(--warning-500);"></span>Pending
                                        </span>
                                    <?php elseif ($leave['status'] == 'approved'): ?>
                                        <span class="badge badge-success">Approved</span>
                                    <?php else: ?>
                                        <span class="badge badge-error">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($is_admin): ?>
                                <td id="leave-actions-<?= htmlspecialchars($leave['id']) ?>">
                                    <?php if ($leave['status'] == 'pending'): ?>
                                    <div class="action-buttons">
                                        <button onclick="handleLeave(<?= htmlspecialchars($leave['id']) ?>, 'approve')" class="action-btn activate" style="padding: 0.25rem 0.5rem; width: auto; font-size: 0.75rem;">
                                            <svg style="width: 0.75rem; height: 0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Approve
                                        </button>
                                        <button onclick="handleLeave(<?= htmlspecialchars($leave['id']) ?>, 'reject')" class="action-btn deactivate" style="padding: 0.25rem 0.5rem; width: auto; font-size: 0.75rem;">
                                            <svg style="width: 0.75rem; height: 0.75rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Reject
                                        </button>
                                    </div>
                                    <?php else: ?>
                                        <span style="font-size: 0.75rem; color: var(--slate-400);"><?= htmlspecialchars($leave['admin_remarks'] ?: '—') ?></span>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                                <?php if (!$is_admin): ?>
                                <td style="font-size: 0.75rem; color: var(--slate-500);"><?= htmlspecialchars($leave['admin_remarks'] ?: '—') ?></td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Remarks Modal for Admin ── -->
<?php if ($is_admin): ?>
<div id="remarksModal" class="modal-overlay">
    <div class="modal-content" style="max-width: 28rem;">
        <h3 class="modal-title" id="modalTitle">Leave Action</h3>
        <p class="modal-subtitle" id="modalSubtitle" style="margin-bottom: 1rem;">Add optional remarks for this decision.</p>

        <textarea id="modalRemarks" rows="3" placeholder="Enter remarks (optional)..." class="form-input" style="resize: none; margin-bottom: 1rem;"></textarea>

        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem;">
            <button onclick="closeModal()" class="btn-secondary">Cancel</button>
            <button id="modalConfirmBtn" onclick="confirmLeaveAction()" class="btn-primary">Confirm</button>
        </div>
    </div>
</div>
<?php endif; ?>

<?php ob_start(); ?>
<script>
    // Date validation for leave form
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    if (startDate && endDate) {
        const today = new Date().toISOString().split('T')[0];
        startDate.min = today;
        startDate.addEventListener('change', () => {
            endDate.min = startDate.value;
            if (endDate.value && endDate.value < startDate.value) {
                endDate.value = startDate.value;
            }
        });
    }

    <?php if ($is_admin): ?>
    // Admin leave approval via AJAX
    let pendingLeaveId = null;
    let pendingAction = null;

    function handleLeave(leaveId, action) {
        pendingLeaveId = leaveId;
        pendingAction = action;

        const modal = document.getElementById('remarksModal');
        const title = document.getElementById('modalTitle');
        const subtitle = document.getElementById('modalSubtitle');
        const btn = document.getElementById('modalConfirmBtn');

        if (action === 'approve') {
            title.textContent = 'Approve Leave';
            subtitle.textContent = 'This leave request will be approved.';
            btn.style.backgroundColor = 'var(--success-600)';
            btn.textContent = 'Approve';
        } else {
            title.textContent = 'Reject Leave';
            subtitle.textContent = 'This leave request will be rejected.';
            btn.style.backgroundColor = 'var(--danger-600)';
            btn.textContent = 'Reject';
        }

        document.getElementById('modalRemarks').value = '';
        modal.classList.add('active');
    }

    function closeModal() {
        const modal = document.getElementById('remarksModal');
        modal.classList.remove('active');
        pendingLeaveId = null;
        pendingAction = null;
    }

    async function confirmLeaveAction() {
        if (!pendingLeaveId || !pendingAction) return;

        const remarks = document.getElementById('modalRemarks').value;
        const btn = document.getElementById('modalConfirmBtn');
        btn.disabled = true;
        btn.textContent = 'Processing...';

        try {
            const res = await fetch('leave_ajax.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?= htmlspecialchars($csrf_token ?? '') ?>'
                },
                body: JSON.stringify({
                    leave_id: pendingLeaveId,
                    action: pendingAction,
                    remarks: remarks,
                    csrf_token: '<?= htmlspecialchars($csrf_token ?? '') ?>'
                })
            });

            const data = await res.json();

            if (data.success) {
                // Update the row status
                const statusEl = document.getElementById('leave-status-' + pendingLeaveId);
                const actionsEl = document.getElementById('leave-actions-' + pendingLeaveId);
                
                // Get stat elements
                const pendingStat = document.querySelector('.stat-value.pending');
                const approvedStat = document.querySelector('.stat-value.approved');
                const rejectedStat = document.querySelector('.stat-value.rejected');

                if (pendingAction === 'approve') {
                    statusEl.innerHTML = '<span class="badge badge-success">Approved</span>';
                    if (pendingStat && approvedStat) {
                        pendingStat.textContent = Math.max(0, parseInt(pendingStat.textContent) - 1);
                        approvedStat.textContent = parseInt(approvedStat.textContent) + 1;
                    }
                } else {
                    statusEl.innerHTML = '<span class="badge badge-error">Rejected</span>';
                    if (pendingStat && rejectedStat) {
                        pendingStat.textContent = Math.max(0, parseInt(pendingStat.textContent) - 1);
                        rejectedStat.textContent = parseInt(rejectedStat.textContent) + 1;
                    }
                }
                actionsEl.innerHTML = '<span style="font-size: 0.75rem; color: var(--slate-400);">' + (remarks || '—') + '</span>';

                closeModal();
            } else {
                alert(data.message || 'Action failed. Please refresh and try again.');
            }
        } catch (e) {
            alert('Network error. Please try again.');
        } finally {
            btn.disabled = false;
        }
    }

    // Close modal on backdrop click
    document.getElementById('remarksModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
    <?php endif; ?>
</script>
<?php $scripts = ob_get_clean(); ?>
