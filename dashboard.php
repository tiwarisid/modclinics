<?php require 'includes/header.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<style>
    .patients-table td {
        padding: 8px 12px !important;
    }
    /* Actions Dropdown Styles */
    .actions-dropdown {
        position: relative;
        display: inline-block;
    }
    .actions-content {
        display: none;
        position: absolute;
        right: 0;
        background-color: #fff;
        min-width: 180px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        z-index: 10;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        padding: 6px;
        margin-top: 4px;
    }
    .actions-content button {
        width: 100%;
        text-align: left;
        background: none;
        border: none;
        padding: 8px 12px;
        cursor: pointer;
        font-size: 13px;
        color: #4b5563;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .actions-content button:hover { 
        background-color: #f8fafc; 
        color: #111827;
    }
    .actions-content i {
        color: #94a3b8;
        font-size: 14px;
    }
    .actions-dropdown:hover .actions-content { display: block; }
</style>
<div class="main">
    <div class="topbar">
        <div class="clinic-name"><?= htmlspecialchars($_SESSION['clinic_name']) ?></div>
        <div class="profile">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></div>
    </div>

    <div class="content" id="contentArea"></div>
</div>

<script>
    let editingPatientId = null;
    let editingTreatmentId = null;
    let editingUserId = null;
    let isConvertingFollowup = false;
    let currentTodayApptPage = 1;
    let currentFollowupPage = 1;
    let currentApptPage = 1;
    let currentTreatmentPage = 1;
function escapeHtml(text) {
    const div = document.createElement("div");
    div.innerText = text;
    return div.innerHTML;
}
function renderSection(section) {
    if (section === "dashboard") {
        renderDashboard();
    } else if (section === "patients") {
        renderPatients();
    } else if (section === "appointments") {
        renderAppointments();
    } else if (section === "treatments") {
        renderTreatments();
    } else if (section === "users") {
        renderUsers();
    } else if (section === "whatsapp") {
        renderWhatsApp();
    }
}

/* ================= DASHBOARD ================= */

function formatCurrency(value) {
    return "₹" + value;
}

function renderDashboard() {
    const contentArea = document.getElementById("contentArea");
    const updatedAt = new Date().toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    const today = new Date().toISOString().split('T')[0];
    const currentMonth = today.substring(0, 7);
    const currentYear = today.substring(0, 4);
    const currentMonthNum = today.substring(5, 7);
    currentTodayApptPage = 1;
    currentFollowupPage = 1;

    contentArea.innerHTML = `
        <div class="dashboard-header">
            <div>
                <h2>Dashboard</h2>
                <p class="dashboard-subtitle">
                    Overview of your clinic activity
                </p>
            </div>
            <div class="dashboard-filters">
                <label>
                    <input 
                        type="radio" 
                        name="dashFilter" 
                        value="today" 
                        checked
                        onchange="loadDashboardStats()"
                    > Today
                </label>
                <label>
                    <input 
                        type="radio" 
                        name="dashFilter" 
                        value="date"
                        onchange="loadDashboardStats()"
                    > Date:
                    <input 
                        type="date" 
                        id="dashFilterDate" 
                        value="${today}"
                        onchange="loadDashboardStats()"
                        style="margin-left: 4px; padding: 4px; border: 1px solid #ddd; border-radius: 4px;"
                    >
                </label>
                <label>
                    <input 
                        type="radio" 
                        name="dashFilter" 
                        value="month"
                        onchange="loadDashboardStats()"
                    > Month:
                </label>
                <div class="month-picker" style="display: flex; gap: 8px;">
                    <select 
                        id="dashFilterMonthName" 
                        onchange="updateMonthValue(); loadDashboardStats()"
                        style="padding: 6px 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 13px;"
                    >
                        <option value="01">January</option>
                        <option value="02">February</option>
                        <option value="03">March</option>
                        <option value="04">April</option>
                        <option value="05">May</option>
                        <option value="06">June</option>
                        <option value="07">July</option>
                        <option value="08">August</option>
                        <option value="09">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>
                    <select 
                        id="dashFilterYear" 
                        onchange="updateMonthValue(); loadDashboardStats()"
                        style="padding: 6px 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 13px;"
                    ></select>
                    <input 
                        type="hidden" 
                        id="dashFilterMonth" 
                        value="${currentMonth}"
                    >
                </div>
            </div>
            <div class="last-updated">
                Updated: ${updatedAt}
            </div>
        </div>

        <div class="metrics-grid">
            <div class="metric-card">
                <div class="metric-label">Total Patients</div>
                <div class="metric-value" id="totalPatients">--</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Appointments</div>
                <div class="metric-value" id="appointmentsCount">--</div>
            </div>

            <div class="metric-card">
                <div class="metric-label">Pending Amount</div>
                <div class="metric-value currency" id="pendingAmount">--</div>
            </div>

            <div class="metric-card">
                <div class="metric-label">Collections</div>
                <div class="metric-value currency" id="collectionsAmount">--</div>
            </div>
        </div>

        <div class="dashboard-sections">
            <div class="dashboard-section">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Today's Appointments</div>
                    </div>
                    <div class="table-wrap">
                        <table class="patients-table">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="todayAppointmentsTable">
                                <tr><td colspan="5" class="empty-state">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="todayApptPagination" class="pagination"></div>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Follow-up Patients</div>
                    </div>
                    <div class="table-wrap">
                        <table class="patients-table">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Follow-up Date</th>
                                    <th>Phone</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="followupPatientsTable">
                                <tr><td colspan="4" class="empty-state">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="followupPagination" class="pagination"></div>
                </div>
            </div>
        </div>
    `;

    initializeYearDropdown(currentYear, currentMonthNum);
    document.getElementById('dashFilterMonthName').value = currentMonthNum;
    loadDashboardStats();
}

function getDashboardFilterQuery() {
    const filterType = document.querySelector('input[name="dashFilter"]:checked')?.value || 'today';
    const filterDate = document.getElementById('dashFilterDate')?.value;
    const filterMonth = document.getElementById('dashFilterMonth')?.value;

    const params = new URLSearchParams();
    params.append('filter_type', filterType);

    if (filterType === 'date' && filterDate) {
        params.append('filter_date', filterDate);
    } else if (filterType === 'month' && filterMonth) {
        params.append('filter_month', filterMonth);
    }

    return params.toString();
}

function initializeYearDropdown(currentYear, currentMonth) {
    const yearSelect = document.getElementById('dashFilterYear');
    const startYear = 2020;
    const endYear = parseInt(currentYear) + 5;
    
    yearSelect.innerHTML = '';
    
    for (let year = startYear; year <= endYear; year++) {
        const option = document.createElement('option');
        option.value = year;
        option.textContent = year;
        if (year === parseInt(currentYear)) {
            option.selected = true;
        }
        yearSelect.appendChild(option);
    }
}

