<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/create_roster.css">
    <title>Add Player</title>
</head>
<body>
    <section class="section flex-column align-center">
        <div class="section-header flex-column align-center">
            <div class="logo-image-container">
                <img src="/src/public/letter-a.png" alt="">
            </div>
            <h1 class="section-title">Add New Player</h1>
            <p class="section-sub-text">Fill in the details to register a new player</p>
        </div>    
        
        <form action="/dashboard/players/create" method="POST" class="member-form">
            <div class="form-grid">
                <div class="section-label">Personal Information</div>
                <div class="input-field">
                    <label for="player-name">Full Name</label>
                    <input class="target-box" type="text" data-error="name" name="player-name" id="player-name" placeholder="John Doe">
                    <p class="danger-text" data-error="name"></p>
                </div>

                <div class="input-field">
                    <label for="player-email">Email Address</label>
                    <input class="target-box" type="email" data-error="email" name="player-email" id="player-email" placeholder="johndoe@gmail.com">
                    <p class="danger-text" data-error="email"></p>
                </div>

                <div class="input-field">
                    <label for="player-nationality">Nationality</label>
                    <input type="text" data-error="nationality" name="player-nationality" id="player-nationality" placeholder="United States" class="target-box">
                    <p class="danger-text" data-error="nationality"></p>
                </div>

                <div class="input-field">
                    <label for="player-position">Position</label>
                    <input class="target-box" type="text" data-error="position" name="player-position" id="player-position" placeholder="Forward">
                    <p class="danger-text" data-error="position"></p>
                </div>

                <div class="divider"></div>

                <div class="section-label">Team & Financial Details</div>
                <div class="input-field full-width" data-error="team-id">
                    <label for="player-team-id">Team</label>
                    <select name="player-team-id" id="player-team-id" class="target-box">
                        <option value="">Select a team</option>
                        <?php if($teams){
                            foreach($teams as $team){ ?> 
                            <option value="<?= $team->getId() ?>"><?= $team->getName() ?></option>
                        <?php } } else { ?>         
                            <option value="no-team" selected>NO-TEAM</option>
                        <?php } ?>
                    </select>
                    <p class="danger-text" data-error="team-id"></p>
                </div>
                <div class="input-field">
                    <label for="player-market-value">Market Value ($)</label>
                    <input class="target-box" type="number" data-error="market-value" name="player-market-value" id="player-market-value" placeholder="5,000,000" step="0.01">
                    <p class="danger-text" data-error="market-value"></p>
                </div>
                <div class="input-field" >
                    <label for="player-salary">Annual Salary ($)</label>
                    <input class="target-box" type="number" data-error="salary" name="player-salary" id="player-salary" placeholder="100,000" step="0.01">
                    <p class="danger-text" data-error="salary"></p>
                </div>

                <div class="divider"></div>

                <div class="section-label">Contract Period</div>
                <div class="input-field">
                    <label for="player-start-date">Start Date</label>
                    <input class="target-box" type="date" data-error="start-date" name="player-start-date" id="player-start-date">
                    <p class="danger-text" data-error="start-date"></p>
                </div>
                <div class="input-field">
                    <label for="player-end-date">End Date</label>
                    <input class="target-box" type="date" name="player-end-date" id="player-end-date">
                    <p class="danger-text" data-error="end-date"></p>
                </div>
            </div>
            <?php if(isset($error)){ ?>
            <div class="error-field"><p><?= $error ?></p></div>
            <?php } ?>
            <div class="form-button-submit">
                <button type="submit" class="button btn-primary">Add Player</button>
            </div>
            <p class="switch-auth"><a href="/players">← Back to Players List</a></p>
        </form>
    </section>
    <script src="/src/js/forms/create_player.js" defer type="module"></script>
</body>
</html>