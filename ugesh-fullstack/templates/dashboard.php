<div class="dashboard-grid">

    <!-- ── Greeting Banner ── -->
    <div class="greeting-banner animate-fade-in">
        <div class="greeting-banner-circle-1"></div>
        <div class="greeting-banner-circle-2"></div>
        <div class="greeting-banner-content">
            <p class="greeting-date"><?= date("l, F j, Y") ?></p>
            <h2 class="greeting-title">
                Good <?= htmlspecialchars($greeting ?? '') ?>, <?= htmlspecialchars(explode(' ', $current_user['full_name'])[0]) ?>!
            </h2>
            <p class="greeting-subtitle">
                <?php if ($is_admin): ?>
                    Here's your organization's overview for today.
                <?php else: ?>
                    Here's your attendance summary for today.
                <?php endif; ?>
            </p>
        </div>
    </div>

    <!-- ── Stats Cards ── -->
    <div class="stats-grid">
        <?php foreach ($stats as $index => $stat): ?>
        <div class="stat-card animate-fade-in" style="animation-delay: <?= ($index + 1) * 0.05 ?>s">
            <div class="stat-card-inner">
                <div>
                    <p class="stat-label"><?= htmlspecialchars($stat['label']) ?></p>
                    <p class="stat-value"><?= htmlspecialchars($stat['value']) ?></p>
                    <?php if (isset($stat['subtitle'])): ?>
                    <p class="stat-subtitle"><?= htmlspecialchars($stat['subtitle']) ?></p>
                    <?php endif; ?>
                </div>
                <?php
                    $iconClass = 'stat-icon-box ';
                    if (strpos($stat['bg_class'], 'emerald') !== false) {
                        $iconClass .= 'emerald';
                    } elseif (strpos($stat['bg_class'], 'blue') !== false) {
                        $iconClass .= 'blue';
                    } elseif (strpos($stat['bg_class'], 'violet') !== false) {
                        $iconClass .= 'violet';
                    } elseif (strpos($stat['bg_class'], 'amber') !== false) {
                        $iconClass .= 'amber';
                    } elseif (strpos($stat['bg_class'], 'red') !== false) {
                        $iconClass .= 'red';
                    } else {
                        $iconClass .= 'blue';
                    }
                ?>
                <div class="<?= $iconClass ?>" style="background-color: var(--slate-50); color: var(--slate-600);">
                    <!-- Adjust colors based on Tailwind classes that were there -->
                    <?php if (strpos($stat['bg_class'], 'royal') !== false): ?>
                        <div style="background-color: rgba(59, 130, 246, 0.1); color: var(--royal-600); border-radius: 0.75rem; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                            <?= $stat['icon'] ?>
                        </div>
                    <?php elseif (strpos($stat['bg_class'], 'emerald') !== false): ?>
                        <div style="background-color: var(--success-50); color: var(--success-600); border-radius: 0.75rem; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                            <?= $stat['icon'] ?>
                        </div>
                    <?php elseif (strpos($stat['bg_class'], 'amber') !== false): ?>
                        <div style="background-color: var(--warning-50); color: var(--warning-600); border-radius: 0.75rem; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                            <?= $stat['icon'] ?>
                        </div>
                    <?php elseif (strpos($stat['bg_class'], 'red') !== false): ?>
                        <div style="background-color: var(--danger-50); color: var(--danger-600); border-radius: 0.75rem; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                            <?= $stat['icon'] ?>
                        </div>
                    <?php elseif (strpos($stat['bg_class'], 'blue') !== false): ?>
                        <div style="background-color: rgba(59, 130, 246, 0.1); color: #3b82f6; border-radius: 0.75rem; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                            <?= $stat['icon'] ?>
                        </div>
                    <?php elseif (strpos($stat['bg_class'], 'violet') !== false): ?>
                        <div style="background-color: rgba(139, 92, 246, 0.1); color: #8b5cf6; border-radius: 0.75rem; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                            <?= $stat['icon'] ?>
                        </div>
                    <?php else: ?>
                        <div style="background-color: var(--slate-100); color: var(--slate-600); border-radius: 0.75rem; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
                            <?= $stat['icon'] ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="content-grid">

        <!-- ── Attendance Clock Panel ── -->
        <div style="grid-column: span 1;">
            <div class="panel clock-panel animate-fade-in-delay">
                <h3 class="clock-panel-title">
                    <svg class="panel-title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Today's Attendance
                </h3>

                <div class="clock-display">
                    <div class="clock-time" id="attendance-clock">--:--:--</div>
                    <p class="clock-date" id="attendance-date"><?= date("l, F j") ?></p>
                </div>

                <!-- Status indicator -->
                <div class="status-indicator-container">
                    <?php if (($attendanceStatus ?? '') == 'checked_in'): ?>
                        <span class="status-badge checked-in">
                            <span class="status-dot emerald pulse-dot"></span>
                            Checked In at <?= htmlspecialchars($checkInTime ?? '') ?>
                        </span>
                    <?php elseif (($attendanceStatus ?? '') == 'checked_out'): ?>
                        <span class="status-badge checked-out">
                            <span class="status-dot slate"></span>
                            Checked Out — <?= htmlspecialchars($workHours ?? '') ?> hrs today
                        </span>
                    <?php else: ?>
                        <span class="status-badge not-checked-in">
                            <span class="status-dot amber"></span>
                            Not Checked In
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Clock Buttons -->
                <?php if (!$is_admin): ?>
                <div class="clock-actions">
                    <?php if (($attendanceStatus ?? '') == 'not_checked_in'): ?>
                        <form method="POST" action="attendance.php" id="checkinForm">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                            <input type="hidden" name="action" value="check_in">
                            <button type="submit" class="btn-clock-in">
                                <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                Clock In
                            </button>
                        </form>
                    <?php elseif (($attendanceStatus ?? '') == 'checked_in'): ?>
                        <form method="POST" action="attendance.php" id="checkoutForm">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                            <input type="hidden" name="action" value="check_out">
                            <button type="submit" class="btn-clock-out">
                                <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Clock Out
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="shift-complete">
                            <p>Your shift is complete for today.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Recent Attendance Table ── -->
        <div style="grid-column: span 1; @media(min-width: 1024px){ grid-column: span 2; }">
            <div class="panel animate-fade-in-delay-2">
                <div class="panel-header">
                    <h3 class="panel-title">
                        <svg class="panel-title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <?php if ($is_admin): ?>Today's Attendance<?php else: ?>Recent Attendance<?php endif; ?>
                    </h3>
                    <a href="calendar.php" class="panel-link">View Calendar →</a>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <?php if ($is_admin): ?>
                                <th>Employee</th>
                                <th>Department</th>
                                <?php else: ?>
                                <th>Date</th>
                                <?php endif; ?>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Hours</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($is_admin): ?>
                                <?php if (empty($todayAttendanceList)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 2rem 1.5rem; color: var(--slate-400);">No employees found.</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($todayAttendanceList as $record): ?>
                                <tr>
                                    <td style="font-weight: 500; color: var(--slate-700);"><?= htmlspecialchars($record['full_name']) ?></td>
                                    <td><?= htmlspecialchars($record['department'] ?: '—') ?></td>
                                    <td><?= $record['check_in'] ? date("h:i A", strtotime($record['check_in'])) : '—' ?></td>
                                    <td><?= $record['check_out'] ? date("h:i A", strtotime($record['check_out'])) : '—' ?></td>
                                    <td style="font-weight: 500;"><?= $record['work_hours'] ? $record['work_hours'] . 'h' : '—' ?></td>
                                    <td>
                                        <?php if ($record['status'] == 'present'): ?>
                                            <span class="badge badge-success">Present</span>
                                        <?php elseif ($record['status'] == 'late'): ?>
                                            <span class="badge badge-warning">Late</span>
                                        <?php elseif ($record['status'] == 'half-day'): ?>
                                            <span class="badge badge-info">Half Day</span>
                                        <?php elseif ($record['status'] == 'absent'): ?>
                                            <span class="badge badge-error">Absent</span>
                                        <?php else: ?>
                                            <span class="badge badge-slate">Not Checked In</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if (empty($recentAttendance)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 2rem 1.5rem; color: var(--slate-400);">No attendance records yet.</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($recentAttendance as $record): ?>
                                <tr>
                                    <td style="font-weight: 500; color: var(--slate-700);"><?= date("M d, Y", strtotime($record['date'])) ?></td>
                                    <td><?= $record['check_in'] ? date("h:i A", strtotime($record['check_in'])) : '—' ?></td>
                                    <td><?= $record['check_out'] ? date("h:i A", strtotime($record['check_out'])) : '—' ?></td>
                                    <td style="font-weight: 500;"><?= $record['work_hours'] ? $record['work_hours'] . 'h' : '—' ?></td>
                                    <td>
                                        <?php if ($record['status'] == 'present'): ?>
                                            <span class="badge badge-success">Present</span>
                                        <?php elseif ($record['status'] == 'late'): ?>
                                            <span class="badge badge-warning">Late</span>
                                        <?php elseif ($record['status'] == 'half-day'): ?>
                                            <span class="badge badge-info">Half Day</span>
                                        <?php else: ?>
                                            <span class="badge badge-error">Absent</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Pending Leaves (Admin) / My Recent Leaves (Employee) ── -->
    <div class="panel animate-fade-in-delay-2">
        <div class="panel-header">
            <h3 class="panel-title">
                <svg class="panel-title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <?php if ($is_admin): ?>Pending Leave Requests<?php else: ?>My Recent Leaves<?php endif; ?>
            </h3>
            <a href="leaves.php" class="panel-link">View All →</a>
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
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent_leaves)): ?>
                    <tr>
                        <td colspan="<?= $is_admin ? 6 : 5 ?>" style="text-align: center; padding: 2rem 1.5rem; color: var(--slate-400);">No leave requests found.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($recent_leaves as $leave): ?>
                    <tr>
                        <?php if ($is_admin): ?><td style="font-weight: 500; color: var(--slate-700);"><?= htmlspecialchars($leave['full_name']) ?></td><?php endif; ?>
                        <td>
                            <?php
                            $badge_class = 'badge';
                            if ($leave['leave_type'] == 'sick') $badge_class = 'badge badge-error';
                            elseif ($leave['leave_type'] == 'casual') $badge_class = 'badge badge-info';
                            elseif ($leave['leave_type'] == 'annual') $badge_class = 'badge badge-royal';
                            elseif ($leave['leave_type'] == 'emergency') $badge_class = 'badge badge-warning';
                            ?>
                            <span class="<?= $badge_class ?>">
                                <?= htmlspecialchars(ucfirst($leave['leave_type'])) ?>
                            </span>
                        </td>
                        <td><?= date("M d", strtotime($leave['start_date'])) ?> — <?= date("M d, Y", strtotime($leave['end_date'])) ?></td>
                        <td style="font-weight: 500;"><?= htmlspecialchars($leave['total_days']) ?></td>
                        <td style="max-width: 15rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($leave['reason']) ?>"><?= htmlspecialchars($leave['reason']) ?></td>
                        <td>
                            <?php if ($leave['status'] == 'pending'): ?>
                                <span class="badge badge-warning">Pending</span>
                            <?php elseif ($leave['status'] == 'approved'): ?>
                                <span class="badge badge-success">Approved</span>
                            <?php else: ?>
                                <span class="badge badge-error">Rejected</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php ob_start(); ?>
<script>
    // Live attendance clock
    function updateAttendanceClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
        const el = document.getElementById('attendance-clock');
        if(el) el.textContent = time;
    }
    updateAttendanceClock();
    setInterval(updateAttendanceClock, 1000);

    // Poll attendance status every 30 seconds
    async function pollAttendanceStatus() {
        try {
            const res = await fetch('attendance_ajax.php');
            if (res.ok) {
                const data = await res.json();
                // Update status indicator if needed
                if (data.status_html) {
                    const statusContainer = document.querySelector('.status-indicator-container');
                    if (statusContainer) statusContainer.innerHTML = data.status_html;
                }
            }
        } catch (e) {
            console.error('Failed to poll attendance:', e);
        }
    }
    setInterval(pollAttendanceStatus, 30000);
</script>
<?php $scripts = ob_get_clean(); ?>
