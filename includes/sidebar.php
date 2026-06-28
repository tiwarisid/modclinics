<?php
$isDoctor = ($_SESSION['role'] ?? 'doctor') === 'doctor';
?>
<div class="sidebar" id="sidebar">

    <div class="sidebar-header">
        
       
        <div class="clinic-info">
            <div class="clinic-details">
                <div class="clinic-label">Medical Center</div>
                <div class="clinic-name"><?= htmlspecialchars($_SESSION['clinic_name'] ?? 'Clinic') ?></div>
            </div>
        </div>
        <div class="sidebar-divider"></div>
    </div>

    <!-- Dashboard -->
     <div class="menu-label">Overview</div>
    <div class="menu-item active" data-section="dashboard">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </div>
    <?php if ($isDoctor): ?>
    <div class="menu-item" data-section="reports">
        <i class="fa-solid fa-chart-line"></i>
        <span>Reports</span>
    </div>
    <?php endif; ?>

    <!-- Clinic -->
    <div class="menu-label">Clinic</div>
    <div class="menu-item" data-section="patients">
        <i class="fa-regular fa-user"></i>
        <span>Patients</span>
    </div>
    <div class="menu-item" data-section="appointments">
        <i class="fa-regular fa-calendar"></i>
        <span>Appointments</span>
    </div>



    <?php if ($isDoctor): ?>
    <div class="menu-item" data-section="treatments">
        <i class="fa-regular fa-clipboard"></i>
        <span>Treatments</span>
    </div>
    <?php endif; ?>

    <div class="menu-item" data-section="whatsapp">
        <i class="fa-brands fa-whatsapp"></i>
        <span>WhatsApp</span>
    </div>

    <!-- Settings -->
    <?php if ($isDoctor): ?>
    <div class="menu-label">Settings</div>

    <div class="menu-item" data-section="users">
        <i class="fa-regular fa-id-badge"></i>
        <span>Users</span>
    </div>

    <div class="menu-item" data-section="services">
        <i class="fa-solid fa-list-check"></i>
        <span>Treatment Settings</span>
    </div>
    <?php endif; ?>

    <a href="./auth/logout.php" class="menu-item logout-link">
        <i class="fa-solid fa-arrow-right-from-bracket"></i>
        <span>Logout</span>
    </a>

    <div class="sidebar-footer">
        <div class="user-profile">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['name'] ?? 'U', 0, 1)) ?></div>
            <div class="user-details">
                <div class="user-name"><?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></div>
            </div>
        </div>
    </div>

</div>