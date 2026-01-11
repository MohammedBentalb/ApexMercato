function openModal(id) {
    const playerRow = document.querySelector(`[data-target="${id}"]`);
    const playerName = playerRow.getAttribute("data-player-name");
    const playerEmail = playerRow.getAttribute("data-player-email");
    const playerPosition = playerRow.getAttribute("data-player-position");
    const playerNationality = playerRow.getAttribute("data-player-nationality");
    const playerMarketValue = playerRow.getAttribute("data-player-market-value");
    const contractStart = playerRow.getAttribute("data-contract-start");
    const contractEnd = playerRow.getAttribute("data-contract-end");

    document.querySelector("#modalPlayerName").textContent = playerName;
    document.querySelector("#modalPlayerPosition").textContent = playerPosition;
    document.querySelector("#modalEmail").textContent = playerEmail;
    document.querySelector("#modalNationality").textContent = playerNationality;
    document.querySelector("#modalMarketValue").textContent = `$${parseInt(playerMarketValue).toLocaleString()}`;
    document.querySelector("#modalContractStart").textContent = contractStart;
    document.querySelector("#modalContractEnd").textContent = contractEnd || "Endless";
    document.querySelector("#playerModal").classList.add("active");
    document.body.style.overflow = "hidden";
}

function closeModal() {
    document.querySelector("#playerModal").classList.remove("active");
    document.body.style.overflow = "auto";
}