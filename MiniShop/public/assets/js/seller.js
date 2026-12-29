// Asks PHP to check the form; the rules stay in SellerController
const form = document.getElementById("sellerForm");
const typed = new Set();
let timer;

async function check() {
  const data = new FormData(form);
  const reply = await fetch("index.php?r=api/seller/check", { method: "POST", body: data });
  if (!reply.ok) return;
  const errors = (await reply.json()).data.errors;
  typed.forEach(function (name) {
    const box = form.elements[name];
    if (box.value !== data.get(name) && box.type !== "checkbox") return; // changed meanwhile
    const message = errors[name] || "";
    const line = document.getElementById("err-" + name);
    line.textContent = message;
    line.hidden = !message;
    box.style.borderColor = message ? "#d64545" : (box.value ? "#2e9e6b" : "");
    box.style.background = message ? "#fff8f8" : "";
  });
}

function watch(event, wait) {
  const name = event.target.name;
  if (!document.getElementById("err-" + name)) return;
  typed.add(name);
  clearTimeout(timer);
  timer = setTimeout(check, wait);
}

form.addEventListener("input", (event) => watch(event, 700));   // stopped typing
form.addEventListener("change", (event) => watch(event, 0));    // left the box
