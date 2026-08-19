/* JavaScript + DOM manipulation + jQuery */
(function () {
    "use strict";

    function setError(fieldId, message) {
        var errorElement = document.getElementById(fieldId + "-error");
        if (errorElement) {
            errorElement.textContent = message;
        }
    }

    function clearErrors() {
        var errorElements = document.querySelectorAll(".error");
        for (var i = 0; i < errorElements.length; i += 1) {
            errorElements[i].textContent = "";
        }
    }

    function validateRegistrationForm() {
        var name = document.getElementById("full_name").value.trim();
        var npm = document.getElementById("student_id").value.trim();
        var email = document.getElementById("email").value.trim();
        var phone = document.getElementById("phone").value.trim();
        var studyProgram = document.getElementById("study_program").value;
        var session = document.getElementById("session").value;
        var agreement = document.getElementById("agreement").checked;
        var isValid = true;
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        var npmPattern = /^[0-9]+$/;
        var phonePattern = /^[0-9+\- ]+$/;

        clearErrors();

        if (name.length < 3) {
            setError("full_name", "Nama minimal 3 karakter.");
            isValid = false;
        }

        if (!npmPattern.test(npm) || npm.length < 5) {
            setError("student_id", "NPM harus berupa angka dan minimal 5 digit.");
            isValid = false;
        }

        if (!emailPattern.test(email)) {
            setError("email", "Format email tidak valid.");
            isValid = false;
        }

        if (!phonePattern.test(phone) || phone.replace(/[^0-9]/g, "").length < 10) {
            setError("phone", "Nomor HP minimal 10 digit dan hanya boleh berisi angka, spasi, +, atau -.");
            isValid = false;
        }

        if (studyProgram === "") {
            setError("study_program", "Silakan pilih program studi.");
            isValid = false;
        }

        if (session === "") {
            setError("session", "Silakan pilih sesi.");
            isValid = false;
        }

        if (!agreement) {
            setError("agreement", "Anda harus menyetujui pernyataan data.");
            isValid = false;
        }

        if (!isValid) {
            var message = document.getElementById("form-message");
            message.textContent = "Periksa kembali data yang masih salah.";
            message.style.display = "block";
            message.style.backgroundColor = "#fff0f0";
            message.style.color = "#a51f1f";
        }

        return isValid;
    }

    document.addEventListener("DOMContentLoaded", function () {
        var form = document.getElementById("registration-form");
        var resetButton = document.getElementById("reset-button");

        if (form) {
            form.addEventListener("submit", function (event) {
                if (!validateRegistrationForm()) {
                    event.preventDefault();
                }
            });
        }

        if (resetButton) {
            resetButton.addEventListener("click", function () {
                setTimeout(function () {
                    clearErrors();
                    document.getElementById("form-message").style.display = "none";
                }, 0);
            });
        }

        /* DOM manipulation: change the registration status text dynamically. */
        var statusElement = document.getElementById("registration-status");
        if (statusElement) {
            statusElement.textContent = "Pendaftaran aktif sampai 10 September 2026.";
        }

        /* jQuery: simple visual interaction on cards. */
        if (window.jQuery) {
            $(".card").on("mouseenter", function () {
                $(this).css("transform", "translateY(-2px)");
            }).on("mouseleave", function () {
                $(this).css("transform", "translateY(0)");
            });
        }
    });
}());