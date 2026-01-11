<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/players.css">
    <link rel="stylesheet" href="/src/styles/header.css">
    <title>Players</title>
    <style>
    </style>
</head>
<body>
    <section class="section-full">
        <?php require_once "./src/views/components/navbar.php" ?>
        <div style="padding-block: 2rem;"></div>
        <div class="max-content">
            <div class="flex-column gap-1">
                <h1 class="section-title">Players Roster</h1>
                <p class="section-sub-text">Browse our international players</p>
            </div>
            
            <div class="players-grid">
                <?php foreach($players as $player){?> 
                    <a href="" class="player-card">
                        <div class="player-image-wrapper">
                            <img src="/src/public/player.jpg" alt="Alex Morgan" class="player-image">
                        </div>
                        <div class="player-details">
                            <h3 class="player-name"><?= $player->getName() ?></h3>
                            <p class="player-id">ID: #<?= $player->getId() ?></p>
                            <p class="player-nationality"><?= $player->getNationality() ?></p>
                        </div>
                    </a>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php require_once "./src/views/components/footer.php"?>
</body>
</html>