<h2>Deliveries</h2>
<div class="dash-cards partner-cards">
    <div class="dash-card completed"><div class="card-top">Delivered</div><h3 id="countDelivered">...</h3></div>
    <div class="dash-card failed"><div class="card-top">Cancelled</div><h3 id="countCancelled">...</h3></div>
    <div class="dash-card pending"><div class="card-top">Pending</div><h3 id="countPending">...</h3></div>
</div>
<p id="deliveryMessage" class="success" aria-live="polite"></p>
<table class="partner-table">
    <thead><tr><th>ID</th><th>Delivery Man</th><th>Customer</th><th>Phone</th><th>Pickup</th><th>Drop-off</th><th>Status</th></tr></thead>
    <tbody id="deliveryRows" data-view="<?= e($view ?? 'admin') ?>" data-csrf="<?= e($_SESSION['csrf']) ?>"></tbody>
</table>
<script src="assets/js/deliveries.js" defer></script>