function updateMonthValue() {
    const month = document.getElementById('dashFilterMonthName').value;
    const year = document.getElementById('dashFilterYear').value;
    document.getElementById('dashFilterMonth').value = `${year}-${month}`;
}

function loadDashboardStats() {
    const query = getDashboardFilterQuery();
    fetch('api/dashboard_stats.php?' + query)
        .then(res => res.json())
        .then(data => {
            document.getElementById('totalPatients').innerText = data.total_patients || '0';
            document.getElementById('appointmentsCount').innerText = data.appointments_count || '0';
            document.getElementById('collectionsAmount').innerText = formatCurrency(data.collections || 0);
            document.getElementById('pendingAmount').innerText = formatCurrency(data.pending_amount || 0);
        })
        .catch(err => {
            console.error('Error loading dashboard stats:', err);
        })
        .finally(() => {
            loadTodayAppointments();
            loadFollowupPatients();
        });
}

function loadTodayAppointments(page = 1) {
    currentTodayApptPage = page;
    const tbody = document.getElementById('todayAppointmentsTable');
    const pagination = document.getElementById('todayApptPagination');
    const filterType = document.querySelector('input[name="dashFilter"]:checked')?.value || 'today';
    const emptyText = filterType === 'today' ? 'No appointments today' : 'No appointments found';
    
    const query = getDashboardFilterQuery() + `&page=${page}&limit=5`;
    fetch('api/today_appointments.php?' + query)
        .then(res => res.json())
        .then(response => {
            const appointments = response.data || (Array.isArray(response) ? response : []);
            const pager = response.pagination || null;

            if (!appointments.length) {
                tbody.innerHTML = `<tr><td colspan="5" class="empty-state">${emptyText}</td></tr>`;
                if (pagination) pagination.innerHTML = "";
                return;
            }

            tbody.innerHTML = appointments.map(a => `
                <tr>
                    <td>${formatTime(a.appointment_datetime)}</td>
                    <td>${escapeHtml(a.full_name)}</td>
                    <td>${escapeHtml(a.phone || 'N/A')}</td>
                    <td><span class="status-badge status-${a.status.replace(/_/g, '-')}">${escapeHtml(a.status)}</span></td>
                    <td>
                        <button class="small-btn" onclick="editAppointment(${a.id})">Edit</button>
                    </td>
                </tr>
            `).join('');

            renderGenericPagination('todayApptPagination', pager, loadTodayAppointments);
        })
        .catch(err => {
            console.error('Error loading today appointments:', err);
            tbody.innerHTML = '<tr><td colspan="5" class="empty-state">Error loading appointments</td></tr>';
        });
}

function loadFollowupPatients(page = 1) {
    currentFollowupPage = page;
    const tbody = document.getElementById('followupPatientsTable');
    const pagination = document.getElementById('followupPagination');
    const filterType = document.querySelector('input[name="dashFilter"]:checked')?.value || 'today';
    const emptyText = filterType === 'today' ? 'No follow-ups due today' : 'No follow-ups found';
    
    const query = getDashboardFilterQuery() + `&page=${page}&limit=5`;
    fetch('api/followup_patients.php?' + query)
        .then(res => res.json())
        .then(response => {
            const patients = response.data || (Array.isArray(response) ? response : []);
            const pager = response.pagination || null;

            if (!patients.length) {
                tbody.innerHTML = `<tr><td colspan="4" class="empty-state">${emptyText}</td></tr>`;
                if (pagination) pagination.innerHTML = "";
                return;
            }

            tbody.innerHTML = patients.map(p => `
                <tr>
                    <td>${escapeHtml(p.full_name)}</td>
                    <td>${formatDate(p.next_followup_date)}</td>
                    <td>${escapeHtml(p.phone || 'N/A')}</td>
                    <td>
                        <button class="small-btn primary" onclick="scheduleFollowup(${p.id})">Convert to Appointment</button>
                    </td>
                </tr>
            `).join('');

            renderGenericPagination('followupPagination', pager, loadFollowupPatients);
        })
        .catch(err => {
            console.error('Error loading follow-up patients:', err);
            tbody.innerHTML = '<tr><td colspan="4" class="empty-state">Error loading follow-ups</td></tr>';
        });
}

function scheduleFollowup(patientId) {
    // Load patient info and open appointment modal
    fetch('api/get_patient.php?id=' + patientId)
        .then(res => res.json())
        .then(patient => {
            editingAppointmentId = null;
            isConvertingFollowup = true; // Flag to track conversion
            document.getElementById("appointmentModalTitle").textContent = "Convert to Appointment";
            document.getElementById("a_patient").value = patient.id;

            // Set default date to tomorrow and time to 9 AM
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            const tomorrowStr = tomorrow.toISOString().split('T')[0];

            document.getElementById("a_date").value = tomorrowStr;
            document.getElementById("a_time").value = "09:00";
            document.getElementById("a_notes").value = "Follow-up appointment";
            document.getElementById("a_status").value = "scheduled";

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById("a_date").min = today;

            document.getElementById("appointmentModal").style.display = "flex";
            loadPatientOptions(patient.id);
        });
}

/* ================= PATIENTS ================= */
let currentPage = 1;
const patientsPerPage = 10;
function renderPatients() {
    const contentArea = document.getElementById("contentArea");

    contentArea.innerHTML = `
        <div class="dashboard-header">
            <div>
                <h2>Patients</h2>
                <p class="dashboard-subtitle">Manage your patients</p>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
    <div class="panel-title">Patients List</div>

    <div style="display:flex; gap:10px;">
        <input 
            type="text" 
            id="patientSearch" 
            placeholder="Search patients..."
            oninput="loadPatients()"
            style="padding:6px 10px; border:1px solid #ddd; border-radius:6px;"
        >
        <button class="small-btn" onclick="openAddPatient()">+ Add Patient</button>
    </div>
</div>

            <div class="table-wrap" style="max-height: calc(100vh - 260px); overflow-y: auto;">
                <table class="patients-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="patientsTableBody">
                        <tr><td colspan="4">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
            <div id="patientsPagination" class="pagination"></div>
        </div>
    `;

    loadPatients();
}

