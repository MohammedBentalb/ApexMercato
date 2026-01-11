import { validateAndShowError } from "../validation/validation.js";

const teamInput = document.querySelector("#player-team-id");
const salaryInput = document.querySelector("#player-salary");
const endDateInput = document.querySelector("#player-end-date");
const startDateInput = document.querySelector("#player-start-date");

const form = document.querySelector(".member-form");

const state = {
  errors: [],
};

form.addEventListener("submit", function (e) {
  e.preventDefault();
  if(teamInput) validateAndShowError(teamInput, state);
  if (salaryInput) validateAndShowError(salaryInput, state);
  if (startDateInput) validateAndShowError(startDateInput, state);
  
  if (state.errors.length === 0) {
    this.submit();
  }
});