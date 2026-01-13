<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/teams.css">
    <link rel="stylesheet" href="/src/styles/header.css">
    <title>Teams</title>
</head>
<body>
    <?php require_once "./src/views/components/navbar.php" ?>
    <div style="padding-block: 2rem;"></div>
    <section class="section">
        <div class="max-content">
            <div class="flex-column gap-1">
                <h1 class="section-title">Our Teams</h1>
                <p class="section-sub-text">Meet our world-class teams and managers</p>
            </div>

            <div class="teams-grid">
                <?php foreach($teams as $team) {?>
                    <div class="team-card">
                        <div class="team-image-wrapper">
                            <img src="/src/public/teams.jpg" alt="Thunder United" class="team-image">
                        </div>
                        <div class="team-details">
                            <h3 class="team-name"><?= $team->getName() ?></h3>
                            <p class="manager-label">Manager</p>
                            <p class="manager-name"><?= $team->getManager() ?></p>
                        </div>
                    </div>
                <?php }?>
            </div>
        </div>
    </section>
    <?php require_once "./src/views/components/footer.php"?>
</body>
</html>