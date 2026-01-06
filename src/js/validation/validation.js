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
  if (input.type === "password" && !input.value.trim()) return "password is required";
  if (!input.value.trim()) return "field is required";
  return ""
}

function showError(input, $msg) {
  if (!input) throw new Error("input should be provided");

  const errorField = document.querySelector(
    `p[data-error="${input.id.split("-").pop()}"]`
  );
  const feildGoup = document.querySelector(
    `.group-input[data-error="${input.id.split("-").pop()}"]`
  );
  errorField.textContent = $msg;
  feildGoup && feildGoup.classList.toggle("danger-box", $msg !== "");
}
