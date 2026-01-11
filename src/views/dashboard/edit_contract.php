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
            <h1 class="section-title">Edit Contract</h1>
            <p class="section-sub-text">Fill in the details to register a new player</p>
        </div>    
        
        <form action="/dashboard/contracts/edit/<?= $contract->getId() ?>" method="POST" class="member-form">
            <div class="form-grid">
                <div class="section-label">Edit contract Info</div>
                <div class="input-field full" data-error="team-id">
                    <label for="roster-team-id">Team</label>
                    <select name="roster-team-id" id="roster-team-id" class="target-box">
                        <option value="">Select a team</option>
                        <?php if($teams){
                            foreach($teams as $team){ ?> 
                            <option value="<?= $team->getId() ?>" <?= ($team->getId() === $contract->getTeamId()) ? "selected" : "" ?>><?= $team->getName() ?></option>
                        <?php } } else { ?>         
                            <option value="no-team" selected>NO-TEAM</option>
                        <?php } ?>
                    </select>
                    <p class="danger-text" data-error="team-id"></p>
                </div>
                <div class="input-field" >
                    <label for="roster-salary">Annual Salary ($)</label>
                    <input class="target-box" type="number" data-error="salary" name="roster-salary" id="roster-salary" placeholder="100,000" step="0.01"  value="<?=  $contract->getSalary() ?>">
                    <p class="danger-text" data-error="salary"></p>
                </div>

                <div class="divider"></div>

                <div class="section-label">Contract Period</div>
                <div class="input-field">
                    <label for="roster-start-date">Start Date</label>
                    <input class="target-box" type="date" data-error="start-date" name="roster-start-date" id="roster-start-date" value="<?= $contract->getStartDate()?>">
                    <p class="danger-text" data-error="start-date"></p>
                </div>
                <div class="input-field">
                    <label for="roster-end-date">End Date</label>
                    <input class="target-box" type="date" name="roster-end-date" id="roster-end-date" value="<?= $contract->getEndDate()?>">
                    <p class="danger-text" data-error="end-date"></p>
                </div>
            </div>
            <?php if(isset($error)){ ?>
            <div class="error-field"><p><?= $error ?></p></div>
            <?php } ?>
            <div class="form-button-submit span-2">
                <button type="submit" class="button btn-primary">Edit Contract</button>
            </div>
            <p class="switch-auth span-2"><a href="/dashboard/contracts">← Back to Contracts List</a></p>
        </form>
    </section>
    <script src="/src/js/forms/edit_contract.js" defer type="module"></script>
</body>
</html>