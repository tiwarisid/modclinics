<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ModClinic</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Google Fonts: Inter -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    letter-spacing: -0.01em;
}

body {
    display: flex;
    height: 100vh;
    background: #f9fafb;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: #ffffff;
    border-right: none;
    box-shadow: 1px 0 0 #E5E7EB;
    padding: 24px 16px;
    display: flex;
    flex-direction: column;
    transition: width 0.3s;
    position: relative;
    z-index: 10;
}

.sidebar.collapsed {
    width: 80px;
}

.sidebar-header {
    display: flex;
    flex-direction: column; /* Stack items vertically */
    align-items: flex-start; /* Align items to the left */
    margin-bottom: 0px;
    padding: 0 12px;
}

.sidebar-header .logo {
    margin-bottom: 0; 
}

.sidebar-divider {
    width: 100%;
    height: 1px;
    background-color: #f1f5f9;
    margin: 16px 0; /* Consistent spacing after logo and before clinic info */
}

.sidebar-footer {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid #f1f5f9;
}

.user-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    margin-bottom: 8px;
    background: #f8fafc;
    border-radius: 12px;
}

.user-avatar {
    width: 32px;
    height: 32px;
    background: var(--primary, #2563eb);
    color: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
}

.user-name {
    font-size: 12px;
    font-weight: 600;
    color: #111827;
}

/* Logo */
.logo img {
    height: 24px; /* Slightly increased for better visibility with new layout */
}

/* Clinic Label */
.clinic-label {
    font-size: 10px; /* Smaller font for the label */
    color: #94a3b8; /* Muted color */
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.05em;
    margin-bottom: 2px; /* Small gap between label and clinic name */
}

/* Menu Labels */
.menu-label {
    font-size: 11px;
    color: #94a3b8;
    margin: 12px 0 8px 12px;
    text-transform: uppercase;
    font-weight: 500;
    letter-spacing: 0.05em;
}

/* Menu Items */
.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 6px;
    cursor: pointer;
    color: #4b5563;
    font-size: 13px;
    transition: all 0.15s ease;
    text-decoration: none;
}

.menu-item i {
    width: 20px;
    text-align: center;
    font-size: 15px;
    color: #94a3b8; /* Muted slate for a lighter feel */
}

.menu-item:hover {
    background: #f8fafc;
    color: #111827;
}

.menu-item.active {
    background: rgba(37, 99, 235, 0.08);
    color: #2563eb;
    font-weight: 500;
}

.menu-item.active i {
    color: #2563eb;
}

/* Collapse */
.sidebar.collapsed .menu-item span,
.sidebar.collapsed .clinic-info,
.sidebar.collapsed .user-details,
.sidebar.collapsed .menu-label {
    display: none;
}

.sidebar.collapsed .menu-item {
    justify-content: center;
}

.sidebar.collapsed .user-profile {
    justify-content: center;
    padding: 12px 0;
}

/* Toggle Button */
.toggle-btn {
    position: absolute;
    top: 60px;
    right: -16px;
    background: #ffffff;
    color: #64748b;
    border: 1px solid #f1f5f9;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.toggle-btn:hover {
    background: #ffffff;
    color: #111827;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

/* Main Container */
.main {
    flex: 1;
    display: flex;
    flex-direction: column;
    height: 100vh;
    overflow-y: auto;
    position: relative;
    z-index: 0;
}

.clinic-name {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.25px; /* Slightly adjusted for new font size */
}

/* ===== Layout spacing ===== */
.content {
    padding: 12px 24px;
}

/* ===== Header ===== */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}

.dashboard-filters {
    display: flex;
    gap: 20px;
    align-items: center;
    flex-wrap: wrap;
    background: #ffffff;
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid #f1f5f9;
}

.dashboard-filters label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #374151;
    cursor: pointer;
    white-space: nowrap;
}

.dashboard-filters input[type="radio"] {
    cursor: pointer;
}

.dashboard-filters input[type="date"],
.dashboard-filters input[type="month"] {
    padding: 8px 10px;
    border: 1px solid #f1f5f9;
    border-radius: 6px;
    font-size: 12px;
    background: #f9fafb;
}

.dashboard-filters input[type="date"]:focus,
.dashboard-filters input[type="month"]:focus {
    outline: none;
    border-color: #111827;
    box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.05);
}

.dashboard-header h2 {
    font-size: 21px;
    font-weight: 600;
    color: #111827;
}

.dashboard-subtitle {
    font-size: 13px;
    color: #6b7280;
    margin-top: 4px;
}

.last-updated {
    font-size: 11px;
    color: #9ca3af;
}

/* ===== Metrics Grid ===== */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

.metric-card {
    background: #ffffff;
    border: 1px solid #f1f5f9;
    border-radius: 16px;
    padding: 24px;
    box-shadow: none;
    transition: all 0.2s;
}

.metric-card:hover {
    border-color: #e2e8f0;
    transform: translateY(-2px);
}

.metric-label {
    font-size: 13px;
    color: #64748b;
    text-transform: none;
    letter-spacing: normal;
    margin-bottom: 8px;
    font-weight: 500;
}

