function openModal(id) {
    const coachRow = document.querySelector(`[data-target="${id}"]`);
    const coachName = coachRow.getAttribute("data-coach-name");
    const coachEmail = coachRow.getAttribute("data-coach-email");
    const coachNationality = coachRow.getAttribute("data-coach-nationality");
    const contractStart = coachRow.getAttribute("data-contract-start");
    const contractEnd = coachRow.getAttribute("data-contract-end");

    document.querySelector("#modalCoachName").textContent = coachName;
    document.querySelector("#modalEmail").textContent = coachEmail;
    document.querySelector("#modalNationality").textContent = coachNationality;
    document.querySelector("#modalContractStart").textContent = contractStart;
    document.querySelector("#modalContractEnd").textContent = contractEnd || "Endless";
    document.querySelector("#coachModal").classList.add("active");
    document.body.style.overflow = "hidden";
}

function closeModal() {
    document.querySelector("#coachModal").classList.remove("active");
    document.body.style.overflow = "auto";
}