function loadPatients(page = 1) {

    currentPage = page;

    const tbody = document.getElementById("patientsTableBody");
    const pagination = document.getElementById("patientsPagination");

    const search = document.getElementById("patientSearch")?.value || "";

    tbody.innerHTML = `
        <tr>
            <td colspan="4" class="empty-state">
                Loading...
            </td>
        </tr>
    `;

    fetch(
        `api/patients.php?search=${encodeURIComponent(search)}&page=${page}&limit=${patientsPerPage}`
    )
    .then(res => res.json())
    .then(response => {

        const patients = response.data || [];
        const pager = response.pagination || {};

        /*
        |--------------------------------------------------------------------------
        | Empty state
        |--------------------------------------------------------------------------
        */

        if (!patients.length) {

            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-state">
                        No patients found
                    </td>
                </tr>
            `;

            pagination.innerHTML = "";

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Render rows
        |--------------------------------------------------------------------------
        */

        tbody.innerHTML = patients.map(p => `
            <tr>

                <td>
                    ${escapeHtml(p.full_name)}
                </td>

                <td>
                    ${escapeHtml(p.phone || '-')}
                </td>

                <td>
                    ${escapeHtml(p.email || '-')}
                </td>

                <td>
                    <div class="actions-dropdown">
                        <button class="small-btn">Actions <i class="fa-solid fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i></button>
                        <div class="actions-content">
                            <button onclick="openAddAppointment(${p.id})"><i class="fa-regular fa-calendar" style="width: 18px;"></i> Add Appt</button>
                            <button onclick="openAddTreatment(${p.id})"><i class="fa-solid fa-stethoscope" style="width: 18px;"></i> Add Treatment</button>
                            <div style="border-top: 1px solid #eee; margin: 4px 0;"></div>
                            <button onclick="editPatientById(${p.id})"><i class="fa-regular fa-edit" style="width: 18px;"></i> Edit Info</button>
                            <button onclick="deletePatient(${p.id})" style="color: #dc2626;"><i class="fa-regular fa-trash-can" style="width: 18px;"></i> Delete</button>
                        </div>
                    </div>
                </td>

            </tr>
        `).join("");

        /*
        |--------------------------------------------------------------------------
        | Render pagination
        |--------------------------------------------------------------------------
        */

        renderPatientsPagination(pager);

    })
    .catch(err => {

        console.error(err);

        tbody.innerHTML = `
            <tr>
                <td colspan="4" class="empty-state">
                    Failed to load patients
                </td>
            </tr>
        `;

        pagination.innerHTML = "";
    });
}
function renderPatientsPagination(pager) {

    const container = document.getElementById("patientsPagination");

    if (!container) return;

    const {
        page = 1,
        total_pages = 1
    } = pager;

    if (total_pages <= 1) {
        container.innerHTML = "";
        return;
    }

    let html = `
        <div style="display:flex; gap:6px; margin-top:15px; flex-wrap:wrap; justify-content: center;">
    `;

    /*
    |--------------------------------------------------------------------------
    | Prev
    |--------------------------------------------------------------------------
    */

    html += `
        <button
            class="small-btn"
            ${page <= 1 ? 'disabled' : ''}
            onclick="loadPatients(${page - 1})"
        >
            Prev
        </button>
    `;

    /*
    |--------------------------------------------------------------------------
    | Page numbers
    |--------------------------------------------------------------------------
    */

    for (let i = 1; i <= total_pages; i++) {

        html += `
            <button
                class="small-btn ${i === page ? 'primary' : ''}"
                onclick="loadPatients(${i})"
            >
                ${i}
            </button>
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | Next
    |--------------------------------------------------------------------------
    */

    html += `
        <button
            class="small-btn"
            ${page >= total_pages ? 'disabled' : ''}
            onclick="loadPatients(${page + 1})"
        >
            Next
        </button>
    `;

    html += `</div>`;

    container.innerHTML = html;
}

/* ================= INIT ================= */

document.addEventListener("DOMContentLoaded", () => {
    renderSection("dashboard");
});
function openAddPatient() {
    editingPatientId = null;

    document.getElementById("patientModalTitle").textContent = "Add Patient";
    document.getElementById("p_name").value = "";
    document.getElementById("p_phone").value = "";
    document.getElementById("p_email").value = "";

    document.getElementById("patientModal").style.display = "flex";
}

function editPatientById(id) {
    fetch("api/get_patient.php?id=" + id)
        .then(res => res.json())
        .then(p => {
            editPatient(p);
        })
        .catch(err => {
            console.error('Error fetching patient:', err);
            alert('Error loading patient data');
        });
}

function editPatient(patient) {
    editingPatientId = patient.id;

    document.getElementById("patientModalTitle").textContent = "Edit Patient";
    document.getElementById("p_name").value = patient.full_name || "";
    document.getElementById("p_phone").value = patient.phone || "";
    document.getElementById("p_email").value = patient.email || "";

    document.getElementById("patientModal").style.display = "flex";
}
function closePatientModal() {
    document.getElementById("patientModal").style.display = "none";
}
function savePatient() {
    const name = document.getElementById("p_name").value.trim();
    const phone = document.getElementById("p_phone").value.trim();
    const email = document.getElementById("p_email").value.trim();

    if (!name) {
        alert("Name is required");
        return;
    }

    const formData = new FormData();
    formData.append("full_name", name);
    formData.append("phone", phone);
    formData.append("email", email);

    const url = editingPatientId 
        ? "api/update_patient.php" 
        : "api/add_patient.php";

    if (editingPatientId) {
        formData.append("id", editingPatientId);
    }

    fetch(url, {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            closePatientModal();
            loadPatients();
        } else {
            alert("Operation failed");
        }
    })
    .catch(() => {
        alert("Error");
    });
}
function deletePatient(id) {
    if (!confirm("Delete this patient?")) return;

    const formData = new FormData();
    formData.append("id", id);

    fetch("api/delete_patient.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            loadPatients();
        } else {
            alert("Delete failed");
        }
    });
}

//Appointments
/* ================= APPOINTMENTS ================= */

let editingAppointmentId = null;

function renderAppointments() {
    const contentArea = document.getElementById("contentArea");

    contentArea.innerHTML = `
        <div class="dashboard-header">
            <div>
                <h2>Appointments</h2>
                <p class="dashboard-subtitle">
                    Manage clinic appointments
                </p>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">

                <div class="panel-title">
                    Appointments List
                </div>

                <div style="display:flex; gap:10px;">

                    <input 
                        type="text" 
                        id="appointmentSearch" 
                        placeholder="Search appointments..."
                        oninput="loadAppointments()"
                        style="
                            padding:6px 10px;
                            border:1px solid #ddd;
                            border-radius:6px;
                        "
                    >

                    <button 
                        class="small-btn"
                        onclick="openAddAppointment()"
                    >
                        + Add Appointment
                    </button>

                </div>
            </div>

            <div class="table-wrap" style="max-height: calc(100vh - 260px); overflow-y: auto;">
                <table class="patients-table">

                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Phone</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="appointmentsTableBody">
                        <tr>
                            <td colspan="5">
                                Loading...
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>
            <div id="appointmentsPagination" class="pagination"></div>
        </div>
    `;

    loadAppointments();
}

/* ================= LOAD ================= */

