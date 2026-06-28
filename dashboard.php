<?php require 'includes/header.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<style>
    :root {
        --primary: #2563eb;
        --text: #020617;
        --muted: #475569;
        --bg: #ffffff;
        --panel: rgba(255, 255, 255, 0.8);
    }

    body {
        font-family: "Inter", sans-serif;
        background: 
            radial-gradient(circle at 0% 0%, rgba(37, 99, 235, 0.05), transparent 40%),
            var(--bg);
        background-attachment: fixed;
        color: var(--text);
        margin: 0;
        overflow: hidden; /* Prevent double scrollbars since .main handles it */
    }

    /* Grid Pattern Overlay */
    .main::before {
        content: "";
        position: fixed;
        inset: 0;
        background-image: 
            linear-gradient(rgba(15, 23, 42, 0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(15, 23, 42, 0.02) 1px, transparent 1px);
        background-size: 80px 80px;
        z-index: -1;
        pointer-events: none;
    }

    /* Dashboard Headers */
    .dashboard-header h2 {
        font-weight: 800;
        letter-spacing: -0.5px;
        font-size: 31px;
        margin-bottom: 4px;
    }

    /* Metric Cards */
    .metrics-grid {
        gap: 24px !important;
        margin-bottom: 40px !important;
    }

    .metric-card {
        background: var(--panel) !important;
        backdrop-filter: blur(12px);
        border-radius: 24px !important;
        border: 1px solid rgba(255, 255, 255, 0.7) !important;
        padding: 24px !important;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05) !important;
        transition: transform 0.2s ease;
    }

    .metric-card:hover {
        transform: translateY(-4px);
    }

    .metric-label {
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 10px !important;
        color: var(--muted) !important;
    }

    .patients-table {
        width: 100% !important;
        border-collapse: collapse;
    }

    .patients-table tbody tr {
        border-bottom: 1px solid rgba(0, 0, 0, 0.04) !important;
        transition: background-color 0.2s ease;
    }

    .patients-table tbody tr:hover {
        background-color: rgba(37, 99, 235, 0.025) !important;
    }

    .patients-table td {
        padding: 14px 16px !important;
        font-size: 13px;
        color: var(--color-text-secondary);
        vertical-align: middle;
    }

    .patients-table th {
        background: var(--color-background-hover) !important;
        padding: 12px 16px !important;
        border-bottom: 1px solid rgba(0, 0, 0, 0.06) !important;
        text-transform: uppercase;
        font-size: 10px;
        letter-spacing: 1px;
        font-weight: 700;
        color: var(--muted);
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
        font-size: 12px;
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
        font-size: 13px;
    }

    /* Main Panel Container */
    .panel {
        background: var(--panel) !important;
        backdrop-filter: blur(12px);
        border-radius: 24px !important;
        border: 1px solid rgba(255, 255, 255, 0.7) !important;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05) !important;
       
        overflow: visible !important;
    }

    .small-btn, .small-btn.primary {
        background-color: var(--primary) !important;
        border: 1px solid var(--primary) !important;
        color: #ffffff !important;
        font-weight: 600;
        border-radius: 12px !important;
        padding: 8px 16px !important;
        cursor: pointer;
        transition: all 0.2s ease !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .small-btn {
        background-color: #fff !important;
        border: 1px solid rgba(0,0,0,0.08) !important;
        color: var(--color-text-secondary) !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02) !important;
    }

    .small-btn:hover {
        background-color: #f9fafb !important;
        border-color: rgba(0,0,0,0.15) !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05) !important;
    }

    .small-btn.primary:hover {
        background-color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2) !important;
    }
    
    .actions-dropdown.active { z-index: 100; }
    .actions-dropdown.active .actions-content { display: block; }
    
    /* Fix for clipping and scrolling issues */
    #contentArea {
        overflow: visible !important;
        min-height: 100vh;
        padding-bottom: 200px !important; /* Space for menus at the bottom of lists */
    }

    input, select, textarea {
        border-radius: 12px !important;
        border: 1px solid rgba(0, 0, 0, 0.08) !important;
        padding: 10px 14px !important;
        background: white !important;
        font-family: inherit;
        font-size: 13px !important;
        color: var(--color-text-default) !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 1px 2px rgba(0,0,0,0.01) !important;
    }

    input:focus, select:focus, textarea:focus {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12) !important;
        outline: none !important;
    }

    .status-badge { border-radius: 8px !important; font-weight: 600 !important; }

    /* Fix Flatpickr dropdown and year input styling issues */
    .flatpickr-calendar select,
    .flatpickr-calendar input {
        padding: 0 5px !important;
        height: auto !important;
        border: none !important;
        border-radius: 4px !important;
        background: transparent !important;
        width: auto !important;
        font-size: inherit !important;
    }

    /* Toast Notification */
    .toast {
        position: fixed;
        top: 32px;
        left: 50%;
        transform: translateX(-50%) translateY(-20px);
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        color: var(--text);
        padding: 12px 24px;
        border-radius: 16px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 9999;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid rgba(255, 255, 255, 0.5);
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .toast.active {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(0);
    }

    /* Reports Dashboard Styles */
    .reports-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .reports-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        padding: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .reports-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .reports-card-info {
        flex: 1;
    }
    .reports-card-value {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
        margin-top: 4px;
    }
    .reports-card-label {
        font-size: 12px;
        font-weight: 500;
        color: #6b7280;
    }
    .reports-tabs-container {
        display: flex;
        gap: 8px;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 24px;
        padding-bottom: 2px;
    }
    .reports-tab-btn {
        background: none;
        border: none;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
        cursor: pointer;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .reports-tab-btn:hover {
        background: #f3f4f6;
        color: #374151;
    }
    .reports-tab-btn.active {
        background: rgba(37, 99, 235, 0.08);
        color: #2563eb;
    }
    .reports-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    @media (max-width: 1024px) {
        .reports-grid-2 {
            grid-template-columns: 1fr;
        }
    }
    .reports-chart-panel {
        background: #fff;
        border-radius: 16px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        padding: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
    }
    .reports-chart-title {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    /* Custom Message Cards override */
    .message-card {
        background: #ffffff !important;
        border: 1px solid rgba(0,0,0,0.06) !important;
        border-radius: 16px !important;
        padding: 24px !important;
        text-align: center !important;
        cursor: pointer !important;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01), 0 2px 4px -1px rgba(0,0,0,0.01) !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
    }
    
    .message-card:hover {
        border-color: #25d366 !important;
        box-shadow: 0 12px 20px -8px rgba(37, 211, 102, 0.15) !important;
        transform: translateY(-3px) !important;
    }

    .message-card i {
        font-size: 28px !important;
        color: #25d366 !important;
        background: rgba(37, 211, 102, 0.08) !important;
        width: 60px !important;
        height: 60px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        margin-bottom: 16px !important;
        transition: all 0.2s ease !important;
    }
    
    .message-card:hover i {
        background: #25d366 !important;
        color: #ffffff !important;
        transform: scale(1.05);
    }
    
    .message-card h3 {
        font-size: 15px !important;
        font-weight: 700 !important;
        color: #111827 !important;
        margin-bottom: 8px !important;
    }
    
    .message-card p {
        color: #6b7280 !important;
        font-size: 12px !important;
        line-height: 1.5 !important;
    }

    /* Fix table container scrolling and pagination display */
    .table-wrap {
        width: 100% !important;
        overflow-x: auto !important;
        overflow-y: auto !important;
        max-height: calc(100vh - 290px) !important;
    }

    .table-wrap::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .table-wrap::-webkit-scrollbar-track {
        background: transparent;
    }
    .table-wrap::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    .table-wrap::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
<div class="main">
    <!-- Background Blobs -->
    <div class="blob blob-1" style="width: 400px; height: 400px; background: rgba(37, 99, 235, 0.03); top: -100px; left: -100px; filter: blur(100px); position: fixed; z-index: -1;"></div>

    <div class="content" id="contentArea" style="padding: 12px 24px;"></div>
</div>
<div id="toast" class="toast"></div>

<script>
    const currentUserRole = "<?= $_SESSION['role'] ?? 'doctor' ?>";
    let editingPatientId = null;
    let editingTreatmentId = null;
    let editingUserId = null;
    let currentTodayApptPage = 1;
    let currentApptPage = 1;
    let reportFilterType = 'year';
    let currentReportYear = new Date().getFullYear();
    let currentReportMonth = new Date().getMonth() + 1;
    const todayObj = new Date();
    const yyyy = todayObj.getFullYear();
    const mm = String(todayObj.getMonth() + 1).padStart(2, '0');
    const dd = String(todayObj.getDate()).padStart(2, '0');
    let currentReportStartDate = `${yyyy}-${mm}-01`;
    let currentReportEndDate = `${yyyy}-${mm}-${dd}`;
    const reportsCharts = {};
    let servicesList = [];
    let currentTreatmentPage = 1;
    const appointmentsPerPage = 10;
    const treatmentsPerPage = 10;

/* ================= UTILS ================= */

function escapeHtml(text) {
    const div = document.createElement("div");
    div.innerText = text;
    return div.innerHTML;
}

function customConfirm(message, callback) {
    const modal = document.getElementById("confirmModal");
    const msgEl = document.getElementById("confirmMessage");
    const okBtn = document.getElementById("confirmOkBtn");
    const cancelBtn = document.getElementById("confirmCancelBtn");

    msgEl.textContent = message;
    modal.style.display = "flex";

    const handleConfirm = () => {
        modal.style.display = "none";
        cleanup();
        callback();
    };

    const handleCancel = () => {
        modal.style.display = "none";
        cleanup();
    };

    const cleanup = () => {
        okBtn.removeEventListener("click", handleConfirm);
        cancelBtn.removeEventListener("click", handleCancel);
    };

    okBtn.addEventListener("click", handleConfirm);
    cancelBtn.addEventListener("click", handleCancel);
}

function initPickers() {
    flatpickr(".datepicker", { dateFormat: "Y-m-d", altInput: true, altFormat: "F j, Y" });
    flatpickr(".timepicker", { enableTime: true, noCalendar: true, dateFormat: "H:i", altInput: true, altFormat: "h:i K" });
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
    } else if (section === "reports") {
        renderReports();
    } else if (section === "services") {
        renderServices();
    }
}

/* ================= DASHBOARD ================= */

function formatCurrency(value) {
    return "₹" + value;
}

function renderDashboard() {
    const contentArea = document.getElementById("contentArea");
    const updatedAt = new Date().toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    const today = new Date().toLocaleDateString('sv');
    const currentMonth = today.substring(0, 7);
    const currentYear = today.substring(0, 4);
    const currentMonthNum = today.substring(5, 7);
    currentTodayApptPage = 1;

    contentArea.innerHTML = `
        <div class="dashboard-header">
            <div>
                <h2>Dashboard</h2>
                <p class="dashboard-subtitle">
                    Manage today’s clinic operations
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
                        class="datepicker-simple"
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
                        style="padding: 6px 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 12px;"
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
                        style="padding: 6px 8px; border: 1px solid #d1d5db; border-radius: 4px; font-size: 12px;"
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

        <div class="reports-kpi-grid">
            <div class="reports-card">
                <div class="reports-card-icon" style="background: rgba(37, 99, 235, 0.1); color: #2563eb;">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="reports-card-info">
                    <div class="reports-card-label">Total Patients</div>
                    <div class="reports-card-value" id="totalPatients">--</div>
                </div>
            </div>
            <div class="reports-card">
                <div class="reports-card-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
                <div class="reports-card-info">
                    <div class="reports-card-label">Appointments</div>
                    <div class="reports-card-value" id="appointmentsCount">--</div>
                </div>
            </div>

            ${currentUserRole === 'doctor' ? `
            <div class="reports-card">
                <div class="reports-card-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div class="reports-card-info">
                    <div class="reports-card-label">Pending Amount</div>
                    <div class="reports-card-value" id="pendingAmount">--</div>
                </div>
            </div>

            <div class="reports-card">
                <div class="reports-card-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <div class="reports-card-info">
                    <div class="reports-card-label">Collections</div>
                    <div class="reports-card-value" id="collectionsAmount">--</div>
                </div>
            </div>
            ` : ''}
        </div>

        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">Appointments List</div>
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
    `;

    initializeYearDropdown(currentYear, currentMonthNum);
    document.getElementById('dashFilterMonthName').value = currentMonthNum;
    
    // Init simple datepicker for dashboard filter
    flatpickr("#dashFilterDate", {
        defaultDate: today,
        onChange: function() { loadDashboardStats(); }
    });

    loadDashboardStats();
}

function getDashboardFilterQuery() {
    const filterType = document.querySelector('input[name="dashFilter"]:checked')?.value || 'today';
    const filterDate = document.getElementById('dashFilterDate')?.value;
    const filterMonth = document.getElementById('dashFilterMonth')?.value;

    const params = new URLSearchParams();
    params.append('filter_type', filterType);

    if (filterType === 'today') {
        const todayStr = new Date().toLocaleDateString('sv');
        params.append('filter_date', todayStr);
    } else if (filterType === 'date' && filterDate) {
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
            if (document.getElementById('totalPatients')) document.getElementById('totalPatients').innerText = data.total_patients || '0';
            if (document.getElementById('appointmentsCount')) document.getElementById('appointmentsCount').innerText = data.appointments_count || '0';
            if (document.getElementById('collectionsAmount')) document.getElementById('collectionsAmount').innerText = formatCurrency(data.collections || 0);
            if (document.getElementById('pendingAmount')) document.getElementById('pendingAmount').innerText = formatCurrency(data.pending_amount || 0);
        })
        .catch(err => {
            console.error('Error loading dashboard stats:', err);
        })
        .finally(() => {
            loadTodayAppointments();
        });
}

