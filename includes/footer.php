<?php $footerCats = getCategories($pdo); ?>
<footer>
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-logo">News<span>Portal</span></div>
                    <p>Your trusted source for breaking news, in-depth analysis, and comprehensive coverage of world events across technology, sports, business, health, and entertainment.</p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6>Categories</h6>
                    <ul class="footer-links">
                        <?php foreach ($footerCats as $fc): ?>
                        <li><a href="<?= BASE_URL ?>category.php?slug=<?= urlencode($fc['slug']) ?>"><?= sanitize($fc['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6>Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>index.php">Home</a></li>
                        <li><a href="<?= BASE_URL ?>news.php">All News</a></li>
                        <li><a href="<?= BASE_URL ?>about.php">About Us</a></li>
                        <li><a href="<?= BASE_URL ?>contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6>Newsletter</h6>
                    <p style="font-size:13px">Subscribe to get the latest news delivered to your inbox.</p>
                    <div class="input-group">
                        <input type="email" class="form-control form-control-sm" placeholder="Your email address">
                        <button class="btn btn-sm" style="background:var(--primary);color:#fff">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            &copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
