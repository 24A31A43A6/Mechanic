<?php
/**
 * reviews.php - Customer Reviews Page
 */
require_once 'db.php';

// Fetch all reviews from the database
$sql = "SELECT * FROM reviews ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews - Sri Sivadurga Auto Mobiles</title>
    <link rel="stylesheet" href="style.css">
    <!-- Lucide Icons (CDN) -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .reviews-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        .review-card {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-left: 5px solid var(--primary-red);
        }
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .stars {
            color: #ffc107;
        }
        .review-form-container {
            background: #f9f9f9;
            padding: 3rem;
            border-radius: 10px;
            margin-top: 5rem;
        }
        .rating-input {
            display: flex;
            gap: 10px;
            margin-bottom: 1rem;
        }
        .rating-input input {
            display: none;
        }
        .rating-input label {
            cursor: pointer;
            font-size: 2rem;
            color: #ccc;
        }
        .rating-input input:checked ~ label,
        .rating-input label:hover,
        .rating-input label:hover ~ label {
            color: #ffc107;
        }
        /* Reverse for CSS star trick */
        .rating-input {
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
    </style>
</head>
<body>
    <!-- Header/Navigation -->
    <header>
        <nav>
            <div class="logo">Sri Sivadurga Auto Mobiles</div>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="reviews.php">Reviews</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="booking.html">Book Service</a></li>
            </ul>
        </nav>
    </header>

    <!-- Page Title Section -->
    <section style="background-color: var(--dark-black); color: var(--white); text-align: center; padding: 4rem 1rem;">
        <h1>Customer Reviews</h1>
        <p>See what our clients say about our professional mechanical services.</p>
    </section>

    <!-- Reviews Display Section -->
    <section id="reviews-list">
        <h2 class="section-title">What People Say</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <div class="reviews-container">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <h3 style="margin: 0;"><?php echo htmlspecialchars($row['name']); ?></h3>
                            <div class="stars">
                                <?php 
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $row['rating']) {
                                        echo '<i data-lucide="star" style="fill: #ffc107; width: 18px; height: 18px;"></i>';
                                    } else {
                                        echo '<i data-lucide="star" style="width: 18px; height: 18px;"></i>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <p style="font-style: italic; color: #555;">"<?php echo htmlspecialchars($row['comment']); ?>"</p>
                        <small style="color: #999;"><?php echo date('F j, Y', strtotime($row['created_at'])); ?></small>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center; margin-top: 3rem; font-size: 1.2rem; color: #777;">No reviews yet. Be the first to leave one!</p>
        <?php endif; ?>

        <!-- Review Form Section -->
        <div class="review-form-container">
            <h2 style="margin-bottom: 2rem; text-align: center;">Leave a Review</h2>
            <form action="submit_review.php" method="POST" style="max-width: 600px; margin: 0 auto;">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your name">
                </div>
                <div class="form-group">
                    <label>Your Rating</label>
                    <div class="rating-input">
                        <input type="radio" id="star5" name="rating" value="5" required /><label for="star5" title="5 stars"><i data-lucide="star"></i></label>
                        <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 stars"><i data-lucide="star"></i></label>
                        <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 stars"><i data-lucide="star"></i></label>
                        <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 stars"><i data-lucide="star"></i></label>
                        <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star"><i data-lucide="star"></i></label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="comment">Your Comment</label>
                    <textarea id="comment" name="comment" rows="4" required placeholder="Tell us about your experience..."></textarea>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Submit Review</button>
            </form>
        </div>
    </section>

    <!-- Sticky Call Button -->
    <a href="tel:6301915183" class="sticky-call">
        <i data-lucide="phone"></i>
    </a>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div>
                <h3 style="color: var(--primary-red); margin-bottom: 1rem;">Sri Sivadurga Auto Mobiles</h3>
                <p>Your trusted local mechanic for over 15 years. Quality service at affordable prices.</p>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem;">Quick Links</h4>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="index.html" style="color: #ccc; text-decoration: none;">Home</a></li>
                    <li><a href="about.html" style="color: #ccc; text-decoration: none;">About</a></li>
                    <li><a href="services.html" style="color: #ccc; text-decoration: none;">Services</a></li>
                    <li><a href="reviews.php" style="color: #ccc; text-decoration: none;">Reviews</a></li>
                    <li><a href="contact.html" style="color: #ccc; text-decoration: none;">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem;">Contact Us</h4>
                <p>Pithapuram Bypass Road, AP</p>
                <p>Phone: 6301915183</p>
                <p>Email: info@srisivadurga.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 Sri Sivadurga Auto Mobiles. All Rights Reserved.
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>
<?php $conn->close(); ?>
