<?php require __DIR__ . "/header.php"; ?>

    <div class="dashboard">

        <h2 class="dash-title">Admin Dashboard</h2>
        <!-- <p class="dash-sub">Manage delivery partners. The cards below are loaded with AJAX (JSON).</p> -->
        <p class="success"><?= e($message) ?></p>

        <!-- Numbers are filled by loadStats() in validation.js from Controller/stats.php -->
        <div class="dash-cards" id="dashCards">

            <div class="dash-card active">
                <div class="card-top">
                    <span>Total</span>
                    <span class="icon blue"></span>
                </div>
                <h3 id="statTotal">...</h3>
                <p>Registered partners</p>
            </div>

            <div class="dash-card completed">
                <div class="card-top">
                    <span>Full Time</span>
                    <span class="icon green"></span>
                </div>
                <h3 id="statFullTime">...</h3>
                <p>Full time partners</p>
            </div>

            <div class="dash-card pending">
                <div class="card-top">
                    <span>Part Time</span>
                    <span class="icon orange"></span>
                </div>
                <h3 id="statPartTime">...</h3>
                <p>Part time partners</p>
            </div>

            <div class="dash-card revenue">
                <div class="card-top">
                    <span>Flexible</span>
                    <span class="icon purple"></span>
                </div>
                <h3 id="statFlexible">...</h3>
                <p>Flexible partners</p>
            </div>

            <div class="dash-card failed">
                <div class="card-top">
                    <span>Fresher</span>
                    <span class="icon red"></span>
                </div>
                <h3 id="statFresher">...</h3>
                <p>No delivery experience</p>
            </div>

        </div>
        <p id="statsError" class="error"></p>

        <?php require __DIR__ . "/deliveries.php"; ?>

        <h2>Delivery Partners</h2>
        <form class="search-form" action="index.php" method="get">
            <input type="hidden" name="r" value="delivery/dashboard">
            <label for="LiveSearch">Search by name, phone or area</label>
            <input type="text" id="LiveSearch" name="search" maxlength="100"
                value="<?= e($search) ?>">
            <button type="submit">Search</button>
            <a href="index.php?r=delivery/dashboard">Show all</a>
        </form>
        <div id="liveResults" aria-live="polite"></div>

        <table class="partner-table">
            <tr><th>ID</th><th>Name</th><th>Phone</th><th>Vehicle</th>
                <th>City/Area</th><th>Availability</th><th>Experience</th><th>Delivered</th><th>Cancelled</th><th>Actions</th></tr>
            <?php foreach ($partners as $row) { ?>
                <?php $mine = Delivery::countByStatus($counts[$row["id"]] ?? []); ?>
                <tr>
                    <td><?= e($row["id"]) ?></td>
                    <td><?= e($row["name"]) ?></td>
                    <td><?= e($row["phone"]) ?></td>
                    <td><?= e($row["vehicle"]) ?></td>
                    <td><?= e($row["address"]) ?></td>
                    <td><?= e($row["availability"]) ?></td>
                    <td><?= e($row["experience"]) ?></td>
                    <td><?= e($mine["Delivered"]) ?></td>
                    <td><?= e($mine["Cancelled"]) ?></td>
                    <td>
                        <a href="index.php?r=delivery/edit&amp;id=<?= e($row["id"]) ?>">Edit</a>
                        <form class="inline" action="index.php?r=delivery/delete"
                            method="post" onsubmit="return confirm('Delete this delivery partner?')">
                            <input type="hidden" name="token" value="<?= e($_SESSION['csrf']) ?>">
                            <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>

        
    </div>

<?php require __DIR__ . "/footer.php"; ?>