function loadAppointments(page = 1) {
    currentApptPage = page;

    const tbody = document.getElementById("appointmentsTableBody");
    const pagination = document.getElementById("appointmentsPagination");

    const search =
        document.getElementById("appointmentSearch")?.value || "";

    tbody.innerHTML = `
        <tr>
            <td colspan="5" class="empty-state">
                Loading...
            </td>
        </tr>
    `;

    fetch(
        `api/appointments.php?search=${encodeURIComponent(search)}&page=${page}&limit=10`
    )
    .then(res => res.json())
    .then(response => {
        const appointments = response.data || (Array.isArray(response) ? response : []);
        const pager = response.pagination || null;

        if (!appointments.length) {

            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="empty-state">
                        No appointments found
                    </td>
                </tr>
            `;
            if (pagination) pagination.innerHTML = "";

            return;
        }
        tbody.innerHTML = appointments.map(a => `

            <tr>

                <td>
                    ${escapeHtml(a.full_name)}
                </td>

                <td>
                    ${escapeHtml(a.phone || '-')}
                </td>

                <td>
                    ${formatDateTime(a.appointment_datetime)}
                </td>

                <td>
                    <span class="status-badge status-${a.status.replace(/_/g, '-')}">
                        ${escapeHtml(a.status)}
                    </span>
                </td>

                <td>

                    <button
                        class="small-btn"
                        onclick='event.stopPropagation(); editAppointment(${JSON.stringify(a)})'
                    >
                        Edit
                    </button>

                    <button
                        class="small-btn"
                        onclick="event.stopPropagation(); deleteAppointment(${a.id})"
                    >
                        Delete
                    </button>

                </td>

            </tr>

        `).join("");

        renderGenericPagination('appointmentsPagination', pager, loadAppointments);
    });
}

/* ================= ADD ================= */

function openAddAppointment(patientId = null) {

    editingAppointmentId = null;
    isConvertingFollowup = false;

    document.getElementById("appointmentModalTitle").textContent = "Add Appointment";

    // Handle Patient context
    const patientGroup = document.getElementById("a_patient_group");
    if (patientId) {
        patientGroup.style.display = "none";
        document.getElementById("a_patient").value = patientId;
    } else {
        patientGroup.style.display = "block";
        loadPatientOptions();
    }

    // Set default date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById("a_date").value = today;
    
    document.getElementById("a_time").value = "09:00"; // Default to 9 AM
    document.getElementById("a_notes").value = "";
    document.getElementById("a_status").value = "scheduled";

    // Set minimum date to today
    document.getElementById("a_date").min = today;

    document.getElementById("appointmentModal").style.display = "flex";
}

/* ================= EDIT ================= */

function editAppointment(appointmentData) {
    console.log('editAppointment called with:', appointmentData);

    // Handle both cases: appointment ID (from dashboard) or full object (from appointments page)
    let appointmentId;
    let appointment;

    if (typeof appointmentData === 'number' || typeof appointmentData === 'string') {
        // From dashboard - we have an ID, need to fetch data
        appointmentId = appointmentData;
    } else {
        // From appointments page - we have the full object
        appointment = appointmentData;
        appointmentId = appointment.id;
    }

    document.getElementById("appointmentModalTitle").textContent = "Edit Appointment";

    if (appointment) {
        // Use the provided appointment data
        populateAppointmentForm(appointment);
    } else {
        // Fetch appointment data from API
        fetch('api/get_appointment.php?id=' + appointmentId)
            .then(res => res.json())
            .then(fetchedAppointment => {
                console.log('Fetched appointment:', fetchedAppointment);
                populateAppointmentForm(fetchedAppointment);
            })
            .catch(err => {
                console.error('Error fetching appointment:', err);
                alert('Error loading appointment data');
            });
    }
}

function populateAppointmentForm(appointment) {
    editingAppointmentId = appointment.id;
    document.getElementById("a_patient_group").style.display = "block";

    // Parse datetime - handle different formats
    const datetime = appointment.appointment_datetime;
    if (datetime) {
        // Try to parse as "YYYY-MM-DD HH:MM:SS" format
        const dateTimeParts = datetime.split(' ');
        if (dateTimeParts.length >= 2) {
            document.getElementById("a_date").value = dateTimeParts[0];
            document.getElementById("a_time").value = dateTimeParts[1] ? dateTimeParts[1].slice(0, 5) : "09:00";
        } else {
            // Fallback: try to parse as ISO format
            const dateObj = new Date(datetime);
            if (!isNaN(dateObj.getTime())) {
                document.getElementById("a_date").value = dateObj.toISOString().split('T')[0];
                document.getElementById("a_time").value = dateObj.toTimeString().slice(0, 5);
            } else {
                document.getElementById("a_date").value = "";
                document.getElementById("a_time").value = "09:00";
            }
        }
    } else {
        document.getElementById("a_date").value = "";
        document.getElementById("a_time").value = "09:00";
    }

    document.getElementById("a_notes").value = appointment.notes || "";
    document.getElementById("a_status").value = appointment.status || "scheduled";

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById("a_date").min = today;

    document.getElementById("appointmentModal").style.display = "flex";

    loadPatientOptions(appointment.patient_id);
}

/* ================= CLOSE ================= */

function closeAppointmentModal() {

    document.getElementById("appointmentModal").style.display = "none";
    isConvertingFollowup = false; // Reset flag when modal is closed

}

/* ================= SAVE ================= */

function saveAppointment() {

    const patientId =
        document.getElementById("a_patient").value;

    const date =
        document.getElementById("a_date").value;

    const time =
        document.getElementById("a_time").value;

    const notes =
        document.getElementById("a_notes").value;

    const status =
        document.getElementById("a_status").value;

    if (!patientId || !date || !time) {

        alert("Patient, date and time are required");

        return;
    }

    // Combine date and time into datetime string
    const datetime = date + " " + time + ":00";

    const formData = new FormData();

    formData.append("patient_id", patientId);
    formData.append("appointment_datetime", datetime);
    formData.append("notes", notes);
    formData.append("status", status);

    const url = editingAppointmentId
        ? "api/update_appointment.php"
        : "api/add_appointment.php";

    if (editingAppointmentId) {
        formData.append("id", editingAppointmentId);
    }

    fetch(url, {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {

        if (res.success) {

            closeAppointmentModal();

            // Show success message for follow-up conversion
            if (isConvertingFollowup) {
                alert("Follow-up successfully converted to appointment!");
                isConvertingFollowup = false; // Reset flag
            }

            // Refresh dashboard data if on dashboard
            if (document.getElementById('todayAppointmentsTable')) {
                loadDashboardStats();
                loadTodayAppointments();
                loadFollowupPatients();
            }

            // Refresh appointments data if on appointments page
            if (document.getElementById('appointmentsTableBody')) {
                loadAppointments();
            }

        } else {

            alert("Error: " + (res.error || "Operation failed"));

        }

    })
    .catch(() => {

        alert("Error: Network error");

    });
}

/* ================= DELETE ================= */

function deleteAppointment(id) {

    if (!confirm("Delete this appointment?")) return;

    const formData = new FormData();

    formData.append("id", id);

    fetch("api/delete_appointment.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {

        if (res.success) {

            loadAppointments();

        } else {

            alert("Delete failed");

        }

    });

}

/* ================= LOAD PATIENT OPTIONS ================= */

function loadPatientOptions(selectedId = "") {

fetch("api/patients.php?limit=1000")
.then(res => res.json())
.then(response => {
    const data = response.data || (Array.isArray(response) ? response : []);

    const select =
        document.getElementById("a_patient");

    select.innerHTML = `
        <option value="">
            Select Patient
        </option>
    `;

    data.forEach(patient => {

        const option = document.createElement("option");

        option.value = patient.id;

        option.textContent = patient.full_name;

        if (String(selectedId) === String(patient.id)) {
            option.selected = true;
        }

        select.appendChild(option);

    });

});

}
//Treatments
/* ================= TREATMENTS ================= */

function renderTreatments() {

    const contentArea = document.getElementById("contentArea");

    contentArea.innerHTML = `
        <div class="dashboard-header">
            <div>
                <h2>Treatments</h2>
                <p class="dashboard-subtitle">
                    Manage patient treatments
                </p>
            </div>
        </div>

        <div class="panel">

            <div class="panel-header">

                <div class="panel-title">
                    Treatments List
                </div>

                <div style="display:flex; gap:10px;">

                    <input 
                        type="text" 
                        id="treatmentSearch" 
                        placeholder="Search treatments..."
                        oninput="loadTreatments()"
                        style="
                            padding:6px 10px;
                            border:1px solid #ddd;
                            border-radius:6px;
                        "
                    >

                    <button 
                        class="small-btn primary"
                        onclick="openAddTreatment()"
                    >
                        + Add Treatment
                    </button>

                </div>

            </div>

            <div class="table-wrap" style="max-height: calc(100vh - 260px); overflow-y: auto;">

                <table class="patients-table">

                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Phone</th>
                            <th>Treatment</th>
                            <th>Diagnosis</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="treatmentsTableBody">
                        <tr>
                            <td colspan="6">
                                Loading...
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>
            <div id="treatmentsPagination" class="pagination"></div>

        </div>
    `;

    loadTreatments();
}

function loadTreatments(page = 1) {
    currentTreatmentPage = page;

    const tbody = document.getElementById("treatmentsTableBody");
    const pagination = document.getElementById("treatmentsPagination");

    const search =
        document.getElementById("treatmentSearch")?.value || "";

    tbody.innerHTML = `
        <tr>
            <td colspan="6" class="empty-state">
                Loading...
            </td>
        </tr>
    `;

    fetch(
        `api/treatments.php?search=${encodeURIComponent(search)}&page=${page}&limit=10`
    )
    .then(res => res.json())
    .then(response => {
        const treatments = response.data || (Array.isArray(response) ? response : []);
        const pager = response.pagination || null;

        if (!treatments.length) {

            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-state">
                        No treatments found
                    </td>
                </tr>
            `;
            if (pagination) pagination.innerHTML = "";

            return;
        }
        tbody.innerHTML = treatments.map(t => `

            <tr>

                <td>
                    ${escapeHtml(t.full_name)}
                </td>
                 <td>
                    ${escapeHtml(t.phone || '-')}
                </td>

                <td>
                    ${escapeHtml(t.title || '-')}
                </td>

                <td>
                    ${escapeHtml(t.diagnosis || '-')}
                </td>

                <td>
                    ₹${escapeHtml(t.amount || '0')}
                    ${t.amount_paid ? `<br><small class="text-muted">Paid: ₹${escapeHtml(t.amount_paid)}</small>` : ''}
                    ${t.amount && t.amount_paid && (parseFloat(t.amount) - parseFloat(t.amount_paid)) > 0 ? 
                        `<br><small class="text-warning">Pending: ₹${(parseFloat(t.amount) - parseFloat(t.amount_paid)).toFixed(2)}</small>` : ''}
                </td>

                <td>
                    ${escapeHtml(t.payment_status || '-')}
                </td>

                <td>

                    <button
                        class="small-btn"
                        onclick='event.stopPropagation(); editTreatment(${JSON.stringify(t)})'
                    >
                        Edit
                    </button>

                    <button
                        class="small-btn"
                        onclick="event.stopPropagation(); deleteTreatment(${t.id})"
                    >
                        Delete
                    </button>

                </td>

            </tr>

        `).join("");
        renderGenericPagination('treatmentsPagination', pager, loadTreatments);

    });
}

