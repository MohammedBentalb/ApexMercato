<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/dashboard.css">
    <link rel="stylesheet" href="/src/styles/sidebar.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <!-- Sidebar -->

    <?php require_once "./src/views/components/dashboardSidebar.php" ?>

    <main class="main-content">
        <header class="header">
            <div>
                <h1>Admin Dashboard</h1>
                <p style="color: #666; margin-top: 0.25rem;">Manage your sports organization</p>
            </div>
            <div class="user-info">
                <div>
                    <p style="font-weight: 600; color: var(--clr-primary);">Admin User</p>
                    <p style="font-size: 0.8rem; color: #666;">admin@sportmanager.com</p>
                </div>
                <div class="user-avatar">A</div>
            </div>
        </header>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-value">156</div>
                        <div class="stat-label">Total Players</div>
                    </div>
                    <div class="stat-icon blue">👥</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-value">24</div>
                        <div class="stat-label">Active Teams</div>
                    </div>
                    <div class="stat-icon lime">🏆</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-value">89</div>
                        <div class="stat-label">Active Contracts</div>
                    </div>
                    <div class="stat-icon primary">📄</div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div>
                        <div class="stat-value">12</div>
                        <div class="stat-label">Pending Transfers</div>
                    </div>
                    <div class="stat-icon blue">🔄</div>
                </div>
            </div>
        </div>

        <div class="operations-grid">
            <div class="operation-card">
                <div class="operation-header">
                    <div class="operation-icon">👥</div>
                </div>
                <h3 class="operation-title">Roster Management</h3>
                <p class="operation-description">Create and modify players and coaches. Manage Person objects with full inheritance support.</p>
                <button class="operation-btn">Manage Roster</button>
            </div>

            <div class="operation-card">
                <div class="operation-header">
                    <div class="operation-icon">🏆</div>
                </div>
                <h3 class="operation-title">Team Management</h3>
                <p class="operation-description">Configure team budgets and assign managers. Access encapsulated methods for fund management.</p>
                <button class="operation-btn">Manage Teams</button>
            </div>

            <div class="operation-card">
                <div class="operation-header">
                    <div class="operation-icon">📄</div>
                </div>
                <h3 class="operation-title">Contract Control</h3>
                <p class="operation-description">Generate and manage contracts with readonly properties ensuring legal integrity and data consistency.</p>
                <button class="operation-btn">Manage Contracts</button>
            </div>

            <div class="operation-card">
                <div class="operation-header">
                    <div class="operation-icon">💰</div>
                </div>
                <h3 class="operation-title">Transaction Execution</h3>
                <p class="operation-description">Execute transfers using FinancialEngine with PDO transactions for guaranteed data integrity.</p>
                <button class="operation-btn">Execute Transactions</button>
            </div>

            <div class="operation-card">
                <div class="operation-header">
                    <div class="operation-icon">⚙️</div>
                </div>
                <h3 class="operation-title">System Control</h3>
                <p class="operation-description">Modify system state and access advanced architecture tools reserved for administrators.</p>
                <button class="operation-btn">System Settings</button>
            </div>
        </div>
    </main>
</body>
</html>