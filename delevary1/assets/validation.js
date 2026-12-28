// ---------- 1. Client-side form validation (PHP checks everything again) ----------
let deliveryForm = document.getElementById("delivery-form");

if (deliveryForm) {
deliveryForm.addEventListener("submit",
function(event) {

    let isValid = true;


    document.getElementById("nameError").textContent = "";
    document.getElementById("phoneError").textContent = "";
    document.getElementById("vehicleError").textContent = "";
    document.getElementById("cityError").textContent = "";
    document.getElementById("availabilityError").textContent = "";
    document.getElementById("experienceError").textContent = "";
    document.getElementById("genderError").textContent = "";
    document.getElementById("confirmError").textContent = "";


    let name = document.getElementById("name").value.trim();

    if (name === "") {
        document.getElementById("nameError").textContent =
        "Name is required.";

        isValid = false;
    }


    let phone = document.getElementById("Phone").value.trim();

    if (phone === "") {
        document.getElementById("phoneError").textContent =
        "Phone number required.";
        isValid = false;
    }
    else if (!/^01[3-9][0-9]{8}$/.test(phone)) {
        document.getElementById("phoneError").textContent =
        "Enter a valid 11-digit number (01XXXXXXXXX).";
        isValid = false;
    }


    let vehicle = document.getElementById("vehicle").value;

    if (vehicle === "") {
        document.getElementById("vehicleError").textContent =
        "Vehicle name required.";

        isValid = false;
    }


    let city = document.getElementById("address").value.trim();

    if (city === "") {
        document.getElementById("cityError").textContent =
        "City is required.";

        isValid = false;
    }


    if (!document.querySelector('input[name="availability"]:checked')) {
        document.getElementById("availabilityError").textContent =
        "Select your availability.";
        isValid = false;
    }

    if (!document.querySelector('input[name="experience"]:checked')) {
        document.getElementById("experienceError").textContent =
        "Select your experience.";
        isValid = false;
    }

    if (!document.querySelector('input[name="gender"]:checked')) {
        document.getElementById("genderError").textContent =
        "Select a gender.";
        isValid = false;
    }

    if (!document.getElementById("confirm").checked) {
        document.getElementById("confirmError").textContent =
        "Please confirm the form.";
        isValid = false;
    }


    if (!isValid) {
        event.preventDefault();
    }

});
}


// ---------- 2. A reusable AJAX GET request that expects JSON ----------
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError(); return; }
        onSuccess(data);
    };
    xhr.onerror = onError;
    xhr.send();
}


// ---------- 3. AJAX: check if the phone number is already registered ----------
let phoneInput = document.getElementById("Phone");
let phoneMessage = document.getElementById("phoneMessage");

if (phoneInput && phoneMessage) {
    let phoneRequestNumber = 0;
    phoneInput.addEventListener("input", function () {
        phoneRequestNumber++;
        phoneMessage.textContent = "";
    });
    phoneInput.addEventListener("blur", function () {
        let value = phoneInput.value.trim();
        let current = ++phoneRequestNumber;
        if (!/^01[3-9][0-9]{8}$/.test(value)) return;
        requestJSON("../Controller/check_phone.php?phone=" + encodeURIComponent(value),
            function (data) {
                if (current !== phoneRequestNumber) return;
                phoneMessage.textContent = data.exists ?
                    "Already registered." : "Available.";
            }, function () {
                if (current === phoneRequestNumber) phoneMessage.textContent = "Could not check.";
            });
    });
}


// ---------- 4. AJAX: load dashboard card numbers from the JSON API ----------
function loadStats() {
    requestJSON("../Controller/stats.php", function (stats) {
        // Each dashboard has its own cards, so fill only the ones on this page.
        let cards = {
            statTotal: stats.total, statFullTime: stats.fullTime,
            statPartTime: stats.partTime, statFlexible: stats.flexible,
            statFresher: stats.fresher, statActive: stats.active,
            statNonActive: stats.nonActive, statBike: stats.bike,
            statCycle: stats.cycle
        };
        for (let id in cards) {
            let card = document.getElementById(id);
            if (card) card.textContent = cards[id];
        }
    }, function () {
        document.getElementById("statsError").textContent = "Could not load statistics.";
    });
}

if (document.getElementById("dashCards")) {
    loadStats();
}


// ---------- 5. AJAX: live search on the dashboard without reloading ----------
let searchBox = document.getElementById("LiveSearch");
if (searchBox) {
    let results = document.getElementById("liveResults");
    let timer;
    let requestNumber = 0;
    searchBox.addEventListener("input", function () {
        let value = searchBox.value.trim();
        let current = ++requestNumber;
        clearTimeout(timer);
        results.textContent = "";
        if (value === "") return;
        timer = setTimeout(function () {
            requestJSON("../Controller/search.php?search=" + encodeURIComponent(value),
                function (partners) {
                    if (current !== requestNumber) return;
                    results.textContent = partners.length ? "Live matches:" : "No matches.";
                    for (let partner of partners) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "../View/update.php?id=" + encodeURIComponent(partner.id);
                        link.textContent = partner.name + " (" + partner.phone + ", " + partner.vehicle + ")";
                        item.appendChild(link);
                        results.appendChild(item);
                    }
                }, function () {
                    if (current === requestNumber) results.textContent = "Search failed.";
                });
        }, 250);
    });
}