function calculatePendingAmount() {
    const total = parseFloat(document.getElementById("t_amount").value) || 0;
    const paid = parseFloat(document.getElementById("t_amount_paid").value) || 0;
    const pending = Math.max(0, total - paid);
    
    document.getElementById("t_amount_pending").value = pending.toFixed(2);
    
    // Auto-update payment status based on amounts
    const statusSelect = document.getElementById("t_payment_status");
    if (paid === 0) {
        statusSelect.value = "pending";
    } else if (paid >= total) {
        statusSelect.value = "paid";
    } else {
        statusSelect.value = "partial";
    }
}

function openAddTreatment(patientId = null) {
    editingTreatmentId = null;
    
    // Handle Patient context
    const patientGroup = document.getElementById("t_patient_group");
    if (patientId) {
        patientGroup.style.display = "none";
        document.getElementById("t_patient").value = patientId;
    } else {
        patientGroup.style.display = "block";
        loadPatientsDropdown();
    }

    document.getElementById("t_title").value = "";
    document.getElementById("t_diagnosis").value = "";
    document.getElementById("t_notes").value = "";
    document.getElementById("t_medicines").value = "";
    document.getElementById("t_amount").value = "";
    document.getElementById("t_amount_paid").value = "";
    document.getElementById("t_amount_pending").value = "";
    document.getElementById("t_payment_status").value = "pending";
    document.getElementById("t_followup").value = "";

    document.getElementById("treatmentModal").style.display = "flex";
}

function editTreatment(treatment) {

    editingTreatmentId = treatment.id;
    document.getElementById("t_patient_group").style.display = "block";
    
    loadPatientsDropdown(treatment.patient_id);

    document.getElementById("t_title").value =
        treatment.title || "";

    document.getElementById("t_diagnosis").value =
        treatment.diagnosis || "";

    document.getElementById("t_notes").value =
        treatment.procedure_notes || "";

    document.getElementById("t_medicines").value =
        treatment.prescribed_medicines || "";

    document.getElementById("t_amount").value =
        treatment.amount || "";

    document.getElementById("t_amount_paid").value =
        treatment.amount_paid || "";

    // Calculate pending amount
    const total = parseFloat(treatment.amount) || 0;
    const paid = parseFloat(treatment.amount_paid) || 0;
    const pending = Math.max(0, total - paid);
    document.getElementById("t_amount_pending").value = pending.toFixed(2);

    document.getElementById("t_payment_status").value =
        treatment.payment_status || "pending";

    document.getElementById("t_followup").value =
        treatment.next_followup_date || "";

    document.getElementById("treatmentModal").style.display = "flex";
}

