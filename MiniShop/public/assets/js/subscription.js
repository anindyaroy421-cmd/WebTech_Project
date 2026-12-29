const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
const el = function (id) { return document.getElementById(id); };

async function api(route, body) {
  const options = body === undefined ? {} : {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-CSRF-Token": csrfToken },
    body: JSON.stringify(body)
  };
  try {
    return await (await fetch("index.php?r=" + route, options)).json();
  } catch (e) {
    return { success: false, message: "Cannot reach the server. Please try again." };
  }
}

function esc(text) {
  return String(text ?? "").replace(/[&<>"']/g, function (c) {
    return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
  });
}

function render(res) {
  el("message").textContent = res.message === "OK" ? "" : res.message;
  if (!res.success) return;
  const sub = res.data.subscription;
  el("panel").hidden = false;
  el("email").textContent = res.data.email;
  el("status").textContent = sub ? "Status: Subscribed ✅" : "Status: Not subscribed";
  if (sub) el("preference").value = sub.preference;
  el("saveBtn").textContent = sub ? "Update preference" : "Subscribe";
  el("cancelBtn").hidden = !sub;
  el("offersBox").hidden = !sub;
  el("offers").innerHTML = res.data.offers.map(function (p) {
    return '<article class="product-card"><span class="badge">-' + p.discount + '%</span>' +
      '<div class="product-img">' + (p.image ? '<img src="' + esc(p.image) + '" alt="' + esc(p.name) + '">' : esc(p.icon)) + '</div>' +
      '<h3>' + esc(p.name) + '</h3><div class="price">$' + p.price.toFixed(2) + '</div></article>';
  }).join("") || "<p>No offers in this category right now.</p>";
}

el("saveBtn").addEventListener("click", async function () {
  render(await api("api/subscription/save", { preference: el("preference").value }));
});
el("cancelBtn").addEventListener("click", async function () {
  render(await api("api/subscription/cancel", {}));
});
api("api/subscription").then(render);
