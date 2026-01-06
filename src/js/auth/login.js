import { validateAndShowError } from "../validation/validation.js";

const form = document.querySelector(".auth-form");
const emailInput = document.querySelector("#user-email")
const passwordInput = document.querySelector("#user-password")

const state = {
    errors: []
} 

form.addEventListener("submit", function(e){
    e.preventDefault();
    validateAndShowError(emailInput, state);
    validateAndShowError(passwordInput, state);
    if(state.errors.length === 0){
        this.submit();
    }
    console.log("ooo");
})