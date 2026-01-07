<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/roster.css">
    <link rel="stylesheet" href="/src/styles/sidebar.css">
    <title>Players Management</title>
</head>
<body>

    <?php require_once "./src/views/components/dashboardSidebar.php" ?>
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="header-top">
                <div>
                    <h1>Roster Management</h1>
                    <p class="header-subtitle">Manage players and coaches - Person class hierarchy</p>
                </div>
                <button class="btn-primary">
                    <img src="/src/public/plus.png" alt="">
                    Add New Member
                </button>
            </div>

            <div class="controls-bar">
                <div class="search-box">
                    <img class="search-img" src="/src/public/search.png" alt="">
                    <input type="text" placeholder="Search by name, ID, or nationality...">
                </div>
                <select class="filter-select">
                    <option>All Types</option>
                    <option>Players</option>
                    <option>Coaches</option>
                </select>
                <select class="filter-select">
                    <option>All Nationalities</option>
                    <option>USA</option>
                    <option>UK</option>
                    <option>Spain</option>
                    <option>Brazil</option>
                </select>
            </div>
        </header>

        <!-- Players Table -->
        <div class="table-container">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Type</th>
                            <th>Position/Role</th>
                            <th>Nationality</th>
                            <th>Team</th>
                            <th>Contract End</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="Alex Morgan" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">Alex Morgan</div>
                                        <div class="player-id">ID: #1024</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge player">Player</span></td>
                            <td><span class="position-badge">Forward</span></td>
                            <td>USA</td>
                            <td>Thunder United</td>
                            <td>Dec 2025</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="John Smith" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">John Smith</div>
                                        <div class="player-id">ID: #C001</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge coach">Coach</span></td>
                            <td><span class="position-badge">Head Coach</span></td>
                            <td>USA</td>
                            <td>Thunder United</td>
                            <td>Jun 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="Sarah Johnson" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">Sarah Johnson</div>
                                        <div class="player-id">ID: #2041</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge player">Player</span></td>
                            <td><span class="position-badge">Midfielder</span></td>
                            <td>UK</td>
                            <td>Phoenix FC</td>
                            <td>Jun 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="Carlos Rivera" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">Carlos Rivera</div>
                                        <div class="player-id">ID: #C002</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge coach">Coach</span></td>
                            <td><span class="position-badge">Assistant Coach</span></td>
                            <td>Spain</td>
                            <td>Phoenix FC</td>
                            <td>Dec 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="Michael Chen" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">Michael Chen</div>
                                        <div class="player-id">ID: #3152</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge player">Player</span></td>
                            <td><span class="position-badge">Defender</span></td>
                            <td>China</td>
                            <td>Stellar Hawks</td>
                            <td>Mar 2025</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="David Thompson" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">David Thompson</div>
                                        <div class="player-id">ID: #C003</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge coach">Coach</span></td>
                            <td><span class="position-badge">Head Coach</span></td>
                            <td>UK</td>
                            <td>Stellar Hawks</td>
                            <td>Aug 2027</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="Emma Williams" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">Emma Williams</div>
                                        <div class="player-id">ID: #4267</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge player">Player</span></td>
                            <td><span class="position-badge">Goalkeeper</span></td>
                            <td>Australia</td>
                            <td>Velocity Rangers</td>
                            <td>Sep 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="James Rodriguez" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">James Rodriguez</div>
                                        <div class="player-id">ID: #5783</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge player">Player</span></td>
                            <td><span class="position-badge">Forward</span></td>
                            <td>Spain</td>
                            <td>Titans SC</td>
                            <td>Jan 2025</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="Roberto Martinez" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">Roberto Martinez</div>
                                        <div class="player-id">ID: #C004</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge coach">Coach</span></td>
                            <td><span class="position-badge">Head Coach</span></td>
                            <td>Spain</td>
                            <td>Titans SC</td>
                            <td>Nov 2025</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="player-info">
                                    <img src="/src/public/player.jpg" alt="Sofia Martinez" class="player-avatar">
                                    <div class="player-details">
                                        <div class="player-name">Sofia Martinez</div>
                                        <div class="player-id">ID: #6894</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="type-badge player">Player</span></td>
                            <td><span class="position-badge">Midfielder</span></td>
                            <td>Mexico</td>
                            <td>Storm Strikers</td>
                            <td>Aug 2027</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>