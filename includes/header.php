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
    font-family: var(--font-family-base);
}

:root {
    /* Design System - Typography */
    --font-family-base: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --font-size-xs: 10px;
    --font-size-sm: 11px;
    --font-size-base: 12px;
    --font-size-md: 13px;
    --font-size-lg: 14px;
    --font-size-xl: 15px;
    --font-size-2xl: 17px;
    --font-size-3xl: 19px;
    --font-size-4xl: 21px;
    --font-size-5xl: 31px;

    --font-weight-normal: 400;
    --font-weight-medium: 500;
    --font-weight-semibold: 600;
    --font-weight-bold: 700;
    --font-weight-extrabold: 800;

    --line-height-base: 1.5;

    /* Design System - Color Palette */
    --color-primary: #2563eb; /* Blue-600 */
    --color-primary-dark: #1d4ed8; /* Blue-700 */
    --color-primary-rgb: 37, 99, 235; /* RGB for primary, useful for rgba() */

    --color-text-default: #111827; /* Gray-900 */
    --color-text-secondary: #4b5563; /* Gray-600 */
    --color-text-muted: #6b7280; /* Gray-500 */
    --color-text-label: #94a3b8; /* Slate-400 */
    --color-text-light-gray: #64748b; /* Slate-500 */
    --color-text-dark-gray: #374151; /* Gray-700 */
    --color-text-placeholder: #9ca3af; /* Gray-400 */
    --color-text-default-rgb: 17, 24, 39; /* RGB for default text, useful for rgba() */

    --color-background-default: #f9fafb; /* Gray-50 */
    --color-background-card: #ffffff; /* White */
    --color-background-hover: #f8fafc; /* Gray-100 */

    --color-border-default: #e5e7eb; /* Gray-200 */
    --color-border-light: #f1f5f9; /* Gray-100 */
    --color-border-input: #d1d5db; /* Gray-300 */
    --color-border-input-light: #ddd; /* Light Gray */

    --color-success: #25d366; /* Green for WhatsApp */

    /* Design System - Spacing Scale */
    --spacing-xxs: 4px;
    --spacing-xs: 6px;
    --spacing-sm: 8px;
    --spacing-md: 16px;
    --spacing-lg: 24px;
    --spacing-xl: 32px;

    /* Design System - Border Radius */
    --border-radius-sm: 6px;
    --border-radius-md: 8px;
    --border-radius-lg: 12px;
    --border-radius-xl: 16px;

    /* Design System - Shadows */
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 2px 4px rgba(0,0,0,0.05);
    --shadow-lg: 0 4px 12px rgba(37, 211, 102, 0.15);
    --shadow-focus: 0 0 0 3px rgba(var(--color-text-default-rgb), 0.05);
}

body {
    display: flex;
    height: 100vh;
    background: var(--color-background-default);
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: var(--color-background-card);
    border-right: none;
    box-shadow: 1px 0 0 var(--color-border-default);
    padding: var(--spacing-lg) var(--spacing-md);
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
    background-color: var(--color-border-light);
    margin: var(--spacing-md) 0;
}

.sidebar-footer {
    margin-top: auto;
    padding-top: var(--spacing-lg);
    border-top: 1px solid var(--color-border-light);
}

.user-profile {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    padding: var(--spacing-md);
    margin-bottom: var(--spacing-sm);
    background: var(--color-background-hover);
    border-radius: var(--border-radius-lg);
}

.user-avatar {
    width: var(--spacing-xl);
    height: var(--spacing-xl);
    background: var(--color-primary);
    color: var(--color-background-card);
    border-radius: var(--border-radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: var(--font-weight-bold);
    font-size: var(--font-size-md);
}

.user-name {
    font-size: var(--font-size-base);
    font-weight: var(--font-weight-semibold);
    color: var(--color-text-default);
}

/* Logo */
.logo img {
    height: var(--spacing-lg);
}

/* Clinic Label */
.clinic-label {
    font-size: var(--font-size-xs);
    color: var(--color-text-label);
    text-transform: uppercase;
    font-weight: var(--font-weight-medium);
    letter-spacing: 0.05em;
    margin-bottom: var(--spacing-xxs);
}

/* Menu Labels */
.menu-label {
    font-size: var(--font-size-xs);
    color: var(--color-text-label);
    margin: var(--spacing-md) 0 var(--spacing-sm) var(--spacing-md);
    text-transform: uppercase;
    font-weight: var(--font-weight-medium);
    letter-spacing: 0.05em;
}

/* Menu Items */
.menu-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    padding: 10px var(--spacing-md);
    border-radius: var(--border-radius-sm);
    cursor: pointer;
    color: var(--color-text-secondary);
    font-size: var(--font-size-md);
    transition: all 0.15s ease;
    text-decoration: none;
}

.menu-item i {
    width: var(--spacing-lg);
    text-align: center;
    font-size: var(--font-size-xl);
    color: var(--color-text-label);
}

.menu-item:hover {
    background: var(--color-background-hover);
    color: var(--color-text-default);
}