function closeTreatmentModal() {

    document.getElementById("treatmentModal").style.display = "none";
}

function saveTreatment() {

    const patient_id =
        document.getElementById("t_patient").value;

    const title =
        document.getElementById("t_title").value.trim();

    const diagnosis =
        document.getElementById("t_diagnosis").value.trim();

    const procedure_notes =
        document.getElementById("t_notes").value.trim();

    const prescribed_medicines =
        document.getElementById("t_medicines").value.trim();

    const amount =
        document.getElementById("t_amount").value.trim();

    const amount_paid =
        document.getElementById("t_amount_paid").value.trim();

    const payment_status =
        document.getElementById("t_payment_status").value;

    const next_followup_date =
        document.getElementById("t_followup").value;

    if (!patient_id || !title) {

        alert("Patient and title are required");

        return;
    }

    const formData = new FormData();

    formData.append("patient_id", patient_id);
    formData.append("title", title);
    formData.append("diagnosis", diagnosis);
    formData.append("procedure_notes", procedure_notes);
    formData.append("prescribed_medicines", prescribed_medicines);
    formData.append("amount", amount);
    formData.append("amount_paid", amount_paid);
    formData.append("payment_status", payment_status);
    formData.append("next_followup_date", next_followup_date);

    const url = editingTreatmentId
        ? "api/update_treatment.php"
        : "api/add_treatment.php";

    if (editingTreatmentId) {

        formData.append("id", editingTreatmentId);
    }

    fetch(url, {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {

        if (res.success) {

            closeTreatmentModal();

            loadTreatments();

        } else {

            alert("Operation failed");
        }

    })
    .catch(() => {

        alert("Error");
    });
}

function deleteTreatment(id) {

    if (!confirm("Delete this treatment?")) {
        return;
    }

    const formData = new FormData();

    formData.append("id", id);

    fetch("api/delete_treatment.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {

        if (res.success) {

            loadTreatments();

        } else {

            alert("Delete failed");
        }

    });
}

/* ================= USERS ================= */

function renderUsers() {
    const contentArea = document.getElementById("contentArea");

    contentArea.innerHTML = `
        <div class="dashboard-header">
            <div>
                <h2>Users</h2>
                <p class="dashboard-subtitle">
                    Manage clinic users
                </p>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    Users List
                </div>
                <button class="small-btn primary" onclick="openAddUserModal()">
                    + Add User
                </button>
            </div>

            <div class="table-wrap" style="max-height: calc(100vh - 260px); overflow-y: auto;">
                <table class="patients-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <tr>
                            <td colspan="4" class="empty-state">
                                Loading...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    `;

    loadUsers();
}

