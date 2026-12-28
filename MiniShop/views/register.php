<?php
require __DIR__ . "/header.php";
$edit = $id > 0;
$error = function ($f) use ($errors) {
    echo '<p id="err-' . $f . '" style="color:#d64545;margin:-8px 0 14px"' . (isset($errors[$f]) ? '>' . e($errors[$f]) : ' hidden>') . '</p>';
};
$red = fn($f) => isset($errors[$f]) ? 'style="border-color:#d64545;background:#fff8f8"' : '';
$row = function ($f, $label, $attr) use ($old, $error, $red) { ?>
  <div class="row">
    <label for="<?= $f ?>"><?= $label ?></label>
    <input id="<?= $f ?>" name="<?= $f ?>" value="<?= e($old[$f] ?? "") ?>" <?= $attr ?> <?= $red($f) ?>>
  </div>
<?php $error($f); };
?>
<img src="https://m.media-amazon.com/images/G/31/amazonservices/Becoming_an_online_seller.jpg" alt="Becoming an online seller">

<h3><?= $edit ? "Edit shop" : "Register your shop" ?></h3>
<form id="sellerForm" novalidate method="post" action="index.php?action=<?= $edit ? "update" : "add" ?>">
  <?= csrf() ?>
  <input type="hidden" name="id" value="<?= $id ?>">
<?php
$row("shop", "Shop name", 'required minlength="3" maxlength="40"');
$row("owner", "Owner name", 'required pattern="[^0-9]+ [^0-9]+"');
$row("email", "Email", 'type="email" required pattern=".+@.+[.].+"');
$row("phone", "Phone", 'type="tel" required pattern="01[3-9][0-9]{8}" placeholder="01XXXXXXXXX"');
$row("city", "City", 'required pattern="[^0-9]{2,}"');
$row("website", "Website (optional)", 'type="url" pattern="https?://.+[.].+" placeholder="https://"');
?>
  <div class="row">
    <label for="category">Category</label>
    <select id="category" name="category">
      <?php foreach (SellerController::CATEGORIES as $c) { ?>
        <option <?= ($old["category"] ?? "") === $c ? "selected" : "" ?>><?= $c ?></option>
      <?php } ?>
    </select>
  </div>
  <?php $error("category"); ?>
  <?php foreach (["password" => $edit ? "New password (optional)" : "Password", "confirm" => "Confirm password"] as $f => $label) { ?>
  <div class="row">
    <label for="<?= $f ?>"><?= $label ?></label>
    <input id="<?= $f ?>" name="<?= $f ?>" type="password" minlength="6" maxlength="72" <?= $edit ? "" : "required" ?> <?= $red($f) ?>>
  </div>
  <?php $error($f); } ?>
  <div class="row top">
    <label for="about">About your shop</label>
    <textarea id="about" name="about" required minlength="20" maxlength="300" <?= $red("about") ?>><?= e($old["about"] ?? "") ?></textarea>
  </div>
  <?php $error("about"); ?>
  <label class="check">
    <input type="checkbox" name="terms" required <?= ($old["terms"] ?? $edit) ? "checked" : "" ?>>
    I agree to the seller terms
  </label>
  <?php $error("terms"); ?>
  <div class="actions">
    <button type="submit"><?= $edit ? "Update" : "Register" ?></button>
    <p id="msg"><?= e($msg) ?></p>
  </div>
</form>

<h3>Seller questions</h3>
<?php foreach ([
  "Who can register?" => "Anyone with a valid email and a mobile number.",
  "Does it cost anything?" => "No. Registration is free in this demo.",
  "Where is my data saved?" => "In a MySQL database on the server.",
] as $q => $a) { ?>
  <details><summary><b><?= $q ?></b></summary><p><?= $a ?></p></details>
<?php } ?>
<script src="validate.js"></script>
<?php require __DIR__ . "/footer.php"; ?>