.menu-item.active {
    background: rgba(var(--color-primary-rgb), 0.08);
    color: var(--color-primary);
    font-weight: var(--font-weight-medium);
}

.menu-item.active i {
    color: var(--color-primary);
}

/* Collapse */
.sidebar.collapsed .menu-item span,
.sidebar.collapsed .clinic-details,
.sidebar.collapsed .user-details,
.sidebar.collapsed .menu-label {
    display: none;
}

.sidebar.collapsed .clinic-info {
    justify-content: center;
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
    background: var(--color-background-card);
    color: var(--color-text-light-gray);
    border: 1px solid var(--color-border-light);
    border-radius: 50%;
    width: var(--spacing-xl);
    height: var(--spacing-xl);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.toggle-btn:hover {
    background: var(--color-background-card);
    color: var(--color-text-default);
    box-shadow: var(--shadow-md);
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
    font-size: var(--font-size-xl);
    font-weight: var(--font-weight-extrabold);
    color: var(--color-text-default);
    letter-spacing: -0.01em;
}

/* ===== Layout spacing ===== */
.content {
    padding: 12px var(--spacing-lg); /* Using spacing variable for horizontal padding */
}

/* ===== Header ===== */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: var(--spacing-lg);
    flex-wrap: wrap;
    gap: var(--spacing-md);
}

.dashboard-filters {
    display: flex;
    gap: var(--spacing-md);
    align-items: center;
    flex-wrap: wrap; /* Allow wrapping for responsiveness */
    background: var(--color-background-card);
    padding: var(--spacing-md) var(--spacing-md);
    border-radius: var(--border-radius-md);
    border: 1px solid var(--color-border-light);
}

.dashboard-filters label {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    font-size: var(--font-size-md);
    color: var(--color-text-dark-gray);
    cursor: pointer;
    white-space: nowrap;
}

.dashboard-filters input[type="radio"] {
    cursor: pointer;
}

.dashboard-filters input[type="date"],
.dashboard-filters input[type="month"] {
    padding: var(--spacing-sm) 10px;
    border: 1px solid var(--color-border-light);
    border-radius: var(--border-radius-sm);
    font-size: var(--font-size-base);
    background: var(--color-background-default);
}

.dashboard-filters input[type="date"]:focus,
.dashboard-filters input[type="month"]:focus {
    outline: none;
    border-color: var(--color-text-default);
    box-shadow: var(--shadow-focus);
}

.dashboard-header h2 {
    font-size: var(--font-size-3xl);
    font-weight: var(--font-weight-semibold);
    color: var(--color-text-default);
}

.dashboard-subtitle {
    font-size: var(--font-size-md);
    color: var(--color-text-muted);
    margin-top: var(--spacing-xxs);
}

.last-updated {
    font-size: var(--font-size-sm);
    color: var(--color-text-placeholder);
}

/* ===== Metrics Grid ===== */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-xl);
}

.metric-card {
    background: var(--color-background-card);
    border: 1px solid var(--color-border-light);
    border-radius: var(--border-radius-xl);
    padding: var(--spacing-lg);
    box-shadow: var(--shadow-sm); /* Added a subtle shadow */
    transition: all 0.2s;
}

.metric-card:hover {
    border-color: #e2e8f0;
    transform: translateY(-2px);
}

.metric-label {
    font-size: var(--font-size-sm);
    color: var(--color-text-light-gray);
    text-transform: none;
    letter-spacing: 0.02em;
    margin-bottom: var(--spacing-xxs);
    font-weight: var(--font-weight-medium);
}

.metric-value {
    font-size: var(--font-size-5xl);
    font-weight: var(--font-weight-semibold);
    color: var(--color-text-default);
    letter-spacing: -0.04em;
}

/* ===== Dashboard Sections ===== */
.dashboard-sections {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-md);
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
    border-radius: var(--border-radius-lg);
    font-size: var(--font-size-sm);
    font-weight: var(--font-weight-medium);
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
.panel { /* This could be a component style */
    background: var(--color-background-card);
    border: 1px solid var(--color-border-light);
    border-radius: var(--border-radius-xl);
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--spacing-md) var(--spacing-md);
    border-bottom: 1px solid var(--color-border-light);
}

.panel-title {
    font-size: var(--font-size-md);
    font-weight: var(--font-weight-semibold);
    color: var(--color-text-default);
}

/* ===== Button ===== */
.small-btn {
    border: 1px solid var(--color-border-light);
    background: var(--color-background-hover);
    color: var(--color-text-secondary); /* Adjusted to a closer color token */
    border-radius: var(--border-radius-md);
    padding: var(--spacing-sm) 14px;
    font-size: var(--font-size-md);
    font-weight: var(--font-weight-medium);
    cursor: pointer;
    transition: all 0.15s ease;
}

.small-btn:hover {
    background: var(--color-background-default);
}

.small-btn.primary {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
    font-weight: var(--font-weight-semibold);
}

.small-btn.primary:hover {
    background: #1d4ed8;
    color: #ffffff;
}

