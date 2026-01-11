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
            <h1 class="section-title">Create New Transfer</h1>
            <p class="section-sub-text">Fill in the details to initiate a new Transfer</p>
        </div>    
        
        <form action="/dashboard/players/create" method="POST" class="member-form">    
        <div class="form-grid">
                <div class="section-label">Roster & Transfer Information</div>
               
                <div class="input-field full-width" data-error="team-id">
                    <label for="roster-id">Roster</label>
                    <select name="roster-id" id="roster-id" class="target-box">
                        <option value="">Select a Roster</option>
                    </select>
                    <p class="danger-text" data-error="id"></p>
                </div>

                <div class="divider"></div>
                <div class="section-label">Contract Period</div>
                
                <div class="input-field">
                    <label for="roster-start-date">Start Date</label>
                    <input class="target-box" type="date" data-error="start-date" name="roster-start-date" id="roster-start-date">
                    <p class="danger-text" data-error="start-date"></p>
                </div>
                <div class="input-field">
                    <label for="roster-end-date">End Date</label>
                    <input class="target-box" type="date" name="roster-end-date" id="roster-end-date">
                    <p class="danger-text" data-error="end-date"></p>
                </div>
                
                <div class="divider"></div>
                <div class="section-label">Team Details</div>
                <div class="input-field" data-error="team-id">
                    <label for="teams-departure-id">Departure Team</label>
                    <select name="teams-departure-id" id="teams-departure-id" class="target-box">
                        <option value="">Select Departure team</option>
                    </select>
                    <p class="danger-text" data-error="departure-id"></p>
                </div>
               
                <div class="input-field" data-error="team-id">
                    <label for="team-arrival-id">Arrival Team</label>
                    <select name="team-arrival-id" id="team-arrival-id" class="target-box">
                        <option value="">Select Arrival team</option>
                    </select>
                    <p class="danger-text" data-error="arrival-id"></p>
                </div>
                
                <div class="divider"></div>
                <div class="section-label">New Contract Period</div>
                 <div class="input-field">
                    <label for="roster-start-date">Start Date</label>
                    <input class="target-box" type="date" data-error="start-date" name="roster-start-date" id="roster-start-date">
                    <p class="danger-text" data-error="start-date"></p>
                </div>
                <div class="input-field">
                    <label for="roster-end-date">End Date</label>
                    <input class="target-box" type="date" name="roster-end-date" id="roster-end-date">
                    <p class="danger-text" data-error="end-date"></p>
                </div>

            </div>
            <?php if(isset($error)){ ?>
            <div class="error-field"><p><?= $error ?></p></div>
            <?php } ?>
            <div class="form-button-submit">
                <button type="submit" class="button btn-primary">Create Trensfer</button>
            </div>
            <p class="switch-auth"><a href="/players">← Back to transfers List</a></p>
        </form>
    </section>
    <script src="/src/js/forms/create_player.js" defer type="module"></script>
</body>
</html>