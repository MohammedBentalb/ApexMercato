import { validateAndShowError } from "../validation/validation.js";

const nameInput = document.querySelector("#coach-name");
const emailInput = document.querySelector("#coach-email");
const nationalityInput = document.querySelector("#coach-nationality");
const teamInput = document.querySelector("#coach-team-id");
const salaryInput = document.querySelector("#coach-salary");
const startDateInput = document.querySelector("#coach-start-date");
const form = document.querySelector(".member-form");
const submitButton = document.querySelector(".member-button")

const state = {
  errors: [],
};


  if (teamInput && teamInput.value === "NO-TEAM") {  
    submitButton.disabled = true; 
  }
  
form.addEventListener("submit", function (e) {
  e.preventDefault();
  validateAndShowError(emailInput, state);
  validateAndShowError(nameInput, state);
  validateAndShowError(nationalityInput, state);
  if(teamInput) validateAndShowError(teamInput, state);
  if(salaryInput) validateAndShowError(salaryInput, state);
  if(startDateInput) validateAndShowError(startDateInput, state);

  if (state.errors.length === 0) {
    this.submit();
  }
});