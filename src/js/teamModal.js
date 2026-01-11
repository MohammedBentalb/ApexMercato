function openModal(id) {
  const teamRow = document.querySelector(`[data-target="${id}"]`);
  const teamName = teamRow.getAttribute("data-team-name");
  const teamBudget = teamRow.getAttribute("data-team-budget");
  const teamManager = teamRow.getAttribute("data-team-manager");

  document.querySelector("#modalTeamName").textContent = teamName;
  document.querySelector("#modalTeamBudget").textContent = teamBudget;
  document.querySelector("#modalTeamManager").textContent = teamManager;
  console.log(document.querySelector("#teamModal"));
  
  document.querySelector("#teamModal").classList.add("active");
  document.body.style.overflow = "hidden";
}

function closeModal() {
  document.querySelector("#teamModal").classList.remove("active");
  document.body.style.overflow = "auto";
}
