import { validateAndShowError } from "../validation/validation.js";

const nameInput = document.querySelector("#player-name");
const emailInput = document.querySelector("#player-email");
const nationalityInput = document.querySelector("#player-nationality");
const positionInput = document.querySelector("#player-position");
const teamInput = document.querySelector("#player-team-id");
const marketInput = document.querySelector("#player-market-value");
const salaryInput = document.querySelector("#player-salary");
const endDateInput = document.querySelector("#player-end-date");
const startDateInput = document.querySelector("#player-start-date");

const form = document.querySelector(".member-form");

const state = {
  errors: [],
};

form.addEventListener("submit", function (e) {
  e.preventDefault();
  validateAndShowError(emailInput, state);
  validateAndShowError(nameInput, state);
  validateAndShowError(nationalityInput, state);
  validateAndShowError(positionInput, state);
  if(teamInput) validateAndShowError(teamInput, state);
  if (marketInput) validateAndShowError(marketInput, state);
  if (salaryInput) validateAndShowError(salaryInput, state);
  if (startDateInput) validateAndShowError(startDateInput, state);
  
  if (state.errors.length === 0) {
    this.submit();
  }
});