<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StefaShop - Administrative Master Control Center</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; display: flex; height: 100vh; overflow: hidden; }
        
        /* Left Administrative Navigation Sidebar Component */
        aside { width: 260px; background: #0f172a; color: #94a3b8; display: flex; flex-direction: column; padding: 24px; border-right: 1px solid #1e293b; }
        .admin-brand { font-size: 20px; font-weight: 800; color: white; margin-bottom: 32px; text-decoration: none; }
        .admin-brand span { color: #10b981; }
        .sidebar-section-title { font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 1px; margin: 16px 0 8px 8px; }
        .menu-link { display: flex; align-items: center; gap: 12px; padding: 10px 14px; color: #94a3b8; text-decoration: none; font-size: 14px; font-weight: 600; border-radius: 10px; margin-bottom: 4px; transition: all 0.2s; }
        .menu-link:hover, .menu-link.active { background: #1e293b; color: white; }
        .menu-link.active { border-left: 4px solid #10b981; border-radius: 0 10px 10px 0; background: rgba(16, 185, 129, 0.1); color: #10b981; }

        /* Right Content Panel Sheets Window Workspace */
        main { flex: 1; display: flex; flex-direction: column; background: #f1f5f9; overflow-y: auto; }
        header { background: white; padding: 16px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        .workspace-view-panel { padding: 40px; display: none; }
        .workspace-view-panel.active { display: block; }
        
        h1 { font-size: 24px; font-weight: 800; margin: 0 0 6px 0; letter-spacing: -0.5px; }
        .sub-heading { font-size: 14px; color: #64748b; margin: 0 0 24px 0; }
        
        /* Stats Summary Widgets Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 32px; }
        .stat-card { background: white; padding: 24px; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
        .stat-card p { margin: 0; color: #64748b; font-size: 13px; font-weight: 600; }
        .stat-card h3 { margin: 8px 0 0 0; font-size: 28px; font-weight: 800; color: #0f172a; }

        /* Data Sheets Master Table Layouts */
        .table-card { background: white; border-radius: 20px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
        th { background: #f8fafc; padding: 14px 24px; font-weight: 700; color: #475569; border-bottom: 1px solid #e2e8f0; }
        td { padding: 16px 24px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        
        /* UI Control Action Badges */
        .badge { background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-block; }
        .badge.green { background: #dcfce7; color: #16a34a; }
        .badge.blue { background: #dbeafe; color: #2563eb; }
        .badge.orange { background: #ffedd5; color: #ea580c; }
        
        .action-btn { background: none; border: 1px solid #cbd5e1; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; color: #334155; margin-right: 4px; }
        .action-btn:hover { background: #f8fafc; border-color: #94a3b8; }
        .action-btn.primary-btn { background: #10b981; color: white; border: none; padding: 10px 16px; font-size: 13px; font-weight: 600; border-radius: 10px; margin-bottom: 16px; }
        .action-btn.primary-btn:hover { background: #059669; }
    </style>
</head>
<body>

    <!--  Administrative Navigation Sidebar Container -->
    <aside>
        <a href="/admin" class="admin-brand">STEFA<span>SHOP</span> <small style="font-size: 11px; font-weight: 500; display: block; color: #475569;">Admin Terminal</small></a>
        
        <nav style="display: flex; flex-direction: column; flex: 1;">
            <a href="#" class="menu-link active" onclick="switchAdminTab('dashboard', this)">Admin Dashboard</a>
            
            <div class="sidebar-section-title">Identity & Access</div>
            <a href="#" class="menu-link" onclick="switchAdminTab('users', this)">User Management</a>
            
            <div class="sidebar-section-title">Storefront Content</div>
            <a href="#" class="menu-link" onclick="switchAdminTab('categories', this)">Category Management</a>
            <a href="#" class="menu-link" onclick="switchAdminTab('products', this)">Product Management</a>
            <a href="#" class="menu-link" onclick="switchAdminTab('inventory', this)">Inventory Stocks</a>
            
            <div class="sidebar-section-title">Fulfillment & Operations</div>
            <a href="#" class="menu-link" onclick="switchAdminTab('orders', this)">Orders</a>
            <a href="#" class="menu-link" onclick="switchAdminTab('reviews', this)">Buyer Reviews</a>
            
            <div class="sidebar-section-title">Analytics</div>
            <a href="#" class="menu-link" onclick="switchAdminTab('reports', this)">Sales Report</a>
        </nav>
    </aside>

    <!--  Right Side Content Output Workspaces Panel Window -->
    <main>
        <header>
            <div style="font-weight: 700; color: #475569;">System Operator Workspace Session</div>
            <a href="/shop" style="text-decoration: none; color: #ef4444; font-size: 13px; font-weight: 600;">Exit Control Terminal →</a>
        </header>

        <!-- PANEL SECTION 1: MASTER REVENUE ANALYTICS DASHBOARD -->
        <section id="tab-dashboard" class="workspace-view-panel active">
            <h1>Control Panel Dashboard</h1>
            <p class="sub-heading">Real-time system transaction tracking and configuration counters logs.</p>
            
            <div class="stats-grid">
                <div class="stat-card"><p>Gross Marketplace Sales</p><h3>0</h3></div>
                <div class="stat-card"><p>Active Users</p><h3>0</h3></div>
                <div class="stat-card"><p>Fulfillment Order Traffic</p><h3>0</h3></div>
                <div class="stat-card"><p>Stock Warning Low Units</p><h3 style="color: #ef4444;">2 Items</h3></div>
            </div>
        </section>

        <!-- PANEL SECTION 2: USER MANAGEMENT DIRECTORY -->
        <section id="tab-users" class="workspace-view-panel">
            <h1>User Account Directory</h1>
            <p class="sub-heading">View, evaluate credentials data configurations, and update active system buyers.</p>
            <div class="table-card">
                <table>
                    <thead><tr><th>User Identification ID</th><th>Customer Name</th><th>Email Address</th><th>Status Badge</th><th>Actions Control</th></tr></thead>
                    <tbody>
                        <tr><td>#USR-0824</td><td><strong>Stefan Dev</strong></td><td>stefan@example.com</td><td><span class="badge green">Active Buyer</span></td><td><button class="action-btn" onclick="alert('Viewing User: Stefan Dev');">User Details</button><button class="action-btn" onclick="alert('Form Field Loaded: Edit User #USR-0824');">Edit User</button></td></tr>
                        <tr><td>#USR-0911</td><td><strong>Ken User</strong></td><td>ken@example.com</td><td><span class="badge green">Active Buyer</span></td><td><button class="action-btn">User Details</button><button class="action-btn">Edit User</button></td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- PANEL SECTION 3: CATEGORIES ALLOCATIONS MANAGEMENT -->
        <section id="tab-categories" class="workspace-view-panel">
            <h1>Category Inventory Framework</h1>
            <p class="sub-heading">Add, update taxonomy metrics classifications, or audit store departments parameters.</p>
            <button class="action-btn primary-btn" onclick="alert('Modal Box Open: Add New Category Fields Sheet...');">Add Category Selection</button>
            <div class="table-card">
                <table>
                    <thead><tr><th>System Department ID</th><th>Category Title Name</th><th>Products Bound Count</th><th>Actions Control</th></tr></thead>
                    <tbody>
                        <tr><td>#CAT-101</td><td><strong>Sneakers</strong></td><td>12 Items</td><td><button class="action-btn" onclick="alert('Category Hierarchy: Category Details #CAT-101');">Category Details</button><button class="action-btn" onclick="alert('Form Field Loaded: Edit Category #CAT-101');">Edit Category</button></td></tr>
                        <tr><td>#CAT-102</td><td><strong>Audio Appliances</strong></td><td>8 Items</td><td><button class="action-btn">Category Details</button><button class="action-btn">Edit Category</button></td></tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- PANEL SECTION 4: PRODUCT MANAGEMENT WORKSPACE -->
        <section id="tab-products" class="workspace-view-panel">
            <h1>Store Catalog Items Registry</h1>
            <p class="sub-heading">Configure product parameters data properties, description layouts, and prices.</p>
            <button class="action-btn primary-btn" onclick="alert('Modal Form Layer Panel Open: Add Product Fields Sheet...');">Add Product to Store</button>
            <div class="table-card">
                <table>
