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
            <h1 class="section-title">Add New Team</h1>
            <p class="section-sub-text">Fill in the details to register a new team</p>
        </div>    
        <form action="<?= (isset($editMode) && $editMode) ? "/dashboard/teams/edit/$teamId" : "/dashboard/teams/create" ?>" method="POST" class="member-form">
            <div class="form-grid">
                <div class="section-label">Personal Information</div>
                <div class="input-field">
                    <label for="team-name">Team Name</label>
                    <input class="target-box" type="text" data-error="name" name="team-name" id="team-name" placeholder="El Riyal maidie" value="<?= (isset($teamName) && isset($editMode) && $editMode)  ? $teamName : "" ?>">
                    <p class="danger-text" data-error="name"></p>
                </div>

                <div class="input-field">
                    <label for="team-manager">Manager name</label>
                    <input class="target-box" type="text" data-error="manager" name="team-manager" id="team-manager" placeholder="Nibet Romani" value="<?= (isset($teamManager) && isset($editMode) && $editMode) ? $teamManager : "" ?>">
                    <p class="danger-text" data-error="manager"></p>
                </div>

                <div class="input-field span-2">
                    <label for="team-budget">Budget</label>
                    <input class="target-box" type="number" data-error="bugdet" name="team-budget" id="team-budget" placeholder="100,000" step="10000" value="<?= (isset($teamBudget) && isset($editMode) && $editMode) ? $teamBudget : "" ?>">
                    <p class="danger-text" data-error="budget"></p>
                </div>
            </div>
            <?php if(isset($error)){ ?>
            <div class="error-field"><p><?= $error ?></p></div>
            <?php } ?>
            <div class="form-button-submit">
                <button type="submit" class="button btn-primary">Add Team</button>
            </div>
            <p class="switch-auth"><a href="/dashboard/teams">← Back to tems List</a></p>
        </form>
    </section>
    <script src="/src/js/forms/create_team.js" defer type="module"></script>
</body>
</html>