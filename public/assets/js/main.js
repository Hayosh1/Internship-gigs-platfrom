document.addEventListener("DOMContentLoaded", function () {

    var toggle = document.querySelector(".nav-toggle");
    if (toggle) {
        toggle.addEventListener("click", function () {
            document.querySelector(".nav-links").classList.toggle("open");
        });
    }

    var statuses = ["pending", "approved", "rejected", "closed", "accepted"];
    document.querySelectorAll("td").forEach(function (cell) {
        var text = cell.textContent.trim().toLowerCase();
        if (cell.children.length === 0 && statuses.indexOf(text) !== -1) {
            cell.innerHTML = '<span class="status-badge status-' + text + '">' + text + "</span>";
        }
    });

    document.querySelectorAll(".alert-success").forEach(function (box) {
        setTimeout(function () {
            box.classList.add("fade-out");
            setTimeout(function () {
                box.remove();
            }, 500);
        }, 3000);
    });

    document.querySelectorAll("form.save-form").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();

            var button = form.querySelector("button");
            button.disabled = true;

            var request = new XMLHttpRequest();
            request.open("POST", form.action);
            request.setRequestHeader("X-Requested-With", "XMLHttpRequest");

            request.onload = function () {
                var result = {};
                try {
                    result = JSON.parse(request.responseText);
                } catch (e) {}

                if (result.success) {
                    button.textContent = "Saved";
                    button.classList.remove("btn-outline-primary");
                    button.classList.add("saved");
                } else {
                    button.textContent = "Try again";
                    button.disabled = false;
                }
            };

            request.onerror = function () {
                button.textContent = "Try again";
                button.disabled = false;
            };

            request.send();
        });
    });

    var register = document.querySelector("input[name='confirm_password']");
    if (register) {
        var password = document.querySelector("input[name='password']");
        var note = document.createElement("div");
        note.className = "field-error";
        register.parentNode.appendChild(note);

        var check = function () {
            if (register.value !== "" && register.value !== password.value) {
                note.textContent = "Passwords do not match";
            } else {
                note.textContent = "";
            }
        };
        register.addEventListener("input", check);
        password.addEventListener("input", check);
    }

    var feedUrl = document.body.getAttribute("data-feed-url");
    var signature = document.body.getAttribute("data-wall-signature");
    if (feedUrl && signature) {
        setInterval(function () {
            if (document.querySelector("details[open]") || document.activeElement.tagName === "INPUT"
                || document.activeElement.tagName === "TEXTAREA") {
                return;
            }
            var poll = new XMLHttpRequest();
            poll.open("GET", feedUrl);
            poll.onload = function () {
                try {
                    var data = JSON.parse(poll.responseText);
                    if (data.signature && data.signature !== signature) {
                        location.reload();
                    }
                } catch (e) {}
            };
            poll.send();
        }, 10000);
    }

    document.querySelectorAll("form[data-confirm]").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            if (!confirm(form.getAttribute("data-confirm"))) {
                event.preventDefault();
            }
        });
    });
});
