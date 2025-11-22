<?php
require_once "../config/db.php";
require_once "../includes/auth_check.php";
require_student();
include "../includes/header.php";
include "../includes/student_nav.php";

/*
 * 1) SORT PARAM READ KARO
 * ?sort=price_asc | price_desc | rating_desc | rating_asc
 */
$allowed_sorts = ['default', 'price_asc', 'price_desc', 'rating_desc', 'rating_asc'];
$sort = isset($_GET['sort']) && in_array($_GET['sort'], $allowed_sorts)
    ? $_GET['sort']
    : 'default';

/*
 * 2) ORDER BY DECIDE KARO
 */
$order_by = "i.id DESC";   // default: latest items

switch ($sort) {
    case 'price_asc':
        $order_by = "i.price ASC";
        break;
    case 'price_desc':
        $order_by = "i.price DESC";
        break;
    case 'rating_desc':
        $order_by = "avg_rating DESC";
        break;
    case 'rating_asc':
        $order_by = "avg_rating ASC";
        break;
}

/*
 * 3) ITEMS + AVERAGE RATING LANE WALA QUERY
 *    feedback table se LEFT JOIN.
 */
$items_sql = "
    SELECT 
        i.*,
        COALESCE(AVG(f.rating), 0) AS avg_rating,
        COUNT(f.id) AS rating_count
    FROM items i
    LEFT JOIN feedback f ON f.item_id = i.id
    WHERE i.is_available = 1
    GROUP BY i.id
    ORDER BY $order_by
";

$items_res = $conn->query($items_sql);

// agar query fail ho jaye, helpful error
if (!$items_res) {
    die('SQL error: ' . $conn->error);
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h2 class="fw-bold text-dark">Today’s Menu</h2>
    <p class="text-secondary mb-0">Order and pick up from the canteen counter 🍽️</p>
  </div>

  <!-- 4) SORT DROPDOWN (RIGHT SIDE) -->
  <form method="get" class="d-flex align-items-center">
    <label class="me-2 text-secondary small">Sort by:</label>
    <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
      <option value="default"     <?= $sort === 'default' ? 'selected' : '' ?>>Default</option>
      <option value="price_asc"   <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low → High</option>
      <option value="price_desc"  <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High → Low</option>
      <option value="rating_desc" <?= $sort === 'rating_desc' ? 'selected' : '' ?>>Rating: High → Low</option>
      <option value="rating_asc"  <?= $sort === 'rating_asc' ? 'selected' : '' ?>>Rating: Low → High</option>
    </select>
  </form>
</div>

<div class="row g-4">
  <?php while ($row = $items_res->fetch_assoc()): ?>
    <?php
      $avg_rating   = round($row['avg_rating'], 1);      // e.g. 4.3
      $rating_count = (int)$row['rating_count'];         // kitne logon ne rate kiya
    ?>
    <div class="col-md-4 col-lg-3">
      <div class="card h-100">
        <?php if (!empty($row['image'])): ?>
          <img src="/canteen/assets/images/<?= htmlspecialchars($row['image']); ?>"
               class="card-img-top"
               style="height:160px;object-fit:cover;">
        <?php else: ?>
          <div class="bg-secondary" style="height:160px;"></div>
        <?php endif; ?>

        <div class="card-body d-flex flex-column">
          <h5 class="card-title text-dark"><?= htmlspecialchars($row['name']); ?></h5>
          <p class="card-text text-secondary small flex-grow-1">
            <?= htmlspecialchars($row['description']); ?>
          </p>

          <!-- 5) RATING DISPLAY -->
          <div class="d-flex align-items-center mb-2 small">
            <?php if ($rating_count > 0): ?>
              <span class="me-2 text-warning">
                ★ <?= $avg_rating; ?>
              </span>
              <span class="text-muted">(<?= $rating_count; ?> ratings)</span>
            <?php else: ?>
              <span class="text-muted">No ratings yet</span>
            <?php endif; ?>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-1">
            <span class="fw-bold text-warning">₹<?= $row['price']; ?></span>
            <form method="post" action="/canteen/actions/add_to_cart.php"
                  class="d-flex align-items-center">
              <input type="hidden" name="item_id" value="<?= $row['id']; ?>">
              <input type="number" name="quantity" value="1" min="1"
                     class="form-control form-control-sm me-2" style="width:70px;">
              <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i>Add
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<?php include "../includes/footer.php"; ?>
