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
    <section class="section">
            <?php
            
            require_once "./src/views/components/navbar.php"
            ?>
            <div style="padding-block: 2rem;"></div>
        <div class="max-content">
            <div class="flex-column gap-1">
                <h1 class="section-title">Players Roster</h1>
                <p class="section-sub-text">Browse our international players</p>
            </div>

            <div class="players-grid">
                <a href="" class="player-card">
                    <div class="player-image-wrapper">
                        <img src="/src/public/player.jpg" alt="Alex Morgan" class="player-image">
                    </div>
                    <div class="player-details">
                        <h3 class="player-name">Alex Morgan</h3>
                        <p class="player-id">ID: #1024</p>
                        <p class="player-nationality">USA</p>
                    </div>
                </a>

                <div class="player-card">
                    <div class="player-image-wrapper">
                        <img src="/src/public/player.jpg" alt="Sarah Johnson" class="player-image">
                    </div>
                    <div class="player-details">
                        <h3 class="player-name">Sarah Johnson</h3>
                        <p class="player-id">ID: #2041</p>
                        <p class="player-nationality">UK</p>
                    </div>
                </div>

                <div class="player-card">
                    <div class="player-image-wrapper">
                        <img src="/src/public/player.jpg" alt="Michael Chen" class="player-image">
                    </div>
                    <div class="player-details">
                        <h3 class="player-name">Michael Chen</h3>
                        <p class="player-id">ID: #3152</p>
                        <p class="player-nationality">China</p>
                    </div>
                </div>

                <div class="player-card">
                    <div class="player-image-wrapper">
                        <img src="/src/public/player.jpg" alt="Emma Williams" class="player-image">
                    </div>
                    <div class="player-details">
                        <h3 class="player-name">Emma Williams</h3>
                        <p class="player-id">ID: #4267</p>
                        <p class="player-nationality">Australia</p>
                    </div>
                </div>

                <div class="player-card">
                    <div class="player-image-wrapper">
                        <img src="/src/public/player.jpg" alt="James Rodriguez" class="player-image">
                    </div>
                    <div class="player-details">
                        <h3 class="player-name">James Rodriguez</h3>
                        <p class="player-id">ID: #5783</p>
                        <p class="player-nationality">Spain</p>
                    </div>
                </div>

                <div class="player-card">
                    <div class="player-image-wrapper">
                        <img src="/src/public/player.jpg" alt="Sofia Martinez" class="player-image">
                    </div>
                    <div class="player-details">
                        <h3 class="player-name">Sofia Martinez</h3>
                        <p class="player-id">ID: #6894</p>
                        <p class="player-nationality">Mexico</p>
                    </div>
                </div>

                <div class="player-card">
                    <div class="player-image-wrapper">
                        <img src="/src/public/player.jpg" alt="Lucas Silva" class="player-image">
                    </div>
                    <div class="player-details">
                        <h3 class="player-name">Lucas Silva</h3>
                        <p class="player-id">ID: #7321</p>
                        <p class="player-nationality">Brazil</p>
                    </div>
                </div>

                <div class="player-card">
                    <div class="player-image-wrapper">
                        <img src="/src/public/player.jpg" alt="Marie Dubois" class="player-image">
                    </div>
                    <div class="player-details">
                        <h3 class="player-name">Marie Dubois</h3>
                        <p class="player-id">ID: #8456</p>
                        <p class="player-nationality">France</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php require_once "./src/views/components/footer.php"?>
</body>
</html>