function loadUsers() {
    const tbody = document.getElementById("usersTableBody");

    fetch("api/users.php")
        .then(res => res.json())
        .then(data => {
            if (!data.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="empty-state">
                            No users found
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = data.map(u => `
                <tr>
                    <td>${escapeHtml(u.first_name + ' ' + u.last_name)}</td>
                    <td>${escapeHtml(u.email)}</td>
                    <td>${formatDate(u.created_at)}</td>
                    <td>
                        <button class="small-btn" onclick="editUser(${u.id})">Edit</button>
                        <button class="small-btn" onclick="deleteUser(${u.id})">Delete</button>
                    </td>
                </tr>
            `).join("");
        })
        .catch(err => {
            console.error('Error loading users:', err);
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-state">
                        Error loading users
                </td>
            </tr>
            `;
        });
}

function openAddUserModal() {
    editingUserId = null;
    document.getElementById("userModalTitle").textContent = "Add User";
    document.getElementById("u_first_name").value = "";
    document.getElementById("u_last_name").value = "";
    document.getElementById("u_email").value = "";
    document.getElementById("u_password").value = "";
    document.getElementById("u_password").required = true;
    document.getElementById("userModal").style.display = "flex";
}

function editUser(id) {
    editingUserId = id;
    document.getElementById("userModalTitle").textContent = "Edit User";

    fetch("api/users.php")
        .then(res => res.json())
        .then(users => {
            const user = users.find(u => u.id == id);
            if (user) {
                document.getElementById("u_first_name").value = user.first_name;
                document.getElementById("u_last_name").value = user.last_name;
                document.getElementById("u_email").value = user.email;
                document.getElementById("u_password").value = "";
                document.getElementById("u_password").required = false;
                document.getElementById("userModal").style.display = "flex";
            }
        });
}

function closeUserModal() {
    document.getElementById("userModal").style.display = "none";
}

function saveUser() {
    const firstName = document.getElementById("u_first_name").value.trim();
    const lastName = document.getElementById("u_last_name").value.trim();
    const email = document.getElementById("u_email").value.trim();
    const password = document.getElementById("u_password").value;

    if (!firstName || !lastName || !email) {
        alert("All fields are required");
        return;
    }

    if (!editingUserId && (!password || password.length < 6)) {
        alert("Password must be at least 6 characters");
        return;
    }

    const formData = new FormData();
    formData.append("first_name", firstName);
    formData.append("last_name", lastName);
    formData.append("email", email);
    if (password) {
        formData.append("password", password);
    }

    const url = editingUserId ? "api/update_user.php" : "api/add_user.php";
    if (editingUserId) {
        formData.append("id", editingUserId);
    }

    fetch(url, {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            closeUserModal();
            loadUsers();
        } else {
            alert(res.message || "Operation failed");
        }
    });
}

function deleteUser(id) {
    if (!confirm("Are you sure you want to delete this user?")) {
        return;
    }

    const formData = new FormData();
    formData.append("id", id);

    fetch("api/delete_user.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            loadUsers();
        } else {
            alert(res.message || "Delete failed");
        }
    });
}

/* ================= WHATSAPP ================= */

function renderWhatsApp() {
    const contentArea = document.getElementById("contentArea");

    contentArea.innerHTML = `
        <div class="dashboard-header">
            <div>
                <h2>WhatsApp Messages</h2>
                <p class="dashboard-subtitle">
                    Send automated WhatsApp messages to patients
                </p>
            </div>
        </div>

        <!-- Settings Panel -->
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <i class="fa-solid fa-cog"></i> Settings
                </div>
            </div>
            <div style="padding: 20px;">
                <div>
                    <label style="display: block; font-weight: 500; margin-bottom: 8px; color: #374151;">
                        Your WhatsApp Number
                    </label>
                    <div style="display: grid; grid-template-columns: 1fr auto; gap: 16px; align-items: start;">
                        <div>
                            <input type="text" id="whatsappNumber" placeholder="Enter 10-digit mobile number (e.g., 9876543210)"
                                   style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;"
                                   maxlength="10" pattern="[6-9][0-9]{9}">
                            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">
                                Messages will be sent from this WhatsApp number. Make sure this number is linked to WhatsApp Business.
                            </small>
                        </div>
                        <button onclick="saveWhatsAppSettings()" class="primary-btn" style="padding: 10px 20px; height: 42px;">
                            <i class="fa-solid fa-save"></i> Save
                        </button>
                    </div>
                </div>
                <div id="settingsStatus" style="margin-top: 12px; font-size: 14px;"></div>
                <div id="currentNumberDisplay" style="margin-top: 12px; padding: 12px; background: #f3f4f6; border-radius: 6px; font-size: 14px;">
                    <strong>Current WhatsApp Number:</strong> <span id="currentNumber">Not configured</span>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    Message Types
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; padding: 20px;">
                <div class="message-card" onclick="sendAppointmentConfirmations()">
                    <i class="fa-solid fa-check-circle"></i>
                    <h3>Appointment Confirmations</h3>
                    <p>Send confirmation messages for today's appointments</p>
                </div>

                <div class="message-card" onclick="sendAppointmentReminders()">
                    <i class="fa-solid fa-clock"></i>
                    <h3>Appointment Reminders</h3>
                    <p>Send reminders for appointments in next 3-4 hours</p>
                </div>

                <div class="message-card" onclick="sendFollowupReminders()">
                    <i class="fa-solid fa-calendar-check"></i>
                    <h3>Follow-up Reminders</h3>
                    <p>Send reminders for due follow-ups</p>
                </div>

                <div class="message-card" onclick="sendRescheduledNotifications()">
                    <i class="fa-solid fa-calendar-alt"></i>
                    <h3>Rescheduled Appointments</h3>
                    <p>Send notifications for rescheduled appointments</p>
                </div>

                <div class="message-card" onclick="sendCancellationNotifications()">
                    <i class="fa-solid fa-times-circle"></i>
                    <h3>Cancelled Appointments</h3>
                    <p>Send notifications for cancelled appointments</p>
                </div>

                <div class="message-card" onclick="openCustomMessageModal()">
                    <i class="fa-solid fa-envelope"></i>
                    <h3>Custom Message</h3>
                    <p>Send custom message to all patients</p>
                </div>
            </div>

            <div style="padding: 16px; background: #fef3c7; border-radius: 8px; margin: 20px; border: 1px solid #f59e0b;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-info-circle" style="color: #d97706;"></i>
                    <small style="color: #92400e; font-weight: 500;">
                        Messages will be sent from your configured WhatsApp number. Make sure the number is linked to WhatsApp and you have WhatsApp Business installed for better experience.
                    </small>
                </div>
            </div>
        </div>
    `;

    // Load current settings
    loadWhatsAppSettings();
}

function sendAppointmentConfirmations() {
    fetch('api/whatsapp/appointment_confirmations.php')
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                alert('No appointments to confirm today');
                return;
            }
            openWhatsAppLinks(data, 'confirmation');
        });
}

function sendAppointmentReminders() {
    fetch('api/whatsapp/appointment_reminders.php')
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                alert('No upcoming appointments in next 3-4 hours');
                return;
            }
            openWhatsAppLinks(data, 'reminder');
        });
}

function sendFollowupReminders() {
    fetch('api/whatsapp/followup_reminders.php')
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                alert('No follow-ups due');
                return;
            }
            openWhatsAppLinks(data, 'followup');
        });
}

function sendRescheduledNotifications() {
    fetch('api/whatsapp/rescheduled_notifications.php')
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                alert('No rescheduled appointments');
                return;
            }
            openWhatsAppLinks(data, 'rescheduled');
        });
}

function sendCancellationNotifications() {
    fetch('api/whatsapp/cancelled_notifications.php')
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                alert('No cancelled appointments');
                return;
            }
            openWhatsAppLinks(data, 'cancelled');
        });
}

function openCustomMessageModal() {
    const message = prompt('Enter your custom message:');
    if (!message) return;

    fetch('api/whatsapp/custom_message.php?message=' + encodeURIComponent(message))
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                alert('No patients found');
                return;
            }
            openWhatsAppLinks(data, 'custom');
        });
}

function openWhatsAppLinks(data, type) {
    data.forEach(item => {
        const url = `https://wa.me/91${item.phone}?text=${encodeURIComponent(item.message)}`;
        window.open(url, '_blank');
    });
}

function loadWhatsAppSettings() {
    fetch('api/clinic_settings.php')
        .then(res => res.json())
        .then(data => {
            if (data.whatsapp_number) {
                document.getElementById('whatsappNumber').value = data.whatsapp_number;
                document.getElementById('currentNumber').textContent = '+91 ' + data.whatsapp_number;
            } else {
                document.getElementById('currentNumber').textContent = 'Not configured';
            }
        })
        .catch(err => console.error('Error loading settings:', err));
}

function saveWhatsAppSettings() {
    const whatsappNumber = document.getElementById('whatsappNumber').value.trim();
    const statusDiv = document.getElementById('settingsStatus');

    // Clear previous status
    statusDiv.innerHTML = '';

    fetch('api/clinic_settings.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            whatsapp_number: whatsappNumber
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            statusDiv.innerHTML = '<span style="color: #059669;"><i class="fa-solid fa-check"></i> Settings saved successfully!</span>';
            // Refresh the display
            loadWhatsAppSettings();
            setTimeout(() => statusDiv.innerHTML = '', 3000);
        } else {
            statusDiv.innerHTML = '<span style="color: #dc2626;"><i class="fa-solid fa-exclamation-triangle"></i> ' + (data.error || 'Error saving settings') + '</span>';
        }
    })
    .catch(err => {
        console.error('Error saving settings:', err);
        statusDiv.innerHTML = '<span style="color: #dc2626;"><i class="fa-solid fa-exclamation-triangle"></i> Error saving settings</span>';
    });
}

/* ================= HELPERS ================= */

function formatDateTime(datetime) {

    if (!datetime) return "-";

    const date = new Date(datetime);

    return date.toLocaleString();

}

