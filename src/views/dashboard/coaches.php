<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/roster.css">
    <link rel="stylesheet" href="/src/styles/sidebar.css">
    <link rel="stylesheet" href="/src/styles/modal.css">
    <title>coaches Management</title>
</head>
<body>

    <?php require_once "./src/views/components/dashboardSidebar.php" ?>
    <main class="main-content">
        <header class="header">
            <div class="header-top">
                <div>
                    <h1>Coaches Management</h1>
                    <p class="header-subtitle">Manage coaches - class hierarchy</p>
                </div>
                <a href="/dashboard/coaches/create" class="btn-primary">
                    <img src="/src/public/plus.png" alt="">
                    Add New coache
                </a>
            </div>

            <div class="controls-bar">
                <div class="search-box">
                    <img class="search-img" src="/src/public/search.png" alt="">
                    <input  data-input="search"  type="text" placeholder="Search by name, ID, or nationality...">
                </div>
                <select data-input="filter"  class="filter-select">
                    <option  value="">All Nationalities</option>
                    <?php if(isset($nationalities) && $nationalities){ ?>
                        <?php foreach($nationalities as $nation){ ?>
                            <option value="<?= htmlspecialchars(strtolower($nation)) ?>"><?= htmlspecialchars($nation) ?></option>
                        <?php } ?>
                    <?php }?>
                </select>
            </div>
        </header>

        <div class="table-container">
            <div class="table-wrapper">
                <table data-need="coach">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Nationality</th>
                            <th>Contract start</th>
                            <th>Contract End</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody data-table="tr-insert">
                    <?php foreach($coaches as $coach){ ?>
                        <tr
                        data-target="<?= $coach->getId() ?>"
                        data-coach-name="<?= $coach->getName() ?>"
                        data-coach-email="<?= $coach->getEmail() ?>"
                        data-coach-nationality="<?= $coach->getNationality() ?>"
                        data-contract-start="<?= $coach->getContracts() ? $coach->getContracts()->getStartDate() : '' ?>"
                        data-contract-end="<?= ($coach->getContracts() && $coach->getContracts()->getEndDate()) ? $coach->getContracts()->getEndDate() : 'endless ' ?>">
                            <td>
                                <div class="roster-info">
                                    <div class="roster-avatar"></div>
                                    <div class="roster-details">
                                        <div class="roster-name"><?= $coach->getName() ?></div>
                                        <div class="roster-id">ID: #<?= $coach->getId() ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= $coach->getNationality() ?></td>
                            <td><?= ($coach->getContracts())->getStartDate() ?></td>
                            <?php if($coach->getContracts() && ($coach->getContracts())->getEndDate()){?>
                                <td><?= ($coach->getContracts())->getEndDate() ?></td>
                            <?php } else {?>
                                <td>Endless</td>
                            <?php }?>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn-action btn-view" onclick="openModal(<?= $coach->getId() ?>)"><img src="/src/public/detail.png" alt=""></a>
                                    <a href="/dashboard/coaches/edit/<?= $coach->getId() ?>" class="btn-action btn-edit"><img src="/src/public/edit.png" alt=""></a>
                                    <a href="/dashboard/coaches/delete/<?= $coach->getId() ?>" class="btn-action btn-delete"><img src="/src/public/delete.png" alt=""></a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
     <div class="modal-overlay" id="coachModal">
        <div class="modal-container">
            <div class="modal-header">
                <button class="close-modal" onclick="closeModal()">×</button>
                <div class="modal-player-avatar"></div>
                <h2 class="modal-player-name" id="modalCoachName">Player Name</h2>
            </div>

            <div class="modal-body">
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value" id="modalEmail">-</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nationality</span>
                    <span class="info-value" id="modalNationality">-</span>
                </div>

                <div class="section-divider"></div>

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
    <script src="/src/js/coach_modal.js" defer></script>
    <script src="/src/js/rosterApiCaller.js" defer></script>
</body>
</html>