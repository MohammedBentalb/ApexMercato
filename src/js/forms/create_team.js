import { validateAndShowError } from "../validation/validation.js";

const nameInput = document.querySelector("#team-name");
const budgetInput = document.querySelector("#team-budget");
const managerInput = document.querySelector("#team-manager");

const form = document.querySelector(".member-form");

const state = {
  errors: [],
};

form.addEventListener("submit", function (e) {
  e.preventDefault();
  validateAndShowError(managerInput, state);
  validateAndShowError(budgetInput, state);
  validateAndShowError(nameInput, state);
  
  if (state.errors.length === 0) {
    this.submit();
  }
});