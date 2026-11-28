
<?php
require_once "config/database.php";

$sql = "SELECT * FROM food_items WHERE availability = 1 ORDER BY id DESC";
$result = $conn->query($sql);

// Food image collection
$foodImages = [
    "veg burger" => "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600",
    "chicken burger" => "https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600",
    "paneer burger" => "https://images.unsplash.com/photo-1550547660-d9450f859349?w=600",
    "cheese pizza" => "https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600",
    "margherita pizza" => "https://images.unsplash.com/photo-1571407970349-bc81e7e96d47?w=600",
    "paneer pizza" => "https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600",
    "masala dosa" => "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=600",
    "onion dosa" => "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=600",
    "veg sandwich" => "https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=600",
    "cold coffee" => "https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600",
    "french fries" => "https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=600",
    "chicken biryani" => "https://images.unsplash.com/photo-1563379091339-03246963d96c?w=600",
    "veg fried rice" => "https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=600",
    "paneer noodles" => "https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=600",
    "idli sambar" => "https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=600",
    "samosa" => "https://images.unsplash.com/photo-1601050690597-df0568f70950?w=600",
    "chocolate milkshake" => "https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=600",
    "vanilla ice cream" => "https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=600",
    "chocolate brownie" => "https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=600",
    "fresh fruit salad" => "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600"
];

$categories = [];
$categoryResult = $conn->query(
    "SELECT DISTINCT category FROM food_items
     WHERE availability = 1 AND category IS NOT NULL
     ORDER BY category"
);

if ($categoryResult) {
    while ($categoryRow = $categoryResult->fetch_assoc()) {
        $categories[] = $categoryRow['category'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusBite | Smart Canteen</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVIGATION BAR -->

<header class="navbar">

    <a href="index.php" class="logo">
        Campus<span>Bite.</span>
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="#menu">Explore Menu</a>
        <a href="#about">About</a>
    </nav>

    <div class="nav-actions">

        <a href="student/login.php" class="login-btn">
            Login / Sign Up
        </a>

        <a href="#menu" class="cart-btn">
            🛒 Cart <span id="cartCount">0</span>
        </a>

    </div>

</header>


<!-- HERO SECTION -->

<section class="hero">

    <div class="hero-content">

        <span class="hero-tag">YOUR CAMPUS FOOD PARTNER</span>

        <h1>
            Hungry?<br>
            Your favourite food is just a click away.
        </h1>

        <p>
            Skip the queue. Explore delicious meals,
            order online and enjoy more time on campus.
        </p>

        <a href="#menu" class="hero-btn">
            Explore Food Menu →
        </a>

        <div class="hero-features">
            <span>✓ Easy Ordering</span>
            <span>✓ Fresh Food</span>
            <span>✓ Save Time</span>
        </div>

    </div>

    <div class="hero-image">
        <img
            src="https://images.unsplash.com/photo-1547592180-85f173990554?w=900"
            alt="Delicious food selection">
    </div>

</section>


<!-- HIGHLIGHT STRIP -->

<section class="highlight-strip">

    <div>
        <strong>Freshly Prepared</strong>
        <span>Every meal, every day</span>
    </div>

    <div>
        <strong>Quick Ordering</strong>
        <span>Less waiting, more eating</span>
    </div>

    <div>
        <strong>Student Friendly</strong>
        <span>Food for every craving</span>
    </div>

</section>


<!-- FOOD MENU -->

<section class="menu-section" id="menu">

    <div class="section-heading">

        <div>
            <span class="section-label">OUR FOOD COLLECTION</span>
            <h2>Explore Our Menu</h2>
            <p>Discover something delicious today.</p>
        </div>

    </div>


    <!-- SEARCH BAR -->

    <div class="menu-controls">

        <input
            type="text"
            id="searchInput"
            placeholder="🔍 Search burgers, pizza, dosa..."
        >

    </div>


    <!-- CATEGORY FILTERS -->

    <div class="category-buttons">

        <button class="filter-btn active" data-category="All">
            All
        </button>

        <?php foreach ($categories as $category) { ?>

            <button
                class="filter-btn"
                data-category="<?php echo htmlspecialchars($category, ENT_QUOTES); ?>"
            >
                <?php echo htmlspecialchars($category); ?>
            </button>

        <?php } ?>

    </div>


    <!-- FOOD CARDS -->

    <div class="food-container">

        <?php if ($result && $result->num_rows > 0) { ?>

            <?php while ($food = $result->fetch_assoc()) { ?>

                <?php
                    $foodName = strtolower(trim($food['name']));

                    $image = !empty($food['image'])
                        ? $food['image']
                        : ($foodImages[$foodName] ??
                           "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600");
                ?>

                <div
                    class="food-card"
                    data-name="<?php echo htmlspecialchars($food['name'], ENT_QUOTES); ?>"
                    data-category="<?php echo htmlspecialchars($food['category'] ?? '', ENT_QUOTES); ?>"
                >

                    <div class="food-image">

                        <img
                            src="<?php echo htmlspecialchars($image, ENT_QUOTES); ?>"
                            alt="<?php echo htmlspecialchars($food['name']); ?>"
                            loading="lazy"
                        >

                        <span class="food-category">
                            <?php echo htmlspecialchars($food['category'] ?? 'Food'); ?>
                        </span>

                    </div>

                    <div class="food-details">

                        <h3>
                            <?php echo htmlspecialchars($food['name']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($food['description'] ?? 'Freshly prepared and delicious.'); ?>
                        </p>

                        <div class="food-bottom">

                            <span class="price">
                                ₹<?php echo number_format($food['price'], 2); ?>
                            </span>

                            <button
                                class="add-btn"
                                data-id="<?php echo (int)$food['id']; ?>"
                                data-name="<?php echo htmlspecialchars($food['name'], ENT_QUOTES); ?>"
                                data-price="<?php echo htmlspecialchars($food['price'], ENT_QUOTES); ?>"
                            >
                                + Add
                            </button>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No food items are currently available.</p>

        <?php } ?>

    </div>


    <p id="noResults" class="no-results">
        No food items found. Try another search!
    </p>

</section>


<!-- ABOUT SECTION -->

<section class="about-section" id="about">

    <div>
        <span class="section-label">ABOUT CAMPUSBITE</span>

        <h2>Good food. Less waiting. Better campus life.</h2>

        <p>
            CampusBite is a smart canteen ordering platform
            designed to reduce waiting time and make food
            ordering easier for students.
        </p>

    </div>

</section>


<!-- FOOTER -->

<footer>

    <h2>Campus<span>Bite.</span></h2>

    <p>Making campus food ordering smarter.</p>

    <p class="copyright">
        © 2026 CampusBite. All rights reserved.
    </p>

</footer>


<!-- TOAST MESSAGE -->

<div id="toast" class="toast">
    Added to cart!
</div>


<script src="assets/js/script.js"></script>

</body>
</html>
