document.addEventListener("DOMContentLoaded", function () {

    const fromInput = document.getElementById("from");
    const fromMenu = document.getElementById("from-menu");
    const toInput = document.getElementById("to");
    const toMenu = document.getElementById("to-menu");

    const states = [
        "Johor", "Kedah", "Kelantan", "Melaka",
        "Negeri Sembilan", "Pahang", "Perak",
        "Perlis", "Penang", "Sabah",
        "Sarawak", "Selangor", "Terengganu", "Kuala Lumpur"
    ];

    function renderDropdown(type) {
        const menu = type === 'from' ? fromMenu : toMenu;
        const input = type === 'from' ? fromInput : toInput;

        menu.innerHTML = "";
        states.forEach(state => {
            let btn = document.createElement("button");
            btn.type = "button";
            btn.className = "btn btn-light w-100 text-start border-0 rounded-0 px-3 py-2";
            btn.innerText = state;

            btn.onclick = function () {
                input.value = state;
                menu.classList.add("d-none");
            };
            menu.appendChild(btn);
        });
    }

    fromInput.addEventListener("click", function () {
        toMenu.classList.add("d-none");
        fromMenu.classList.toggle("d-none");
        renderDropdown('from');
    });

    toInput.addEventListener("click", function () {
        fromMenu.classList.add("d-none");
        toMenu.classList.toggle("d-none");
        renderDropdown('to');
    });

    document.addEventListener("click", function (e) {
        if (!fromInput.contains(e.target) && !fromMenu.contains(e.target)) {
            fromMenu.classList.add("d-none");
        }
        if (!toInput.contains(e.target) && !toMenu.contains(e.target)) {
            toMenu.classList.add("d-none");
        }
    });

    flatpickr("#date", {
        minDate: "today",
        dateFormat: "Y-m-d"
    });
});