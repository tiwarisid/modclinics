<?php require 'includes/header.php'; ?>
<?php require 'includes/sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="clinic-name"><?= htmlspecialchars($_SESSION['clinic_name']) ?></div>
        <div class="profile">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></div>
    </div>

    <div class="content" id="contentArea"></div>
</div>

<script>
    let editingPatientId = null;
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
    }
}

/* ================= DASHBOARD ================= */

function formatCurrency(value) {
    return "₹" + value;
}

function renderDashboard() {
    const contentArea = document.getElementById("contentArea");
    const updatedAt = new Date().toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });

    contentArea.innerHTML = `
        <div class="dashboard-header">
            <div>
                <h2>Dashboard</h2>
                <p class="dashboard-subtitle">
                    Overview of your clinic activity
                </p>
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
                <div class="metric-label">Appointments Today</div>
                <div class="metric-value">--</div>
            </div>

            <div class="metric-card">
                <div class="metric-label">No-Shows</div>
                <div class="metric-value">--</div>
            </div>

            <div class="metric-card">
                <div class="metric-label">Collections</div>
                <div class="metric-value currency">--</div>
            </div>
        </div>
    `;

    loadDashboardStats();
}

function loadDashboardStats() {
    // fetch("api/patients.php")
    //     .then(res => res.json())
    //     .then(data => {
    //         document.getElementById("totalPatients").innerText = data.length;
    //     });
}

/* ================= PATIENTS ================= */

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
        <button class="small-btn primary" onclick="openAddPatient()">+ Add Patient</button>
    </div>
</div>

            <div class="table-wrap">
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
                        <tr><td colspan="3">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    `;

    loadPatients();
}

function loadPatients() {
    const tbody = document.getElementById("patientsTableBody");
    const search = document.getElementById("patientSearch")?.value || "";

    tbody.innerHTML = `
        <tr><td colspan="4" class="empty-state">Loading...</td></tr>
    `;

    fetch("api/patients.php?search=" + encodeURIComponent(search))
        .then(res => res.json())
        .then(data => {
            if (!data.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="empty-state">
                            No patients found
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = data.map(p => `
                <tr onclick="viewPatient(${p.id})" style="cursor:pointer;">
                    <td><strong>${escapeHtml(p.full_name)}</strong></td>
                    <td>${escapeHtml(p.phone || '-')}</td>
                    <td>${escapeHtml(p.email || '-')}</td>
                    <td>
                        <button class="small-btn" onclick='event.stopPropagation(); editPatient(${JSON.stringify(p)})'>Edit</button>
                        <button class="small-btn" onclick="event.stopPropagation(); deletePatient(${p.id})">Delete</button>
                    </td>
                </tr>
            `).join("");
        });
}

/* ================= INIT ================= */

document.addEventListener("DOMContentLoaded", () => {
    renderSection("dashboard");
});
function openAddPatient() {
    editingPatientId = null;

    document.getElementById("p_name").value = "";
    document.getElementById("p_phone").value = "";
    document.getElementById("p_email").value = "";

    document.getElementById("patientModal").style.display = "flex";
}
function editPatient(patient) {
    editingPatientId = patient.id;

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
function viewPatient(id) {
    fetch("api/get_patient.php?id=" + id)
        .then(res => res.json())
        .then(p => {
            const contentArea = document.getElementById("contentArea");

            contentArea.innerHTML = `
                <div class="section-card">
                    <h2>${escapeHtml(p.full_name)}</h2>
                    
                    <p><strong>Phone:</strong> ${escapeHtml(p.phone || '-')}</p>
                    <p><strong>Email:</strong> ${escapeHtml(p.email || '-')}</p>
                    <p><strong>Notes:</strong> ${escapeHtml(p.notes || '-')}</p>

                    <br>
                    <button class="small-btn" onclick="renderSection('patients')">
                        ← Back to Patients
                    </button>
                </div>
            `;
        });
}
</script>
<div id="patientModal" class="modal" style="display:none;">
    <div class="modal-content">
        <h3>Add Patient</h3>

        <input type="text" id="p_name" placeholder="Full Name" required>
        <input type="text" id="p_phone" placeholder="Phone">
        <input type="email" id="p_email" placeholder="Email">

        <div class="modal-actions">
            <button class="small-btn primary" onclick="savePatient()">Save</button>
            <button class="small-btn" onclick="closePatientModal()">Cancel</button>
        </div>
    </div>
</div>
<?php require 'includes/footer.php'; ?>