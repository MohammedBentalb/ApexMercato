CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'GUEST',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE users ADD CONSTRAINT check_user_role CHECK (role IN ('GUEST', 'ADMIN', 'JOURNALIST')) ; 

CREATE TABLE players (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    nationality VARCHAR(50) NOT NULL,
    market_value NUMERIC(12,2) NOT NULL,
    position VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE coaches (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    nationality VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE teams (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    budget NUMERIC(14,2),
    manager VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contracts (
    id SERIAL PRIMARY KEY,
    player_id INT,
    coash_id INT,
    team_id INT NOT NULL,
    salary NUMERIC(10,2) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,

    CONSTRAINT fk_player_contract FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE,
    CONSTRAINT fk_coach_contract FOREIGN KEY (coach_id) REFERENCES coaches(id) ON DELETE CASCADE,
    CONSTRAINT fk_player_contract_team FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE
);

CREATE TYPE transfer_status AS ENUM ('done', 'going', 'pending');
CREATE TABLE transfers (
    id SERIAL PRIMARY KEY,
    player_id INT NOT NULL,
    departure_team_id INT NOT NULL,
    arrival_team_id INT NOT NULL,
    amount NUMERIC(12,2) NOT NULL,
    transfer_date DATE NOT NULL,
    status transfer_status NOT NULL,
	
    CONSTRAINT fk_transfer_player FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE,
    CONSTRAINT fk_transfer_departure_team FOREIGN KEY (departure_team_id) REFERENCES teams(id) ON DELETE CASCADE,
    CONSTRAINT fk_transfer_arrival_team FOREIGN KEY (arrival_team_id) REFERENCES teams(id) ON DELETE CASCADE
);
