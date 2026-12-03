(function () {
  // ---------- Form login ----------
  document.querySelectorAll(".login-form").forEach(function (form) {
    var password = form.querySelector("#password");
    var toggle = form.querySelector(".password-toggle");
    var status = form.querySelector(".form-status");

    toggle.addEventListener("click", function () {
      var showing = password.type === "text";
      password.type = showing ? "password" : "text";
      toggle.setAttribute("aria-pressed", String(!showing));
      toggle.setAttribute("aria-label", showing ? "Tampilkan kata sandi" : "Sembunyikan kata sandi");
    });

    // Validasi field wajib di browser, lalu kirim ke Laravel
    form.addEventListener("submit", function (event) {
      if (!form.reportValidity()) {
        event.preventDefault();
        return;
      }
      status.textContent = "";
      form.querySelector(".submit-button").disabled = true;
    });
  });
})();