/* ===== Table ===== */
.table-wrap {
    width: 100%;
    overflow-x: auto;
    min-height: 250px; /* Ensures space for dropdowns even with one row */
}

.patients-table {
    width: 100% !important;
    border-collapse: collapse;
}

.patients-table th {
    text-align: left;
    font-size: var(--font-size-sm);
    background: var(--color-background-hover);
    color: var(--color-text-muted);
    padding: var(--spacing-md) var(--spacing-md);
    text-transform: uppercase;
    letter-spacing: 0.03em;
    border-bottom: 1px solid var(--color-border-default);
}

.patients-table td {
    padding: var(--spacing-md) var(--spacing-md);
    font-size: var(--font-size-md);
    color: var(--color-text-default);
    border-bottom: 1px solid var(--color-border-light);
    position: relative; /* Base for absolute positioned menus */
}

.patients-table tr:hover {
    background: var(--color-background-default);
    z-index: 5; /* Lift the hovered row slightly */
}

/* Ensure Action Menus stay on top */
.actions-menu, .dropdown-menu {
    z-index: 100;
    position: absolute;
    top: 100%;
    right: var(--spacing-md);
    margin-top: var(--spacing-xxs);
    background: var(--color-background-card);
    border: 1px solid var(--color-border-light);
    border-radius: var(--border-radius-md);
    box-shadow: var(--shadow-lg);
}

/* Intelligent positioning: Show the menu above the row for the last items to prevent clipping/scrolling */
.patients-table tr:nth-last-child(-n+3) .actions-menu,
.patients-table tr:nth-last-child(-n+3) .dropdown-menu {
    top: auto;
    bottom: 100%;
    margin-top: 0;
    margin-bottom: var(--spacing-xxs);
}

/* ===== Empty / error states ===== */
.empty-state {
    text-align: center;
    padding: var(--spacing-lg);
    color: var(--color-text-placeholder);
    font-size: var(--font-size-md);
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
  background:var(--color-background-card);
  border-radius:var(--border-radius-lg);
  padding:var(--spacing-lg);
  width:320px; /* Consider making this a variable like --modal-width-sm */
}

.modal-content input[type="date"],
.modal-content input[type="time"] {
    padding: var(--spacing-sm);
    border: 1px solid var(--color-border-input-light);
    border-radius: var(--border-radius-sm);
    font-size: var(--font-size-md);
    width: 100%;
    box-sizing: border-box;
}

.modal-content input[type="date"]:focus,
.modal-content input[type="time"]:focus {
    outline: none;
    border-color: var(--color-text-default);
    box-shadow: var(--shadow-focus);
}

.modal-content select {
    padding: var(--spacing-sm);
    border: 1px solid var(--color-border-input-light);
    border-radius: var(--border-radius-sm);
    background-color: var(--color-background-card);
    cursor: pointer;
    font-size: var(--font-size-md);
}

.modal-content select:hover {
    border-color: #bbb;
}

.modal-content select:focus {
    outline: none;
    border-color: var(--color-text-default);
    box-shadow: var(--shadow-focus);
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: var(--spacing-sm);
}

/* ===== WhatsApp Message Cards ===== */
.message-card {
    background: var(--color-background-card);
    border: 1px solid var(--color-border-default);
    border-radius: var(--border-radius-lg);
    padding: var(--spacing-lg);
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: var(--shadow-sm);
}

.message-card:hover {
    border-color: var(--color-success);
    box-shadow: var(--shadow-lg);
    transform: translateY(-2px);
}

.message-card i {
    font-size: var(--font-size-5xl);
    color: #25d366;
    margin-bottom: var(--spacing-md);
}

.message-card h3 {
    font-size: var(--font-size-2xl);
    font-weight: var(--font-weight-semibold);
    margin-bottom: var(--spacing-sm);
}

.message-card p {
    color: #6b7280;
    font-size: var(--font-size-md);
    line-height: var(--line-height-base);
}
.modal-content h3{
  font-size:var(--font-size-3xl);
  color:var(--color-text-default);
  margin-bottom:var(--spacing-md);
}

.form-group{
  margin-bottom:var(--spacing-xs);
}
.form-group label{
  display:block;
  font-size:var(--font-size-base);
  font-weight:var(--font-weight-semibold);
  color:var(--color-text-muted); /* Using muted text color */
  margin-bottom:var(--spacing-xs);
}

.form-group input,
.form-group select,
.form-group textarea{
 width:100%;
  padding:10px var(--spacing-md);
  border:1px solid var(--color-border-input);
  border-radius:var(--border-radius-md);
  font-size:var(--font-size-md);
  background:var(--color-background-card);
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
  border-color:var(--color-text-default);
  box-shadow: var(--shadow-focus);
}

.form-row{
  display: flex;
  gap: var(--spacing-md);
}

.form-row .form-group{
  flex:1;
}

.modal-actions{
  display:flex;
  justify-content:flex-end;
  gap: var(--spacing-md);
  margin-top: var(--spacing-md);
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
  gap: var(--spacing-md) var(--spacing-md); /* Standardized gap */
  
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