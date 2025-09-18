<style>
        :root {
            --sidebar-width: 250px;
            --header-height: 70px;
            --primary-color: #4e73df;
            --secondary-color: #f8f9fc;
            --accent-color: #36b9cc;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        #sidebar {
            position: fixed;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
        }
        
        .sidebar-header h3 {
            font-size: 1.5rem;
            margin: 0;
        }
        
        .sidebar-components {
            padding: 20px 0;
        }
        
        .sidebar-components .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .sidebar-components .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-components .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            border-left: 4px solid #fff;
        }
        
        .sidebar-components i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        #content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
        }
        
        /* Top Bar */
        #topbar {
            height: var(--header-height);
            background: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 0 20px;
        }
        
        #topbar .search-bar {
            width: 300px;
        }
        
        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        /* Dashboard Cards */
        .dashboard-card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            transition: transform 0.3s;
        }
        
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        
        .card-icon {
            font-size: 2rem;
            opacity: 0.3;
            position: absolute;
            right: 20px;
            top: 20px;
        }
        
        /* Charts */
        .chart-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        /* Tables */
        .data-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            padding: 20px;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: #6e6e6e;
        }
        
        /* Footer */
        #footer {
            background: white;
            padding: 15px var(--sidebar-width);
            box-shadow: 0 -0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            margin-top: auto;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -var(--sidebar-width);
            }
            
            #content {
                width: 100%;
                margin-left: 0;
            }
            
            #footer {
                padding: 15px;
            }
            
            .sidebar-toggle {
                display: block !important;
            }
            
            body.sidebar-toggled #sidebar {
                margin-left: 0;
            }
            
            body.sidebar-toggled #content {
                margin-left: var(--sidebar-width);
                width: calc(100% - var(--sidebar-width));
            }
        }
    </style>