function formatTime(datetime) {
    if (!datetime) return "-";
    const date = new Date(datetime);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

function formatDate(dateStr) {
    if (!dateStr) return "-";
    const date = new Date(dateStr);
    return date.toLocaleDateString();
}
function loadPatientsDropdown(selectedId = null) {

fetch("api/patients.php")

.then(res => res.json())

.then(data => {

    const select =
        document.getElementById("t_patient");

    if (!select) return;

    select.innerHTML =
        `<option value="">Select Patient</option>`;

    data.forEach(p => {

        const selected =
            selectedId == p.id ? "selected" : "";

        select.innerHTML += `
            <option value="${p.id}" ${selected}>
                ${escapeHtml(p.full_name)}
            </option>
        `;
    });

});
}

function renderGenericPagination(containerId, pager, loadFunc) {
    const container = document.getElementById(containerId);
    if (!container || !pager || pager.total_pages <= 1) {
        if (container) container.innerHTML = "";
        return;
    }

    const { page = 1, total_pages = 1 } = pager;

    let html = `<div style="display:flex; gap:6px; margin-top:15px; flex-wrap:wrap; justify-content: center;">`;

    // Prev
    html += `
        <button class="small-btn" ${page <= 1 ? 'disabled' : ''} onclick="${loadFunc.name}(${page - 1})">
            Prev
        </button>
    `;

    // Page numbers - simplified for smaller containers
    const start = Math.max(1, page - 2);
    const end = Math.min(total_pages, page + 2);

    if (start > 1) html += `<span style="padding: 6px;">...</span>`;

    for (let i = start; i <= end; i++) {
        html += `
            <button class="small-btn ${i === page ? 'primary' : ''}" onclick="${loadFunc.name}(${i})">
                ${i}
            </button>
        `;
    }

    if (end < total_pages) html += `<span style="padding: 6px;">...</span>`;

    // Next
    html += `
        <button class="small-btn" ${page >= total_pages ? 'disabled' : ''} onclick="${loadFunc.name}(${page + 1})">
            Next
        </button>
    `;

    html += `</div>`;
    container.innerHTML = html;
}
</script>
<div id="patientModal" class="modal" style="display:none;">

  <div class="modal-content">

    <h3 id="patientModalTitle">Add Patient</h3>

    <div class="form-group">
      <label for="p_name">Full Name</label>
      <input type="text" id="p_name" required>
    </div>

    <div class="form-group">
      <label for="p_phone">Phone Number</label>
      <input type="text" id="p_phone">
    </div>

    <div class="form-group">
      <label for="p_email">Email Address</label>
      <input type="email" id="p_email">
    </div>

    <div class="modal-actions">
      <button class="small-btn primary" onclick="savePatient()">
        Save
      </button>

      <button class="small-btn" onclick="closePatientModal()">
        Cancel
      </button>
    </div>

  </div>

</div>
<div id="treatmentModal" class="modal" style="display:none;">

  <div class="modal-content modal-lg">

    <h3>Add Treatment</h3>

    <div class="treatment-grid">

      <div class="form-group full-width" id="t_patient_group">
        <label for="t_patient">Patient</label>

        <select id="t_patient">
          <option value="">Select Patient</option>
        </select>
      </div>

      <div class="form-group">
        <label for="t_title">Treatment Title</label>

        <input
          type="text"
          id="t_title"
          required
        >
      </div>

      <div class="form-group">
        <label for="t_followup">Follow-up Date</label>

        <input
          type="date"
          id="t_followup"
        >
      </div>

      <div class="form-group full-width">
        <label for="t_diagnosis">Diagnosis</label>

        <textarea id="t_diagnosis"></textarea>
      </div>

      <div class="form-group full-width">
        <label for="t_notes">Procedure Notes</label>

        <textarea id="t_notes"></textarea>
      </div>

      <div class="form-group full-width">
        <label for="t_medicines">Prescribed Medicines</label>

        <textarea id="t_medicines"></textarea>
      </div>

      <div class="form-group">
        <label for="t_amount">Total Amount</label>

        <input
          type="number"
          id="t_amount"
          step="0.01"
          oninput="calculatePendingAmount()"
        >
      </div>

      <div class="form-group">
        <label for="t_amount_paid">Amount Paid</label>

        <input
          type="number"
          id="t_amount_paid"
          step="0.01"
          oninput="calculatePendingAmount()"
        >
      </div>

      <div class="form-group">
        <label for="t_amount_pending">Amount Pending</label>

        <input
          type="number"
          id="t_amount_pending"
          step="0.01"
          readonly
        >
      </div>

      <div class="form-group">
        <label for="t_payment_status">Payment Status</label>

        <select id="t_payment_status">
          <option value="pending">Pending</option>
          <option value="partial">Partial</option>
          <option value="paid">Paid</option>
        </select>
      </div>

    </div>

    <div class="modal-actions">

      <button
        class="small-btn primary"
        onclick="saveTreatment()"
      >
        Save
      </button>

      <button
        class="small-btn"
        onclick="closeTreatmentModal()"
      >
        Cancel
      </button>

    </div>

  </div>

</div>


<div id="appointmentModal" class="modal" style="display:none;">

  <div class="modal-content">

    <h3 id="appointmentModalTitle">
      Add Appointment
    </h3>

    <div class="form-group" id="a_patient_group">
      <label for="a_patient">Patient</label>

      <select id="a_patient">
        <option value="">Select Patient</option>
      </select>
    </div>

    <div class="form-row">

      <div class="form-group">
        <label for="a_date">Appointment Date</label>

        <input
          type="date"
          id="a_date"
        >
      </div>

      <div class="form-group">
        <label for="a_time">Appointment Time</label>

        <input
          type="time"
          id="a_time"
        >
      </div>

    </div>

    <div class="form-group">
      <label for="a_status">Appointment Status</label>

      <select id="a_status">

        <option value="scheduled">Scheduled</option>
        <option value="confirmed">Confirmed</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
        <option value="no_show">No Show</option>

      </select>
    </div>

    <div class="form-group">
      <label for="a_notes">Notes</label>

      <textarea id="a_notes"></textarea>
    </div>

    <div class="modal-actions">

      <button
        class="small-btn primary"
        onclick="saveAppointment()"
      >
        Save
      </button>

      <button
        class="small-btn"
        onclick="closeAppointmentModal()"
      >
        Cancel
      </button>

    </div>

  </div>

</div>
<div id="userModal" class="modal" style="display:none;">

  <div class="modal-content">

    <h3 id="userModalTitle">
      Add User
    </h3>

    <div class="form-row">

      <div class="form-group">
        <label for="u_first_name">First Name</label>

        <input
          type="text"
          id="u_first_name"
          required
        >
      </div>

      <div class="form-group">
        <label for="u_last_name">Last Name</label>

        <input
          type="text"
          id="u_last_name"
          required
        >
      </div>

    </div>

    <div class="form-group">
      <label for="u_email">Email Address</label>

      <input
        type="email"
        id="u_email"
        required
      >
    </div>

    <div class="form-group">
      <label for="u_password">Password</label>

      <input
        type="password"
        id="u_password"
      >
    </div>

    <div style="font-size:12px; color:#6b7280; margin-top:-10px; margin-bottom:14px;">
      Leave password empty to keep current password.
    </div>

    <div class="modal-actions">

      <button
        class="small-btn primary"
        onclick="saveUser()"
      >
        Save
      </button>

      <button
        class="small-btn"
        onclick="closeUserModal()"
      >
        Cancel
      </button>

    </div>

  </div>

</div>
<?php require 'includes/footer.php'; ?>