<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM food_items");
?>

<div class="food-grid">
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="food-card">
      <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
      <h3><?php echo $row['name']; ?></h3>
      <p><?php echo $row['description']; ?></p>
      <div class="price-order">
        <span class="price">৳<?php echo $row['price']; ?></span>
        <button class="order-btn">Order Now</button>
      </div>
    </div>
  <?php endwhile; ?>
</div>
