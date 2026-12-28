<?php require __DIR__ . "/header.php"; $plain = 'style="display:inline;padding:0;background:none;box-shadow:none"'; ?>
<h3>Registered sellers</h3>
<p>Welcome, <?= e($_SESSION["LoggedInUsername"]) ?>. Page visits: <?= $_SESSION["PageVisits"] ?></p>
<form method="post" action="index.php?action=logout" <?= $plain ?>>
  <?= csrf() ?><button>Logout</button>
</form>
<div style="overflow-x:auto;margin-top:16px">
<table border="1" cellpadding="8" style="border-collapse:collapse;background:white;width:100%">
  <tr><th>Shop</th><th>Owner</th><th>Email</th><th>Phone</th><th>City</th><th>Category</th><th>Action</th></tr>
  <?php while ($s = $sellers->fetch_assoc()) { ?>
  <tr>
    <?php foreach (["shop","owner","email","phone","city","category"] as $f) { ?><td><?= e($s[$f]) ?></td><?php } ?>
    <td>
      <a href="index.php?action=edit&amp;id=<?= (int)$s["id"] ?>">Edit</a>
      <form method="post" action="index.php?action=delete" <?= $plain ?>>
        <?= csrf() ?><input type="hidden" name="id" value="<?= (int)$s["id"] ?>">
        <button style="padding:4px 12px">Delete</button>
      </form>
    </td>
  </tr>
  <?php } ?>
</table>
</div>
<?php require __DIR__ . "/footer.php"; ?>
