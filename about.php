<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';
$pageTitle = 'About Us';
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h5 class="section-heading">About NewsPortal</h5>

            <p style="font-size:16px;line-height:1.8;color:#444">
                NewsPortal is your trusted source for breaking news, in-depth analysis, and comprehensive coverage of the stories that shape our world. Founded with a commitment to accurate, timely, and unbiased journalism, we bring you news from across the globe across every major category.
            </p>

            <p style="font-size:16px;line-height:1.8;color:#444">
                Our team of experienced journalists and editors work around the clock to ensure you have access to the latest developments in technology, world affairs, sports, business, health, and entertainment.
            </p>

            <div class="row g-4 my-4">
                <div class="col-md-4 text-center">
                    <div style="font-size:2.5rem;color:var(--primary)"><i class="bi bi-newspaper"></i></div>
                    <h5 class="mt-2">500+</h5>
                    <p style="font-size:13px;color:#666">Articles Published</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="font-size:2.5rem;color:var(--primary)"><i class="bi bi-people-fill"></i></div>
                    <h5 class="mt-2">50K+</h5>
                    <p style="font-size:13px;color:#666">Monthly Readers</p>
                </div>
                <div class="col-md-4 text-center">
                    <div style="font-size:2.5rem;color:var(--primary)"><i class="bi bi-globe"></i></div>
                    <h5 class="mt-2">6</h5>
                    <p style="font-size:13px;color:#666">News Categories</p>
                </div>
            </div>

            <h5 class="section-heading mt-4">Our Mission</h5>
            <p style="font-size:16px;line-height:1.8;color:#444">
                We believe that access to accurate information is a fundamental right. Our mission is to deliver trustworthy, fact-checked news that empowers our readers to make informed decisions. We are committed to editorial independence, transparency, and holding power to account.
            </p>

            <h5 class="section-heading mt-4">Editorial Standards</h5>
            <ul style="font-size:15px;line-height:2;color:#444">
                <li>All articles are fact-checked before publication</li>
                <li>We correct errors promptly and transparently</li>
                <li>We clearly distinguish between news and opinion</li>
                <li>We do not accept payment for editorial coverage</li>
                <li>We protect the privacy of confidential sources</li>
            </ul>

            <div class="card mt-4" style="border-left:4px solid var(--primary)">
                <div class="card-body">
                    <h6 class="card-title">Contact Our Editorial Team</h6>
                    <p class="card-text" style="font-size:14px;margin:0">
                        For story tips, press releases, or editorial inquiries, please reach us at
                        <strong>editorial@newsportal.com</strong> or use our
                        <a href="<?= BASE_URL ?>contact.php">Contact Page</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
