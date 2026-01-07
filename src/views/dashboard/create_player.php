<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/playerForm.css">
    <title>Add Player</title>
</head>
<body>
    <section class="section flex-column align-center">
        <div class="section-header flex-column align-center">
            <div class="logo-image-container">
                <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="56" height="56" rx="14" fill="#667eea"/>
                    <circle cx="28" cy="20" r="6" fill="white"/>
                    <path d="M28 28L20 40H36L28 28Z" fill="white"/>
                    <circle cx="28" cy="30" r="4" fill="white"/>
                </svg>
            </div>
            <h1 class="section-title">Add New Player</h1>
            <p class="section-sub-text">Fill in the details to register a new player</p>
        </div>    
        
        <form action="" method="POST" class="auth-form">
            <div class="form-grid">
                <div class="section-label">Personal Information</div>
                <div class="input-field">
                    <label for="player-name">Full Name</label>
                    <input type="text" name="player-name" id="player-name" placeholder="John Doe">
                    <p class="danger-text" data-error="name"></p>
                </div>

                <div class="input-field">
                    <label for="player-email">Email Address</label>
                    <input type="email" name="player-email" id="player-email" placeholder="johndoe@gmail.com">
                    <p class="danger-text" data-error="email"></p>
                </div>

                <div class="input-field">
                    <label for="player-nationality">Nationality</label>
                    <input type="text" name="player-nationality" id="player-nationality" placeholder="United States">
                    <p class="danger-text" data-error="nationality"></p>
                </div>

                <div class="input-field">
                    <label for="player-position">Position</label>
                    <input type="text" name="player-position" id="player-position" placeholder="Forward">
                    <p class="danger-text" data-error="position"></p>
                </div>

                <div class="divider"></div>

                <div class="section-label">Team & Financial Details</div>
                <div class="input-field full-width">
                    <label for="player-team-id">Team</label>
                    <select name="player-team-id" id="player-team-id">
                        <option value="">Select a team</option>
                        <option value="1">Los Angeles Lakers</option>
                        <option value="2">Golden State Warriors</option>
                        <option value="3">Boston Celtics</option>
                        <option value="4">Miami Heat</option>
                        <option value="5">Chicago Bulls</option>
                    </select>
                    <p class="danger-text" data-error="team-id"></p>
                </div>
                <div class="input-field">
                    <label for="player-market-value">Market Value ($)</label>
                    <input type="number" name="player-market-value" id="player-market-value" placeholder="5,000,000" step="0.01">
                    <p class="danger-text" data-error="market-value"></p>
                </div>
                <div class="input-field">
                    <label for="player-salary">Annual Salary ($)</label>
                    <input type="number" name="player-salary" id="player-salary" placeholder="100,000" step="0.01">
                    <p class="danger-text" data-error="salary"></p>
                </div>

                <div class="divider"></div>

                <div class="section-label">Contract Period</div>
                <div class="input-field">
                    <label for="player-start-date">Start Date</label>
                    <input type="date" name="player-start-date" id="player-start-date">
                    <p class="danger-text" data-error="start-date"></p>
                </div>
                <div class="input-field">
                    <label for="player-end-date">End Date</label>
                    <input type="date" name="player-end-date" id="player-end-date">
                    <p class="danger-text" data-error="end-date"></p>
                </div>
            </div>
            <div class="form-button-submit">
                <button type="submit" class="button btn-primary">Add Player</button>
            </div>
            <p class="switch-auth"><a href="/players">← Back to Players List</a></p>
        </form>
    </section>
</body>
</html>