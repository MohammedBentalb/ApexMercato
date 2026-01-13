import { validateAndShowError } from "../validation/validation.js";

const transferAmount = document.querySelector("#roster-amount");
const transferStatus = document.querySelector("#transfer-status");
const arrivalTeam = document.querySelector("#team-arrival-id");
const rosterSalary = document.querySelector("#roster-salary");
const startDate = document.querySelector("#roster-start-date");

const form = document.querySelector(".member-form");

const state = {
  errors: [],
};

form.addEventListener("submit", function (e) {
  e.preventDefault();
  validateAndShowError(transferAmount, state);
  validateAndShowError(transferStatus, state);
  validateAndShowError(rosterSalary, state);
  validateAndShowError(arrivalTeam , state);
  validateAndShowError(startDate, state);
  
  if (state.errors.length === 0) {
    this.submit();
  }
});