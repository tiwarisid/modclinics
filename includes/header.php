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

<title>Etu Clinic</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

body {
    display: flex;
    height: 100vh;
    background: #f4f6f8;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: #ffffff;
    border-right: 1px solid #e5e7eb;
    padding: 20px 16px;
    transition: width 0.3s;
    position: relative;
}

.sidebar.collapsed {
    width: 80px;
}

/* Logo */
.logo {
    margin-bottom: 30px;
}

.logo img {
    height: 52px;
}

/* Menu Labels */
.menu-label {
    font-size: 11px;
    color: #9ca3af;
    margin: 16px 0 6px;
    text-transform: uppercase;
}

/* Menu Items */
.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 6px;
    cursor: pointer;
    color: #6b7280;
    font-size: 14px;
    transition: all 0.2s;
    text-decoration: none;
}

.menu-item i {
    width: 20px;
    text-align: center;
    font-size: 16px;
}

.menu-item:hover {
    background: #f1f5f9;
    color: #374151;
}

.menu-item.active {
    background: #e0e7ff;
    color: #2563EB;
}

/* Collapse */
.sidebar.collapsed .menu-label,
.sidebar.collapsed span {
    display: none;
}

.sidebar.collapsed .menu-item {
    justify-content: center;
}

/* Toggle Button */
.toggle-btn {
    position: absolute;
    top: 60px;
    right: -16px;
    background: #ffffff;
    color: #374151;
    border: 1px solid #d1d5db;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.toggle-btn:hover {
    background: #f9fafb;
}

/* Main */
.main {
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* Topbar */
.topbar {
    height: 60px;
    background: white;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
}

.profile {
    font-size: 14px;
}

/* Clinic Name Styling */
.clinic-name {
    font-size: 20px;
    font-weight: 700;
    color: #1f2937;
    letter-spacing: -0.025em;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    position: relative;
}

.clinic-name::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 1px;
    opacity: 0.8;
}

/* Content */
.content {
    padding: 20px;
    overflow: auto;
}
/* ===== Layout spacing ===== */
.content {
    padding: 24px;
}

/* ===== Header ===== */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 18px;
    flex-wrap: wrap;
    gap: 16px;
}

.dashboard-filters {
    display: flex;
    gap: 20px;
    align-items: center;
    flex-wrap: wrap;
    background: #f9fafb;
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
}

.dashboard-filters label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #374151;
    cursor: pointer;
    white-space: nowrap;
}

.dashboard-filters input[type="radio"] {
    cursor: pointer;
}

.dashboard-filters input[type="date"],
.dashboard-filters input[type="month"] {
    padding: 6px 8px;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    font-size: 13px;
}

.dashboard-filters input[type="date"]:focus,
.dashboard-filters input[type="month"]:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.dashboard-header h2 {
    font-size: 22px;
    font-weight: 600;
    color: #111827;
}

.dashboard-subtitle {
    font-size: 14px;
    color: #6b7280;
    margin-top: 4px;
}

.last-updated {
    font-size: 12px;
    color: #9ca3af;
}

/* ===== Metrics Grid ===== */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.metric-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    transition: all 0.2s;
}

.metric-card:hover {
    border-color: #2563eb;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
}

.metric-label {
    font-size: 13px;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 8px;
    font-weight: 600;
}

.metric-value {
    font-size: 28px;
    font-weight: 700;
    color: #111827;
}

.metric-value.currency {
    color: #059669;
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
    font-size: 12px;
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
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 16px;
    border-bottom: 1px solid #e5e7eb;
}

.panel-title {
    font-size: 16px;
    font-weight: 600;
    color: #111827;
}

/* ===== Button ===== */
.small-btn {
    border: 1px solid #d1d5db;
    background: #fff;
    color: #374151;
    border-radius: 6px;
    padding: 6px 12px;
    font-size: 13px;
    cursor: pointer;
}

.small-btn:hover {
    background: #f9fafb;
}

.small-btn.primary {
    border-color: #2563eb;
    color: #1d4ed8;
    font-weight: 500;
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
    font-size: 12px;
    color: #6b7280;
    padding: 12px 16px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    border-bottom: 1px solid #e5e7eb;
}

.patients-table td {
    padding: 14px 16px;
    font-size: 14px;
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
    font-size: 14px;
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
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
}

.modal-content input[type="date"]:focus,
.modal-content input[type="time"]:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.modal-content select {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background-color: #fff;
    cursor: pointer;
    font-size: 14px;
}

.modal-content select:hover {
    border-color: #bbb;
}

.modal-content select:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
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
    font-size: 32px;
    color: #25d366;
    margin-bottom: 16px;
}

.message-card h3 {
    font-size: 18px;
    font-weight: 600;
    color: #111827;
    margin-bottom: 8px;
}

.message-card p {
    color: #6b7280;
    font-size: 14px;
    line-height: 1.5;
}
.modal-content h3{
  font-size:20px;
  color:#111827;
  margin-bottom:16px;
}

.form-group{
  margin-bottom:6px;
}
.form-group label{
  display:block;
  font-size:13px;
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
  font-size:14px;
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
  border-color:#2563eb;
  box-shadow:0 0 0 3px rgba(37,99,235,0.10);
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