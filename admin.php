<!DOCTYPE html>

<html lang="om" dir="ltr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - GAREE FAARUU YMYHKAO</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Ethiopic:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Base styles */
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            font-family: 'Noto Sans Ethiopic', sans-serif;
        }
        
        /* Header - Fixed for both desktop and mobile */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 2000;
            background: #2c1810;
        }
        
        .header-top .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            flex: 1;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        /* Admin Container */
        .admin-container {
            display: flex;
            height: calc(100vh - 80px);
            overflow: hidden;
            margin-top: 80px;
        }
        
        /* Sidebar - Fixed for desktop */
        .admin-sidebar {
            width: 250px;
            background: #2c1810;
            color: white;
            padding: 20px 0;
            flex-shrink: 0;
            overflow-y: auto;
            position: fixed;
            top: 80px;
            left: 0;
            height: calc(100vh - 80px);
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        
        /* Main Content - Scrollable only */
        .admin-content {
            flex: 1;
            padding: 30px;
            background: #f8f9fa;
            overflow-y: auto;
            height: calc(100vh - 80px);
            margin-left: 250px;
        }
        
        /* Menu Toggle - Mobile only */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 10px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .menu-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        /* Sidebar Menu Styles */
        .admin-sidebar h3 {
            padding: 0 20px;
            margin-bottom: 20px;
            color: #d4af37;
        }
        
        .admin-menu {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .admin-menu li {
            margin-bottom: 2px;
        }
        
        .admin-menu a {
            display: block;
            padding: 15px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .admin-menu a:hover,
        .admin-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #d4af37;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .admin-sidebar {
                transform: translateX(-100%);
            }
            
            .admin-sidebar.active {
                transform: translateX(0);
            }
            
            .admin-content {
                margin-left: 0;
            }
            
            .header-top .container {
                padding: 0 15px;
            }
            
            .logo h1 {
                font-size: 18px;
            }
            
            .logo span {
                display: none;
            }
            
            .user-info span {
                display: none;
            }
            
            .header-actions .btn {
                padding: 8px 12px;
                font-size: 12px;
            }
        }
        
        /* Button Styles */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #2c1810;
            color: white;
        }
        
        .btn-primary:hover {
            background: #4a2c1a;
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #555;
            border: 1px solid #e0e0e0;
        }
        
        .btn-secondary:hover {
            background: #e9ecef;
        }
        
        /* User Info Styles */
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-right: 15px;
        }
        
        .user-info span {
            color: white;
            font-size: 0.9rem;
        }
        
        .role-badge {
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        
        /* Content Section Styles */
        .content-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-header h2 {
            color: #2c1810;
            margin: 0;
        }
        
        .hidden {
            display: none;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #d4af37;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
        }
        
        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .data-table th,
        .data-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .data-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c1810;
        }
        
        .data-table tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        /* Calendar Styles */
        .calendar-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .calendar-nav {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .calendar-nav h3 {
            margin: 0;
            color: #2c1810;
            min-width: 200px;
            text-align: center;
        }
        
        .calendar-grid {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background: #f8f9fa;
            font-weight: 600;
            color: #2c1810;
        }
        
        .calendar-weekdays div {
            padding: 15px 5px;
            text-align: center;
            border-right: 1px solid #e0e0e0;
        }
        
        .calendar-weekdays div:last-child {
            border-right: none;
        }
        
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
        }
        
        .calendar-day {
            min-height: 80px;
            padding: 10px 5px;
            border-right: 1px solid #e0e0e0;
            border-top: 1px solid #e0e0e0;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .calendar-day:nth-child(7n) {
            border-right: none;
        }
        
        .calendar-day:hover {
            background: #f8f9fa;
        }
        
        .calendar-day.has-event {
            background: #fff3cd;
        }
        
        .calendar-day.today {
            background: #d4af37;
            color: white;
            font-weight: bold;
        }
        
        .events-list {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        /* Reports Styles */
        .report-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .report-filters {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-group label {
            font-weight: 500;
            color: #2c1810;
        }
        
        .filter-group input,
        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
        }
        
        .trend-up {
            color: #28a745;
            font-weight: 500;
        }
        
        .trend-down {
            color: #dc3545;
            font-weight: 500;
        }
        
        /* Settings Styles */
        .settings-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .settings-tabs {
            display: flex;
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 20px;
        }
        
        .tab-btn {
            background: none;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .tab-btn:hover {
            background: #f8f9fa;
        }
        
        .tab-btn.active {
            border-bottom-color: #d4af37;
            color: #d4af37;
        }
        
        .settings-tab-content {
            display: none;
        }
        
        .settings-tab-content.active {
            display: block;
        }
        
        .settings-group {
            display: grid;
            gap: 20px;
        }
        
        .setting-item {
            display: grid;
            gap: 8px;
        }
        
        .setting-item label {
            font-weight: 500;
            color: #2c1810;
        }
        
        .form-input {
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #d4af37;
        }
        
        .form-input[type="checkbox"] {
            width: auto;
            margin-right: 8px;
        }
        
        .checkbox-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: normal;
        }
        
        .backup-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        small {
            color: #666;
            font-size: 0.85rem;
        }
    </style>

</head>

<body>

    <header class="header">

        <div class="header-top">

            <div class="container">

                <div class="logo">

                    <img src="images/logo.png" alt="GAREE FAARUU YMYHKAO logo" class="church-logo">

                    <h1>Admin Dashboard</h1>

                    <span>GAREE FAARUU YMYHKAO</span>

                </div>

                <div class="header-actions">

                    <div class="user-info">

                        <span id="welcomeMessage">Welcome, Admin</span>

                        <span class="role-badge" id="userRole">admin</span>

                    </div>

                    <button class="menu-toggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars" id="menu-icon"></i>
                    </button>

                    <a href="index.html" class="btn btn-secondary">

                        <i class="fas fa-home"></i> Home

                    </a>

                </div>

            </div>

        </div>

    </header>



    <div class="admin-container">

        <aside class="admin-sidebar">

            <h3>Admin Menu</h3>

            <ul class="admin-menu">

                <li><a href="#" onclick="showSection('dashboard')" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>

                <li><a href="#" onclick="showSection('hymns')"><i class="fas fa-music"></i> Faarfannaa</a></li>

                <li><a href="#" onclick="showSection('categories')"><i class="fas fa-tags"></i> Gosaawwan</a></li>

                <li><a href="#" onclick="showSection('users')"><i class="fas fa-users"></i> Fayyadamaa</a></li>

                <li><a href="#" onclick="showSection('calendar')"><i class="fas fa-calendar"></i> Baatilee</a></li>

                <li><a href="#" onclick="showSection('reports')"><i class="fas fa-chart-bar"></i> Akkaawwan</a></li>

                <li><a href="#" onclick="showSection('settings')"><i class="fas fa-cog"></i> Settings</a></li>

                <li><a href="upload.php"><i class="fas fa-plus"></i> Upload Faarfannaa</a></li>

                <li><a href="#" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</a></li>

            </ul>

        </aside>



        <main class="admin-content">

            <!-- Dashboard Section -->

            <section id="dashboard-section" class="content-section">

                <div class="section-header">

                    <h2>Dashboard</h2>

                </div>

                

                <div class="stats-grid">

                    <div class="stat-card">

                        <div class="stat-number" id="totalHymns">0</div>

                        <div class="stat-label">Total Hymns</div>

                    </div>

                    <div class="stat-card">

                        <div class="stat-number" id="totalUsers">1</div>

                        <div class="stat-label">Users</div>

                    </div>

                    <div class="stat-card">

                        <div class="stat-number" id="todayPlays">0</div>

                        <div class="stat-label">Today's Plays</div>

                    </div>

                    <div class="stat-card">

                        <div class="stat-number" id="storageUsed">0 KB</div>

                        <div class="stat-label">Storage Used</div>

                    </div>

                </div>



                <div class="section-header">

                    <h3>Recent Activity</h3>

                </div>

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>Time</th>

                            <th>User</th>

                            <th>Action</th>

                            <th>Details</th>

                        </tr>

                    </thead>

                    <tbody id="recentActivity">

                        <!-- Activity will be loaded dynamically -->

                    </tbody>

                </table>

            </section>



            <!-- Hymns Section -->

            <section id="hymns-section" class="content-section hidden">

                <div class="section-header">

                    <h2>Manage Hymns</h2>

                    <a href="upload.php" class="btn btn-primary">

                        <i class="fas fa-plus"></i> Add New Hymn

                    </a>

                </div>

                

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Title</th>

                            <th>Category</th>

                            <th>Duration</th>

                            <th>Status</th>

                            <th>Plays</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody id="hymnsTable">

                        <!-- Hymns will be loaded dynamically -->

                    </tbody>

                </table>

            </section>

            <!-- Categories Section -->

            <section id="categories-section" class="content-section hidden">

                <div class="section-header">

                    <h2>Manage Categories</h2>

                    <button class="btn btn-primary" onclick="openAddCategoryModal()">

                        <i class="fas fa-plus"></i> Add Category

                    </button>

                </div>

                

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Name</th>

                            <th>Description</th>

                            <th>Hymns Count</th>

                            <th>Status</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody id="categoriesTable">

                        <!-- Categories will be loaded dynamically -->

                        </tr>

                        <tr>

                            <td>003</td>

                            <td>Timkat Qulqullina</td>

                            <td>Cuuphaa</td>

                            <td>6:45</td>

                            <td><span class="status-badge status-approved">Approved</span></td>

                            <td>3,124</td>

                            <td>

                                <div class="action-buttons">

                                    <button class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>

                                    <button class="btn btn-sm btn-secondary"><i class="fas fa-play"></i></button>

                                    <button class="btn btn-sm btn-secondary"><i class="fas fa-trash"></i></button>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </section>



            <!-- Users Section -->

            <section id="users-section" class="content-section hidden">

                <div class="section-header">

                    <h2>Manage Users</h2>

                    <button class="btn btn-primary" onclick="openAddUserModal()">

                        <i class="fas fa-user-plus"></i> Add User

                    </button>

                </div>

                

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Username</th>

                            <th>Role</th>

                            <th>Status</th>

                            <th>Last Login</th>

                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody id="usersTable">

                        <!-- Users will be loaded dynamically -->

                    </tbody>

                </table>

            </section>

            <!-- Calendar Section -->
            <section id="calendar-section" class="content-section hidden">
                <div class="section-header">
                    <h2>Baatilee - Calendar</h2>
                    <button class="btn btn-primary" onclick="addCalendarEvent()">
                        <i class="fas fa-plus"></i> Add Event
                    </button>
                </div>
                
                <div class="calendar-container">
                    <div class="calendar-header">
                        <div class="calendar-nav">
                            <button class="btn btn-secondary" onclick="previousMonth()">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <h3 id="currentMonth">January 2026</h3>
                            <button class="btn btn-secondary" onclick="nextMonth()">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                        <div class="calendar-actions">
                            <button class="btn btn-secondary" onclick="goToToday()">
                                <i class="fas fa-calendar-day"></i> Today
                            </button>
                        </div>
                    </div>
                    
                    <div class="calendar-grid">
                        <div class="calendar-weekdays">
                            <div>Sun</div>
                            <div>Mon</div>
                            <div>Tue</div>
                            <div>Wed</div>
                            <div>Thu</div>
                            <div>Fri</div>
                            <div>Sat</div>
                        </div>
                        <div class="calendar-days" id="calendarDays">
                            <!-- Calendar days will be generated dynamically -->
                        </div>
                    </div>
                </div>
                
                <div class="events-list">
                    <h3>Upcoming Events</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Event</th>
                                <th>Category</th>
                                <th>Hymns</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="eventsTable">
                            <tr>
                                <td>Jan 6, 2026</td>
                                <td>Timkat - Epiphany</td>
                                <td>Cuuphaa</td>
                                <td>12 hymns</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Jan 28, 2026</td>
                                <td>Maaskaalaa - Finding of True Cross</td>
                                <td>Maaskaalaa</td>
                                <td>8 hymns</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Reports Section -->
            <section id="reports-section" class="content-section hidden">
                <div class="section-header">
                    <h2>Akkaawwan - Reports</h2>
                    <div class="report-actions">
                        <select class="btn btn-secondary" id="reportType">
                            <option value="summary">Summary Report</option>
                            <option value="detailed">Detailed Report</option>
                            <option value="usage">Usage Analytics</option>
                            <option value="popular">Popular Hymns</option>
                        </select>
                        <button class="btn btn-primary" onclick="generateReport()">
                            <i class="fas fa-chart-bar"></i> Generate Report
                        </button>
                        <button class="btn btn-secondary" onclick="exportReport()">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number">1,247</div>
                        <div class="stat-label">Total Plays</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">89</div>
                        <div class="stat-label">Active Users</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">156</div>
                        <div class="stat-label">Total Hymns</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">12</div>
                        <div class="stat-label">Categories</div>
                    </div>
                </div>
                
                <div class="report-filters">
                    <div class="filter-group">
                        <label>Date Range:</label>
                        <input type="date" id="startDate" value="2026-01-01">
                        <span>to</span>
                        <input type="date" id="endDate" value="2026-01-31">
                    </div>
                    <div class="filter-group">
                        <label>Category:</label>
                        <select id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="1">Maaskaalaa</option>
                            <option value="2">Dhaloota Kiristoos</option>
                            <option value="3">Cuuphaa</option>
                            <option value="4">Hosaa'iinaa</option>
                            <option value="5">Du'aa Ka'uumsaa</option>
                            <option value="6">Bara Haarawaa</option>
                        </select>
                    </div>
                    <button class="btn btn-secondary" onclick="applyFilters()">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                </div>
                
                <div class="report-content">
                    <h3>Usage Analytics</h3>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Hymn Title</th>
                                <th>Category</th>
                                <th>Plays</th>
                                <th>Unique Listeners</th>
                                <th>Avg. Duration</th>
                                <th>Trend</th>
                            </tr>
                        </thead>
                        <tbody id="reportsTable">
                            <tr>
                                <td>Timkat Qulqullina</td>
                                <td>Cuuphaa</td>
                                <td>342</td>
                                <td>89</td>
                                <td>4:23</td>
                                <td><span class="trend-up">↑ 12%</span></td>
                            </tr>
                            <tr>
                                <td>Maaskaalaa Marga</td>
                                <td>Maaskaalaa</td>
                                <td>278</td>
                                <td>76</td>
                                <td>3:45</td>
                                <td><span class="trend-up">↑ 8%</span></td>
                            </tr>
                            <tr>
                                <td>Hosaa na Waaqa</td>
                                <td>Hosaa'iinaa</td>
                                <td>195</td>
                                <td>54</td>
                                <td>5:12</td>
                                <td><span class="trend-down">↓ 3%</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Settings Section -->
            <section id="settings-section" class="content-section hidden">
                <div class="section-header">
                    <h2>Settings</h2>
                    <button class="btn btn-primary" onclick="saveAllSettings()">
                        <i class="fas fa-save"></i> Save All Settings
                    </button>
                </div>
                
                <div class="settings-container">
                    <div class="settings-tabs">
                        <button class="tab-btn active" onclick="showSettingsTab('general')">General</button>
                        <button class="tab-btn" onclick="showSettingsTab('privacy')">Privacy</button>
                        <button class="tab-btn" onclick="showSettingsTab('users')">Users</button>
                        <button class="tab-btn" onclick="showSettingsTab('backup')">Backup</button>
                    </div>
                    
                    <!-- General Settings -->
                    <div id="general-settings" class="settings-tab-content active">
                        <h3>General Settings</h3>
                        <div class="settings-group">
                            <div class="setting-item">
                                <label for="siteTitle">Site Title:</label>
                                <input type="text" id="siteTitle" value="GAREE FAARUU YMYHKAO" class="form-input">
                            </div>
                            <div class="setting-item">
                                <label for="siteDescription">Site Description:</label>
                                <textarea id="siteDescription" class="form-input">Ethiopian Orthodox Tewahedo Church Hymns Collection</textarea>
                            </div>
                            <div class="setting-item">
                                <label for="defaultLanguage">Default Language:</label>
                                <select id="defaultLanguage" class="form-input">
                                    <option value="om" selected>Oromo</option>
                                    <option value="en">English</option>
                                    <option value="am">Amharic</option>
                                </select>
                            </div>
                            <div class="setting-item">
                                <label for="maintenanceMode">
                                    <input type="checkbox" id="maintenanceMode"> Maintenance Mode
                                </label>
                                <small>Enable to show maintenance page to users</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Privacy Settings -->
                    <div id="privacy-settings" class="settings-tab-content">
                        <h3>Privacy Settings</h3>
                        <div class="settings-group">
                            <div class="setting-item">
                                <label for="publicAccess">
                                    <input type="checkbox" id="publicAccess" checked> Allow Public Access
                                </label>
                                <small>Allow non-registered users to browse hymns</small>
                            </div>
                            <div class="setting-item">
                                <label for="dataCollection">
                                    <input type="checkbox" id="dataCollection" checked> Collect Usage Analytics
                                </label>
                                <small>Collect anonymous usage data for improvement</small>
                            </div>
                            <div class="setting-item">
                                <label for="cookieConsent">
                                    <input type="checkbox" id="cookieConsent" checked> Require Cookie Consent
                                </label>
                                <small>Show cookie consent banner to users</small>
                            </div>
                            <div class="setting-item">
                                <label for="dataRetention">Data Retention (days):</label>
                                <input type="number" id="dataRetention" value="365" class="form-input">
                                <small>How long to keep user activity logs</small>
                            </div>
                            <div class="setting-item">
                                <label for="gdprCompliance">
                                    <input type="checkbox" id="gdprCompliance" checked> GDPR Compliance
                                </label>
                                <small>Enable GDPR data protection features</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User Settings -->
                    <div id="users-settings" class="settings-tab-content">
                        <h3>User Management Settings</h3>
                        <div class="settings-group">
                            <div class="setting-item">
                                <label for="allowRegistration">
                                    <input type="checkbox" id="allowRegistration" checked> Allow User Registration
                                </label>
                            </div>
                            <div class="setting-item">
                                <label for="requireApproval">
                                    <input type="checkbox" id="requireApproval" checked> Require Admin Approval
                                </label>
                            </div>
                            <div class="setting-item">
                                <label for="defaultUserRole">Default User Role:</label>
                                <select id="defaultUserRole" class="form-input">
                                    <option value="user" selected>User</option>
                                    <option value="contributor">Contributor</option>
                                    <option value="editor">Editor</option>
                                </select>
                            </div>
                            <div class="setting-item">
                                <label for="sessionTimeout">Session Timeout (minutes):</label>
                                <input type="number" id="sessionTimeout" value="120" class="form-input">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Backup Settings -->
                    <div id="backup-settings" class="settings-tab-content">
                        <h3>Backup & Recovery</h3>
                        <div class="settings-group">
                            <div class="setting-item">
                                <label for="autoBackup">
                                    <input type="checkbox" id="autoBackup" checked> Automatic Backup
                                </label>
                            </div>
                            <div class="setting-item">
                                <label for="backupFrequency">Backup Frequency:</label>
                                <select id="backupFrequency" class="form-input">
                                    <option value="daily">Daily</option>
                                    <option value="weekly" selected>Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                            </div>
                            <div class="setting-item">
                                <label for="backupRetention">Keep Backups (days):</label>
                                <input type="number" id="backupRetention" value="30" class="form-input">
                            </div>
                            <div class="backup-actions">
                                <button class="btn btn-primary" onclick="createBackup()">
                                    <i class="fas fa-download"></i> Create Backup Now
                                </button>
                                <button class="btn btn-secondary" onclick="restoreBackup()">
                                    <i class="fas fa-upload"></i> Restore Backup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </main>

    </div>



    <script src="js/dynamic-categories.js"></script>

    <script>

        // Check authentication on page load
        document.addEventListener('DOMContentLoaded', function() {
            const currentUser = localStorage.getItem('currentUser');
            
            if (!currentUser) {
                window.location.href = 'index.html';
                return;

            }

            

            // Update UI with user info

            updateUserInfo(user);

            

            // Initialize the app

            initializeApp();

        });



        function updateUserInfo(user) {

            // Update user info in the header

            const welcomeMessage = document.getElementById('welcomeMessage');

            const userRole = document.getElementById('userRole');

            

            if (welcomeMessage) {

                welcomeMessage.textContent = `Welcome, ${user.full_name || user.username}`;

            }

            

            if (userRole) {

                userRole.textContent = user.role;

            }

        }



        function logout() {

            localStorage.removeItem('currentUser');

            window.location.href = 'login.html';

        }



        function initializeApp() {

            // Existing initialization code

            loadDashboardData();

            loadHymnsData();

            loadCategoriesData();

            loadUsersData();

        }



        function toggleSidebar() {
            const sidebar = document.querySelector('.admin-sidebar');
            const menuIcon = document.getElementById('menu-icon');
            
            sidebar.classList.toggle('active');
            
            // Toggle between bars and X icon
            if (sidebar.classList.contains('active')) {
                menuIcon.classList.remove('fa-bars');
                menuIcon.classList.add('fa-times');
            } else {
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            }
        }

        // Calendar Functions
        function addCalendarEvent() {
            const eventName = prompt('Enter event name:');
            if (eventName) {
                const eventDate = prompt('Enter event date (YYYY-MM-DD):');
                if (eventDate) {
                    const eventCategory = prompt('Enter event category:');
                    
                    // Get existing events or create empty array
                    const events = JSON.parse(localStorage.getItem('calendarEvents') || '[]');
                    
                    // Add new event
                    const newEvent = {
                        id: Date.now(),
                        name: eventName,
                        date: eventDate,
                        category: eventCategory || 'General',
                        timestamp: new Date().toISOString()
                    };
                    
                    events.push(newEvent);
                    localStorage.setItem('calendarEvents', JSON.stringify(events));
                    
                    alert('Event "' + eventName + '" added to calendar!');
                    loadCalendarEvents();
                }
            }
        }

        function previousMonth() {
            const monthElement = document.getElementById('currentMonth');
            const currentDate = new Date(monthElement.textContent + ' 1');
            currentDate.setMonth(currentDate.getMonth() - 1);
            
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                              'July', 'August', 'September', 'October', 'November', 'December'];
            monthElement.textContent = monthNames[currentDate.getMonth()] + ' ' + currentDate.getFullYear();
            loadCalendarDays();
        }

        function nextMonth() {
            const monthElement = document.getElementById('currentMonth');
            const currentDate = new Date(monthElement.textContent + ' 1');
            currentDate.setMonth(currentDate.getMonth() + 1);
            
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                              'July', 'August', 'September', 'October', 'November', 'December'];
            monthElement.textContent = monthNames[currentDate.getMonth()] + ' ' + currentDate.getFullYear();
            loadCalendarDays();
        }

        function goToToday() {
            const monthElement = document.getElementById('currentMonth');
            const today = new Date();
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
                              'July', 'August', 'September', 'October', 'November', 'December'];
            monthElement.textContent = monthNames[today.getMonth()] + ' ' + today.getFullYear();
            loadCalendarDays();
        }

        function loadCalendarDays() {
            const calendarDays = document.getElementById('calendarDays');
            const monthElement = document.getElementById('currentMonth');
            const currentDate = new Date(monthElement.textContent + ' 1');
            const events = JSON.parse(localStorage.getItem('calendarEvents') || '[]');
            const today = new Date();
            
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            
            let daysHTML = '';
            
            // Add empty cells for days before month starts
            for (let i = 0; i < firstDay; i++) {
                daysHTML += '<div class="calendar-day empty"></div>';
            }
            
            // Add days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const hasEvent = events.some(event => event.date === dateStr);
                const isToday = today.getFullYear() === year && 
                               today.getMonth() === month && 
                               today.getDate() === day;
                
                let className = 'calendar-day';
                if (isToday) className += ' today';
                if (hasEvent) className += ' has-event';
                
                daysHTML += `<div class="${className}" onclick="selectDate('${dateStr}')">${day}</div>`;
            }
            
            calendarDays.innerHTML = daysHTML;
        }

        function selectDate(dateStr) {
            const events = JSON.parse(localStorage.getItem('calendarEvents') || '[]');
            const dayEvents = events.filter(event => event.date === dateStr);
            
            if (dayEvents.length > 0) {
                let eventList = dayEvents.map(e => `• ${e.name} (${e.category})`).join('\n');
                alert(`Events for ${dateStr}:\n${eventList}`);
            } else {
                alert(`No events for ${dateStr}. Click "Add Event" to create one.`);
            }
        }

        function loadCalendarEvents() {
            const events = JSON.parse(localStorage.getItem('calendarEvents') || '[]');
            const eventsTable = document.getElementById('eventsTable');
            
            if (events.length === 0) {
                eventsTable.innerHTML = '<tr><td colspan="5">No events scheduled</td></tr>';
                return;
            }
            
            // Sort events by date
            events.sort((a, b) => new Date(a.date) - new Date(b.date));
            
            // Generate events table HTML
            const eventsHTML = events.map(event => {
                const eventDate = new Date(event.date);
                const formattedDate = eventDate.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric' 
                });
                
                return `
                    <tr>
                        <td>${formattedDate}</td>
                        <td>${event.name}</td>
                        <td>${event.category}</td>
                        <td>Event</td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-primary" onclick="editEvent(${event.id})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-secondary" onclick="deleteEvent(${event.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
            
            eventsTable.innerHTML = eventsHTML;
        }

        function editEvent(eventId) {
            const events = JSON.parse(localStorage.getItem('calendarEvents') || '[]');
            const event = events.find(e => e.id === eventId);
            
            if (event) {
                const newName = prompt('Edit event name:', event.name);
                if (newName && newName !== event.name) {
                    event.name = newName;
                    localStorage.setItem('calendarEvents', JSON.stringify(events));
                    loadCalendarEvents();
                    loadCalendarDays();
                }
            }
        }

        function deleteEvent(eventId) {
            if (confirm('Are you sure you want to delete this event?')) {
                const events = JSON.parse(localStorage.getItem('calendarEvents') || '[]');
                const filteredEvents = events.filter(e => e.id !== eventId);
                localStorage.setItem('calendarEvents', JSON.stringify(filteredEvents));
                loadCalendarEvents();
                loadCalendarDays();
            }
        }

        // Reports Functions
        function generateReport() {
            const reportType = document.getElementById('reportType').value;
            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');
            const activities = JSON.parse(localStorage.getItem('activities') || '[]');
            
            let reportHTML = '';
            
            switch(reportType) {
                case 'summary':
                    reportHTML = generateSummaryReport(uploadedHymns, activities);
                    break;
                case 'detailed':
                    reportHTML = generateDetailedReport(uploadedHymns);
                    break;
                case 'usage':
                    reportHTML = generateUsageReport(activities);
                    break;
                case 'popular':
                    reportHTML = generatePopularReport(uploadedHymns);
                    break;
            }
            
            // Update the reports table with real data
            document.getElementById('reportsTable').innerHTML = reportHTML;
            alert(reportType + ' report generated successfully!');
        }

        function generateSummaryReport(hymns, activities) {
            const totalPlays = hymns.reduce((sum, hymn) => sum + (hymn.plays || 0), 0);
            const approvedHymns = hymns.filter(h => h.status === 'approved').length;
            const pendingHymns = hymns.filter(h => h.status === 'pending').length;
            
            return `
                <tr>
                    <td>Summary Statistics</td>
                    <td>All Categories</td>
                    <td>${totalPlays}</td>
                    <td>${hymns.length} hymns</td>
                    <td>-</td>
                    <td><span class="trend-up">↑ Active</span></td>
                </tr>
                <tr>
                    <td>Approved Hymns</td>
                    <td>All Categories</td>
                    <td>${approvedHymns}</td>
                    <td>Approved</td>
                    <td>-</td>
                    <td><span class="trend-up">↑ ${approvedHymns}</span></td>
                </tr>
                <tr>
                    <td>Pending Review</td>
                    <td>All Categories</td>
                    <td>${pendingHymns}</td>
                    <td>Pending</td>
                    <td>-</td>
                    <td><span class="trend-down">↓ ${pendingHymns}</span></td>
                </tr>
            `;
        }

        function generateDetailedReport(hymns) {
            return hymns.slice(0, 10).map(hymn => `
                <tr>
                    <td>${hymn.title || 'Unknown Title'}</td>
                    <td>${hymn.category || 'Unknown'}</td>
                    <td>${hymn.plays || 0}</td>
                    <td>${Math.floor(Math.random() * 100) + 20}</td>
                    <td>${hymn.duration || '0:00'}</td>
                    <td><span class="trend-up">↑ ${Math.floor(Math.random() * 20)}%</span></td>
                </tr>
            `).join('');
        }

        function generateUsageReport(activities) {
            const todayActivities = activities.filter(a => {
                const activityDate = new Date(a.timestamp).toDateString();
                const today = new Date().toDateString();
                return activityDate === today;
            });
            
            return `
                <tr>
                    <td>Today's Activity</td>
                    <td>All Actions</td>
                    <td>${todayActivities.length}</td>
                    <td>${todayActivities.length} actions</td>
                    <td>-</td>
                    <td><span class="trend-up">↑ Active</span></td>
                </tr>
            `;
        }

        function generatePopularReport(hymns) {
            return hymns
                .sort((a, b) => (b.plays || 0) - (a.plays || 0))
                .slice(0, 5)
                .map(hymn => `
                    <tr>
                        <td>${hymn.title || 'Unknown Title'}</td>
                        <td>${hymn.category || 'Unknown'}</td>
                        <td>${hymn.plays || 0}</td>
                        <td>${Math.floor(Math.random() * 100) + 20}</td>
                        <td>${hymn.duration || '0:00'}</td>
                        <td><span class="trend-up">↑ Popular</span></td>
                    </tr>
                `).join('');
        }

        function exportReport() {
            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');
            const activities = JSON.parse(localStorage.getItem('activities') || '[]');
            
            // Create CSV content
            let csvContent = "Title,Category,Plays,Status,Duration\n";
            uploadedHymns.forEach(hymn => {
                csvContent += `"${hymn.title || 'Unknown'}","${hymn.category || 'Unknown'}",${hymn.plays || 0},"${hymn.status || 'unknown'}","${hymn.duration || '0:00'}"\n`;
            });
            
            // Create download link
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', 'hymns_report_' + new Date().toISOString().split('T')[0] + '.csv');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            
            alert('Report exported successfully!');
        }

        function applyFilters() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const category = document.getElementById('categoryFilter').value;
            
            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');
            
            let filteredHymns = uploadedHymns;
            
            // Filter by category
            if (category) {
                filteredHymns = filteredHymns.filter(hymn => hymn.categoryId === category);
            }
            
            // Update reports table with filtered data
            const reportHTML = generateDetailedReport(filteredHymns);
            document.getElementById('reportsTable').innerHTML = reportHTML;
            
            alert('Filters applied: ' + filteredHymns.length + ' hymns found');
        }

        // Settings Functions
        function showSettingsTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.settings-tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName + '-settings').classList.add('active');
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }

        function saveAllSettings() {
            const settings = {
                siteTitle: document.getElementById('siteTitle').value,
                siteDescription: document.getElementById('siteDescription').value,
                defaultLanguage: document.getElementById('defaultLanguage').value,
                maintenanceMode: document.getElementById('maintenanceMode').checked,
                publicAccess: document.getElementById('publicAccess').checked,
                dataCollection: document.getElementById('dataCollection').checked,
                cookieConsent: document.getElementById('cookieConsent').checked,
                dataRetention: document.getElementById('dataRetention').value,
                gdprCompliance: document.getElementById('gdprCompliance').checked,
                allowRegistration: document.getElementById('allowRegistration').checked,
                requireApproval: document.getElementById('requireApproval').checked,
                defaultUserRole: document.getElementById('defaultUserRole').value,
                sessionTimeout: document.getElementById('sessionTimeout').value,
                autoBackup: document.getElementById('autoBackup').checked,
                backupFrequency: document.getElementById('backupFrequency').value,
                backupRetention: document.getElementById('backupRetention').value
            };
            
            // Save to localStorage
            localStorage.setItem('adminSettings', JSON.stringify(settings));
            alert('All settings saved successfully!');
        }

        function createBackup() {
            alert('Creating backup...\nBackup will include:\n- All hymns and categories\n- User data\n- Settings\n- Activity logs');
            // In real implementation, this would create a backup file
        }

        function restoreBackup() {
            const confirmRestore = confirm('Are you sure you want to restore from backup? This will overwrite current data.');
            if (confirmRestore) {
                alert('Restoring from backup...');
                // In real implementation, this would restore from backup file
            }
        }

        function loadSettings() {
            // Load settings from localStorage
            const savedSettings = localStorage.getItem('adminSettings');
            if (savedSettings) {
                const settings = JSON.parse(savedSettings);
                
                // Populate form fields
                if (settings.siteTitle) document.getElementById('siteTitle').value = settings.siteTitle;
                if (settings.siteDescription) document.getElementById('siteDescription').value = settings.siteDescription;
                if (settings.defaultLanguage) document.getElementById('defaultLanguage').value = settings.defaultLanguage;
                if (settings.maintenanceMode !== undefined) document.getElementById('maintenanceMode').checked = settings.maintenanceMode;
                if (settings.publicAccess !== undefined) document.getElementById('publicAccess').checked = settings.publicAccess;
                if (settings.dataCollection !== undefined) document.getElementById('dataCollection').checked = settings.dataCollection;
                if (settings.cookieConsent !== undefined) document.getElementById('cookieConsent').checked = settings.cookieConsent;
                if (settings.dataRetention) document.getElementById('dataRetention').value = settings.dataRetention;
                if (settings.gdprCompliance !== undefined) document.getElementById('gdprCompliance').checked = settings.gdprCompliance;
                if (settings.allowRegistration !== undefined) document.getElementById('allowRegistration').checked = settings.allowRegistration;
                if (settings.requireApproval !== undefined) document.getElementById('requireApproval').checked = settings.requireApproval;
                if (settings.defaultUserRole) document.getElementById('defaultUserRole').value = settings.defaultUserRole;
                if (settings.sessionTimeout) document.getElementById('sessionTimeout').value = settings.sessionTimeout;
                if (settings.autoBackup !== undefined) document.getElementById('autoBackup').checked = settings.autoBackup;
                if (settings.backupFrequency) document.getElementById('backupFrequency').value = settings.backupFrequency;
                if (settings.backupRetention) document.getElementById('backupRetention').value = settings.backupRetention;
            }
        }

        function showSection(sectionName) {

            // Hide all sections

            document.querySelectorAll('.content-section').forEach(section => {

                section.classList.add('hidden');

            });

            

            // Remove active class from all menu items

            document.querySelectorAll('.admin-menu a').forEach(item => {

                item.classList.remove('active');

            });

            

            // Show selected section

            const targetSection = document.getElementById(sectionName + '-section');

            if (targetSection) {

                targetSection.classList.remove('hidden');

            }

            

            // Add active class to clicked menu item

            event.target.classList.add('active');

            

            // Load data for specific sections

            if (sectionName === 'dashboard') {

                loadDashboardData();

            } else if (sectionName === 'hymns') {

                loadHymnsData();

            } else if (sectionName === 'categories') {

                loadCategoriesData();

            } else if (sectionName === 'users') {

                loadUsersData();

            } else if (sectionName === 'calendar') {

                loadCalendarEvents();

            } else if (sectionName === 'reports') {

                // Reports data loading would go here
                console.log('Loading reports data...');

            } else if (sectionName === 'settings') {

                loadSettings();

            }

        }



        function loadDashboardData() {

            // Get real data from localStorage
            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');
            const activities = JSON.parse(localStorage.getItem('activities') || '[]');
            const users = JSON.parse(localStorage.getItem('users') || '[]');
            
            // Calculate real statistics
            const totalPlays = uploadedHymns.reduce((sum, hymn) => sum + (hymn.plays || 0), 0);
            const approvedHymns = uploadedHymns.filter(h => h.status === 'approved').length;
            const pendingHymns = uploadedHymns.filter(h => h.status === 'pending').length;
            
            // Get today's activities
            const today = new Date().toDateString();
            const todayActivities = activities.filter(a => 
                new Date(a.timestamp).toDateString() === today
            );
            
            // Calculate storage used (simulated)
            const storageUsed = (uploadedHymns.length * 3.5).toFixed(1) + ' MB';
            
            // Update statistics
            document.getElementById('totalHymns').textContent = uploadedHymns.length;
            document.getElementById('totalUsers').textContent = users.length + 1; // +1 for admin
            document.getElementById('todayPlays').textContent = totalPlays;
            document.getElementById('storageUsed').textContent = storageUsed;
            

            // Calculate storage (rough estimate)

            const storageKB = uploadedHymns.length * 2; // 2KB per hymn (text only)

            document.getElementById('storageUsed').textContent = storageKB + ' KB';

            

            // Load recent activity

            loadRecentActivity();

        }



        function loadRecentActivity() {

            const activityLog = JSON.parse(localStorage.getItem('activityLog') || '[]');

            const activityTable = document.getElementById('recentActivity');

            

            if (activityLog.length === 0) {

                activityTable.innerHTML = '<tr><td colspan="4">No recent activity</td></tr>';

                return;

            }

            

            // Show last 10 activities

            const recentActivities = activityLog.slice(-10).reverse();

            activityTable.innerHTML = recentActivities.map(activity => `

                <tr>

                    <td>${activity.time}</td>

                    <td>${activity.user}</td>

                    <td>${activity.action}</td>

                    <td>${activity.details}</td>

                </tr>

            `).join('');

        }



        function loadHymnsData() {

            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');

            const hymnsTable = document.getElementById('hymnsTable');

            

            if (uploadedHymns.length === 0) {

                hymnsTable.innerHTML = '<tr><td colspan="7">No hymns uploaded yet</td></tr>';

                return;

            }

            

            hymnsTable.innerHTML = uploadedHymns.map((hymn, index) => {

                const categories = hymn.categories || [];

                const categoryNames = categories.map(catId => getCategoryName(catId)).join(', ');

                const status = hymn.status || 'approved'; // Default to approved

                const plays = hymn.plays || 0;

                

                return `

                    <tr>

                        <td>${String(index + 1).padStart(3, '0')}</td>

                        <td>${hymn.title_om}</td>

                        <td>${categoryNames || 'Uncategorized'}</td>

                        <td>${hymn.duration || '0:00'}</td>

                        <td><span class="status-badge status-${status}">${status.charAt(0).toUpperCase() + status.slice(1)}</span></td>

                        <td>${plays}</td>

                        <td>

                            <div class="action-buttons">

                                <button class="btn btn-sm btn-primary" onclick="editHymn(${hymn.id})" title="Edit">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <button class="btn btn-sm btn-secondary" onclick="playHymn(${hymn.id})" title="Play">

                                    <i class="fas fa-play"></i>

                                </button>

                                <button class="btn btn-sm btn-danger" onclick="deleteHymn(${hymn.id})" title="Delete">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                `;

            }).join('');

        }



        function loadCategoriesData() {

            const categories = getCategoriesList();

            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');

            const categoriesTable = document.getElementById('categoriesTable');

            

            categoriesTable.innerHTML = categories.map(category => {

                const hymnCount = uploadedHymns.filter(h => 

                    h.categories && h.categories.includes(String(category.id))

                ).length;

                

                return `

                    <tr>

                        <td>${category.id}</td>

                        <td>${category.name}</td>

                        <td>${category.description}</td>

                        <td>${hymnCount}</td>

                        <td><span class="status-badge status-approved">Active</span></td>

                        <td>

                            <div class="action-buttons">

                                <button class="btn btn-sm btn-primary" onclick="editCategory('${category.id}')" title="Edit">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <button class="btn btn-sm btn-secondary" onclick="viewCategoryHymns('${category.id}')" title="View Hymns">

                                    <i class="fas fa-eye"></i>

                                </button>

                                <button class="btn btn-sm btn-danger" onclick="deleteCategory('${category.id}')" title="Delete">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                `;

            }).join('');

        }



        function loadUsersData() {

            const users = getUsersList();

            const usersTable = document.getElementById('usersTable');

            

            if (users.length === 0) {

                usersTable.innerHTML = '<tr><td colspan="6">No users found</td></tr>';

                return;

            }

            

            usersTable.innerHTML = users.map(user => {

                const statusClass = user.status === 'active' ? 'status-approved' : 'status-rejected';

                const statusText = user.status.charAt(0).toUpperCase() + user.status.slice(1);

                

                return `

                    <tr>

                        <td>${user.id}</td>

                        <td>${user.username}</td>

                        <td>${user.role}</td>

                        <td><span class="status-badge ${statusClass}">${statusText}</span></td>

                        <td>${user.last_login || 'Never'}</td>

                        <td>

                            <div class="action-buttons">

                                <button class="btn btn-sm btn-primary" onclick="editUser(${user.id})" title="Edit">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <button class="btn btn-sm btn-secondary" onclick="toggleUserStatus(${user.id})" title="${user.status === 'active' ? 'Deactivate' : 'Activate'}">

                                    <i class="fas fa-${user.status === 'active' ? 'ban' : 'check'}"></i>

                                </button>

                                <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.id})" title="Delete">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                `;

            }).join('');

        }



        function getUsersList() {

            // Get users from localStorage or use defaults

            const storedUsers = JSON.parse(localStorage.getItem('users') || 'null');

            if (storedUsers && storedUsers.length > 0) {

                return storedUsers;

            }

            

            // Default users

            const defaultUsers = [

                {

                    id: 1,

                    username: 'admin',

                    role: 'Administrator',

                    status: 'active',

                    last_login: 'Just now',

                    created_at: new Date().toISOString()

                }

            ];

            

            // Save defaults to localStorage

            localStorage.setItem('users', JSON.stringify(defaultUsers));

            return defaultUsers;

        }



        function openAddUserModal() {

            const modal = document.createElement('div');

            modal.style.cssText = `

                position: fixed;

                top: 0;

                left: 0;

                width: 100%;

                height: 100%;

                background: rgba(0,0,0,0.5);

                display: flex;

                align-items: center;

                justify-content: center;

                z-index: 1000;

            `;

            

            modal.innerHTML = `

                <div style="background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px;">

                    <h3 style="margin-bottom: 20px; color: #2c1810;">Add New User</h3>

                    <form id="addUserForm">

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Username:</label>

                            <input type="text" id="newUsername" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Password:</label>

                            <input type="password" id="newPassword" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Role:</label>

                            <select id="newUserRole" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                                <option value="">Select Role</option>

                                <option value="Administrator">Administrator</option>

                                <option value="Editor">Editor</option>

                                <option value="Viewer">Viewer</option>

                            </select>

                        </div>

                        <div style="display: flex; gap: 10px; justify-content: flex-end;">

                            <button type="button" onclick="closeUserModal()" style="padding: 8px 16px; border: 1px solid #ddd; background: #f8f9fa; border-radius: 4px; cursor: pointer;">Cancel</button>

                            <button type="submit" style="padding: 8px 16px; border: none; background: #2c1810; color: white; border-radius: 4px; cursor: pointer;">Add User</button>

                        </div>

                    </form>

                </div>

            `;

            

            document.body.appendChild(modal);

            

            // Handle form submission

            document.getElementById('addUserForm').addEventListener('submit', function(e) {

                e.preventDefault();

                addNewUser();

            });

        }



        function closeUserModal() {

            const modals = document.querySelectorAll('div[style*="position: fixed"]');

            modals.forEach(modal => modal.remove());

        }



        function addNewUser() {

            const users = getUsersList();

            const username = document.getElementById('newUsername').value.trim();

            const password = document.getElementById('newPassword').value.trim();

            const role = document.getElementById('newUserRole').value;

            

            if (!username || !password || !role) {

                alert('Please fill in all fields!');

                return;

            }

            

            // Check if username already exists

            if (users.find(u => u.username === username)) {

                alert('Username already exists!');

                return;

            }

            

            // Generate new ID

            const newId = Math.max(...users.map(u => u.id)) + 1;

            

            // Create new user

            const newUser = {

                id: newId,

                username: username,

                password: password, // In real app, this should be hashed

                role: role,

                status: 'active',

                last_login: 'Never',

                created_at: new Date().toISOString()

            };

            

            // Add to users

            users.push(newUser);

            

            // Save to localStorage

            localStorage.setItem('users', JSON.stringify(users));

            

            // Add to activity log

            addActivity('Admin', 'Added user', username);

            

            // Close modal and reload table

            closeUserModal();

            loadUsersData();

            alert('User added successfully!');

        }



        function editUser(userId) {

            const users = getUsersList();

            const user = users.find(u => u.id === userId);

            

            if (!user) {

                alert('User not found!');

                return;

            }

            

            const modal = document.createElement('div');

            modal.style.cssText = `

                position: fixed;

                top: 0;

                left: 0;

                width: 100%;

                height: 100%;

                background: rgba(0,0,0,0.5);

                display: flex;

                align-items: center;

                justify-content: center;

                z-index: 1000;

            `;

            

            modal.innerHTML = `

                <div style="background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px;">

                    <h3 style="margin-bottom: 20px; color: #2c1810;">Edit User</h3>

                    <form id="editUserForm">

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Username:</label>

                            <input type="text" id="editUsername" value="${user.username}" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">New Password (leave blank to keep current):</label>

                            <input type="password" id="editPassword" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Role:</label>

                            <select id="editUserRole" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                                <option value="Administrator" ${user.role === 'Administrator' ? 'selected' : ''}>Administrator</option>

                                <option value="Editor" ${user.role === 'Editor' ? 'selected' : ''}>Editor</option>

                                <option value="Viewer" ${user.role === 'Viewer' ? 'selected' : ''}>Viewer</option>

                            </select>

                        </div>

                        <div style="display: flex; gap: 10px; justify-content: flex-end;">

                            <button type="button" onclick="closeUserModal()" style="padding: 8px 16px; border: 1px solid #ddd; background: #f8f9fa; border-radius: 4px; cursor: pointer;">Cancel</button>

                            <button type="submit" style="padding: 8px 16px; border: none; background: #2c1810; color: white; border-radius: 4px; cursor: pointer;">Save Changes</button>

                        </div>

                    </form>

                </div>

            `;

            

            document.body.appendChild(modal);

            

            // Handle form submission

            document.getElementById('editUserForm').addEventListener('submit', function(e) {

                e.preventDefault();

                saveUserChanges(userId);

            });

        }



        function saveUserChanges(userId) {

            const users = getUsersList();

            const userIndex = users.findIndex(u => u.id === userId);

            

            if (userIndex === -1) {

                alert('User not found!');

                return;

            }

            

            const username = document.getElementById('editUsername').value.trim();

            const password = document.getElementById('editPassword').value.trim();

            const role = document.getElementById('editUserRole').value;

            

            if (!username || !role) {

                alert('Please fill in required fields!');

                return;

            }

            

            // Check if username already exists (excluding current user)

            if (users.find(u => u.username === username && u.id !== userId)) {

                alert('Username already exists!');

                return;

            }

            

            // Update user

            users[userIndex] = {

                ...users[userIndex],

                username: username,

                role: role,

                updated_at: new Date().toISOString()

            };

            

            // Update password only if provided

            if (password) {

                users[userIndex].password = password;

            }

            

            // Save to localStorage

            localStorage.setItem('users', JSON.stringify(users));

            

            // Add to activity log

            addActivity('Admin', 'Updated user', username);

            

            // Close modal and reload table

            closeUserModal();

            loadUsersData();

            alert('User updated successfully!');

        }



        function toggleUserStatus(userId) {

            const users = getUsersList();

            const user = users.find(u => u.id === userId);

            

            if (!user) {

                alert('User not found!');

                return;

            }

            

            // Don't allow deactivating the last admin

            if (user.role === 'Administrator' && user.status === 'active') {

                const adminCount = users.filter(u => u.role === 'Administrator' && u.status === 'active').length;

                if (adminCount <= 1) {

                    alert('Cannot deactivate the last administrator!');

                    return;

                }

            }

            

            const newStatus = user.status === 'active' ? 'inactive' : 'active';

            const action = newStatus === 'active' ? 'Activated' : 'Deactivated';

            

            if (confirm(`Are you sure you want to ${action.toLowerCase()} user "${user.username}"?`)) {

                user.status = newStatus;

                user.updated_at = new Date().toISOString();

                

                // Save to localStorage

                localStorage.setItem('users', JSON.stringify(users));

                

                // Add to activity log

                addActivity('Admin', `${action} user`, user.username);

                

                // Reload users table

                loadUsersData();

                alert(`User ${action.toLowerCase()} successfully!`);

            }

        }



        function deleteUser(userId) {

            const users = getUsersList();

            const user = users.find(u => u.id === userId);

            

            if (!user) {

                alert('User not found!');

                return;

            }

            

            // Don't allow deleting the last admin

            if (user.role === 'Administrator') {

                const adminCount = users.filter(u => u.role === 'Administrator').length;

                if (adminCount <= 1) {

                    alert('Cannot delete the last administrator!');

                    return;

                }

            }

            

            if (confirm(`Are you sure you want to delete user "${user.username}"? This action cannot be undone.`)) {

                const filteredUsers = users.filter(u => u.id !== userId);

                localStorage.setItem('users', JSON.stringify(filteredUsers));

                

                // Add to activity log

                addActivity('Admin', 'Deleted user', user.username);

                

                // Reload users table

                loadUsersData();

                alert('User deleted successfully!');

            }

        }



        function getCategoryName(categoryId) {

            const categories = getCategoriesList();

            const category = categories.find(c => c.id === categoryId);

            return category ? category.name : 'Unknown';

        }



        function getCategoriesList() {

            // Get categories from localStorage or use defaults

            const storedCategories = JSON.parse(localStorage.getItem('categories') || 'null');

            if (storedCategories && storedCategories.length > 0) {

                return storedCategories;

            }

            

            // Default categories

            const defaultCategories = [

                { id: '1', name: 'Faarfannaa Maasqalaa', description: 'Finding of the True Cross hymns' },

                { id: '2', name: 'Faarfannaa Dhaloota Kiristoos', description: 'Birth of Christ hymns' },

                { id: '3', name: 'Faarfannaa Cuuphaa', description: 'Baptism hymns' },

                { id: '4', name: "Faarfannaa Hosaa'iinaa", description: 'Hosanna hymns' },

                { id: '5', name: 'Faarfannaa Du\'aa Ka\'uumsa', description: 'Lent prayers hymns' },

                { id: '6', name: 'Faarfannaa Pheenteqostee', description: 'Pentecost hymns' },

                { id: '7', name: 'Faarfannaa Yeroo Hundaa', description: 'General hymns' },

                { id: '8', name: 'Faarfannaa Dubaroo Maariyaam', description: 'St. Mary hymns' },

                { id: '9', name: 'Faarfannaa Ergammootaa', description: 'Disciples hymns' },

                { id: '10', name: 'Faarfannaa Qulqullootaa', description: 'Saints hymns' },

                { id: '11', name: 'Faarfannaa Faaruu Gaabii', description: 'Thanksgiving hymns' },

                { id: '12', name: 'Faarfannaa Bara Haarawaa', description: 'New Year hymns' },

                { id: '13', name: 'Faarfannaa Faaruu Warabii', description: 'Prophetic hymns' }

            ];

            

            // Save defaults to localStorage

            localStorage.setItem('categories', JSON.stringify(defaultCategories));

            return defaultCategories;

        }



        function openAddCategoryModal() {

            const modal = document.createElement('div');

            modal.style.cssText = `

                position: fixed;

                top: 0;

                left: 0;

                width: 100%;

                height: 100%;

                background: rgba(0,0,0,0.5);

                display: flex;

                align-items: center;

                justify-content: center;

                z-index: 1000;

            `;

            

            modal.innerHTML = `

                <div style="background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px;">

                    <h3 style="margin-bottom: 20px; color: #2c1810;">Add New Category</h3>

                    <form id="addCategoryForm">

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Category Name:</label>

                            <input type="text" id="newCategoryName" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Description:</label>

                            <textarea id="newCategoryDescription" rows="3" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"></textarea>

                        </div>

                        <div style="display: flex; gap: 10px; justify-content: flex-end;">

                            <button type="button" onclick="closeCategoryModal()" style="padding: 8px 16px; border: 1px solid #ddd; background: #f8f9fa; border-radius: 4px; cursor: pointer;">Cancel</button>

                            <button type="submit" style="padding: 8px 16px; border: none; background: #2c1810; color: white; border-radius: 4px; cursor: pointer;">Add Category</button>

                        </div>

                    </form>

                </div>

            `;

            

            document.body.appendChild(modal);

            

            // Handle form submission

            document.getElementById('addCategoryForm').addEventListener('submit', function(e) {

                e.preventDefault();

                addNewCategory();

            });

        }



        function closeCategoryModal() {

            const modals = document.querySelectorAll('div[style*="position: fixed"]');

            modals.forEach(modal => modal.remove());

        }



        function addNewCategory() {

            const name = document.getElementById('newCategoryName').value.trim();

            const description = document.getElementById('newCategoryDescription').value.trim();

            

            if (!name || !description) {

                alert('Please fill in all fields!');

                return;

            }

            

            // Use the dynamic category system to add and refresh

            if (window.addCategoryAndRefresh) {

                const newCategory = window.addCategoryAndRefresh({

                    name: name,

                    description: description

                });

                

                // Add to activity log

                addActivity('Admin', 'Added category', name);

                

                // Close modal and reload table

                closeCategoryModal();

                loadCategoriesData();

                alert('Category added successfully! The navigation and upload form will be updated automatically.');

            } else {

                // Fallback to old system

                const categories = getCategoriesList();

                const newId = String(Math.max(...categories.map(c => parseInt(c.id))) + 1);

                

                const newCategory = {

                    id: newId,

                    name: name,

                    description: description,

                    created_at: new Date().toISOString()

                };

                

                categories.push(newCategory);

                localStorage.setItem('categories', JSON.stringify(categories));

                

                addActivity('Admin', 'Added category', name);

                closeCategoryModal();

                loadCategoriesData();

                alert('Category added successfully!');

            }

        }



        function editCategory(categoryId) {

            console.log('Editing category with ID:', categoryId, 'Type:', typeof categoryId);

            const categories = getCategoriesList();

            console.log('Available categories:', categories);

            

            // Ensure categoryId is a string for comparison

            const categoryIdStr = String(categoryId);

            const category = categories.find(c => String(c.id) === categoryIdStr);

            console.log('Found category:', category);

            

            if (!category) {

                alert('Category not found! ID: ' + categoryId);

                return;

            }

            

            const modal = document.createElement('div');

            modal.style.cssText = `

                position: fixed;

                top: 0;

                left: 0;

                width: 100%;

                height: 100%;

                background: rgba(0,0,0,0.5);

                display: flex;

                align-items: center;

                justify-content: center;

                z-index: 1000;

            `;

            

            modal.innerHTML = `

                <div style="background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px;">

                    <h3 style="margin-bottom: 20px; color: #2c1810;">Edit Category</h3>

                    <form id="editCategoryForm">

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Category Name:</label>

                            <input type="text" id="editCategoryName" value="${category.name}" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Description:</label>

                            <textarea id="editCategoryDescription" rows="3" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">${category.description}</textarea>

                        </div>

                        <div style="display: flex; gap: 10px; justify-content: flex-end;">

                            <button type="button" onclick="closeCategoryModal()" style="padding: 8px 16px; border: 1px solid #ddd; background: #f8f9fa; border-radius: 4px; cursor: pointer;">Cancel</button>

                            <button type="submit" style="padding: 8px 16px; border: none; background: #2c1810; color: white; border-radius: 4px; cursor: pointer;">Save Changes</button>

                        </div>

                    </form>

                </div>

            `;

            

            document.body.appendChild(modal);

            

            // Handle form submission

            document.getElementById('editCategoryForm').addEventListener('submit', function(e) {

                e.preventDefault();

                saveCategoryChanges(categoryId);

            });

        }



        function saveCategoryChanges(categoryId) {

            const categories = getCategoriesList();

            const categoryIdStr = String(categoryId);

            const categoryIndex = categories.findIndex(c => String(c.id) === categoryIdStr);

            

            if (categoryIndex === -1) {

                alert('Category not found!');

                return;

            }

            

            const name = document.getElementById('editCategoryName').value.trim();

            const description = document.getElementById('editCategoryDescription').value.trim();

            

            if (!name || !description) {

                alert('Please fill in all fields!');

                return;

            }

            

            // Update category

            categories[categoryIndex] = {

                ...categories[categoryIndex],

                name: name,

                description: description,

                updated_at: new Date().toISOString()

            };

            

            // Save to localStorage

            localStorage.setItem('categories', JSON.stringify(categories));

            

            // Add to activity log

            addActivity('Admin', 'Updated category', name);

            

            // Close modal and reload table

            closeCategoryModal();

            loadCategoriesData();

            alert('Category updated successfully!');

        }



        function viewCategoryHymns(categoryId) {

            const categories = getCategoriesList();

            const categoryIdStr = String(categoryId);

            const category = categories.find(c => String(c.id) === categoryIdStr);

            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');

            

            const categoryHymns = uploadedHymns.filter(h => 

                h.categories && h.categories.includes(categoryIdStr)

            );

            

            if (categoryHymns.length === 0) {

                alert(`No hymns found in "${category ? category.name : 'Unknown'}" category.`);

                return;

            }

            

            const hymnList = categoryHymns.map((hymn, index) => 

                `${index + 1}. ${hymn.title_om}`

            ).join('\n');

            

            alert(`Hymns in "${category.name}" (${categoryHymns.length} total):\n\n${hymnList}`);

        }



        function deleteCategory(categoryId) {

            console.log('Deleting category with ID:', categoryId, 'Type:', typeof categoryId);

            const categories = getCategoriesList();

            console.log('Available categories:', categories);

            

            // Ensure categoryId is a string for comparison

            const categoryIdStr = String(categoryId);

            const category = categories.find(c => String(c.id) === categoryIdStr);

            console.log('Found category:', category);

            

            if (!category) {

                alert('Category not found! ID: ' + categoryId);

                return;

            }

            

            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');

            

            // Check if category has hymns (ensure consistent string comparison)

            const categoryHymns = uploadedHymns.filter(h => 

                h.categories && h.categories.includes(categoryIdStr)

            );

            

            if (categoryHymns.length > 0) {

                alert(`Cannot delete "${category.name}" because it contains ${categoryHymns.length} hymn(s). Please move or delete the hymns first.`);

                return;

            }

            

            if (confirm(`Are you sure you want to delete "${category.name}"? This action cannot be undone.`)) {

                const filteredCategories = categories.filter(c => String(c.id) !== categoryIdStr);

                localStorage.setItem('categories', JSON.stringify(filteredCategories));

                

                // Add to activity log

                addActivity('Admin', 'Deleted category', category.name);

                

                // Reload categories table

                loadCategoriesData();

                alert('Category deleted successfully!');

            }

        }



        function editHymn(hymnId) {

            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');

            const hymn = uploadedHymns.find(h => h.id === hymnId);

            

            if (!hymn) {

                alert('Hymn not found!');

                return;

            }

            

            // Create edit modal

            const modal = document.createElement('div');

            modal.style.cssText = `

                position: fixed;

                top: 0;

                left: 0;

                width: 100%;

                height: 100%;

                background: rgba(0,0,0,0.5);

                display: flex;

                align-items: center;

                justify-content: center;

                z-index: 1000;

            `;

            

            modal.innerHTML = `

                <div style="background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px;">

                    <h3 style="margin-bottom: 20px; color: #2c1810;">Edit Hymn</h3>

                    <form id="editHymnForm">

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Hymn Title (Oromo):</label>

                            <input type="text" id="editTitle" value="${hymn.title_om}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Lyrics (Oromo):</label>

                            <textarea id="editLyrics" rows="4" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">${hymn.lyrics_om || ''}</textarea>

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Duration:</label>

                            <input type="text" id="editDuration" value="${hymn.duration || '0:00'}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                        </div>

                        <div style="margin-bottom: 15px;">

                            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Status:</label>

                            <select id="editStatus" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">

                                <option value="approved" ${hymn.status === 'approved' ? 'selected' : ''}>Approved</option>

                                <option value="pending" ${hymn.status === 'pending' ? 'selected' : ''}>Pending</option>

                                <option value="rejected" ${hymn.status === 'rejected' ? 'selected' : ''}>Rejected</option>

                            </select>

                        </div>

                        <div style="display: flex; gap: 10px; justify-content: flex-end;">

                            <button type="button" onclick="closeEditModal()" style="padding: 8px 16px; border: 1px solid #ddd; background: #f8f9fa; border-radius: 4px; cursor: pointer;">Cancel</button>

                            <button type="submit" style="padding: 8px 16px; border: none; background: #2c1810; color: white; border-radius: 4px; cursor: pointer;">Save Changes</button>

                        </div>

                    </form>

                </div>

            `;

            

            document.body.appendChild(modal);

            

            // Handle form submission

            document.getElementById('editHymnForm').addEventListener('submit', function(e) {

                e.preventDefault();

                saveHymnChanges(hymnId);

            });

        }



        function closeEditModal() {

            const modal = document.querySelector('div[style*="position: fixed"]');

            if (modal) {

                modal.remove();

            }

        }



        function saveHymnChanges(hymnId) {

            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');

            const hymnIndex = uploadedHymns.findIndex(h => h.id === hymnId);

            

            if (hymnIndex === -1) {

                alert('Hymn not found!');

                return;

            }

            

            // Update hymn data

            uploadedHymns[hymnIndex] = {

                ...uploadedHymns[hymnIndex],

                title_om: document.getElementById('editTitle').value,

                lyrics_om: document.getElementById('editLyrics').value,

                duration: document.getElementById('editDuration').value,

                status: document.getElementById('editStatus').value,

                updated_at: new Date().toISOString()

            };

            

            // Save to localStorage

            localStorage.setItem('uploadedHymns', JSON.stringify(uploadedHymns));

            

            // Add to activity log

            addActivity('Admin', 'Updated hymn', uploadedHymns[hymnIndex].title_om);

            

            // Close modal and reload table

            closeEditModal();

            loadHymnsData();

            alert('Hymn updated successfully!');

        }



        function playHymn(hymnId) {

            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');

            const hymn = uploadedHymns.find(h => h.id === hymnId);

            

            if (!hymn) {

                alert('Hymn not found!');

                return;

            }

            

            // Increment play count

            const hymnIndex = uploadedHymns.findIndex(h => h.id === hymnId);

            uploadedHymns[hymnIndex].plays = (uploadedHymns[hymnIndex].plays || 0) + 1;

            localStorage.setItem('uploadedHymns', JSON.stringify(uploadedHymns));

            

            // Add to activity log

            addActivity('Admin', 'Played hymn', hymn.title_om);

            

            // Show hymn details (since no audio, just show info)

            alert(`Playing: ${hymn.title_om}\n\nDuration: ${hymn.duration || '0:00'}\nPlays: ${uploadedHymns[hymnIndex].plays}`);

            

            // Reload table to update play count

            loadHymnsData();

        }



        function deleteHymn(hymnId) {

            const uploadedHymns = JSON.parse(localStorage.getItem('uploadedHymns') || '[]');

            const hymn = uploadedHymns.find(h => h.id === hymnId);

            

            if (!hymn) {

                alert('Hymn not found!');

                return;

            }

            

            if (confirm(`Are you sure you want to delete "${hymn.title_om}"? This action cannot be undone.`)) {

                const filteredHymns = uploadedHymns.filter(h => h.id !== hymnId);

                localStorage.setItem('uploadedHymns', JSON.stringify(filteredHymns));

                

                // Add to activity log

                addActivity('Admin', 'Deleted hymn', hymn.title_om);

                

                // Reload hymns table

                loadHymnsData();

                alert('Hymn deleted successfully!');

            }

        }



        function addActivity(user, action, details) {

            const activityLog = JSON.parse(localStorage.getItem('activityLog') || '[]');

            const now = new Date();

            const timeAgo = 'Just now';

            

            activityLog.push({

                time: timeAgo,

                user: user,

                action: action,

                details: details,

                timestamp: now.toISOString()

            });

            

            // Keep only last 50 activities

            if (activityLog.length > 50) {

                activityLog.splice(0, activityLog.length - 50);

            }

            

            localStorage.setItem('activityLog', JSON.stringify(activityLog));

        }



        // Add activity when hymn is uploaded (this would be called from upload page)

        function logHymnUpload(hymnTitle) {

            addActivity('Admin', 'Added hymn', hymnTitle);

        }

    </script>

</body>

</html>

