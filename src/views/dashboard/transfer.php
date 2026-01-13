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

    <?php require_once "./src/views/components/dashboardSidebar.php" ?>
    <main class="main-content">
        <header class="header">
            <div class="header-top">
                <div>
                    <h1>transfer Management</h1>
                    <p class="header-subtitle">Manage transfers - hierarchy</p>
                </div>
            </div>

            <div class="controls-bar">
                <div class="search-box">
                    <img class="search-img" src="/src/public/search.png" alt="">
                    <input data-input='search' type="text" placeholder="Search by name, ID, or nationality...">
                </div>
                <select class="filter-select" data-input='filter'>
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
                <table data-need="transfer">
                    <thead>
                        <tr>
                            <th>transfer id</th>
                            <th>rosterId</th>
                            <th>arrival teamId</th>
                            <th>departure teamId</th>
                            <th>amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody data-table='tr-insert'>
                  <?php foreach($transfers as $transfer){ ?>
                        <tr
                            data-target="<?= $transfer->getId() ?>"
                            data-transfer-arrival="<?= htmlspecialchars($transfer->getArrivalTeamId()) ?>"
                            data-transfer-departure="<?= htmlspecialchars($transfer->getDepartureTeamId()) ?>"
                            data-transfer-amaount="<?= htmlspecialchars($transfer->getAmount()) ?>"
                        >
                            <td>
                                <div class="roster-info">
                                    <div class="roster-details">
                                        <div class="roster-name">ID #<?= $transfer->getId() ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= $transfer->getplayerId() ?></td>
                            <td><?= $transfer->getArrivalTeamId() ?></td>
                            <td><?= $transfer->getDepartureTeamId() ?></td>
                            <td><?= $transfer->getAmount() ?></td>
                            <td>
                            <div class="action-buttons">
                                <a href="/dashboard/transfers/edit/<?= $transfer->getId() ?>" class="btn-action btn-edit"><img src="/src/public/edit.png" alt=""></a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    
 <div class="modal-overlay" id="transferModal">
        <div class="modal-container">
            <div class="modal-header">
                <button class="close-modal" onclick="closeModal()">×</button>
                <div class="modal-player-avatar"></div>
                <h2 class="modal-transfer-name" id="modaltransferName">transfer Name</h2>
            </div>

            <div class="modal-body">
                <div class="info-row">
                    <span class="info-label">Budget</span>
                    <span class="info-value" id="modaltransferBudget">-</span>
                    
                </div>
                <div class="info-row">
                    <span class="info-label">Manager</span>
                    <span class="info-value" id="modaltransferManager">-</span>
                </div>
            </div>
        </div>
    </div>

    <script src="/src/js/transferModal.js" defer></script>
    <script src="/src/js/rosterApiCaller.js" defer></script>
</body>
</html>