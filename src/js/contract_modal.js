function openModal(id) {
    console.log(id);
    
    const coachRow = document.querySelector(`[data-target="${id}"]`);
    const rosterName = coachRow.getAttribute("data-roster-name");
    const contractSalary = coachRow.getAttribute("data-contract-salary");
    const contractStart = coachRow.getAttribute("data-contract-start");
    const contractEnd = coachRow.getAttribute("data-contract-end");

    document.querySelector("#modalContractRoster").textContent = rosterName;
    document.querySelector("#modalSalary").textContent = contractSalary;
    document.querySelector("#modalContractStart").textContent = contractStart;
    document.querySelector("#modalContractEnd").textContent = contractEnd || "Endless";
    document.querySelector("#contractModal").classList.add("active");
    document.body.style.overflow = "hidden";
}

function closeModal() {
    document.querySelector("#contractModal").classList.remove("active");
    document.body.style.overflow = "auto";
}
