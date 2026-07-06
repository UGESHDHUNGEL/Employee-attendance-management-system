<div style="display: flex; flex-direction: column; gap: 1.5rem;">

    <!-- ── Header with Add Button ── -->
    <div class="page-header animate-fade-in">
        <div>
            <h2 class="page-title">Employees</h2>
            <p class="page-subtitle">Manage your organization's employee accounts</p>
        </div>
        <button onclick="openAddModal()" class="btn-primary">
            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Add Employee
        </button>
    </div>

    <!-- ── Search & Filter Bar ── -->
    <div class="search-bar-container animate-fade-in-delay">
        <form method="GET" action="search.php" class="search-form">
            <div class="search-input-group">
                <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="<?= htmlspecialchars($filter_search ?? '') ?>" placeholder="Search by name, email, or ID..." class="search-input">
            </div>
            <select name="department" onchange="this.form.submit()" class="filter-select">
                <option value="">All Departments</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?= htmlspecialchars($dept) ?>" <?= ($filter_department ?? '') == $dept ? 'selected' : '' ?>><?= htmlspecialchars($dept) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" onchange="this.form.submit()" class="filter-select">
                <option value="">All Status</option>
                <option value="1" <?= ($filter_status ?? '') === '1' ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= ($filter_status ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
            </select>
            <button type="submit" class="btn-search">Search</button>
        </form>
    </div>

    <!-- ── Employee Table ── -->
    <div class="panel animate-fade-in-delay-2">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>ID</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 2.5rem 1.5rem; color: var(--slate-400);">
                            <svg style="width: 2.5rem; height: 2.5rem; color: var(--slate-300); margin: 0 auto 0.5rem auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            No employees found.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($employees as $emp): ?>
                    <tr id="emp-row-<?= htmlspecialchars($emp['id']) ?>">
                        <td>
                            <div class="employee-name-box">
                                <div class="employee-avatar-box">
                                    <?= htmlspecialchars(strtoupper(substr($emp['full_name'], 0, 1))) ?>
                                </div>
                                <div>
                                    <p class="employee-name"><?= htmlspecialchars($emp['full_name']) ?></p>
                                    <p class="employee-email"><?= htmlspecialchars($emp['email']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td style="font-family: monospace; color: var(--slate-600);"><?= htmlspecialchars($emp['employee_id']) ?></td>
                        <td><?= htmlspecialchars($emp['department'] ?: '—') ?></td>
                        <td><?= htmlspecialchars($emp['position'] ?: '—') ?></td>
                        <td><?= htmlspecialchars($emp['phone'] ?: '—') ?></td>
                        <td>
                            <span class="badge <?= $emp['role'] == 'admin' ? 'badge-royal' : 'badge-slate' ?>">
                                <?= htmlspecialchars(ucfirst($emp['role'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($emp['is_active']): ?>
                                <span class="badge badge-success" style="display: inline-flex; align-items: center; gap: 0.25rem;">
                                    <span style="width: 0.25rem; height: 0.25rem; border-radius: 50%; background-color: var(--success-500);"></span>Active
                                </span>
                            <?php else: ?>
                                <span class="badge badge-slate" style="display: inline-flex; align-items: center; gap: 0.25rem;">
                                    <span style="width: 0.25rem; height: 0.25rem; border-radius: 50%; background-color: var(--slate-400);"></span>Inactive
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button onclick='openEditModal(<?= json_encode($emp) ?>)' class="action-btn edit" title="Edit">
                                    <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <?php if ($emp['id'] != $current_user['id']): ?>
                                <form method="POST" action="delete.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to <?= $emp['is_active'] ? 'deactivate' : 'activate' ?> this employee?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="employee_id" value="<?= htmlspecialchars($emp['id']) ?>">
                                    <button type="submit" class="action-btn <?= $emp['is_active'] ? 'deactivate' : 'activate' ?>" title="<?= $emp['is_active'] ? 'Deactivate' : 'Activate' ?>">
                                        <?php if ($emp['is_active']): ?>
                                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                        <?php else: ?>
                                            <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <?php endif; ?>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ── Add/Edit Employee Modal ── -->
<div id="employeeModal" class="modal-overlay">
    <div class="modal-content" style="max-width: 32rem;">
        <h3 class="modal-title" id="empModalTitle">Add Employee</h3>
        <p class="modal-subtitle" id="empModalSubtitle" style="margin-bottom: 1.25rem;">Fill in the details to create a new employee account.</p>

        <form method="POST" action="add.php" id="employeeForm" style="display: flex; flex-direction: column; gap: 1rem;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
            <input type="hidden" name="action" id="empFormAction" value="create">
            <input type="hidden" name="employee_db_id" id="empDbId" value="">

            <div class="form-grid">
                <div class="form-group" id="empIdGroup">
                    <label class="form-label">Employee ID</label>
                    <input type="text" name="employee_id" id="empIdField" required placeholder="EMP-005" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" id="empNameField" required placeholder="John Doe" class="form-input">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="empEmailField" required placeholder="john@company.com" class="form-input">
            </div>

            <div class="form-group" id="passwordGroup">
                <label class="form-label">Password <span id="pwdHint" style="color: var(--slate-400); font-weight: normal;">(min 6 characters)</span></label>
                <input type="password" name="password" id="empPasswordField" placeholder="Enter password" class="form-input">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <select name="department" id="empDeptField" class="form-input">
                        <option value="">Select Department</option>
                        <option value="IT Department">IT Department</option>
                        <option value="HR Department">HR Department</option>
                        <option value="Finance">Finance</option>
                        <option value="Engineering">Engineering</option>
                        <option value="Sales">Sales</option>
                        <option value="Marketing">Marketing</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Position</label>
                    <select name="position" id="empPosField" class="form-input">
                        <option value="">Select Position</option>
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" id="empPhoneField" placeholder="9800000000" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <select name="role" id="empRoleField" class="form-input">
                        <option value="employee">Employee</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem; padding-top: 0.5rem;">
                <button type="button" onclick="closeEmpModal()" class="btn-secondary">Cancel</button>
                <button type="submit" class="btn-primary">
                    <span id="empSubmitText">Create Employee</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?php ob_start(); ?>
<script>
    const departmentPositions = {
        'IT Department': ['Software Engineer', 'System Administrator', 'QA Engineer', 'DevOps Engineer', 'IT Manager', 'Data Scientist'],
        'HR Department': ['HR Manager', 'Recruiter', 'HR Generalist', 'Payroll Specialist'],
        'Finance': ['Accountant', 'Financial Analyst', 'Finance Manager', 'Auditor'],
        'Engineering': ['Civil Engineer', 'Mechanical Engineer', 'Electrical Engineer', 'Engineering Manager'],
        'Sales': ['Sales Representative', 'Sales Manager', 'Account Executive'],
        'Marketing': ['Marketing Manager', 'SEO Specialist', 'Content Creator', 'Designer']
    };

    const empDeptField = document.getElementById('empDeptField');
    const empPosField = document.getElementById('empPosField');

    function updatePositions() {
        const selectedDept = empDeptField.value;
        const positions = departmentPositions[selectedDept] || [];
        
        empPosField.innerHTML = '<option value="">Select Position</option>';
        
        positions.forEach(pos => {
            const option = document.createElement('option');
            option.value = pos;
            option.textContent = pos;
            empPosField.appendChild(option);
        });
    }

    if (empDeptField) {
        empDeptField.addEventListener('change', updatePositions);
    }

    function openAddModal() {
        document.getElementById('empModalTitle').textContent = 'Add Employee';
        document.getElementById('empModalSubtitle').textContent = 'Fill in the details to create a new employee account.';
        document.getElementById('empFormAction').value = 'create';
        document.getElementById('employeeForm').action = 'add.php';
        document.getElementById('empDbId').value = '';
        document.getElementById('empSubmitText').textContent = 'Create Employee';
        document.getElementById('empPasswordField').required = true;
        document.getElementById('pwdHint').textContent = '(min 6 characters)';
        
        // Hide Employee ID since it's auto-generated for new employees
        document.getElementById('empIdGroup').style.display = 'none';
        document.getElementById('empIdField').required = false;

        // Clear form
        document.getElementById('empIdField').value = '';
        document.getElementById('empNameField').value = '';
        document.getElementById('empEmailField').value = '';
        document.getElementById('empPasswordField').value = '';
        document.getElementById('empDeptField').value = '';
        updatePositions();
        document.getElementById('empPosField').value = '';
        document.getElementById('empPhoneField').value = '';
        document.getElementById('empRoleField').value = 'employee';

        showModal();
    }

    function openEditModal(emp) {
        document.getElementById('empModalTitle').textContent = 'Edit Employee';
        document.getElementById('empModalSubtitle').textContent = 'Update employee details. Leave password blank to keep current.';
        document.getElementById('empFormAction').value = 'update';
        document.getElementById('employeeForm').action = 'edit.php';
        document.getElementById('empDbId').value = emp.id;
        document.getElementById('empSubmitText').textContent = 'Update Employee';
        document.getElementById('empPasswordField').required = false;
        document.getElementById('pwdHint').textContent = '(leave blank to keep current)';

        // Show Employee ID for editing
        document.getElementById('empIdGroup').style.display = 'block';
        document.getElementById('empIdField').required = true;

        document.getElementById('empIdField').value = emp.employee_id;
        document.getElementById('empNameField').value = emp.full_name;
        document.getElementById('empEmailField').value = emp.email;
        document.getElementById('empPasswordField').value = '';
        document.getElementById('empDeptField').value = emp.department || '';
        
        // Populate available positions based on the selected department
        updatePositions();
        
        // If they have a custom position not in the predefined list, add it so it can be selected
        if (emp.position && !Array.from(empPosField.options).some(opt => opt.value === emp.position)) {
            const option = document.createElement('option');
            option.value = emp.position;
            option.textContent = emp.position;
            empPosField.appendChild(option);
        }
        
        document.getElementById('empPosField').value = emp.position || '';
        document.getElementById('empPhoneField').value = emp.phone || '';
        document.getElementById('empRoleField').value = emp.role;

        showModal();
    }

    function showModal() {
        const modal = document.getElementById('employeeModal');
        modal.classList.add('active');
    }

    function closeEmpModal() {
        const modal = document.getElementById('employeeModal');
        modal.classList.remove('active');
    }

    // Close on backdrop click
    document.getElementById('employeeModal').addEventListener('click', function(e) {
        if (e.target === this) closeEmpModal();
    });
</script>
<?php $scripts = ob_get_clean(); ?>
