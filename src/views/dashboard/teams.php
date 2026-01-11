<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/roster.css">
    <link rel="stylesheet" href="/src/styles/sidebar.css">
    <link rel="stylesheet" href="/src/styles/modal.css">
    <title>Players Management</title>
</head>
<body>

    <?php
     require_once "./src/views/components/dashboardSidebar.php";    ?>
    <main class="main-content">
        <header class="header">
            <div class="header-top">
                <div>
                    <h1>Teams Management</h1>
                    <p class="header-subtitle">Manage Teams - hierarchy</p>
                </div>
                <a href="/dashboard/teams/create" class="btn-primary">
                    <img src="/src/public/plus.png" alt="">
                    Add New Team
                </a>
            </div>

            <div class="controls-bar">
                <div class="search-box">
                    <img class="search-img" src="/src/public/search.png" alt="">
                    <input type="text" placeholder="Search by name, ID, or nationality...">
                </div>
                <select class="filter-select">
                    <option>All Nationalities</option>
                    <option>USA</option>
                    <option>UK</option>
                    <option>Spain</option>
                    <option>Brazil</option>
                </select>
            </div>
        </header>

        <div class="table-container">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>budget</th>
                            <th>Manager</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                  <?php foreach($teams as $team){ ?>
                        <tr
                            data-target="<?= $team->getId() ?>"
                            data-team-name="<?= htmlspecialchars($team->getName()) ?>"
                            data-team-budget="<?= htmlspecialchars($team->getBudget()) ?>"
                            data-team-manager="<?= htmlspecialchars($team->getManager()) ?>"
                        >
                            <td>
                                <div class="roster-info">
                                    <div class="roster-avatar"></div>
                                    <div class="roster-details">
                                        <div class="roster-name"><?= $team->getName() ?></div>
                                        <div class="roster-id">ID: #<?= $team->getId() ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= $team->getBudget() ?></td>
                            <td><?= $team->getManager() ?></td>
                            <td>
                            <div class="action-buttons">
                                <a class="btn-action btn-view" onclick="openModal(<?= $team->getId() ?>)"><img src="/src/public/detail.png" alt=""></a>
                                <a href="/dashboard/teams/edit/<?= $team->getId() ?>" class="btn-action btn-edit"><img src="/src/public/edit.png" alt=""></a>
                                <a href="/dashboard/teams/delete/<?= $team->getId() ?>" class="btn-action btn-delete"><img src="/src/public/delete.png" alt=""></a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    
 <div class="modal-overlay" id="teamModal">
        <div class="modal-container">
            <div class="modal-header">
                <button class="close-modal" onclick="closeModal()">×</button>
                <div class="modal-player-avatar"></div>
                <h2 class="modal-team-name" id="modalTeamName">Team Name</h2>
            </div>

            <div class="modal-body">
                <div class="info-row">
                    <span class="info-label">Budget</span>
                    <span class="info-value" id="modalTeamBudget">-</span>
                    
                </div>
                <div class="info-row">
                    <span class="info-label">Manager</span>
                    <span class="info-value" id="modalTeamManager">-</span>
                </div>
            </div>
        </div>
    </div>

    <script src="/src/js/teamModal.js" defer></script>
</body>
</html>