document.addEventListener("DOMContentLoaded", () => {

    const forms = document.querySelectorAll(
        ".account-action"
    );

    forms.forEach((form) => {

        form.addEventListener("submit", (event) => {

            const action = form.dataset.action;

            const message = action === "suspend"
                ? "Are you sure you want to suspend this account?"
                : "Are you sure you want to activate this account?";

            if (!window.confirm(message)) {
                event.preventDefault();
            }

        });

    });

});
