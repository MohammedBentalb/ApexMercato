export function validateAndShowError(input, state) {
  let message = validate(input);
  showError(input, message);
  return message
    ? (state.errors = [...state.errors, input.id])
    : (state.errors = state.errors.filter((e) => e !== input.id));
}

function validate(input) {
  if (input.type === "email") {
    const EMAIL_REGEX = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!EMAIL_REGEX.test(input.value.trim())) {
      return "invalid email address";
    }
    return "";
  }
  if (input.type === "password" && !input.value.trim())
    return "password is required";
  if (!input.value.trim()) return "field is required";
  return "";
}

function showError(input, msg) {
  if (!input) throw new Error("input should be provided");
  const parts = input.id.split("-");
  parts.shift();
  const selector = parts.join("-");
  
  const errorField = document.querySelector(`p[data-error="${selector}"]`)

  const feildGoup = document.querySelector(`.group-input[data-error="${selector}"]`) ?? document.querySelector(`.target-box[data-error="${selector}"]`);
  errorField.textContent = msg;
  feildGoup && feildGoup.classList.toggle("danger-box", msg !== "");
}

export function validateDateRange(startInput, endInput, state) {
  if (!startInput || !endInput) {
    throw new Error("Both start and end inputs must be provided");
  }

  if (!endInput.value) {
    showError(endInput, "");
    state.errors = state.errors.filter((e) => e !== endInput.id);
    // return "";
    return
  }
  
  if (!startInput.value) {
    showError(startInput, "Start date can't be empty");
    state.errors = state.errors.filter((e) => e !== endInput.id);
    // return "";
    return
  }
  
  const startDate = new Date(startInput.value);
  const endDate = new Date(endInput.value);

  if (endDate < startDate) {
    const message = "end date cannot be before start date";
    showError(endInput, message);
    state.errors = [...new Set([...state.errors, endInput.id])];
    // return message;
    return
  }

  // Valid range → clear error
  showError(endInput, "");
  state.errors = state.errors.filter((e) => e !== endInput.id);
  return "";
}
