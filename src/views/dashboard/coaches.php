<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/roster.css">
    <link rel="stylesheet" href="/src/styles/sidebar.css">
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
                    Add New coaches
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
                            <th>Member</th>
                            <th>Nationality</th>
                            <th>Contract End</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($coaches as $coach){ ?>
                        <tr>
                            <td>
                                <div class="roster-info">
                                    <img src="/src/public/player.jpg" alt="Alex Morgan" class="roster-avatar">
                                    <div class="roster-details">
                                        <div class="roster-name"><?= $coach->getName() ?></div>
                                        <div class="roster-id">ID: #<?= $coach->getId() ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= $coach->getNationality() ?></td>
                            <?php if($coach->getContracts() && ($coach->getContracts())->getEndDate()){?>
                                <td><?= ($coach->getContracts())->getEndDate() ?></td>
                            <?php } else {?>
                                <td>Endless</td>
                            <?php }?>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view">👁️</button>
                                    <button class="btn-action btn-edit">✏️</button>
                                    <button class="btn-action btn-delete">🗑️</button>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>