.metric-value {
    font-size: 31px;
    font-weight: 600;
    color: #111827;
    letter-spacing: -0.04em;
}

/* ===== Dashboard Sections ===== */
.dashboard-sections {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    align-items: start;
}

@media (max-width: 1024px) {
    .dashboard-sections {
        grid-template-columns: 1fr;
        gap: 16px;
    }
}

.dashboard-section {
    min-height: 0; /* Allow shrinking */
}

/* ===== Status Badges ===== */
.status-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
    text-transform: capitalize;
}

.status-scheduled {
    background: #dbeafe;
    color: #1e40af;
}

.status-confirmed {
    background: #dcfce7;
    color: #166534;
}

.status-completed {
    background: #f0fdf4;
    color: #14532d;
}

.status-cancelled {
    background: #fee2e2;
    color: #dc2626;
}

.status-no-show {
    background: #fef3c7;
    color: #92400e;
}

/* ===== Panel ===== */
.panel {
    background: #ffffff;
    border: 1px solid #f1f5f9;
    border-radius: 16px;
    overflow: hidden;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 16px;
    border-bottom: 1px solid #f1f5f9;
}

.panel-title {
    font-size: 14px;
    font-weight: 600;
    color: #111827;
}

/* ===== Button ===== */
.small-btn {
    border: 1px solid #f1f5f9;
    background: #f8fafc;
    color: #475569;
    border-radius: 8px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s ease;
}

.small-btn:hover {
    background: #f9fafb;
}

.small-btn.primary {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
    font-weight: 600;
}

.small-btn.primary:hover {
    background: #1d4ed8;
    color: #ffffff;
}

/* ===== Table ===== */
.table-wrap {
    width: 100%;
    overflow-x: auto;
}

.patients-table {
    width: 100%;
    border-collapse: collapse;
}

.patients-table th {
    text-align: left;
    font-size: 11px;
    color: #6b7280;
    padding: 12px 16px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    border-bottom: 1px solid #e5e7eb;
}

.patients-table td {
    padding: 14px 16px;
    font-size: 13px;
    color: #111827;
    border-bottom: 1px solid #f1f5f9;
}

.patients-table tr:hover {
    background: #f9fafb;
}

/* ===== Empty / error states ===== */
.empty-state {
    text-align: center;
    padding: 20px;
    color: #9ca3af;
    font-size: 13px;
}
.modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,0.4);
  display:flex;
  align-items:center;
  justify-content:center;
  z-index:100;
}

.modal-content{
  background:#fff;
  border-radius:12px;
  padding:20px;
  width:320px;
}

.modal-content input[type="date"],
.modal-content input[type="time"] {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 13px;
    width: 100%;
    box-sizing: border-box;
}

.modal-content input[type="date"]:focus,
.modal-content input[type="time"]:focus {
    outline: none;
    border-color: #111827;
    box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.05);
}

.modal-content select {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background-color: #fff;
    cursor: pointer;
    font-size: 13px;
}

.modal-content select:hover {
    border-color: #bbb;
}

.modal-content select:focus {
    outline: none;
    border-color: #111827;
    box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.05);
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
}

/* ===== WhatsApp Message Cards ===== */
.message-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 24px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.message-card:hover {
    border-color: #25d366;
    box-shadow: 0 4px 12px rgba(37, 211, 102, 0.15);
    transform: translateY(-2px);
}

.message-card i {
    font-size: 31px;
    color: #25d366;
    margin-bottom: 16px;
}

.message-card h3 {
    font-size: 17px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 8px;
}

.message-card p {
    color: #6b7280;
    font-size: 13px;
    line-height: 1.5;
}
.modal-content h3{
  font-size:19px;
  color:#111827;
  margin-bottom:16px;
}

.form-group{
  margin-bottom:6px;
}
.form-group label{
  display:block;
  font-size:12px;
  font-weight:600;
  color:#374151;
  margin-bottom:5px;
}

.form-group input,
.form-group select,
.form-group textarea{
 width:100%;
  padding:10px 12px;
  border:1px solid #d1d5db;
  border-radius:8px;
  font-size:13px;
  background:#fff;
  transition:0.2s;
}

.form-group textarea{
  min-height:70px;
  resize:vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
  outline:none;
  border-color:#111827;
  box-shadow:0 0 0 3px rgba(17, 24, 39, 0.05);
}

.form-row{
  display:flex;
  gap:12px;
}

.form-row .form-group{
  flex:1;
}

.modal-actions{
  display:flex;
  justify-content:flex-end;
  gap:10px;
  margin-top:16px;
}

@media(max-width:768px){

  .form-row{
    flex-direction:column;
    gap:0;
  }

}
.modal-lg{
  max-width:900px;
  width:95%;
}

.treatment-grid{
  
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:10px 14px;
  
}

.treatment-grid .full-width{
  grid-column:1 / -1;
}

@media(max-width:768px){

  .treatment-grid{
    grid-template-columns:1fr;
  }

}
</style>

</head>
<body>