function loadTodayAppointments(page = 1) {
    currentTodayApptPage = page;
    const tbody = document.getElementById('todayAppointmentsTable');
    const pagination = document.getElementById('todayApptPagination');
    const filterType = document.querySelector('input[name="dashFilter"]:checked')?.value || 'today';
    const emptyText = filterType === 'today' ? 'No appointments today' : 'No appointments found';
    const limit = appointmentsPerPage;
    
    const query = getDashboardFilterQuery() + `&page=${page}&limit=${limit}`;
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

            // Ensure minimum rows for dropdown visibility
            const rowsHtml = appointments.map(a => `
                <tr>
                    <td>${formatTime(a.appointment_datetime)}</td>
                    <td>${escapeHtml(a.full_name)}</td>
                    <td>${escapeHtml(a.phone || 'N/A')}</td>
                    <td><span class="status-badge status-${(a.status || 'scheduled').replace(/_/g, '-')}">
                        ${escapeHtml(a.status || 'scheduled')}
                    </span></td>
                    <td>
                        <button class="small-btn" onclick="editAppointment(${a.id})">Edit</button>
                    </td>
                </tr>
            `).join('');
            tbody.innerHTML = rowsHtml;

            renderGenericPagination('todayApptPagination', pager, loadTodayAppointments);
        })
        .catch(err => {
            console.error('Error loading today appointments:', err);
            tbody.innerHTML = '<tr><td colspan="5" class="empty-state">Error loading appointments</td></tr>';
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
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.05); gap: 16px; flex-wrap: wrap;">
                <div class="panel-title" style="font-weight: 700; font-size: 15px; color: var(--color-text-default); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-user-group" style="color: var(--primary);"></i> Patients List
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div style="position: relative;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--color-text-muted); font-size: 12px; pointer-events: none;"></i>
                        <input 
                            type="text" 
                            id="patientSearch" 
                            placeholder="Search patients..."
                            oninput="loadPatients()"
                            style="padding-left: 36px !important; width: 220px;"
                        >
                    </div>
                    <button class="small-btn primary" onclick="openAddPatient()"><i class="fa-solid fa-plus"></i> Add Patient</button>
                </div>
            </div>

            <div class="table-wrap">
                <table class="patients-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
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
            <td colspan="7" class="empty-state">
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
                    ${escapeHtml(p.address || '-')}
                </td>

                <td>
                    <div class="actions-dropdown">
                        <button class="small-btn" onclick="toggleActionsMenu(event, this)">Actions <i class="fa-solid fa-chevron-down" style="font-size: 10px; margin-left: 4px;"></i></button>
                        <div class="actions-content">
                            <button onclick="openAddAppointment(${p.id}, '${escapeHtml(p.full_name).replace(/'/g, "\\'")}')"><i class="fa-regular fa-calendar" style="width: 18px;"></i> Add Appt</button>
                            ${currentUserRole === 'doctor' ? `<button onclick="openAddTreatment(${p.id}, '${escapeHtml(p.full_name).replace(/'/g, "\\\\'")}')"><i class="fa-solid fa-stethoscope" style="width: 18px;"></i> Add Treatment</button>` : ''}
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
                class="small-btn"
                ${i === page ? 'style="font-weight:bold; border-color:#111827;"' : ''}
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
    document.getElementById("p_address").value = "";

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
    document.getElementById("p_address").value = patient.address || "";

    document.getElementById("patientModal").style.display = "flex";
}
function closePatientModal() {
    document.getElementById("patientModal").style.display = "none";
}
function savePatient() {
    const name = document.getElementById("p_name").value.trim();
    const phone = document.getElementById("p_phone").value.trim();
    const address = document.getElementById("p_address").value.trim();

    if (!name) {
        alert("Name is required");
        return;
    }

    const formData = new FormData();
    formData.append("full_name", name);
    formData.append("phone", phone);
    formData.append("address", address);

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
    .then(async res => {
        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            data = { success: res.ok };
        }

        if (data.success) {
            closePatientModal();
            loadPatients();
            showToast(editingPatientId ? "Patient updated successfully" : "Patient added successfully");
        } else {
            showToast(data.message || data.error || (res.ok ? "Operation failed" : "Server Error (" + res.status + ")"), "error");
        }
    })
    .catch(err => {
        console.error('Save error:', err);
        showToast("Error: Network error or server issue", "error");
    });
}
function deletePatient(id) {
    customConfirm("Are you sure you want to delete this patient? This action cannot be undone.", () => {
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
                showToast("Patient deleted successfully");
            } else {
                showToast("Delete failed", "error");
            }
        });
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
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.05); gap: 16px; flex-wrap: wrap;">
                <div class="panel-title" style="font-weight: 700; font-size: 15px; color: var(--color-text-default); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-regular fa-calendar" style="color: var(--primary);"></i> Appointments List
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div style="position: relative;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--color-text-muted); font-size: 12px; pointer-events: none;"></i>
                        <input 
                            type="text" 
                            id="appointmentSearch" 
                            placeholder="Search appointments..."
                            oninput="loadAppointments()"
                            style="padding-left: 36px !important; width: 220px;"
                        >
                    </div>
                </div>
            </div>

            <div class="table-wrap">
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
    const limit = appointmentsPerPage;

    const tbody = document.getElementById("appointmentsTableBody");
    const paginationContainer = document.getElementById("appointmentsPagination");

    if (!tbody) {
        return; // Table not rendered yet, skip loading
    }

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
        `api/appointments.php?search=${encodeURIComponent(search)}&page=${page}&limit=${limit}`
    )
    .then(res => res.json())
    .then(response => {
        const appointments = response.data || (Array.isArray(response) ? response : []);
        const pager = response.pagination || {};

        if (!appointments.length) {

            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="empty-state">
                        No appointments found
                    </td>
                </tr>
            `;
            if (paginationContainer) paginationContainer.innerHTML = "";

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
                    <span class="status-badge status-${(a.status || 'scheduled').replace(/_/g, '-')}">
                        ${escapeHtml(a.status || 'scheduled')}
                    </span>
                </td>

                <td>

                    <button
                        class="small-btn"
                        onclick="event.stopPropagation(); editAppointment(${a.id})"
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

        /*
        |--------------------------------------------------------------------------
        | Render pagination
        |--------------------------------------------------------------------------
        */

        renderGenericPagination('appointmentsPagination', pager, loadAppointments);
    });
}

/* ================= ADD ================= */

function openAddAppointment(patientId = null, patientName = '') {

    editingAppointmentId = null;

    document.getElementById("appointmentModalTitle").textContent = "Add Appointment";

    const patientSelect = document.getElementById("a_patient_select");
    const patientNameDisplay = document.getElementById("a_patient_name_display");
    const patientIdHidden = document.getElementById("a_patient_id_for_api");

    // Clear previous state
    patientSelect.onchange = null;
    patientSelect.value = "";

    if (patientId) {
        // If patient is known, show label and hide dropdown
        patientSelect.style.display = "none";
        patientNameDisplay.style.display = "block";
        patientNameDisplay.textContent = patientName || "Loading...";
        patientIdHidden.value = patientId;
    } else {
        // If adding from a generic context, show dropdown
        patientSelect.style.display = "block";
        patientNameDisplay.style.display = "none";
        patientNameDisplay.textContent = "";
        patientIdHidden.value = "";
        patientSelect.onchange = function() {
            patientIdHidden.value = this.value;
        };
        loadPatientOptions();
    }

    // Set default date to today
    const today = new Date().toLocaleDateString('sv');
    document.getElementById("a_date").value = today;
    
    document.getElementById("a_time").value = "09:00"; // Default to 9 AM
    document.getElementById("a_notes").value = "";
    document.getElementById("a_status").value = "scheduled";

    // Set minimum date to today
    document.getElementById("a_date").min = today;

    document.getElementById("appointmentModal").style.display = "flex";
    
    initPickers();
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

    const patientSelect = document.getElementById("a_patient_select");
    const patientNameDisplay = document.getElementById("a_patient_name_display");
    const patientIdHidden = document.getElementById("a_patient_id_for_api");

    patientSelect.style.display = "none"; // Hide the select dropdown for editing
    patientNameDisplay.style.display = "block"; // Show the patient name label
    patientNameDisplay.textContent = appointment.full_name; // Set the patient's name
    patientIdHidden.value = appointment.patient_id; // Set the hidden patient ID for API submission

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
    const today = new Date().toLocaleDateString('sv');
    document.getElementById("a_date").min = today;

    // Remove onchange listener from select if it was set for add mode
    patientSelect.onchange = null;

    document.getElementById("appointmentModal").style.display = "flex";
}

/* ================= CLOSE ================= */

function closeAppointmentModal() {
    document.getElementById("appointmentModal").style.display = "none";

    // Reset patient selection display to default (dropdown visible, label hidden)
    const patientSelect = document.getElementById("a_patient_select");
    const patientNameDisplay = document.getElementById("a_patient_name_display");
    const patientIdHidden = document.getElementById("a_patient_id_for_api");

    patientSelect.style.display = "block"; // Default to showing the select
    patientNameDisplay.style.display = "none"; // Hide the label
    patientIdHidden.value = ""; // Clear hidden ID
}

/* ================= SAVE ================= */

function saveAppointment() {

    const patientId =
        document.getElementById("a_patient_id_for_api").value; // Get patient ID from the hidden input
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
    .then(async res => {
        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            data = { success: res.ok };
        }

        if (data.success) {
            closeAppointmentModal();

            // Refresh dashboard data if on dashboard
            if (document.getElementById('todayAppointmentsTable')) {
                loadDashboardStats();
                loadTodayAppointments();
            }

            // Refresh appointments data if on appointments page
            if (document.getElementById('appointmentsTableBody')) {
                loadAppointments();
            }

            showToast(editingAppointmentId ? "Appointment updated successfully" : "Appointment added successfully");
        } else {
            showToast("Error: " + (data.error || data.message || (res.ok ? "Operation failed" : "Server Error (" + res.status + ")")), "error");
        }

    })
    .catch(error => {
        console.error('Treatment save critical error:', error);
        // Check if the record was actually saved despite the fetch error
        showToast("Network issue detected. Please refresh to verify save.", "error");
    });
}

/* ================= DELETE ================= */

function deleteAppointment(id) {
    customConfirm("Do you want to delete this appointment?", () => {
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
                showToast("Appointment deleted successfully");
            } else {
                showToast("Delete failed", "error");
            }
        });
    });
}

/* ================= LOAD PATIENT OPTIONS ================= */

function loadPatientOptions(selectedId = "") {

fetch("api/patients.php?limit=1000")
.then(res => res.json())
.then(response => {
    const data = response.data || (Array.isArray(response) ? response : []);
    const select = document.getElementById("a_patient_select"); // Target the new ID

    // Ensure select exists before trying to populate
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
        // If a patientId was passed and selected, ensure the hidden input is also set
        if (selectedId && select.value === String(selectedId)) {
            document.getElementById("a_patient_id_for_api").value = selectedId;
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
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.05); gap: 16px; flex-wrap: wrap;">
                <div class="panel-title" style="font-weight: 700; font-size: 15px; color: var(--color-text-default); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-regular fa-clipboard" style="color: var(--primary);"></i> Treatments List
                </div>
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div style="position: relative;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--color-text-muted); font-size: 12px; pointer-events: none;"></i>
                        <input 
                            type="text" 
                            id="treatmentSearch" 
                            placeholder="Search treatments..."
                            oninput="loadTreatments()"
                            style="padding-left: 36px !important; width: 220px;"
                        >
                    </div>
                </div>
            </div>

            <div class="table-wrap">
                <table class="patients-table">

                    <thead>
                        <tr>
                            <th style="width: 15%;">Patient</th>
                            <th style="width: 10%;">Phone</th>
                            <th style="width: 10%;">Date</th>
                            <th style="width: 15%;">Treatment</th>
                            <th style="width: 20%;">Clinical Notes</th>
                            <th style="width: 10%;">Payment</th>
                            <th style="width: 10%;">Status</th>
                            <th style="width: 10%; min-width: 130px; text-align: center;">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="treatmentsTableBody">
                        <tr>
                            <td colspan="8">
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
    const limit = treatmentsPerPage;

    const tbody = document.getElementById("treatmentsTableBody");
    const pagination = document.getElementById("treatmentsPagination");

    if (!tbody) {
        return; // Table not rendered yet, skip loading
    }

    const search =
        document.getElementById("treatmentSearch")?.value || "";

    tbody.innerHTML = `
        <tr>
            <td colspan="8" class="empty-state">
                Loading...
            </td>
        </tr>
    `;

    fetch(
        `api/treatments.php?search=${encodeURIComponent(search)}&page=${page}&limit=${limit}`
    )
    .then(res => res.json())
    .then(response => {
        const treatments = response.data || (Array.isArray(response) ? response : []);
        const pager = response.pagination || {};

        if (!treatments.length) {

            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-state">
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
                    ${escapeHtml(t.patient_name)}
                </td>
                 <td>
                    ${escapeHtml(t.phone || '-')}
                </td>

                <td>
                    ${formatDate(t.treatment_date)}
                </td>

                <td>
                    ${escapeHtml(t.title || '-')}
                </td>

                <td>
                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; font-size: 0.9em; line-height: 1.4; color: var(--muted);" title="${escapeHtml(t.clinical_notes || '')}">
                        ${escapeHtml((t.clinical_notes || '').trim().split('\n')[0] || '-')}${(t.clinical_notes || '').trim().split('\n').length > 1 ? '...' : ''}
                    </div>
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
                    <div style="display: flex; gap: 6px; justify-content: center; align-items: center; white-space: nowrap;">
                        <button
                            class="small-btn"
                            onclick="event.stopPropagation(); editTreatment(${t.id})"
                            style="margin: 0;"
                        >
                            Edit
                        </button>
                        <button
                            class="small-btn"
                            onclick="event.stopPropagation(); deleteTreatment(${t.id})"
                            style="margin: 0; color: #dc2626; border-color: #fecaca;"
                        >
                            Delete
                        </button>
                    </div>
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

function openAddTreatment(patientId = null, patientName = '') {
    editingTreatmentId = null;
    
    const patientSelect = document.getElementById("t_patient_select");
    const patientNameDisplay = document.getElementById("t_patient_name_display");
    const patientIdHidden = document.getElementById("t_patient_id_for_api");

    // Clear previous state
    patientSelect.onchange = null;
    patientSelect.value = "";

    if (patientId) {
        // If patient is known, show label and hide dropdown
        patientSelect.style.display = "none";
        patientNameDisplay.style.display = "block";
        patientNameDisplay.textContent = patientName || "Loading...";
        patientIdHidden.value = patientId;
        document.getElementById("treatmentModalTitle").textContent = `Add Treatment for ${patientName}`;
    } else {
        // If adding from a generic context, show dropdown
        patientSelect.style.display = "block";
        patientNameDisplay.style.display = "none";
        patientNameDisplay.textContent = "";
        patientIdHidden.value = "";
        document.getElementById("treatmentModalTitle").textContent = "Add Treatment";
        patientSelect.onchange = function() {
            patientIdHidden.value = this.value;
            const selectedText = this.options[this.selectedIndex].text;
            document.getElementById("treatmentModalTitle").textContent = this.value ? `Add Treatment for ${selectedText}` : "Add Treatment";
        };
        loadPatientsDropdown();
    }

    document.getElementById("t_title").value = "";
    document.getElementById("t_clinical_notes").value = "";
    document.getElementById("t_amount").value = "";
    document.getElementById("t_amount_paid").value = "";
    document.getElementById("t_amount_pending").value = "";
    document.getElementById("t_payment_status").value = "pending";
    document.getElementById("t_followup").value = "";

    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    document.getElementById("t_date").value = `${yyyy}-${mm}-${dd}`;

    // Fetch and cache services list
    fetch('api/get_services.php')
        .then(res => res.json())
        .then(services => {
            servicesList = services;
            const container = document.getElementById("treatmentItemsContainer");
            if (container) container.innerHTML = "";
            addTreatmentRow();
        })
        .catch(err => {
            console.error('Error fetching services:', err);
            const container = document.getElementById("treatmentItemsContainer");
            if (container) container.innerHTML = "";
            addTreatmentRow();
        });

    document.getElementById("treatmentModal").style.display = "flex";
    
    initPickers();
}

function editTreatment(treatmentData) {
    let treatmentId;
    let treatment;

    if (typeof treatmentData === 'number' || typeof treatmentData === 'string') {
        treatmentId = treatmentData;
    } else {
        treatment = treatmentData;
        treatmentId = treatment.id;
    }

    if (treatment) {
        populateTreatmentForm(treatment);
    } else {
        fetch('api/get_treatment.php?id=' + treatmentId)
            .then(res => res.json())
            .then(fetchedTreatment => {
                populateTreatmentForm(fetchedTreatment);
            })
            .catch(err => {
                console.error('Error fetching treatment:', err);
                showToast('Error loading treatment data', 'error');
            });
    }
}

function populateTreatmentForm(treatment) {
    editingTreatmentId = treatment.id;
    document.getElementById("treatmentModalTitle").textContent = `Edit Treatment for ${treatment.patient_name}`;

    const patientSelect = document.getElementById("t_patient_select");
    const patientNameDisplay = document.getElementById("t_patient_name_display");
    const patientIdHidden = document.getElementById("t_patient_id_for_api");

    patientSelect.style.display = "none";
    patientNameDisplay.style.display = "block";
    patientNameDisplay.textContent = treatment.patient_name;
    patientIdHidden.value = treatment.patient_id;

    patientSelect.onchange = null;
    document.getElementById("t_title").value = treatment.title || "";
    document.getElementById("t_clinical_notes").value = treatment.clinical_notes || "";
    document.getElementById("t_amount").value = treatment.amount || "";
    document.getElementById("t_amount_paid").value = treatment.amount_paid || "";

    // Calculate pending amount
    const total = parseFloat(treatment.amount) || 0;
    const paid = parseFloat(treatment.amount_paid) || 0;
    const pending = Math.max(0, total - paid);
    document.getElementById("t_amount_pending").value = pending.toFixed(2);

    document.getElementById("t_payment_status").value = treatment.payment_status || "pending";
    document.getElementById("t_followup").value = treatment.next_followup_date || "";

    const tDate = treatment.treatment_date ? treatment.treatment_date.split(' ')[0] : '';
    document.getElementById("t_date").value = tDate;

    // Fetch and cache services list, and populate saved line items
    fetch('api/get_services.php')
        .then(res => res.json())
        .then(services => {
            servicesList = services;
            const container = document.getElementById("treatmentItemsContainer");
            if (container) container.innerHTML = "";
            
            if (treatment.items && treatment.items.length > 0) {
                treatment.items.forEach(item => {
                    addTreatmentRow(item.service_id, item.quantity, item.price_charged);
                });
            } else {
                addTreatmentRow();
            }
        })
        .catch(err => {
            console.error('Error fetching services for populate:', err);
            const container = document.getElementById("treatmentItemsContainer");
            if (container) container.innerHTML = "";
            addTreatmentRow();
        });

    document.getElementById("treatmentModal").style.display = "flex";
    initPickers();
}

function closeTreatmentModal() {

    document.getElementById("treatmentModal").style.display = "none";
}

function saveTreatment() {

    const patient_id =
        document.getElementById("t_patient_id_for_api").value;

    const title =
        document.getElementById("t_title").value.trim();

    const clinical_notes =
        document.getElementById("t_clinical_notes").value.trim();

    const amount =
        document.getElementById("t_amount").value.trim() || "0";

    const amount_paid =
        document.getElementById("t_amount_paid").value.trim() || "0";

    const payment_status =
        document.getElementById("t_payment_status").value;

    const next_followup_date =
        document.getElementById("t_followup").value;

    const treatment_date =
        document.getElementById("t_date").value;

    // Collect treatment items
    const items = [];
    document.querySelectorAll(".treatment-item-row").forEach(row => {
        const service_id = row.querySelector(".t-item-service").value;
        const quantity = parseInt(row.querySelector(".t-item-qty").value) || 0;
        const price_charged = parseFloat(row.querySelector(".t-item-price").value) || 0;
        if (service_id) {
            items.push({
                service_id: service_id,
                quantity: quantity,
                price_charged: price_charged
            });
        }
    });

    if (!patient_id || !title) {

        showToast("Patient and title are required", "error");

        return;
    }

    const formData = new FormData();

    formData.append("patient_id", patient_id);
    formData.append("title", title);
    formData.append("clinical_notes", clinical_notes);
    formData.append("amount", amount);
    formData.append("amount_paid", amount_paid);
    formData.append("payment_status", payment_status);
    formData.append("next_followup_date", next_followup_date);
    formData.append("treatment_date", treatment_date);
    formData.append("items", JSON.stringify(items));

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
    .then(async res => {
        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            data = { success: res.ok };
        }

        if (data.success) {
            closeTreatmentModal();

            // Refresh dashboard stats (handles its own existence check)
            if (document.getElementById('todayAppointmentsTable')) {
                loadDashboardStats();
            }

            // Refresh other data sets only if their tables are currently on screen
            loadAppointments();
            loadTreatments();
            
            showToast(editingTreatmentId ? "Treatment updated successfully" : "Treatment added successfully");
        } else {
            showToast(data.message || data.error || (res.ok ? "Operation failed" : "Server Error (" + res.status + ")"), "error");
        }

    })
    .catch(err => {
        console.error('Save error:', err);
        showToast("Error: Network error or server issue", "error");
    });
}

function deleteTreatment(id) {
    customConfirm("Delete this treatment record?", () => {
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
                showToast("Treatment deleted");
            } else {
                showToast("Delete failed", "error");
            }
        });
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
            <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.05); gap: 16px; flex-wrap: wrap;">
                <div class="panel-title" style="font-weight: 700; font-size: 15px; color: var(--color-text-default); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-regular fa-id-badge" style="color: var(--primary);"></i> Users List
                </div>
                <button class="small-btn primary" onclick="openAddUserModal()">
                    <i class="fa-solid fa-plus"></i> Add User
                </button>
            </div>

            <div class="table-wrap">
                <table class="patients-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <tr>
                            <td colspan="5" class="empty-state">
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
                        <td colspan="5" class="empty-state">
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
                    <td>
                        <span class="status-badge status-${(u.role || 'doctor').replace('_', '-')}" style="text-transform: capitalize;">
                            ${escapeHtml(u.role === 'front_office' ? 'Front Office' : (u.role || 'Doctor'))}
                        </span>
                    </td>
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
                    <td colspan="5" class="empty-state">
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
    document.getElementById("u_role").value = "doctor";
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
                document.getElementById("u_role").value = user.role || "doctor";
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

    const role = document.getElementById("u_role").value;

    const formData = new FormData();
    formData.append("first_name", firstName);
    formData.append("last_name", lastName);
    formData.append("email", email);
    formData.append("role", role);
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
    .then(async res => {
        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            data = { success: res.ok };
        }

        if (data.success) {
            closeUserModal();
            loadUsers();
            showToast(editingUserId ? "User updated successfully" : "User added successfully");
        } else {
            showToast(data.message || (res.ok ? "Operation failed" : "Server Error (" + res.status + ")"), "error");
        }
    })
    .catch(err => {
        console.error('Save error:', err);
        showToast("Error: Network error or server issue", "error");
    });
}

function deleteUser(id) {
    customConfirm("Delete this user account?", () => {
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
                showToast("User deleted");
            } else {
                showToast(res.message || "Delete failed", "error");
            }
        });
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
                        <button onclick="saveWhatsAppSettings()" class="small-btn" style="padding: 10px 20px; height: 42px;">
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
        </br>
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

/* ================= REPORTS ================= */

function renderReports() {
    const contentArea = document.getElementById("contentArea");
    if (!contentArea) return;

    loadChartJS().then(() => {
        contentArea.innerHTML = `
            <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <div>
                    <h2>Clinic Reports & Analytics</h2>
                    <p class="dashboard-subtitle">Financial performance, treatment trends, and patient demographics</p>
                </div>
                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                    <label for="reportsFilterTypeSelect" style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Filter By:</label>
                    <select id="reportsFilterTypeSelect" onchange="handleReportsFilterTypeChange(this.value)" style="padding: 8px 16px; font-size: 13px; border-radius: 8px; font-weight: 500;">
                        <option value="year" ${reportFilterType === 'year' ? 'selected' : ''}>Yearly</option>
                        <option value="month" ${reportFilterType === 'month' ? 'selected' : ''}>Monthly</option>
                        <option value="range" ${reportFilterType === 'range' ? 'selected' : ''}>Date Range</option>
                    </select>
                    
                    <div id="reportsYearContainer" style="display: ${reportFilterType === 'year' ? 'flex' : 'none'}; gap: 12px; align-items: center;">
                        <select id="reportsYearSelect" onchange="changeReportsYear(this.value)" style="padding: 8px 16px; font-size: 13px; border-radius: 8px; font-weight: 500;">
                            <option value="2026" ${currentReportYear == 2026 ? 'selected' : ''}>2026</option>
                            <option value="2025" ${currentReportYear == 2025 ? 'selected' : ''}>2025</option>
                            <option value="2024" ${currentReportYear == 2024 ? 'selected' : ''}>2024</option>
                        </select>
                    </div>
                    
                    <div id="reportsMonthContainer" style="display: ${reportFilterType === 'month' ? 'flex' : 'none'}; gap: 12px; align-items: center;">
                        <select id="reportsMonthSelect" onchange="changeReportsMonth(this.value)" style="padding: 8px 16px; font-size: 13px; border-radius: 8px; font-weight: 500;">
                            <option value="1" ${currentReportMonth == 1 ? 'selected' : ''}>January</option>
                            <option value="2" ${currentReportMonth == 2 ? 'selected' : ''}>February</option>
                            <option value="3" ${currentReportMonth == 3 ? 'selected' : ''}>March</option>
                            <option value="4" ${currentReportMonth == 4 ? 'selected' : ''}>April</option>
                            <option value="5" ${currentReportMonth == 5 ? 'selected' : ''}>May</option>
                            <option value="6" ${currentReportMonth == 6 ? 'selected' : ''}>June</option>
                            <option value="7" ${currentReportMonth == 7 ? 'selected' : ''}>July</option>
                            <option value="8" ${currentReportMonth == 8 ? 'selected' : ''}>August</option>
                            <option value="9" ${currentReportMonth == 9 ? 'selected' : ''}>September</option>
                            <option value="10" ${currentReportMonth == 10 ? 'selected' : ''}>October</option>
                            <option value="11" ${currentReportMonth == 11 ? 'selected' : ''}>November</option>
                            <option value="12" ${currentReportMonth == 12 ? 'selected' : ''}>December</option>
                        </select>
                        <select id="reportsMonthYearSelect" onchange="changeReportsYear(this.value)" style="padding: 8px 16px; font-size: 13px; border-radius: 8px; font-weight: 500;">
                            <option value="2026" ${currentReportYear == 2026 ? 'selected' : ''}>2026</option>
                            <option value="2025" ${currentReportYear == 2025 ? 'selected' : ''}>2025</option>
                            <option value="2024" ${currentReportYear == 2024 ? 'selected' : ''}>2024</option>
                        </select>
                    </div>

                    <div id="reportsRangeContainer" style="display: ${reportFilterType === 'range' ? 'flex' : 'none'}; gap: 8px; align-items: center;">
                        <input type="date" id="reportsStartDate" value="${currentReportStartDate}" onchange="changeReportsStartDate(this.value)" style="padding: 8px 12px; font-size: 13px; border-radius: 8px; border: 1px solid #ddd; height: 35px;">
                        <span style="font-size: 12px; font-weight: 500; color: var(--text-secondary);">to</span>
                        <input type="date" id="reportsEndDate" value="${currentReportEndDate}" onchange="changeReportsEndDate(this.value)" style="padding: 8px 12px; font-size: 13px; border-radius: 8px; border: 1px solid #ddd; height: 35px;">
                    </div>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="reports-kpi-grid" id="reportsKpiGrid">
                <div class="reports-card">
                    <div class="reports-card-icon" style="background: rgba(37, 99, 235, 0.1); color: #2563eb;">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div class="reports-card-info">
                        <div class="reports-card-label">Total Billings</div>
                        <div class="reports-card-value" id="kpiBilled">₹0.00</div>
                    </div>
                </div>
                <div class="reports-card">
                    <div class="reports-card-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div class="reports-card-info">
                        <div class="reports-card-label">Total Collected</div>
                        <div class="reports-card-value" id="kpiCollected">₹0.00</div>
                    </div>
                </div>
                <div class="reports-card">
                    <div class="reports-card-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="reports-card-info">
                        <div class="reports-card-label">Outstanding Payments</div>
                        <div class="reports-card-value" id="kpiPending">₹0.00</div>
                    </div>
                </div>
                <div class="reports-card">
                    <div class="reports-card-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="reports-card-info">
                        <div class="reports-card-label">Conversion Rate</div>
                        <div class="reports-card-value" id="kpiConversion">0%</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="reports-tabs-container">
                <button class="reports-tab-btn active" id="btnTabFinancial" onclick="switchReportsTab('financial')">
                    <i class="fa-solid fa-coins" style="margin-right: 6px;"></i>Financials
                </button>
                <button class="reports-tab-btn" id="btnTabTreatments" onclick="switchReportsTab('treatments')">
                    <i class="fa-solid fa-stethoscope" style="margin-right: 6px;"></i>Treatments
                </button>
                <button class="reports-tab-btn" id="btnTabPatients" onclick="switchReportsTab('patients')">
                    <i class="fa-solid fa-users" style="margin-right: 6px;"></i>Patients & Appts
                </button>
            </div>

            <!-- Tab Content Panels -->
            <!-- FINANCIAL TAB -->
            <div id="panelFinancial" class="reports-tab-panel">
                <div class="reports-grid-2">
                    <div class="reports-chart-panel">
                        <div class="reports-chart-title">
                            <span><i class="fa-solid fa-chart-bar" style="color: #2563eb; margin-right: 8px;"></i>Monthly Billings vs Collections</span>
                        </div>
                        <div style="height: 300px; position: relative;">
                            <canvas id="chartFinancialTrend"></canvas>
                        </div>
                    </div>
                    <div class="reports-chart-panel" style="display: flex; flex-direction: column;">
                        <div class="reports-chart-title">
                            <span><i class="fa-solid fa-user-clock" style="color: #f59e0b; margin-right: 8px;"></i>Outstanding Payments List</span>
                        </div>
                        <div style="flex: 1; overflow-y: auto; max-height: 300px;">
                            <table class="patients-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Patient</th>
                                        <th>Treatment</th>
                                        <th>Outstanding</th>
                                        <th>Remind</th>
                                    </tr>
                                </thead>
                                <tbody id="reportsOutstandingTableBody">
                                    <tr><td colspan="4" style="text-align: center; color: #6b7280; padding: 20px;">Loading outstanding list...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TREATMENTS TAB -->
            <div id="panelTreatments" class="reports-tab-panel" style="display: none;">
                <div class="reports-grid-2">
                    <div class="reports-chart-panel">
                        <div class="reports-chart-title">
                            <span><i class="fa-solid fa-chart-pie" style="color: #8b5cf6; margin-right: 8px;"></i>Revenue Share by Treatment Type</span>
                        </div>
                        <div style="height: 300px; position: relative;">
                            <canvas id="chartTreatmentsRevenue"></canvas>
                        </div>
                    </div>
                    <div class="reports-chart-panel">
                        <div class="reports-chart-title">
                            <span><i class="fa-solid fa-list-ol" style="color: #2563eb; margin-right: 8px;"></i>Top Treatments Performance</span>
                        </div>
                        <div style="overflow-x: auto;">
                            <table class="patients-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Count</th>
                                        <th>Total Revenue</th>
                                        <th>Avg Cost</th>
                                    </tr>
                                </thead>
                                <tbody id="reportsTreatmentsTableBody">
                                    <tr><td colspan="4" style="text-align: center; color: #6b7280; padding: 20px;">Loading treatments...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PATIENTS TAB -->
            <div id="panelPatients" class="reports-tab-panel" style="display: none;">
                <div class="reports-grid-2">
                    <div class="reports-chart-panel">
                        <div class="reports-chart-title">
                            <span><i class="fa-solid fa-user-plus" style="color: #10b981; margin-right: 8px;"></i>New Patient Registrations</span>
                        </div>
                        <div style="height: 300px; position: relative;">
                            <canvas id="chartPatientGrowth"></canvas>
                        </div>
                    </div>
                    <div class="reports-chart-panel" style="display: flex; flex-direction: column;">
                        <div class="reports-chart-title">
                            <span><i class="fa-solid fa-calendar-check" style="color: #6366f1; margin-right: 8px;"></i>Appointment Status Summary</span>
                        </div>
                        <div style="flex: 1; display: flex; flex-direction: column; justify-content: center; gap: 16px; padding: 20px;">
                            <div id="reportsAppointmentStatsList" style="display: flex; flex-direction: column; gap: 12px;">
                                <!-- Dynamically filled appointment metrics -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        loadReportsData();
    });
}

