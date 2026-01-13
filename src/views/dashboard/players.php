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
                    <h1>Players Management</h1>
                    <p class="header-subtitle">Manage players - Person class hierarchy</p>
                </div>
                <a href="/dashboard/players/create" class="btn-primary">
                    <img src="/src/public/plus.png" alt="">
                    Add New Player
                </a>
            </div>

            <div class="controls-bar">
                <div class="search-box">
                    <img class="search-img" src="/src/public/search.png" alt="">
                    <input data-input="search" type="text" name="search-input" placeholder="Search by name, ID, or nationality...">
                </div>
                <select data-input="filter"  class="filter-select">
                    <option  value="">All Nationalities</option>
                    <?php if(isset($teams) && $teams){ ?>
                        <?php foreach($teams as $team){ ?>
                            <option value="<?= htmlspecialchars(strtolower($team)) ?>"><?= htmlspecialchars($team) ?></option>
                        <?php } ?>
                    <?php }?>
                </select>
            </div>
        </header>

        <div class="table-container">
            <div class="table-wrapper">
                <table data-need="player">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Position</th>
                            <th>Nationality</th>
                            <th>Marcketvalue</th>
                            <th>Contract End</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody data-table="tr-insert">
                    <?php foreach($players as $player){ ?>
                        <tr
                            data-target="<?= $player->getId() ?>"
                            data-player-name="<?= htmlspecialchars($player->getName()) ?>"
                            data-player-email="<?= htmlspecialchars($player->getEmail()) ?>"
                            data-player-position="<?= htmlspecialchars($player->getPosition()) ?>"
                            data-player-nationality="<?= htmlspecialchars($player->getNationality()) ?>"
                            data-player-market-value="<?= $player->getMarketValue() ?>"
                            data-contract-start="<?= $player->getContracts() ? $player->getContracts()->getStartDate() : '' ?>"
                            data-contract-end="<?= ($player->getContracts() && $player->getContracts()->getEndDate()) ? $player->getContracts()->getEndDate() : '' ?>">
                            <td>
                                <div class="roster-info">
                                    <div class="roster-avatar"></div>
                                    <div class="roster-details">
                                        <div class="roster-name"><?= $player->getName() ?></div>
                                        <div class="roster-id">ID: #<?= $player->getId() ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="position-badge"><?= $player->getPosition() ?></span></td>
                            <td><?= $player->getNationality() ?></td>
                            <td><?= $player->getMarketValue() ?></td>
                            <?php if($player->getContracts() && ($player->getContracts())->getEndDate()){?>
                            <td><?= ($player->getContracts())->getEndDate() ?></td>
                            <?php } else {?>
                            <td>Endless</td>
                            <?php }?>
                            <td>
                            <div class="action-buttons">
                                <a class="btn-action btn-view" onclick="openModal(<?= $player->getId() ?>)"><img src="/src/public/detail.png" alt=""></a>
                                <a href="/dashboard/players/edit/<?= $player->getId() ?>" class="btn-action btn-edit"><img src="/src/public/edit.png" alt=""></a>
                                <a href="/dashboard/players/delete/<?= $player->getId() ?>" class="btn-action btn-delete"><img src="/src/public/delete.png" alt=""></a>
                                <a href="/dashboard/transfers/create/<?= $player->getId() ?>" class="btn-action btn-view"><img src="/src/public/transfer.png" alt=""></a>
                            </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div class="modal-overlay" id="playerModal">
        <div class="modal-container">
            <div class="modal-header">
                <button class="close-modal" onclick="closeModal()">×</button>
                <div class="modal-player-avatar"></div>
                <h2 class="modal-player-name" id="modalPlayerName">Player Name</h2>
                <span class="modal-player-position" id="modalPlayerPosition">Position</span>
            </div>

            <div class="modal-body">
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value" id="modalEmail">-</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Market Value</span>
                    <span class="info-value" id="modalMarketValue">-</span>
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


    <script src="/src/js/modal.js" defer></script>
    <script src="/src/js/rosterApiCaller.js" defer></script>
</body>
</html>