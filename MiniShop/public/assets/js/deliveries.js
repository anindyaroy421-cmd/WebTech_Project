const rows = document.getElementById("deliveryRows");
const note = document.getElementById("deliveryMessage");

function loadDeliveries() {
    fetch("index.php?r=api/delivery/list&view=" + rows.dataset.view, { cache: "no-store" })
        .then(res => { if (!res.ok) throw new Error(); return res.json(); })
        .then(({ data }) => {
            for (const key in data.totals) {
                const box = document.getElementById("count" + key);
                if (box) box.textContent = data.totals[key];
            }
            rows.textContent = "";
            data.rows.forEach(d => {
                const tr = rows.insertRow();
                [d.id, d.partner_name, d.customer_name, d.customer_phone, d.pickup, d.dropoff]
                    .forEach(value => tr.insertCell().textContent = value);
                const cell = tr.insertCell();
                if (d.status === "Pending" && data.role === "partner") {
                    addButton(cell, d.id, "Delivered", "Delivered");
                    addButton(cell, d.id, "Cancelled", "Cancel");
                } else {
                    cell.textContent = d.status + (d.cancelled_by ? " (by " + d.cancelled_by + ")" : "");
                }
            });
        })
        .catch(() => note.textContent = "Could not load deliveries.");
}

function addButton(cell, id, status, label) {
    const button = document.createElement("button");
    button.textContent = label;
    button.onclick = () => {
        if (status === "Cancelled" && !confirm("Cancel this ride?")) return;
        button.disabled = true;
        const body = new URLSearchParams({ id, status, token: rows.dataset.csrf });
        fetch("index.php?r=api/delivery/status-update", { method: "POST", body })
            .then(res => res.json())
            .then(data => { note.textContent = data.message; loadDeliveries(); })
            .catch(() => { note.textContent = "Update failed."; button.disabled = false; });
    };
    cell.appendChild(button);
}

loadDeliveries();
setInterval(loadDeliveries, 10000); // new customer requests appear automatically
