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
        
        <form action="/dashboard/transfers/create/<?= $player->getId() ?>" method="POST" class="member-form">    
        <div class="form-grid">
                <div class="section-label">Roster & Transfer Information</div>
               
                <div class="input-field full-width" data-error="id">
                    <label for="roster-id">Roster</label>
                    <input type="text" data-error="nationality" name="roster-id" id="roster-id" placeholder="United States" class="target-box" disabled value="<?= $player->getName() ?>">
                    <p class="danger-text" data-error="id"></p>
                </div>

                <div class="divider"></div>
                <div class="section-label">transfer info</div>
                
                <div class="input-field">
                    <label for="roster-amount">Amount</label>
                    <input class="target-box" type="number" data-error="amount" name="roster-amuont" id="roster-amount" placeholder="5,000,000" step="10000">
                    <p class="danger-text" data-error="amount"></p>
                </div>
                <div class="input-field">
                    <label for="transfer-status">Transfer status</label>
                    <select name="transfer-status" id="transfer-status" class="target-box">
                        <option value="">Select Arrival status</option>     
                        <option value="pending">Pending</option>     
                        <option value="done">Done</option>     
                        <option value="going">On going</option>     
                    </select>
                    <p class="danger-text" data-error="status"></p>
                </div>
                
                <div class="divider"></div>
                <div class="section-label">Team Details</div>
               
                <div class="input-field" data-error="arrival-id">
                    <label for="team-arrival-id">Arrival Team</label>
                    <select name="team-arrival-id" id="team-arrival-id" class="target-box">
                        <option value="">Select Arrival team</option>
                         <?php if($teams){
                            foreach($teams as $team){ ?> 
                            <option value="<?= $team->getId() ?>"  <?= (isset($editMode) && $editMode && $playerTeamId === $team->getId()) ? "selected" : "" ?> ><?= $team->getName() ?></option>
                        <?php } } else { ?>         
                            <option value="no-team" selected>NO-TEAM</option>
                        <?php } ?>
                    </select>
                    <p class="danger-text" data-error="arrival-id"></p>
                </div>
                 <div class="input-field">
                    <label for="transfer-salary">New salary</label>
                    <input class="target-box" type="number" data-error="salary" name="roster-salary" id="roster-salary" placeholder="80,000" step="10000">
                    <p class="danger-text" data-error="salary"></p>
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
    <script src="/src/js/forms/create_transfer.js" defer type="module"></script>
</body>
</html>