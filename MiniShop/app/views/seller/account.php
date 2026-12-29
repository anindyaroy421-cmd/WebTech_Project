<?php require __DIR__ . "/header.php"; ?>
<h3>My shop</h3>
<p>Welcome, <?= e($s["owner"]) ?>.</p>
<?php foreach (["shop" => "Shop name", "email" => "Email", "phone" => "Phone", "city" => "City", "website" => "Website", "category" => "Category", "about" => "About"] as $f => $label) { ?>
  <p><b><?= $label ?>:</b> <?= e($s[$f]) ?></p>
<?php } ?>
<a href="index.php?r=seller/edit&amp;id=<?= (int)$s["id"] ?>">Edit shop</a>
<form method="post" action="index.php?r=seller/logout" style="display:inline;padding:0;background:none;box-shadow:none">
  <?= csrfField() ?><button>Logout</button>
</form>
<?php require __DIR__ . "/footer.php"; ?>
