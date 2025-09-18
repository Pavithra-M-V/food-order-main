<?php include('partials-front/menu.php'); ?>
<?php include('config/constants.php'); ?>

<?php
// Get search input or category filter safely
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

// Decide query based on input
if ($search !== '') {
    $param = "%{$search}%";
    $stmt = $conn->prepare("SELECT * FROM tbl_food WHERE (title LIKE ? OR description LIKE ?) AND active='Yes'");
    $stmt->bind_param("ss", $param, $param);
    $stmt->execute();
    $res = $stmt->get_result();
} elseif ($category_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM tbl_food WHERE category_id=? AND active='Yes'");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = mysqli_query($conn, "SELECT * FROM tbl_food WHERE active='Yes'");
}
?>

<section class="food-search text-center">
    <div class="container">
        <h2>
            <?php if ($search !== ''): ?>
                Foods on Your Search "<?php echo htmlspecialchars($search); ?>"
            <?php elseif ($category_id > 0): ?>
                Foods in This Category
            <?php else: ?>
                All Foods
            <?php endif; ?>
        </h2>
    </div>
</section>

<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>

        <?php
        if ($res && $res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                ?>
                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php if ($row['image_name'] != ""): ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo htmlspecialchars($row['image_name']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="img-responsive img-curve">
                        <?php else: ?>
                            <div class="error">Image not Available.</div>
                        <?php endif; ?>
                    </div>

                    <div class="food-menu-desc">
                        <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                        <p class="food-price">₹<?php echo number_format($row['price'], 2); ?></p>
                        <p class="food-detail"><?php echo htmlspecialchars($row['description']); ?></p>
                        <br>
                        <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo (int)$row['id']; ?>" class="btn btn-primary">Order Now</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='error'>Food not found.</div>";
        }
        ?>

        <div class="clearfix"></div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>