function loadChartJS() {
    return new Promise((resolve) => {
        if (window.Chart) {
            resolve();
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        script.onload = () => resolve();
        document.head.appendChild(script);
    });
}

function handleReportsFilterTypeChange(type) {
    reportFilterType = type;
    document.getElementById('reportsYearContainer').style.display = (type === 'year') ? 'flex' : 'none';
    document.getElementById('reportsMonthContainer').style.display = (type === 'month') ? 'flex' : 'none';
    document.getElementById('reportsRangeContainer').style.display = (type === 'range') ? 'flex' : 'none';
    loadReportsData();
}

function changeReportsYear(year) {
    currentReportYear = year;
    const mySelect = document.getElementById('reportsMonthYearSelect');
    if (mySelect) mySelect.value = year;
    const ySelect = document.getElementById('reportsYearSelect');
    if (ySelect) ySelect.value = year;
    loadReportsData();
}

function changeReportsMonth(month) {
    currentReportMonth = month;
    loadReportsData();
}

function changeReportsStartDate(date) {
    currentReportStartDate = date;
    if (currentReportEndDate) {
        loadReportsData();
    }
}

function changeReportsEndDate(date) {
    currentReportEndDate = date;
    if (currentReportStartDate) {
        loadReportsData();
    }
}

function getReportsFilterLabel() {
    if (reportFilterType === 'year') {
        return currentReportYear;
    } else if (reportFilterType === 'month') {
        const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        return monthNames[currentReportMonth - 1] + " " + currentReportYear;
    } else if (reportFilterType === 'range') {
        return `${currentReportStartDate} to ${currentReportEndDate}`;
    }
    return '';
}

function switchReportsTab(tabName) {
    document.querySelectorAll('.reports-tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.reports-tab-panel').forEach(panel => panel.style.display = 'none');

    if (tabName === 'financial') {
        document.getElementById('btnTabFinancial').classList.add('active');
        document.getElementById('panelFinancial').style.display = 'block';
    } else if (tabName === 'treatments') {
        document.getElementById('btnTabTreatments').classList.add('active');
        document.getElementById('panelTreatments').style.display = 'block';
    } else if (tabName === 'patients') {
        document.getElementById('btnTabPatients').classList.add('active');
        document.getElementById('panelPatients').style.display = 'block';
    }
}

function loadReportsData() {
    // Destroy previous charts to avoid overlapping issues when loading new data/years
    if (reportsCharts.chart1) { reportsCharts.chart1.destroy(); reportsCharts.chart1 = null; }
    if (reportsCharts.chart2) { reportsCharts.chart2.destroy(); reportsCharts.chart2 = null; }
    if (reportsCharts.chart3) { reportsCharts.chart3.destroy(); reportsCharts.chart3 = null; }

    let url = `api/reports_data.php?filter_type=${reportFilterType}`;
    if (reportFilterType === 'year') {
        url += `&year=${currentReportYear}`;
    } else if (reportFilterType === 'month') {
        url += `&year=${currentReportYear}&month=${currentReportMonth}`;
    } else if (reportFilterType === 'range') {
        url += `&start_date=${currentReportStartDate}&end_date=${currentReportEndDate}`;
    }

    fetch(url)
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                alert('Error loading reports: ' + data.error);
                return;
            }

            // 1. KPI metrics
            document.getElementById('kpiBilled').textContent = '₹' + data.financials.total_billed.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('kpiCollected').textContent = '₹' + data.financials.total_collected.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            document.getElementById('kpiPending').textContent = '₹' + data.financials.total_pending.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            // Calculate appointment conversion rate
            let completedAppts = 0;
            let totalAppts = 0;
            if (data.appointments && data.appointments.length > 0) {
                data.appointments.forEach(a => {
                    totalAppts += a.count;
                    if (a.status === 'completed' || a.status === 'confirmed') {
                        completedAppts += a.count;
                    }
                });
            }
            const conversionRate = totalAppts > 0 ? Math.round((completedAppts / totalAppts) * 100) : 0;
            document.getElementById('kpiConversion').textContent = conversionRate + '%';

            // 2. Render Outstanding Payments list
            const outstandingBody = document.getElementById('reportsOutstandingTableBody');
            if (data.pending_payments && data.pending_payments.length > 0) {
                outstandingBody.innerHTML = data.pending_payments.map(p => `
                    <tr>
                        <td style="font-weight: 600;">${escapeHtml(p.patient_name)}</td>
                        <td>${escapeHtml(p.treatment_title)}</td>
                        <td style="color: #dc2626; font-weight: 600;">₹${p.pending_amount.toFixed(2)}</td>
                        <td>
                            <a href="https://wa.me/91${p.phone}?text=${encodeURIComponent('Hello ' + p.patient_name + ', this is a friendly reminder from our clinic regarding an outstanding balance of ₹' + p.pending_amount.toFixed(2) + ' for your ' + p.treatment_title + ' treatment. Kindly settle it at your earliest convenience.')}" 
                               target="_blank" 
                               class="small-btn" 
                               style="color: #25d366 !important; border-color: #25d366 !important; font-size: 11px; padding: 4px 8px; display: inline-flex; align-items: center; gap: 4px; text-decoration: none; border-radius: 8px;">
                                <i class="fa-brands fa-whatsapp"></i> Remind
                            </a>
                        </td>
                    </tr>
                `).join('');
            } else {
                outstandingBody.innerHTML = `<tr><td colspan="4" style="text-align: center; color: #10b981; font-weight: 600; padding: 20px;">No outstanding payments!</td></tr>`;
            }

            // 3. Render Popular Treatments list
            const treatmentsBody = document.getElementById('reportsTreatmentsTableBody');
            if (data.treatments && data.treatments.length > 0) {
                treatmentsBody.innerHTML = data.treatments.map(t => `
                    <tr>
                        <td style="font-weight: 600;">${escapeHtml(t.title)}</td>
                        <td>${t.count}</td>
                        <td>₹${t.total_revenue.toFixed(2)}</td>
                        <td>₹${t.avg_cost.toFixed(2)}</td>
                    </tr>
                `).join('');
            } else {
                treatmentsBody.innerHTML = `<tr><td colspan="4" style="text-align: center; color: #6b7280; padding: 20px;">No treatments recorded in ${getReportsFilterLabel()}</td></tr>`;
            }

            // 4. Render Appointments summary list
            const apptsList = document.getElementById('reportsAppointmentStatsList');
            const statusLabels = {
                'scheduled': 'Scheduled',
                'confirmed': 'Confirmed',
                'completed': 'Completed',
                'cancelled': 'Cancelled',
                'no_show': 'No Show'
            };
            const statusColors = {
                'scheduled': '#3b82f6',
                'confirmed': '#10b981',
                'completed': '#059669',
                'cancelled': '#ef4444',
                'no_show': '#f59e0b'
            };
            
            if (data.appointments && data.appointments.length > 0) {
                let html = '<div style="font-weight: 600; font-size: 13px; margin-bottom: 8px;">Total Appointments: ' + totalAppts + '</div>';
                data.appointments.forEach(a => {
                    const percent = totalAppts > 0 ? Math.round((a.count / totalAppts) * 100) : 0;
                    html += `
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 500; margin-bottom: 4px;">
                                <span>${statusLabels[a.status] || a.status} (${a.count})</span>
                                <span>${percent}%</span>
                            </div>
                            <div style="width: 100%; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                                <div style="width: ${percent}%; height: 100%; background: ${statusColors[a.status] || '#9ca3af'}; border-radius: 4px;"></div>
                            </div>
                        </div>
                    `;
                });
                apptsList.innerHTML = html;
            } else {
                apptsList.innerHTML = `<div style="text-align: center; color: #6b7280;">No appointments recorded in ${getReportsFilterLabel()}</div>`;
            }

            // 5. Render Charts
            // Chart 1: Financial Monthly Trend (Billed vs Collected)
            const trendLabels = data.monthly_trend.labels;
            const billedData = data.monthly_trend.billed;
            const collectedData = data.monthly_trend.collected;

            const ctx1 = document.getElementById('chartFinancialTrend').getContext('2d');
            reportsCharts.chart1 = new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: trendLabels,
                    datasets: [
                        {
                            label: 'Billed',
                            data: billedData,
                            backgroundColor: 'rgba(37, 99, 235, 0.7)',
                            borderColor: '#2563eb',
                            borderWidth: 1
                        },
                        {
                            label: 'Collected',
                            data: collectedData,
                            backgroundColor: 'rgba(16, 185, 129, 0.7)',
                            borderColor: '#10b981',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return '₹' + value; }
                            }
                        }
                    }
                }
            });

            // Chart 2: Popular Treatments Share (Pie/Doughnut)
            if (data.treatments && data.treatments.length > 0) {
                const ctx2 = document.getElementById('chartTreatmentsRevenue').getContext('2d');
                const tLabels = data.treatments.map(t => t.title);
                const tRevenue = data.treatments.map(t => t.total_revenue);
                
                reportsCharts.chart2 = new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: tLabels,
                        datasets: [{
                            data: tRevenue,
                            backgroundColor: [
                                '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', 
                                '#06b6d4', '#6366f1', '#14b8a6', '#f43f5e', '#10b981'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { boxWidth: 12, font: { size: 10 } }
                            }
                        }
                    }
                });
            }

            // Chart 3: Patient Growth (Line chart)
            const ctx3 = document.getElementById('chartPatientGrowth').getContext('2d');
            reportsCharts.chart3 = new Chart(ctx3, {
                type: 'line',
                data: {
                    labels: data.patient_growth.labels,
                    datasets: [{
                        label: 'New Patients',
                        data: data.patient_growth.counts,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
        })
        .catch(err => {
            console.error('Error fetching reports data:', err);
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

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    if (!toast) return;
    
    // Choose icon based on type
    const icon = type === 'error' 
        ? '<i class="fa-solid fa-circle-exclamation" style="color: #ef4444;"></i>' 
        : '<i class="fa-solid fa-circle-check" style="color: #22c55e;"></i>';

    toast.innerHTML = `${icon} <span>${message}</span>`;
    toast.style.borderLeft = type === 'error' ? '4px solid #ef4444' : '4px solid #22c55e';

    toast.classList.add('active');

    setTimeout(() => {
        toast.classList.remove('active');
    }, 3000);
}

function loadPatientsDropdown(selectedId = null) {
    fetch("api/patients.php?limit=1000")
    .then(res => res.json())
    .then(response => {
        const patients = response.data || [];
        const select = document.getElementById("t_patient_select");

        if (!select) return;

        select.innerHTML = `<option value="">Select Patient</option>`;

        patients.forEach(p => {
            const option = document.createElement("option");
            option.value = p.id;
            option.textContent = p.full_name;

            if (String(selectedId) === String(p.id)) {
                option.selected = true;
                document.getElementById("t_patient_id_for_api").value = p.id;
            }

            select.appendChild(option);
        });
    });
}

function renderGenericPagination(containerId, pager, loadFunc) {
    const container = document.getElementById(containerId);
    if (!container || !pager || pager.total_pages <= 1) {
        if (container) container.innerHTML = "";
        return;
    }

    const page = parseInt(pager.page) || 1;
    const total_pages = parseInt(pager.total_pages) || 1;

    let html = `<div style="display:flex; gap:6px; margin-top:15px; flex-wrap:wrap; justify-content: center;">`;

    html += `
        <button class="small-btn" ${page <= 1 ? 'disabled' : ''} onclick="${loadFunc.name}(${page - 1})">
            Prev
        </button>
    `;

    const start = Math.max(1, page - 2);
    const end = Math.min(total_pages, page + 2);

    if (start > 1) html += `<span style="padding: 6px;">...</span>`;

    for (let i = start; i <= end; i++) {
        html += `
            <button class="small-btn" ${i === page ? 'style="font-weight:bold; border-color:#111827;"' : ''} onclick="${loadFunc.name}(${i})">
                ${i}
            </button>
        `;
    }

    if (end < total_pages) html += `<span style="padding: 6px;">...</span>`;

    html += `
        <button class="small-btn" ${page >= total_pages ? 'disabled' : ''} onclick="${loadFunc.name}(${page + 1})">
            Next
        </button>
    `;

    html += `</div>`;
    container.innerHTML = html;
}

function toggleActionsMenu(event, btn) {
    event.stopPropagation();
    const dropdown = btn.closest('.actions-dropdown');
    
    // Close all other menus
    document.querySelectorAll('.actions-dropdown.active').forEach(openDropdown => {
        if (openDropdown !== dropdown) {
            openDropdown.classList.remove('active');
        }
    });

    dropdown.classList.toggle('active');
}

window.addEventListener('click', () => {
    document.querySelectorAll('.actions-dropdown.active').forEach(dropdown => {
        dropdown.classList.remove('active');
    });
});

// --- SERVICES & TREATMENT LINE ITEMS CODE ---
function renderServices() {
    const contentArea = document.getElementById("contentArea");
    if (!contentArea) return;

    contentArea.innerHTML = `
        <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h2>Treatment Settings</h2>
                <p class="dashboard-subtitle">Configure procedures and standard pricing for your catalog</p>
            </div>
            <button class="small-btn primary" onclick="openAddService()"><i class="fa-solid fa-plus"></i> Add Procedure</button>
        </div>

        <div class="panel">
            <div class="panel-header" style="padding: 16px 20px; border-bottom: 1px solid rgba(0, 0, 0, 0.05);">
                <div class="panel-title" style="font-weight: 700; font-size: 15px; color: var(--color-text-default); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-list-check" style="color: var(--primary);"></i> Procedures Catalog
                </div>
            </div>

            <div class="table-wrap">
                <table class="patients-table">
                    <thead>
                        <tr>
                            <th>Procedure Name</th>
                            <th>Standard Cost</th>
                            <th style="width: 180px; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="servicesTableBody">
                        <tr><td colspan="3" style="text-align: center; color: var(--color-text-muted); padding: 20px;">Loading procedures...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    `;

    loadServicesList();
}

function loadServicesList() {
    fetch('api/get_services.php')
        .then(res => res.json())
        .then(data => {
            servicesList = data;
            const tbody = document.getElementById("servicesTableBody");
            if (!tbody) return;

            if (!data.length) {
                tbody.innerHTML = `<tr><td colspan="3" style="text-align: center; color: var(--color-text-muted); padding: 20px;">No procedures configured. Click "Add Procedure" to start.</td></tr>`;
                return;
            }

            tbody.innerHTML = data.map(s => `
                <tr>
                    <td style="font-weight: 600;">${escapeHtml(s.name)}</td>
                    <td>₹${parseFloat(s.price).toFixed(2)}</td>
                    <td>
                        <div style="display: flex; gap: 6px; justify-content: center; align-items: center; white-space: nowrap;">
                            <button class="small-btn" onclick="openEditService(${s.id}, '${escapeHtml(s.name).replace(/'/g, "\\'")}', ${s.price})" style="margin: 0;">Edit</button>
                            <button class="small-btn" style="color: #dc2626; border-color: #fecaca; margin: 0;" onclick="deleteService(${s.id})">Delete</button>
                        </div>
                    </td>
                </tr>
            `).join('');
        })
        .catch(err => {
            console.error('Error loading services:', err);
            const tbody = document.getElementById("servicesTableBody");
            if (tbody) {
                tbody.innerHTML = `<tr><td colspan="3" style="text-align: center; color: #dc2626; padding: 20px;">Error loading procedures catalog.</td></tr>`;
            }
        });
}

let editingServiceId = null;
function openAddService() {
    editingServiceId = null;
    document.getElementById("serviceModalTitle").textContent = "Add Procedure";
    document.getElementById("s_name").value = "";
    document.getElementById("s_price").value = "";
    document.getElementById("serviceModal").style.display = "flex";
}

function openEditService(id, name, price) {
    editingServiceId = id;
    document.getElementById("serviceModalTitle").textContent = "Edit Procedure";
    document.getElementById("s_name").value = name;
    document.getElementById("s_price").value = price;
    document.getElementById("serviceModal").style.display = "flex";
}

function closeServiceModal() {
    document.getElementById("serviceModal").style.display = "none";
}

function saveService() {
    const name = document.getElementById("s_name").value.trim();
    const price = document.getElementById("s_price").value.trim();

    if (!name) {
        showToast("Procedure name is required", "error");
        return;
    }

    const formData = new FormData();
    formData.append("name", name);
    formData.append("price", price || 0);
    if (editingServiceId) {
        formData.append("id", editingServiceId);
    }

    const url = editingServiceId ? 'api/update_service.php' : 'api/add_service.php';
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            closeServiceModal();
            loadServicesList();
            showToast(editingServiceId ? "Procedure updated successfully" : "Procedure added successfully");
        } else {
            showToast(data.error || "Save failed", "error");
        }
    })
    .catch(err => {
        console.error('Error saving service:', err);
        showToast("Server error saving procedure", "error");
    });
}

function deleteService(id) {
    if (!confirm("Are you sure you want to delete this procedure?")) return;
    
    const formData = new FormData();
    formData.append("id", id);
    fetch('api/delete_service.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            loadServicesList();
            showToast("Procedure deleted successfully");
        } else {
            showToast(data.error || "Delete failed", "error");
        }
    })
    .catch(err => {
        console.error('Error deleting service:', err);
        showToast("Server error deleting procedure", "error");
    });
}

