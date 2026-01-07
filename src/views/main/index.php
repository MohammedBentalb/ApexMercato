<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/header.css">
    <link rel="stylesheet" href="/src/styles/main.css">
    <title>Apex Merkato</title>
</head>
<body>
    <header>
        <?php require_once "./src/views/components/navbar.php" ?>
    </header>
    <main class="main max-content">
       <div class="shape"></div> 
       
       <div class="goblet">
            <div class="round-bubble"></div>
            <p class="">early access: $save 20% today</p>
       </div>

       <div class="main-titles">
            <h1>Live updates, roster moves, and tournament coverage—without the noise</h1>
            <h2>Stay ahead of the meta with real esports news</h2>
       </div>

       <div class="max-content main-link">
            <a href="" class="color-transition background-transition border-transition">
                discover players
                <img src="/src/public/up-right-arrow.png" alt="arrow">
            </a>
       </div>

    </main>
    <!-- <section class="max-content event-section">

        <div>
            <h2 class="event-title">Featured new</h2>
            <h3 class="event-sub-title">Get to know the lates news</h3>
        </div>

        <div class="events-container">
            <div class="event">
                <div class="event-image">
                    <img src="/src/public/player.jpg" alt="" style="border-radius: 1rem;">
                </div>
                
                <div class="event-detail">
                    <div>
                        <div>Players</div>
                        <p>2 hours ago</p>
                    </div>

                    <div>
                        <p>Summer Masters 2024: Finals Bracket Revealed</p>
                        <p>Team Alpha prepares for a historic clash against Global Elites.</p>
                    </div>
                    <a href="">See favorit teams <img src="/src/public/up-right-arrow.png" alt=""></a>
                </div>
            </div>
            <div class="event">
                <div class="event-image">
                    <img src="/src/public/team.jpg" alt="" style="border-radius: 1rem;">
                </div>
                
                <div class="event-detail">
                    <div>
                        <div>Teams</div>
                        <p>2 hours ago</p>
                    </div>

                    <div>
                        <p>Summer Masters 2024: Finals Bracket Revealed</p>
                        <p>Team Alpha prepares for a historic clash against Global Elites.</p>
                    </div>
                    <a href="">See favorit teams <img src="/src/public/up-right-arrow.png" alt=""></a>
                </div>
            </div>
        </div>
    </section> 
    <?php require_once "./src/views/components/footer.php"?> -->
</body>
</html>