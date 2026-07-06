<div style="display: flex; flex-direction: column; gap: 1.5rem;">

    <!-- ── Calendar Header ── -->
    <div class="page-header animate-fade-in">
        <div>
            <h2 class="page-title">Attendance Calendar</h2>
            <p class="page-subtitle">View and track attendance records by month</p>
        </div>

        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <?php if ($is_admin): ?>
            <button onclick="openOverrideModal()" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                Manual Override
            </button>
            <select id="employeeFilter" class="filter-select">
                <option value="">All Employees</option>
                <?php foreach ($employees as $emp): ?>
                    <option value="<?= htmlspecialchars($emp['id']) ?>" <?= ($selectedEmployee == $emp['id']) ? 'selected' : '' ?>><?= htmlspecialchars($emp['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>

            <select id="monthFilter" class="filter-select">
                <option value="1" <?= $currentMonth == 1 ? 'selected' : '' ?>>January</option>
                <option value="2" <?= $currentMonth == 2 ? 'selected' : '' ?>>February</option>
                <option value="3" <?= $currentMonth == 3 ? 'selected' : '' ?>>March</option>
                <option value="4" <?= $currentMonth == 4 ? 'selected' : '' ?>>April</option>
                <option value="5" <?= $currentMonth == 5 ? 'selected' : '' ?>>May</option>
                <option value="6" <?= $currentMonth == 6 ? 'selected' : '' ?>>June</option>
                <option value="7" <?= $currentMonth == 7 ? 'selected' : '' ?>>July</option>
                <option value="8" <?= $currentMonth == 8 ? 'selected' : '' ?>>August</option>
                <option value="9" <?= $currentMonth == 9 ? 'selected' : '' ?>>September</option>
                <option value="10" <?= $currentMonth == 10 ? 'selected' : '' ?>>October</option>
                <option value="11" <?= $currentMonth == 11 ? 'selected' : '' ?>>November</option>
                <option value="12" <?= $currentMonth == 12 ? 'selected' : '' ?>>December</option>
            </select>

            <select id="yearFilter" class="filter-select">
                <?php foreach ($yearRange as $y): ?>
                    <option value="<?= $y ?>" <?= $currentYear == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- ── Legend ── -->
    <div class="panel animate-fade-in-delay" style="padding: 0.75rem 1.5rem;">
        <div class="calendar-legend">
            <span class="legend-item">
                <span class="legend-color-box present"></span>
                Present
            </span>
            <span class="legend-item">
                <span class="legend-color-box late"></span>
                Late
            </span>
            <span class="legend-item">
                <span class="legend-color-box half-day"></span>
                Half Day
            </span>
            <span class="legend-item">
                <span class="legend-color-box absent"></span>
                Absent
            </span>
            <span class="legend-item">
                <span class="legend-color-box leave"></span>
                On Leave
            </span>
            <span class="legend-item">
                <span class="legend-color-box none"></span>
                No Record
            </span>
        </div>
    </div>

    <!-- ── Calendar Grid ── -->
    <div class="panel animate-fade-in-delay-2">
        <!-- Month Navigation -->
        <div class="calendar-nav">
            <button onclick="navigateMonth(-1)" class="calendar-nav-btn">
                <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <h3 class="calendar-month-title" id="calendarTitle">
                <?= htmlspecialchars($monthName) ?> <?= htmlspecialchars($currentYear) ?>
            </h3>
            <button onclick="navigateMonth(1)" class="calendar-nav-btn">
                <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        <!-- Day Headers -->
        <div class="calendar-days-header">
            <div class="calendar-day-name sunday">Sun</div>
            <div class="calendar-day-name weekday">Mon</div>
            <div class="calendar-day-name weekday">Tue</div>
            <div class="calendar-day-name weekday">Wed</div>
            <div class="calendar-day-name weekday">Thu</div>
            <div class="calendar-day-name weekday">Fri</div>
            <div class="calendar-day-name saturday">Sat</div>
        </div>

        <!-- Calendar Body - Rendered by JS -->
        <div id="calendarBody" class="calendar-grid">
            <!-- Populated via AJAX -->
        </div>

        <!-- Loading State -->
        <div id="calendarLoading" class="calendar-loading" style="display: none;">
            <div class="loading-text">
                <svg class="pulse-dot" style="width: 1rem; height: 1rem; color: var(--royal-600);" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                Loading calendar...
            </div>
        </div>
    </div>

    <!-- ── Monthly Summary Table ── -->
    <div class="panel" id="monthlySummary">
        <div class="panel-header" style="display: flex; flex-direction: column; gap: 1rem;">
            <h3 class="panel-title">
                <svg class="panel-title-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Monthly Attendance Details
            </h3>
            <div id="calendarStatsContainer" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <!-- Populated via AJAX -->
            </div>
        </div>
        <div class="table-container" id="summaryTableContainer">
            <!-- Populated via AJAX -->
        </div>
    </div>
</div>

<!-- ── Day Detail Tooltip/Modal ── -->
<div id="dayDetailModal" class="modal-overlay">
    <div class="modal-content" style="max-width: 24rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
            <h3 class="modal-title" id="dayDetailTitle">Day Details</h3>
            <button onclick="closeDayDetail()" class="action-btn" style="padding: 0.25rem;">
                <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="dayDetailContent" style="display: flex; flex-direction: column; gap: 0;">
            <!-- Populated by JS -->
        </div>
    </div>
</div>

<?php if ($is_admin): ?>
<!-- ── Admin Manual Override Modal ── -->
<div id="overrideModal" class="modal-overlay">
    <div class="modal-content" style="max-width: 32rem;">
        <h3 class="modal-title">Manual Attendance Override</h3>
        <p class="modal-subtitle" style="margin-bottom: 1.5rem;">Mark attendance manually for an employee.</p>
        
        <form method="POST" action="attendance_action.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
            
            <div style="margin-bottom: 1rem;">
                <label class="form-label">Employee</label>
                <select name="employee_id" class="form-input" required>
                    <option value="">Select Employee</option>
                    <?php foreach ($employees as $emp): ?>
                        <option value="<?= htmlspecialchars($emp['id']) ?>"><?= htmlspecialchars($emp['full_name']) ?> (<?= htmlspecialchars($emp['employee_id']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-input" required value="<?= date('Y-m-d') ?>">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label class="form-label">Status</label>
                <select name="status" class="form-input" required>
                    <option value="present">Present</option>
                    <option value="absent">Absent</option>
                    <option value="half-day">Half Day</option>
                    <option value="late">Late</option>
                </select>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label class="form-label">Notes (Optional)</label>
                <textarea name="notes" class="form-input" rows="2" placeholder="Reason for manual override..."></textarea>
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" onclick="closeOverrideModal()" class="btn-secondary">Cancel</button>
                <button type="submit" class="btn-primary">Save Attendance</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php ob_start(); ?>
<script>
    const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];

    let currentMonth = parseInt(document.getElementById('monthFilter').value);
    let currentYear = parseInt(document.getElementById('yearFilter').value);

    // Fetch calendar data from API
    async function loadCalendar() {
        const body = document.getElementById('calendarBody');
        const loading = document.getElementById('calendarLoading');
        const title = document.getElementById('calendarTitle');
        const employeeId = document.getElementById('employeeFilter')?.value || '';

        body.innerHTML = '';
        loading.style.display = 'block';
        title.textContent = monthNames[currentMonth - 1] + ' ' + currentYear;

        // Update dropdowns
        document.getElementById('monthFilter').value = currentMonth;
        document.getElementById('yearFilter').value = currentYear;

        try {
            const url = `calendar_ajax.php?month=${currentMonth}&year=${currentYear}&employee_id=${employeeId}`;
            const res = await fetch(url);

            if (!res.ok) throw new Error('Failed to load');
            const data = await res.json();

            loading.style.display = 'none';
            renderCalendar(data);
            renderSummaryTable(data.all_records || []);
            renderStats(data.stats || {});

        } catch (e) {
            loading.style.display = 'none';
            body.innerHTML = '<div style="grid-column: span 7; padding: 3rem 0; text-align: center; font-size: 0.875rem; color: var(--danger-500);">Failed to load calendar data. Please try again.</div>';
        }
    }

    function renderCalendar(data) {
        const body = document.getElementById('calendarBody');
        body.innerHTML = '';

        const firstDay = data.first_day_of_week; // 0=Sun
        const daysInMonth = data.days_in_month;
        const records = data.records || {};
        const today = new Date();
        const todayStr = today.getFullYear() + '-' + String(today.getMonth()+1).padStart(2,'0') + '-' + String(today.getDate()).padStart(2,'0');

        // Empty cells before first day
        for (let i = 0; i < firstDay; i++) {
            const cell = document.createElement('div');
            cell.className = 'calendar-grid-cell cell-bg-empty';
            body.appendChild(cell);
        }

        // Day cells
        for (let day = 1; day <= daysInMonth; day++) {
            const dateStr = currentYear + '-' + String(currentMonth).padStart(2,'0') + '-' + String(day).padStart(2,'0');
            const record = records[dateStr];
            const isToday = dateStr === todayStr;
            const dayOfWeek = (firstDay + day - 1) % 7;
            const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;

            const cell = document.createElement('div');
            cell.className = 'calendar-grid-cell calendar-cell-content';

            let bgClass = '';
            let statusDot = '';
            let statusText = '';
            let timeInfo = '';

            if (record) {
                if (record.status === 'present') {
                    bgClass = 'cell-bg-present';
                    statusDot = '<span class="status-dot-present"></span>';
                    statusText = '<span class="status-text-present">Present</span>';
                } else if (record.status === 'late') {
                    bgClass = 'cell-bg-late';
                    statusDot = '<span class="status-dot-late"></span>';
                    statusText = '<span class="status-text-late">Late</span>';
                } else if (record.status === 'half-day') {
                    bgClass = 'cell-bg-half-day';
                    statusDot = '<span class="status-dot-half-day"></span>';
                    statusText = '<span class="status-text-half-day">Half Day</span>';
                } else if (record.status === 'absent') {
                    bgClass = 'cell-bg-absent';
                    statusDot = '<span class="status-dot-absent"></span>';
                    statusText = '<span class="status-text-absent">Absent</span>';
                }
                if (record.check_in) {
                    timeInfo = '<div class="time-info">' + record.check_in_short + '</div>';
                }
                if (record.work_hours) {
                    timeInfo += '<div class="time-info">' + record.work_hours + 'h</div>';
                }
            } else if (record === null && !isWeekend) {
                // Leave day
                bgClass = 'cell-bg-leave';
                statusDot = '<span class="status-dot-leave"></span>';
                statusText = '<span class="status-text-leave">Leave</span>';
            }

            if(bgClass) cell.classList.add(bgClass);

            const numClass = isToday ? 'today' : (isWeekend ? 'weekend' : '');

            cell.innerHTML = `
                <div class="calendar-cell-header">
                    <span class="calendar-date-num ${numClass}">${day}</span>
                    <div class="calendar-status-dot-container">${statusDot}</div>
                </div>
                <div class="calendar-cell-body">${statusText}${timeInfo}</div>
            `;

            if (record) {
                cell.onclick = () => showDayDetail(dateStr, record);
            }

            body.appendChild(cell);
        }
    }

    function renderSummaryTable(recordsArr) {
        const container = document.getElementById('summaryTableContainer');

        if (recordsArr.length === 0) {
            container.innerHTML = '<div style="padding: 2rem 1.5rem; text-align: center; font-size: 0.875rem; color: var(--slate-400);">No attendance records for this month.</div>';
            return;
        }

        const employeeFilter = document.getElementById('employeeFilter');
        const isAllEmployees = employeeFilter && employeeFilter.value === '';

        let html = '<table class="table"><thead><tr>';
        html += '<th>Date</th>';
        if (isAllEmployees) {
            html += '<th>Employee</th>';
        }
        html += '<th>Check In</th>';
        html += '<th>Check Out</th>';
        html += '<th>Hours</th>';
        html += '<th>Status</th>';
        html += '</tr></thead><tbody>';

        recordsArr.forEach(r => {
            if (!r || !r.date) return;
            const statusBadge = {
                'present': '<span class="badge badge-success">Present</span>',
                'late': '<span class="badge badge-warning">Late</span>',
                'half-day': '<span class="badge badge-info">Half Day</span>',
                'absent': '<span class="badge badge-error">Absent</span>',
            };

            html += `<tr>
                <td style="font-weight: 500; color: var(--slate-700);">${r.date_formatted || r.date}</td>`;
            
            if (isAllEmployees) {
                html += `<td>${r.employee_name || '—'}</td>`;
            }

            html += `
                <td>${r.check_in_short || '—'}</td>
                <td>${r.check_out_short || '—'}</td>
                <td style="font-weight: 500;">${r.work_hours ? r.work_hours + 'h' : '—'}</td>
                <td>${statusBadge[r.status] || r.status}</td>
            </tr>`;
        });

        html += '</tbody></table>';
        container.innerHTML = html;
    }

    function renderStats(stats) {
        const container = document.getElementById('calendarStatsContainer');
        if (!container) return;

        const employeeFilter = document.getElementById('employeeFilter');
        const isAllEmployees = employeeFilter && employeeFilter.value === '';
        const title = isAllEmployees ? "Total Company Days" : "Employee Days";

        container.innerHTML = `
            <div style="background-color: var(--emerald-50); padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid var(--emerald-100);">
                <div style="font-size: 0.75rem; font-weight: 600; color: var(--emerald-700); text-transform: uppercase; letter-spacing: 0.05em;">Present</div>
                <div style="font-size: 1.25rem; font-weight: 700; color: var(--emerald-800);">${stats.present || 0}</div>
            </div>
            <div style="background-color: var(--red-50); padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid var(--red-100);">
                <div style="font-size: 0.75rem; font-weight: 600; color: var(--red-700); text-transform: uppercase; letter-spacing: 0.05em;">Absent</div>
                <div style="font-size: 1.25rem; font-weight: 700; color: var(--red-800);">${stats.absent || 0}</div>
            </div>
            <div style="background-color: var(--warning-50); padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid var(--warning-200);">
                <div style="font-size: 0.75rem; font-weight: 600; color: var(--warning-700); text-transform: uppercase; letter-spacing: 0.05em;">Late</div>
                <div style="font-size: 1.25rem; font-weight: 700; color: var(--warning-800);">${stats.late || 0}</div>
            </div>
            <div style="background-color: var(--info-50); padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid var(--info-100);">
                <div style="font-size: 0.75rem; font-weight: 600; color: var(--info-700); text-transform: uppercase; letter-spacing: 0.05em;">Half Day</div>
                <div style="font-size: 1.25rem; font-weight: 700; color: var(--info-800);">${stats.half_day || 0}</div>
            </div>
        `;
    }

    function showDayDetail(dateStr, record) {
        const modal = document.getElementById('dayDetailModal');
        const title = document.getElementById('dayDetailTitle');
        const content = document.getElementById('dayDetailContent');

        const date = new Date(dateStr + 'T00:00:00');
        title.textContent = date.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });

        let html = '';
        if (record.employee_name) {
            html += `<div class="detail-row"><span class="detail-label">Employee</span><span class="detail-value">${record.employee_name}</span></div>`;
        }
        html += `<div class="detail-row"><span class="detail-label">Status</span><span class="detail-value" style="text-transform: capitalize;">${record.status}</span></div>`;
        html += `<div class="detail-row"><span class="detail-label">Check In</span><span class="detail-value">${record.check_in_short || '—'}</span></div>`;
        html += `<div class="detail-row"><span class="detail-label">Check Out</span><span class="detail-value">${record.check_out_short || '—'}</span></div>`;
        html += `<div class="detail-row"><span class="detail-label">Work Hours</span><span class="detail-value">${record.work_hours ? record.work_hours + ' hours' : '—'}</span></div>`;
        html += `<div style="margin-top: 1rem;"><button type="button" class="btn-secondary" onclick="openOverrideModal()">Manual Override</button></div>`;

        content.innerHTML = html;

        modal.classList.add('active');
    }

    function closeDayDetail() {
        const modal = document.getElementById('dayDetailModal');
        modal.classList.remove('active');
    }

    function openOverrideModal() {
        const modal = document.getElementById('overrideModal');
        if (modal) modal.classList.add('active');
    }

    function closeOverrideModal() {
        const modal = document.getElementById('overrideModal');
        if (modal) modal.classList.remove('active');
    }

    document.getElementById('dayDetailModal').addEventListener('click', function(e) {
        if (e.target === this) closeDayDetail();
    });

    const overrideModal = document.getElementById('overrideModal');
    if (overrideModal) {
        overrideModal.addEventListener('click', function(e) {
            if (e.target === this) closeOverrideModal();
        });
    }

    function navigateMonth(delta) {
        currentMonth += delta;
        if (currentMonth > 12) { currentMonth = 1; currentYear++; }
        if (currentMonth < 1)  { currentMonth = 12; currentYear--; }
        loadCalendar();
    }

    // Event listeners for filter dropdowns
    document.getElementById('monthFilter').addEventListener('change', function() {
        currentMonth = parseInt(this.value);
        loadCalendar();
    });
    document.getElementById('yearFilter').addEventListener('change', function() {
        currentYear = parseInt(this.value);
        loadCalendar();
    });

    const empFilter = document.getElementById('employeeFilter');
    if (empFilter) {
        empFilter.addEventListener('change', loadCalendar);
    }

    // Close day detail on backdrop click
    document.getElementById('dayDetailModal').addEventListener('click', function(e) {
        if (e.target === this) closeDayDetail();
    });

    // Initial load
    loadCalendar();
</script>
<?php $scripts = ob_get_clean(); ?>