let treatmentRowsCount = 0;
function addTreatmentRow(serviceId = '', quantity = 1, price = '') {
    const container = document.getElementById("treatmentItemsContainer");
    if (!container) return;

    treatmentRowsCount++;
    const rowId = `t_row_${treatmentRowsCount}`;

    const optionsHtml = servicesList.map(s => 
        `<option value="${s.id}" data-price="${s.price}" ${s.id == serviceId ? 'selected' : ''}>${escapeHtml(s.name)} (₹${parseFloat(s.price).toFixed(2)})</option>`
    ).join('');

    const rowDiv = document.createElement("div");
    rowDiv.id = rowId;
    rowDiv.className = "treatment-item-row";
    rowDiv.style = "display: grid; grid-template-columns: 2fr 1fr 1.2fr 1fr auto; gap: 10px; align-items: center; background: #fff; padding: 8px 12px; border-radius: 8px; border: 1px solid #e5e7eb;";
    rowDiv.innerHTML = `
        <div>
            <select class="t-item-service" onchange="onTreatmentServiceChange('${rowId}', this.value)" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #d1d5db; font-size: 13px;">
                <option value="">Select Procedure</option>
                ${optionsHtml}
            </select>
        </div>
        <div>
            <input type="number" class="t-item-qty" min="1" value="${quantity}" oninput="updateTreatmentRowTotal('${rowId}')" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #d1d5db; font-size: 13px;">
        </div>
        <div>
            <input type="number" step="0.01" class="t-item-price" value="${price}" oninput="updateTreatmentRowTotal('${rowId}')" placeholder="Price" style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #d1d5db; font-size: 13px;">
        </div>
        <div style="font-weight: 600; font-size: 13px; color: var(--color-text-default); text-align: right;" class="t-item-total">
            ₹0.00
        </div>
        <div>
            <button type="button" class="small-btn" onclick="removeTreatmentRow('${rowId}')" style="color: #dc2626; border-color: #fecaca; padding: 6px 10px; height: 35px;"><i class="fa-solid fa-trash-can"></i></button>
        </div>
    `;

    container.appendChild(rowDiv);
    updateTreatmentRowTotal(rowId);
}

function removeTreatmentRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
        row.remove();
        calculateTreatmentTotal();
    }
}

function onTreatmentServiceChange(rowId, serviceId) {
    const row = document.getElementById(rowId);
    if (!row) return;

    const select = row.querySelector(".t-item-service");
    const selectedOption = select.options[select.selectedIndex];
    const defaultPrice = selectedOption ? selectedOption.getAttribute("data-price") : 0;

    const priceInput = row.querySelector(".t-item-price");
    priceInput.value = defaultPrice ? parseFloat(defaultPrice).toFixed(2) : '';

    updateTreatmentRowTotal(rowId);
}

function updateTreatmentRowTotal(rowId) {
    const row = document.getElementById(rowId);
    if (!row) return;

    const qty = parseInt(row.querySelector(".t-item-qty").value) || 0;
    const price = parseFloat(row.querySelector(".t-item-price").value) || 0;
    const total = qty * price;

    row.querySelector(".t-item-total").textContent = "₹" + total.toFixed(2);
    calculateTreatmentTotal();
}

function calculateTreatmentTotal() {
    let totalAmount = 0;
    document.querySelectorAll(".treatment-item-row").forEach(row => {
        const qty = parseInt(row.querySelector(".t-item-qty").value) || 0;
        const price = parseFloat(row.querySelector(".t-item-price").value) || 0;
        totalAmount += qty * price;
    });

    const totalInput = document.getElementById("t_amount");
    if (totalInput) {
        totalInput.value = totalAmount ? totalAmount.toFixed(2) : '';
        calculatePendingAmount();
    }
}
</script>
<div id="patientModal" class="modal" style="display:none;">

  <div class="modal-content" style="border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.8); background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(16px); box-shadow: 0 30px 60px rgba(0,0,0,0.12);">

    <h3 id="patientModalTitle" style="font-weight: 800; letter-spacing: -0.5px; margin-bottom: 20px;">Add Patient</h3>

    <div class="form-group">
      <label for="p_name">Full Name</label>
      <input type="text" id="p_name" placeholder="e.g. Rahul Sharma" required>
    </div>

    <div class="form-group">
      <label for="p_phone">Phone Number</label>
      <input type="text" id="p_phone">
    </div>

    <div class="form-group">
      <label for="p_address">Address</label>
      <input type="text" id="p_address">
    </div>

    <div class="modal-actions">
      <button class="small-btn" onclick="savePatient()">
        Save
      </button>

      <button class="small-btn" onclick="closePatientModal()">
        Cancel
      </button>
    </div>

  </div>

