// ---------- 2. A reusable AJAX GET request that expects JSON ----------
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        if (xhr.status !== 200) { onError(); return; }
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError(); return; }
        onSuccess(data.data);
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
        requestJSON("index.php?r=api/delivery/check-phone&phone=" + encodeURIComponent(value),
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
    requestJSON("index.php?r=api/delivery/stats", function (stats) {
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
            requestJSON("index.php?r=api/delivery/search&search=" + encodeURIComponent(value),
                function ({ partners }) {
                    if (current !== requestNumber) return;
                    results.textContent = partners.length ? "Live matches:" : "No matches.";
                    for (let partner of partners) {
                        let item = document.createElement("p");
                        let link = document.createElement("a");
                        link.href = "index.php?r=delivery/edit&id=" + encodeURIComponent(partner.id);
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
