<div class="sidebar" id="sidebar">

    <div class="logo">
        <img src="./img/etu_clinic.png" alt="ETU Clinic Logo">
    </div>

    <!-- Dashboard -->
    <div class="menu-item active" data-section="dashboard">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </div>

    <!-- Clinic -->
    <div class="menu-label">Clinic</div>

    <div class="menu-item" data-section="appointments">
        <i class="fa-regular fa-calendar"></i>
        <span>Appointments</span>
    </div>

    <div class="menu-item" data-section="patients">
        <i class="fa-regular fa-user"></i>
        <span>Patients</span>
    </div>

    <div class="menu-item" data-section="treatments">
        <i class="fa-solid fa-stethoscope"></i>
        <span>Treatments</span>
    </div>

    <div class="menu-item" data-section="staff">
        <i class="fa-solid fa-users"></i>
        <span>Staff</span>
    </div>

    <!-- Finance -->
    <div class="menu-label">Finance</div>

    <div class="menu-item" data-section="payments">
        <i class="fa-regular fa-credit-card"></i>
        <span>Payments</span>
    </div>

    <!-- Settings -->
    <div class="menu-label">Settings</div>

    <div class="menu-item" data-section="users">
        <i class="fa-solid fa-user-gear"></i>
        <span>Users</span>
    </div>

    <!-- Logout stays as real link -->
    <a href="./auth/logout.php" class="menu-item">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
    </a>

    <!-- Toggle -->
    <div class="toggle-btn" onclick="toggleSidebar()" id="toggleBtn">
        <i id="toggleIcon" class="fa-solid fa-angle-left"></i>
    </div>

</div>