</div>

<div id="confirmModal" class="modal" style="display:none;">
  <div class="modal-content" style="width: 360px; border-radius: 24px; padding: 32px; text-align: center;">
    <div style="width: 50px; height: 50px; background: #fee2e2; color: #dc2626; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 24px;">
      <i class="fa-solid fa-triangle-exclamation"></i>
    </div>
    <h3 style="font-weight: 800; letter-spacing: -0.5px; margin-bottom: 12px; font-size: 20px;">Are you sure?</h3>
    <p id="confirmMessage" style="color: var(--muted); font-size: 14px; margin-bottom: 30px; line-height: 1.5;"></p>
    <div class="modal-actions" style="justify-content: center; gap: 12px;">
      <button class="small-btn" id="confirmCancelBtn" style="flex: 1; padding: 12px;">Cancel</button>
      <button class="small-btn primary" id="confirmOkBtn" style="flex: 1; background: #dc2626 !important; border-color: #dc2626 !important; padding: 12px; color: #ffffff !important;">
        Delete
      </button>
    </div>
  </div>
</div>

<div id="treatmentModal" class="modal" style="display:none;">

  <div class="modal-content modal-lg">

    <h3 id="treatmentModalTitle">Add Treatment</h3>

    <div class="treatment-grid">

      <div class="form-group full-width" id="t_patient_group">
        <label for="t_patient">Patient</label>
        <select id="t_patient_select">
          <option value="">Select Patient</option>
        </select>
        <span id="t_patient_name_display" style="display: none; font-weight: 500; padding: 8px 0;"></span>
        <input type="hidden" id="t_patient_id_for_api">
      </div>

      <div class="form-row full-width">
        <div class="form-group" style="flex: 2;">
          <label for="t_title">Treatment Title</label>
          <input
            type="text"
            id="t_title"
            required
          >
        </div>

        <div class="form-group" style="flex: 1;">
          <label for="t_date">Treatment Date</label>
          <input
            type="date"
            id="t_date"
            class="datepicker"
            required
          >
        </div>

        <div class="form-group" style="flex: 1;">
          <label for="t_followup">Follow-up Date</label>
          <input
            type="date"
            id="t_followup"
            class="datepicker"
          >
        </div>
      </div>

      <div class="form-group full-width" style="border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; background: #fafafa; margin-top: 10px; box-sizing: border-box;">
        <label style="font-weight: 700; color: #374151; display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <span>Procedures & Services Done</span>
            <button type="button" class="small-btn primary" onclick="addTreatmentRow()" style="font-size: 11px; padding: 4px 10px; margin: 0;"><i class="fa-solid fa-plus"></i> Add Item</button>
        </label>
        <div id="treatmentItemsContainer" style="display: flex; flex-direction: column; gap: 8px;">
            <!-- Line items will be rendered here dynamically -->
        </div>
      </div>

      <div class="form-group full-width">
        <label for="t_clinical_notes">Clinical Notes</label>

        <textarea id="t_clinical_notes" placeholder="Enter diagnosis, procedure details, and prescriptions here..."></textarea>
      </div>

      <div class="form-row full-width">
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

    </div>

    <div class="modal-actions">

      <button
        class="small-btn"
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

      <select id="a_patient_select">
        <option value="">Select Patient</option>
      </select>
      <span id="a_patient_name_display" style="display: none; font-weight: 500; padding: 8px 0;"></span>
      <input type="hidden" id="a_patient_id_for_api">
    </div>

    <div class="form-row">

      <div class="form-group">
        <label for="a_date">Appointment Date</label>

        <input
          type="date"
          id="a_date"
          class="datepicker"
        >
      </div>

      <div class="form-group">
        <label for="a_time">Appointment Time</label>

        <input
          type="time"
          id="a_time"
          class="timepicker"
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
        class="small-btn"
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

    <div class="form-group" style="margin-bottom: 14px;">
      <label for="u_role">Role</label>
      <select id="u_role">
        <option value="doctor">Doctor</option>
        <option value="front_office">Front Office</option>
      </select>
    </div>

    <div class="modal-actions">

      <button
        class="small-btn"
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

<div id="serviceModal" class="modal" style="display:none;">
  <div class="modal-content">
    <h3 id="serviceModalTitle">Add Procedure</h3>
    
    <div class="form-group">
      <label for="s_name">Procedure Name</label>
      <input type="text" id="s_name" placeholder="e.g. Root Canal Therapy (RCT)" required>
    </div>

    <div class="form-group">
      <label for="s_price">Standard Price (₹)</label>
      <input type="number" id="s_price" step="0.01" placeholder="e.g. 5000">
    </div>

    <div class="modal-actions">
      <button class="small-btn" onclick="saveService()">Save</button>
      <button class="small-btn" onclick="closeServiceModal()">Cancel</button>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>