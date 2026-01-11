<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/roster.css">
    <link rel="stylesheet" href="/src/styles/sidebar.css">
    <link rel="stylesheet" href="/src/styles/modal.css">
    <title>Contracts Management</title>
</head>
<body>

    <?php require_once "./src/views/components/dashboardSidebar.php" ?>
    <main class="main-content">
        <header class="header">
            <div class="header-top">
                <div>
                    <h1>Contracts Management</h1>
                    <p class="header-subtitle">Manage Contracts - class hierarchy</p>
                </div>
                <a href="/dashboard/coaches/create" class="btn-primary">
                    <img src="/src/public/plus.png" alt="">
                    Add New Contract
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
                            <th>contract id</th>
                            <th>Roster</th>
                            <th>Salary</th>
                            <th>Contract start</th>
                            <th>Contract End</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($contracts as $contract){ ?>
                        <tr
                        data-target="<?= $contract->getId() ?>"
                        data-roster-name="<?= $contract->getRoster() ?>"
                        data-contract-salary="<?= $contract->getSalary() ?>"
                        data-contract-start="<?= $contract->getStartDate()?>"
                        data-contract-end="<?= $contract->getEndDate() ?? 'endless' ?>">
                            <td>
                                <div class="roster-info">
                                    <div class="roster-details">
                                        <div class="roster-name">#<?= $contract->getId() ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= $contract->getRoster() ?></td>
                            <td><?= $contract->getSalary() ?></td>
                            <td><?= $contract->getStartDate() ?></td>
                            <?php if($contract->getEndDate()){?>
                                <td><?= $contract->getEndDate() ?></td>
                            <?php } else {?>
                                <td>Endless</td>
                            <?php }?>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn-action btn-view" onclick="openModal(<?= $contract->getId() ?>)"><img src="/src/public/detail.png" alt=""></a>
                                    <a class="btn-action btn-edit"  href="/dashboard/contracts/edit/<?= $contract->getId() ?>" ><img src="/src/public/edit.png" alt=""></a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <div class="modal-overlay" id="contractModal">
        <div class="modal-container">
            <div class="modal-header">
                <button class="close-modal" onclick="closeModal()">×</button>
                <div class="modal-player-avatar"></div>
                <h2 class="modal-player-name" id="modalContractRoster">Roster</h2>
            </div>

            <div class="modal-body">
                <div class="info-row">
                    <span class="info-label">Salary</span>
                    <span class="info-value" id="modalSalary">-</span>
                </div>


                <div class="info-row">
                    <span class="info-label">Contract Start</span>
                    <span class="info-value" id="modalContractStart">-</span>
                </div>
                <div class="info-row" id="contractEndRow">
                    <span class="info-label">Contract End</span>
                    <span class="info-value" id="modalContractEnd">-</span>
                </div>
            </div>
        </div>
    </div>
    <script src="/src/js/contract_modal.js" defer></script>
</body>
</html>