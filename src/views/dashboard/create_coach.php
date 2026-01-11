<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/create_roster.css">
    <title>Add Coach</title>
</head>
<body>
    <section class="section flex-column align-center">
        <div class="section-header flex-column align-center">
            <div class="logo-image-container">
                <img src="/src/public/letter-a.png" alt="">
            </div>
            <h1 class="section-title"><?= (isset($editMode) && $editMode) ? "Edit Coach" : "Add New coaches" ?></h1>
            <p class="section-sub-text"><?= (isset($editMode) && $editMode) ? "Modify details to edit coaches" : "Fill in the details to register a new coaches" ?></p>
        </div>    
        
        <form action="<?= (isset($editMode) && $editMode) ? "/dashboard/coaches/edit/{$coach->getId()}" : "/dashboard/coaches/create" ?>" method="POST" class="member-form">
            <div class="form-grid">
                <div class="section-label">Personal Information</div>
                <div class="input-field">
                    <label for="coach-name">Full Name</label>
                    <input class="target-box" type="text" data-error="name" name="coach-name" id="coach-name" placeholder="John Doe" value="<?= (isset($editMode) && $editMode) ? $coach->getName() : "" ?>">
                    <p class="danger-text" data-error="name"></p>
                </div>

                <div class="input-field">
                    <label for="coach-email">Email Address</label>
                    <input class="target-box" type="email" data-error="email" name="coach-email" id="coach-email" placeholder="johndoe@gmail.com" value="<?= (isset($editMode) && $editMode) ? $coach->getEmail() : "" ?>">
                    <p class="danger-text" data-error="email"></p>
                </div>

                <div class="input-field span-2">
                    <label for="coach-nationality">Nationality</label>
                    <input type="text" data-error="nationality" name="coach-nationality" id="coach-nationality" placeholder="United States" class="target-box" value="<?= (isset($editMode) && $editMode) ? $coach->getNationality() : "" ?>">
                    <p class="danger-text" data-error="nationality"></p>
                </div>

                <?php
                if(!isset($editMode)){ ?>
                <div class="divider"></div>
                <div class="section-label">
                    <div></div>
                    <p> Team & Financial Details</div></p>
                <div class="input-field full-width" data-error="team-id">
                    <label for="coach-team-id">Team</label>
                    <select name="coach-team-id" id="coach-team-id" class="target-box">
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

                <div class="input-field span-2">
                    <label for="coach-salary">Annual Salary ($)</label>
                    <input class="target-box" type="number" data-error="salary" name="coach-salary" id="coach-salary" placeholder="100,000" step="0.01">
                    <p class="danger-text" data-error="salary"></p>
                </div>

                <div class="divider"></div>

                <div class="section-label">Contract Period</div>
                <div class="input-field">
                    <label for="coach-start-date">Start Date</label>
                    <input class="target-box" type="date" data-error="start-date" name="coach-start-date" id="coach-start-date">
                    <p class="danger-text" data-error="start-date"></p>
                </div>
                <div class="input-field">
                    <label for="coach-end-date">End Date</label>
                    <input class="target-box" type="date" name="coach-end-date" id="coach-end-date">
                    <p class="danger-text" data-error="end-date"></p>
                </div>
            </div>
            <?php } ?>
            <?php if(isset($error)){ ?>
            <div class="error-field spaan-2"><p><?= $error ?></p></div>
            <?php } ?>
            <div class="form-button-submit span-2">
                <button type="submit" class="button btn-primary"><?= (isset($editMode) && $editMode) ? "Edit Coach" : "Add coach" ?></button>
            </div>
            <p class="switch-auth span-2"><a href="/dashboard/coaches">← Back to coachs List</a></p>
        </form>
    </section>
    <script src="/src/js/forms/create_coach.js" defer type="module"></script>
</body>
</html>