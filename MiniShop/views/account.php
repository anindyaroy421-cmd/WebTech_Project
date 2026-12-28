<?php require __DIR__ . "/header.php"; ?>
<h3>My shop</h3>
<p>Welcome, <?= e($s["owner"]) ?>.</p>
<?php foreach (["shop" => "Shop name", "email" => "Email", "phone" => "Phone", "city" => "City", "website" => "Website", "category" => "Category", "about" => "About"] as $f => $label) { ?>
  <p><b><?= $label ?>:</b> <?= e($s[$f]) ?></p>
<?php } ?>
<form method="get" action="index.php" style="display:inline;padding:0;background:none;box-shadow:none">
  <input type="hidden" name="action" value="edit">
  <input type="hidden" name="id" value="<?= (int)$s["id"] ?>">
  <button>Edit</button>
</form>
<form method="post" action="index.php?action=logout" style="display:inline;padding:0;background:none;box-shadow:none">
  <?= csrf() ?><button>Logout</button>
</form>
<?php require __DIR__ . "/footer.php"; ?>
