<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>var csrfToken = "{{ csrf_token() }}";</script>
    <title>@yield('title', 'Admin Panel') - Luxe Essence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0d9488;
            --primary-dark: #0f766e;
            --primary-light: #14b8a6;
            --accent-orders: #8b5cf6;
            --accent-orders-light: #ede9fe;
            --accent-revenue: #059669;
            --accent-revenue-light: #d1fae5;
            --accent-customers: #f59e0b;
            --accent-customers-light: #fef3c7;
            --accent-products: #0891b2;
            --accent-products-light: #cffafe;
            --accent-analytics: #db2777;
            --accent-analytics-light: #fce7f3;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --info: #0891b2;
            --sidebar-width: 260px;
            --topbar-height: 70px;
            --border-radius: 16px;
            --border-radius-sm: 12px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.07), 0 2px 4px -2px rgba(0,0,0,0.04);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -4px rgba(0,0,0,0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.06);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            --bg-body: #f8fafc;
            --bg-sidebar: #1e293b;
            --bg-card: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --hover-bg: #f1f5f9;
            --sidebar-text: #94a3b8;
            --sidebar-text-strong: #f1f5f9;
            --sidebar-border: rgba(148, 163, 184, 0.1);
            --sidebar-hover: #334155;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-body);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Prevent horizontal scroll */
        * {
            max-width: 100%;
        }

        /* Better touch targets */
        @media (max-width: 768px) {
            button, a, input, select, textarea {
                min-height: 44px;
            }
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #111827 56%, #1e1b4b 100%);
            border-right: 1px solid var(--sidebar-border);
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform 0.3s ease;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.35); border-radius: 4px; }

        /* Sidebar Brand */
        .sidebar-brand {
            padding: 16px;
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .logo-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #6366f1, #22d3ee);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar-brand .logo-text {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--sidebar-text-strong);
            letter-spacing: 0.5px;
        }

        .sidebar-brand .logo-text span { color: #93c5fd; }

        /* Sidebar Section */
        .sidebar-section { padding: 12px 10px; }
        .sidebar-section + .sidebar-section { border-top: 1px solid var(--sidebar-border); }

        .sidebar-section-title {
            font-size: 0.65rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 10px 3px;
        }

        /* Sidebar Menu */
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }

        .sidebar-menu li { margin-bottom: 2px; }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 11px 14px;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: var(--border-radius-sm);
            font-size: 0.875rem;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            gap: 12px;
        }

        .sidebar-menu a:hover {
            background: var(--sidebar-hover);
            color: var(--sidebar-text-strong);
            padding-left: 18px;
        }

        .sidebar-menu a.active {
            background: #3b82f6;
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
        }

        .sidebar-menu a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: #60a5fa;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-menu a i {
            width: 20px;
            font-size: 1.05rem;
            margin-right: 0;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-menu a span {
            flex: 1;
        }

        .sidebar-menu .badge-count {
            margin-left: auto;
            background: var(--primary);
            color: white;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(99, 102, 241, 0.3);
        }

        .sidebar-menu .badge-new {
            background: linear-gradient(135deg, var(--accent-revenue), #34d399);
            color: white;
            font-size: 0.55rem;
            font-weight: 600;
            padding: 3px 6px;
            border-radius: 6px;
            margin-left: 6px;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.3);
        }

        /* Submenu */
        .sidebar-menu .submenu {
            list-style: none;
            padding-left: 30px;
            margin: 0;
            display: none;
        }

        .sidebar-menu .submenu.show { display: block; }

        .sidebar-menu .submenu a {
            padding: 8px 12px;
            font-size: 0.82rem;
        }

        .sidebar-menu .submenu a::before { display: none; }

        /* Main Content */
        .main-wrapper { margin-left: var(--sidebar-width); min-height: 100vh; transition: var(--transition); }

        /* Top Bar */
        .topbar {
            position: sticky;
            top: 0;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            padding: 0 20px;
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 100;
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }

        .topbar h1 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            margin: 3px 0 0;
        }

        .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
        }

        .breadcrumb span { color: var(--text-muted); }

        .topbar-right { display: flex; align-items: center; gap: 10px; }

        /* Search Box */
        .search-box {
            position: relative;
            width: 260px;
        }

        .search-box input {
            width: 100%;
            padding: 9px 14px 9px 38px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            font-size: 0.85rem;
            background: var(--bg-body);
            transition: var(--transition);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Topbar Buttons */
        .topbar-btn {
            width: 38px;
            height: 38px;
            border-radius: var(--border-radius-sm);
            border: none;
            background: var(--bg-body);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .topbar-btn:hover {
            background: var(--primary);
            color: white;
        }

        .topbar-btn i {
            font-size: 1rem;
        }

        .topbar-btn .badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background: var(--danger);
            color: white;
            font-size: 0.6rem;
            padding: 2px 5px;
            border-radius: 8px;
            font-weight: 600;
        }

        .topbar-actions {
            display: flex;
            gap: 6px;
        }

        /* User Dropdown */
        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 10px 5px 5px;
            background: var(--bg-body);
            border-radius: 20px;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .user-dropdown .dropdown-toggle:hover { background: var(--border-color); }

        .user-dropdown .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .user-dropdown .user-info { text-align: left; }

        .user-dropdown .user-name {
            font-weight: 600;
            font-size: 0.82rem;
            color: var(--text-primary);
        }

        .user-dropdown .user-role {
            font-size: 0.68rem;
            color: var(--text-muted);
        }

        .user-dropdown .dropdown-menu {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            padding: 6px;
            min-width: 190px;
        }

        .user-dropdown .dropdown-item {
            border-radius: 6px;
            padding: 9px 12px;
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .user-dropdown .dropdown-item:hover {
            background: var(--hover-bg);
            color: var(--primary);
        }

        /* Main Content Area */
        .main-content { padding: 24px; }

        /* Stat Cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--bg-card);
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent-color);
            opacity: 0;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--accent-color-light);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 14px;
            transition: var(--transition);
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.08);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .stat-card .stat-icon.orders { background: var(--accent-orders-light); color: var(--accent-orders); }
        .stat-card .stat-icon.revenue { background: var(--accent-revenue-light); color: var(--accent-revenue); }
        .stat-card .stat-icon.customers { background: var(--accent-customers-light); color: var(--accent-customers); }
        .stat-card .stat-icon.products { background: var(--accent-products-light); color: var(--accent-products); }
        .stat-card .stat-icon.analytics { background: var(--accent-analytics-light); color: var(--accent-analytics); }
        .stat-card .stat-icon.primary { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
        .stat-card .stat-icon.success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        .stat-card .stat-icon.warning { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .stat-card .stat-icon.danger { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
        .stat-card .stat-icon.info { background: rgba(6, 182, 212, 0.1); color: var(--info); }

        .stat-card .stat-content h3 {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2px;
            letter-spacing: -0.5px;
        }

        .stat-card .stat-content p {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin: 0 0 4px 0;
            font-weight: 500;
        }

        .stat-card .stat-content small {
            font-size: 0.72rem;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .stat-card .stat-trend {
            position: absolute;
            top: 16px;
            right: 16px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 20px;
        }

        .stat-card .stat-trend.positive {
            background: var(--accent-revenue-light);
            color: var(--accent-revenue);
        }

        .stat-card .stat-trend.negative {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* Table Card */
        .table-card {
            background: var(--bg-card);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .table-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .table-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .table-card .card-header h3 {
            font-size: 1rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-card .card-header h3 i {
            font-size: 1.1rem;
            opacity: 0.7;
        }

        .table-card .table { margin-bottom: 0; }

        .table-card th {
            background: var(--hover-bg);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 16px;
            border: none;
            white-space: nowrap;
        }

        .table-card td {
            padding: 14px 16px;
            border-color: var(--border-color);
            vertical-align: middle;
            font-size: 0.87rem;
            transition: var(--transition);
        }

        .table-card tbody tr {
            transition: var(--transition);
        }

        .table-card tbody tr:hover {
            background: var(--hover-bg);
        }

        .table-card tbody tr:hover td {
            color: var(--text-primary);
        }

        .table-card .card-body {
            padding: 0;
        }

        .table-card .empty-state {
            padding: 48px 24px;
            text-align: center;
        }

        .table-card .empty-state i {
            font-size: 2.5rem;
            color: var(--text-muted);
            opacity: 0.5;
            margin-bottom: 12px;
        }

        .table-card .empty-state p {
            color: var(--text-muted);
            margin: 0;
        }

        .table-card .product-img {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 6px;
        }

        /* Action Buttons */
        .action-btns { display: flex; gap: 4px; flex-wrap: nowrap; }

        .action-btns button, .action-btns a {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            color: white;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        .action-btns button:hover, .action-btns a:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        .action-btns .edit { background: var(--info); }
        .action-btns .delete { background: var(--danger); }
        .action-btns .view { background: var(--primary); }

        /* Badges */
        .badge {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .badge.bg-success { background: var(--accent-revenue-light) !important; color: var(--accent-revenue) !important; }
        .badge.bg-warning { background: var(--accent-customers-light) !important; color: var(--accent-customers) !important; }
        .badge.bg-danger { background: rgba(239, 68, 68, 0.1) !important; color: var(--danger) !important; }
        .badge.bg-info { background: var(--accent-products-light) !important; color: var(--accent-products) !important; }
        .badge.bg-primary { background: var(--accent-orders-light) !important; color: var(--accent-orders) !important; }
        .badge.bg-secondary { background: var(--hover-bg) !important; color: var(--text-secondary) !important; }
        .badge.bg-purple { background: var(--accent-orders-light) !important; color: var(--accent-orders) !important; }
        .badge.bg-pink { background: var(--accent-analytics-light) !important; color: var(--accent-analytics) !important; }

        /* Buttons */
        .btn {
            font-weight: 500;
            border-radius: var(--border-radius-sm);
            transition: var(--transition);
            padding: 10px 18px;
            font-size: 0.875rem;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            box-shadow: 0 2px 4px rgba(99, 102, 241, 0.2);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            background: transparent;
        }

        .btn-outline:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
            border-color: var(--primary);
            transform: translateY(-1px);
        }

        .btn-success { background: var(--success); border-color: var(--success); }
        .btn-danger { background: var(--danger); border-color: var(--danger); }
        .btn-sm { font-size: 0.8rem; padding: 6px 12px; }

        .btn-group .btn {
            border-radius: 0;
        }

        .btn-group .btn:first-child {
            border-radius: var(--border-radius-sm) 0 0 var(--border-radius-sm);
        }

        .btn-group .btn:last-child {
            border-radius: 0 var(--border-radius-sm) var(--border-radius-sm) 0;
        }

        .btn-group .btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        /* Form Controls */
        .form-control, .form-select {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            padding: 10px 14px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Pagination */
        .pagination-custom {
            display: flex;
            justify-content: center;
            padding: 16px;
            gap: 4px;
        }

        .pagination-custom .page-link {
            color: var(--text-primary);
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 8px 14px;
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .pagination-custom .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .pagination-custom .page-link:hover {
            background: var(--hover-bg);
            border-color: var(--primary);
        }

        /* Alerts */
        .alert {
            border-radius: var(--border-radius-sm);
            border: none;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: var(--shadow-sm);
        }

        .alert-success {
            background: var(--accent-revenue-light);
            color: var(--accent-revenue);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .alert-warning {
            background: var(--accent-customers-light);
            color: var(--accent-customers);
        }

        .alert i {
            font-size: 1.1rem;
        }

        .alert .btn-close {
            opacity: 0.6;
        }

        .alert .btn-close:hover {
            opacity: 1;
        }

        /* Modal */
        .modal-content { border: none; border-radius: var(--border-radius); }
        .modal-header { border-bottom: 1px solid var(--border-color); padding: 18px 24px; }
        .modal-body { padding: 24px; }
        .modal-footer { border-top: 1px solid var(--border-color); padding: 16px 24px; }
        .modal-title { font-weight: 600; }

        /* Mobile Header */
        .mobile-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 56px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            padding: 0 12px;
            align-items: center;
            justify-content: space-between;
            z-index: 1001;
        }

        .mobile-header .brand {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: 0.3px;
        }

        .mobile-header .brand span { color: var(--primary); }

        .mobile-header .mobile-actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .mobile-header .mobile-btn {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            border: none;
            background: var(--bg-body);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .mobile-header .mobile-btn:hover { background: var(--primary); color: white; }

        .mobile-header .mobile-btn.active { background: var(--primary); color: white; }

        .mobile-header .mobile-avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .sidebar-overlay.active {
                display: block;
            }

            .mobile-header {
                display: flex;
            }

            .main-wrapper {
                margin-left: 0;
            }

            .topbar {
                padding: 12px 16px;
                height: auto;
                min-height: 60px;
            }

            .topbar-left { gap: 10px; }
            .topbar h1 { font-size: 1.1rem; }
            .breadcrumb { display: none; }

            .search-box {
                display: none;
            }

            .main-content {
                padding: 75px 12px 16px;
            }

            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
                margin-bottom: 16px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-card .stat-icon {
                width: 36px;
                height: 36px;
                font-size: 1.1rem;
                margin-bottom: 10px;
            }

            .stat-card .stat-content h3 {
                font-size: 1.2rem;
            }

            .stat-card .stat-content p {
                font-size: 0.8rem;
            }

            .table-card {
                margin-bottom: 16px;
            }

            .table-card .card-header {
                padding: 14px;
            }

            .table-card .card-header h3 {
                font-size: 0.9rem;
            }

            .table-card th, .table-card td {
                padding: 10px 12px;
                font-size: 0.82rem;
            }

            .action-btns {
                flex-wrap: nowrap;
                gap: 4px;
            }

            .action-btns button, .action-btns a {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 768px) {
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }

            .stat-card {
                padding: 12px;
            }

            .stat-card .stat-icon {
                width: 32px;
                height: 32px;
                font-size: 1rem;
            }

            .stat-card .stat-content h3 {
                font-size: 1.1rem;
            }

            .stat-card .stat-content p {
                font-size: 0.75rem;
            }

            .stat-card .stat-content small {
                font-size: 0.65rem;
            }

            .row {
                --bs-gutter-y: 12px;
            }

            .table-card .card-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

            .table-card .card-header .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            /* Topbar Mobile */
            .topbar {
                padding: 10px 12px;
            }

            .topbar h1 {
                font-size: 1rem;
            }

            .topbar-right {
                gap: 6px;
            }

            .topbar-btn {
                width: 34px;
                height: 34px;
            }

            .topbar-btn i {
                font-size: 0.9rem;
            }

            .topbar-actions {
                gap: 4px;
            }

            .user-dropdown .avatar {
                width: 32px;
                height: 32px;
                font-size: 0.85rem;
            }

            .user-dropdown .user-info {
                display: none;
            }

            /* Mobile Header */
            .mobile-header {
                height: 56px;
                padding: 0 12px;
            }

            .mobile-header .brand {
                font-size: 0.9rem;
            }

            .mobile-header .mobile-btn {
                width: 34px;
                height: 34px;
            }

            /* Content */
            .main-content {
                padding: 70px 10px 12px;
            }

            /* Stats */
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
                margin-bottom: 12px;
            }

            .stat-card {
                padding: 12px;
                border-radius: 8px;
            }

            .stat-card .stat-icon {
                width: 30px;
                height: 30px;
                font-size: 0.9rem;
                margin-bottom: 8px;
                border-radius: 6px;
            }

            .stat-card .stat-content h3 {
                font-size: 1rem;
                margin-bottom: 2px;
            }

            .stat-card .stat-content p {
                font-size: 0.7rem;
                margin-bottom: 0;
            }

            .stat-card .stat-content small {
                font-size: 0.6rem;
            }

            /* Tables */
            .table-card {
                border-radius: 8px;
                margin-bottom: 12px;
            }

            .table-card .card-header {
                padding: 12px;
            }

            .table-card .card-header h3 {
                font-size: 0.85rem;
            }

            .table-card th, .table-card td {
                padding: 8px 10px;
                font-size: 0.78rem;
            }

            .table-card th {
                font-size: 0.65rem;
            }

            .table-card .product-img,
            .table-card .product-img-placeholder {
                width: 36px;
                height: 36px;
            }

            /* Action Buttons */
            .action-btns button, .action-btns a {
                width: 28px;
                height: 28px;
                font-size: 0.75rem;
            }

            .action-btns button i, .action-btns a i {
                font-size: 0.75rem;
            }

            /* Badges */
            .badge {
                font-size: 0.65rem;
                padding: 3px 6px;
            }

            /* Buttons */
            .btn {
                font-size: 0.8rem;
                padding: 8px 12px;
            }

            .btn-sm {
                font-size: 0.75rem;
                padding: 6px 10px;
            }

            /* Forms */
            .form-control, .form-select {
                font-size: 0.85rem;
                padding: 8px 12px;
            }

            .form-label {
                font-size: 0.8rem;
            }

            /* Modal */
            .modal-content {
                border-radius: 8px;
            }

            .modal-header {
                padding: 14px 16px;
            }

            .modal-body {
                padding: 16px;
            }

            .modal-footer {
                padding: 12px 16px;
            }

            .modal-title {
                font-size: 1rem;
            }

            /* Quick Actions Grid */
            .row .col-6 {
                padding-left: 6px;
                padding-right: 6px;
            }

            .row .col-6 .btn {
                padding: 10px 8px;
                font-size: 0.75rem;
            }

            .row .col-6 .btn i {
                font-size: 0.9rem;
            }

            /* Pagination */
            .pagination-custom {
                padding: 12px;
            }

            .pagination-custom .page-link {
                padding: 6px 10px;
                font-size: 0.8rem;
            }

            /* Alerts */
            .alert {
                padding: 10px 14px;
                font-size: 0.85rem;
            }

            /* Sidebar */
            .sidebar {
                width: 260px;
            }

            .sidebar-brand {
                padding: 16px;
            }

            .sidebar-brand .logo-icon {
                width: 36px;
                height: 36px;
                font-size: 1rem;
            }

            .sidebar-brand .logo-text {
                font-size: 0.9rem;
            }

            .sidebar-section {
                padding: 10px 8px;
            }

            .sidebar-section-title {
                font-size: 0.6rem;
                padding: 6px 10px 2px;
            }

            .sidebar-menu a {
                padding: 10px 12px;
                font-size: 0.85rem;
            }

            .sidebar-menu a i {
                font-size: 1rem;
                width: 20px;
            }
        }

        /* Extra Small Devices */
        @media (max-width: 375px) {
            .stat-grid {
                grid-template-columns: 1fr 1fr;
                gap: 6px;
            }

            .stat-card {
                padding: 10px;
            }

            .stat-card .stat-icon {
                width: 28px;
                height: 28px;
                font-size: 0.85rem;
            }

            .stat-card .stat-content h3 {
                font-size: 0.95rem;
            }

            .stat-card .stat-content p {
                font-size: 0.65rem;
            }

            .main-content {
                padding: 65px 8px 10px;
            }

            .topbar h1 {
                font-size: 0.9rem;
            }

            .topbar-btn {
                width: 32px;
                height: 32px;
            }

            .table-card th, .table-card td {
                padding: 6px 8px;
                font-size: 0.72rem;
            }

            .action-btns button, .action-btns a {
                width: 26px;
                height: 26px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Mobile Header -->
    <div class="mobile-header">
        <button class="mobile-btn" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
        <div class="brand">LUXE <span>ESSENCE</span></div>
        <div class="mobile-actions">
            <a href="{{ route('index') }}" target="_blank" class="mobile-btn" title="View Site">
                <i class="bi bi-globe2"></i>
            </a>
            <button class="mobile-btn" id="mobileNotificationBtn" title="Notifications">
                <i class="bi bi-bell"></i>
            </button>
            <div class="user-dropdown dropdown">
                <button class="bg-transparent border-0 p-0" type="button" data-bs-toggle="dropdown">
                    <div class="mobile-avatar-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text text-muted fw-bold">Admin</span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <div class="logo-icon"><i class="bi bi-diamond"></i></div>
            <div class="logo-text">LUXE <span>ESSENCE</span></div>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Main</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.analytics') }}" class="{{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
                        <i class="bi bi-graph-up"></i> Analytics
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Catalog</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories') ? 'active' : '' }}">
                        <i class="bi bi-folder"></i> Categories
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> Products
                        @if(($adminProductCount ?? 0) > 0)
                        <span class="badge-count">{{ $adminProductCount }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                        <i class="bi bi-cart"></i> Orders
                        @if(($adminPendingOrderCount ?? 0) > 0)
                        <span class="badge-count">{{ $adminPendingOrderCount }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coupons') }}" class="{{ request()->routeIs('admin.coupons*') ? 'active' : '' }}">
                        <i class="bi bi-ticket-perforated"></i> Coupons
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Customers</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="#" data-bs-toggle="collapse" data-bs-target="#userMenu">
                        <i class="bi bi-people"></i> Users
                        <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
                    </a>
                    <ul class="submenu collapse {{ request()->routeIs('admin.users*') ? 'show' : '' }}" id="userMenu">
                        <li><a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">All Users</a></li>
                        <li><a href="{{ route('admin.users.roles') }}" class="{{ request()->routeIs('admin.users.roles') ? 'active' : '' }}">Roles</a></li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Marketing</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.seo') }}" class="{{ request()->routeIs('admin.seo') ? 'active' : '' }}">
                        <i class="bi bi-search"></i> SEO Management
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.testimonials') }}" class="{{ request()->routeIs('admin.settings.testimonials') ? 'active' : '' }}">
                        <i class="bi bi-chat-quote"></i> Testimonials
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <div class="sidebar-section-title">Settings</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') || request()->routeIs('admin.security*') || request()->routeIs('admin.cms.*') || request()->routeIs('admin.sections.*') || request()->routeIs('admin.hero-slider*') ? 'active' : '' }}">
                        <i class="bi bi-gear"></i> Settings
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('index') }}" target="_blank">
                        <i class="bi bi-globe2"></i> View Website
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="#" onclick="this.parentElement.submit(); return false;">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Bar -->
        <header class="topbar">
            <div class="topbar-left">
                <h1>@yield('title', 'Dashboard')</h1>
                <nav class="breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                    <span>/</span>
                    <span>@yield('title', 'Dashboard')</span>
                </nav>
            </div>
            <div class="topbar-right">
                <div class="search-box d-none d-md-block">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Quick search..." id="quickSearch">
                </div>
                <div class="topbar-actions">
                    <button class="topbar-btn" title="Notifications" id="notificationBtn">
                        <i class="bi bi-bell"></i>
                        @php $notifCount = ($adminPendingOrderCount ?? 0) + ($adminLowStockCount ?? 0); @endphp
                        @if($notifCount > 0)
                        <span class="badge">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
                        @endif
                    </button>
                    <button class="topbar-btn" title="Refresh" onclick="location.reload()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>
                <div class="user-dropdown dropdown">
                    <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <div class="avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
                        <div class="user-info d-none d-lg-block">
                            <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                            <div class="user-role">Administrator</div>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted">Signed in as<br><strong>{{ Auth::user()->email ?? 'admin@luxe.com' }}</strong></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('admin.users.edit', Auth::id()) ?? '#' }}"><i class="bi bi-person me-2"></i> Profile</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ Session::get('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(Session::has('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ Session::get('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Modals Section -->
    @yield('modals')

    <!-- Global Loader -->
    <div id="globalLoader" style="display:none; position:fixed; inset:0; background: rgba(255,255,255,0.65); z-index:2100; align-items:center; justify-content:center;">
        <div class="d-flex align-items-center justify-content-center" style="height:100%;">
            <div class="spinner-border text-primary" role="status" style="width:3rem; height:3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index:2200;">
        <div id="toastContainer"></div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
            menuToggle.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        }

        menuToggle?.addEventListener('click', toggleSidebar);

        sidebarOverlay?.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            menuToggle.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Close sidebar on link click (mobile)
        function closeSidebarOnMobile() {
            if (window.innerWidth < 992) {
                document.querySelectorAll('.sidebar-menu a:not([data-bs-toggle])').forEach(function(link) {
                    link.addEventListener('click', function() {
                        sidebar.classList.remove('active');
                        sidebarOverlay.classList.remove('active');
                        menuToggle.classList.remove('active');
                        document.body.style.overflow = '';
                    });
                });
            }
        }

        closeSidebarOnMobile();

        // Re-check on resize
        window.addEventListener('resize', closeSidebarOnMobile);

        // Touch swipe to close sidebar
        let touchStartX = 0;
        let touchEndX = 0;

        document.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        }, false);

        document.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            if (window.innerWidth < 992 && sidebar.classList.contains('active')) {
                if (touchStartX - touchEndX > 100) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                    menuToggle.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }
        }, false);
    </script>
    <script>
        // Global loader and toast helpers
        function showGlobalLoader() {
            const g = document.getElementById('globalLoader');
            if (g) g.style.display = 'flex';
        }

        function hideGlobalLoader() {
            const g = document.getElementById('globalLoader');
            if (g) g.style.display = 'none';
        }

        function showToast(type, message, options = {}) {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const toastId = 'toast-' + Date.now();
            const toast = document.createElement('div');
            toast.className = 'toast align-items-center text-bg-' + (type || 'primary') + ' border-0';
            toast.id = toastId;
            toast.role = 'alert';
            toast.ariaLive = 'assertive';
            toast.ariaAtomic = 'true';
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
            container.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast, { delay: options.delay || 4000 });
            bsToast.show();
            // remove after hidden
            toast.addEventListener('hidden.bs.toast', function () { toast.remove(); });
        }

        // Wrapper for fetch with global loader + toast error handling
        async function apiFetch(url, opts = {}) {
            opts.headers = opts.headers || {};
            // ensure JSON + CSRF for Laravel
            opts.headers['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            opts.headers['Accept'] = opts.headers['Accept'] || 'application/json';

            try {
                showGlobalLoader();
                const res = await fetch(url, opts);
                hideGlobalLoader();

                let payload = null;
                try { payload = await res.json(); } catch (e) { payload = null; }

                if (!res.ok) {
                    const msg = payload?.message || res.statusText || 'Request failed';
                    showToast('danger', msg);
                    const err = new Error(msg);
                    err.response = res;
                    throw err;
                }

                if (payload && payload.success === false) {
                    showToast('danger', payload.message || 'Request failed');
                }

                return payload ?? res;
            } catch (err) {
                hideGlobalLoader();
                if (err && !err._handled) {
                    showToast('danger', err.message || 'Network error');
                }
                throw err;
            }
        }

        async function ajaxFormSubmit(form, options = {}) {
            const method = (form.getAttribute('method') || 'POST').toUpperCase();
            const action = form.getAttribute('action');
            const formData = new FormData(form);
            const body = options.body || formData;
            const headers = options.headers || {};

            if (!headers['Accept']) headers['Accept'] = 'application/json';
            if (body instanceof FormData) {
                headers['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            }

            const response = await fetch(action, {
                method: method === 'GET' ? 'GET' : 'POST',
                headers,
                body: method === 'GET' ? undefined : body,
            });

            let payload = null;
            try { payload = await response.json(); } catch (e) {}

            if (!response.ok) {
                const msg = payload?.message || 'Request failed';
                showToast('danger', msg);
                const err = new Error(msg);
                err.response = response;
                throw err;
            }

            if (payload?.success !== false) {
                showToast('success', payload?.message || 'Saved successfully');
            }

            return payload;
        }

        document.addEventListener('submit', function(e) {
            const form = e.target.closest('form[data-ajax="true"], form.ajax-form');
            if (!form) return;
            e.preventDefault();

            const refresh = form.dataset.refresh || form.getAttribute('data-refresh') || '';
            ajaxFormSubmit(form).then((payload) => {
                if (refresh === 'reload') {
                    setTimeout(() => window.location.reload(), 500);
                    return;
                }

                const target = form.dataset.target ? document.querySelector(form.dataset.target) : null;
                if (target && payload && payload.html) target.innerHTML = payload.html;

                if (payload && payload.redirect) {
                    window.location.href = payload.redirect;
                }
            }).catch(() => {});
        });

        document.addEventListener('change', function(e) {
            const form = e.target.closest('form[data-auto-submit="true"]');
            if (form) form.requestSubmit();
        });
    </script>
    @stack('scripts')
    
    <!-- Real-time Admin CRUD Operations -->
    <script>
    (function() {
        'use strict';
        
        // CRUD Operations
        window.adminCRUD = {
            // AJAX request wrapper
            async request(url, options = {}) {
                const config = {
                    method: options.method || 'GET',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        ...options.headers
                    },
                    ...options
                };
                
                if (options.body) {
                    config.body = typeof options.body === 'string' ? options.body : JSON.stringify(options.body);
                }
                
                try {
                    const res = await fetch(url, config);
                    const data = await res.json();
                    
                    if (!res.ok) {
                        throw new Error(data.message || 'Request failed');
                    }
                    
                    return data;
                } catch (err) {
                    showToast('danger', err.message);
                    throw err;
                }
            },
            
            // Create resource
            async create(url, data) {
                return this.request(url, {
                    method: 'POST',
                    body: data
                });
            },
            
            // Update resource  
            async update(url, data) {
                return this.request(url, {
                    method: 'PUT',
                    body: data
                });
            },
            
            // Delete resource
            async delete(url) {
                return this.request(url, {
                    method: 'DELETE'
                });
            },
            
            // Search with debounce
            search(input, callback, delay = 300) {
                let timer;
                input.addEventListener('input', function() {
                    clearTimeout(timer);
                    timer = setTimeout(() => callback(this.value), delay);
                });
            }
        };
        
        // Global delete handler
        document.addEventListener('click', function(e) {
            const deleteBtn = e.target.closest('[data-delete]');
            if (deleteBtn && confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
                const url = deleteBtn.href || deleteBtn.dataset.delete;
                
                adminCRUD.delete(url).then(() => {
                    showToast('success', 'Deleted successfully');
                    // Remove row with animation
                    const row = deleteBtn.closest('tr');
                    if (row) {
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(-20px)';
                        setTimeout(() => row.remove(), 300);
                    }
                    // Or reload page
                    setTimeout(() => window.location.reload(), 500);
                }).catch(() => {});
            }
        });
        
        // Batch operations
        window.adminBatch = {
            selected: new Set(),
            
            toggle(id) {
                if (this.selected.has(id)) {
                    this.selected.delete(id);
                } else {
                    this.selected.add(id);
                }
            },
            
            selectAll(tableId) {
                const checkboxes = document.querySelectorAll('#' + tableId + ' input[type="checkbox"]');
                checkboxes.forEach(cb => cb.checked = this.selected.size > 0);
            },
            
            getSelected() {
                return Array.from(this.selected);
            },
            
            async deleteSelected(url) {
                if (this.selected.size === 0) return;
                if (!confirm('Delete ' + this.selected.size + ' items?')) return;
                
                return adminCRUD.post(url, { ids: this.getSelected() });
            }
        };
        
    })();
    </script>
    
    <!-- Real-time Admin System -->
    <script>
    (function() {
        'use strict';
        
        // Real-time polling configuration
        const POLL_INTERVAL = 30000; // 30 seconds
        let pollTimers = {};
        let lastUpdate = {};
        let isOnline = navigator.onLine;
        
        // Online/Offline detection
        window.addEventListener('online', function() {
            isOnline = true;
            showToast('success', 'Connection restored');
            resumePolling();
        });
        
        window.addEventListener('offline', function() {
            isOnline = false;
            showToast('warning', 'No internet connection');
            pausePolling();
        });
        
        // Polling functions
        function startPolling(key, url, callback, interval) {
            if (pollTimers[key]) clearInterval(pollTimers[key]);
            
            // Initial fetch
            if (typeof callback === 'function') {
                fetch(url, { headers: { 'X-CSRF-TOKEN': csrfToken } })
                    .then(res => res.json())
                    .then(callback)
                    .catch(console.error);
            }
            
            // Set up polling
            pollTimers[key] = setInterval(function() {
                if (isOnline && document.visibilityState === 'visible') {
                    fetch(url, { headers: { 'X-CSRF-TOKEN': csrfToken } })
                        .then(res => res.json())
                        .then(callback)
                        .catch(console.error);
                }
            }, interval || POLL_INTERVAL);
        }
        
        function stopPolling(key) {
            if (pollTimers[key]) {
                clearInterval(pollTimers[key]);
                delete pollTimers[key];
            }
        }
        
        function pausePolling() {
            Object.values(pollTimers).forEach(timer => clearInterval(timer));
        }
        
        function resumePolling() {
            // Resume will be triggered by page visibility
        }
        
        // Visibility API for pausing when tab is hidden
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible' && isOnline) {
                // Refresh all polling data
                document.dispatchEvent(new CustomEvent('admin:refresh'));
            }
        });
        
        // Auto-refresh dashboard stats every 30 seconds
        if (window.location.pathname.includes('/admin/dashboard')) {
            startPolling('dashboard', '/admin/dashboard?ajax=1', function(data) {
                const statCards = document.querySelectorAll('.stat-card');
                if (statCards.length && data) {
                    // Update stats dynamically
                    const orders = statCards[0]?.querySelector('h3');
                    if (orders && data.totalOrders !== undefined) orders.textContent = data.totalOrders;
                    
                    const revenue = statCards[1]?.querySelector('h3');
                    if (revenue && data.totalRevenue !== undefined) revenue.textContent = data.totalRevenue;
                }
            }, 30000);
        }
        
        // Live order notifications
        startPolling('notifications', '/admin/dashboard/insights', function(data) {
            document.dispatchEvent(new CustomEvent('admin:notification', { detail: data }));
        }, 60000);
        
        // Export functions to window for global access
        window.adminPoll = { startPolling, stopPolling, pausePolling, resumePolling };
        
    })();
    </script>
</body>
</html>
