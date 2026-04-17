<div class="main-content-wrapper">

    <header class="home-hero">
        <div class="overlay"></div>
        <div class="hero-text">
            <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>Your ultimate destination for genuine film critiques from our community.</p>

            <?php if (!isset($_SESSION['Reviewer_Logged_In'])): ?>
                <a href="register.php" class="btn btn-primary btn-large">Join the Community</a>
            <?php else: ?>
                <a href="addreview.php" class="btn btn-success btn-large">Share Your Latest Review</a>
            <?php endif; ?>
        </div>
    </header>

    <main style="display: flex; justify-content: space-between; gap: 40px; max-width: 1100px; margin: 40px auto; align-items: flex-start; flex-wrap: wrap;">
    
    <section style="flex: 2; min-width: 350px;">
        <h2 style="margin-top: 0; color: #2c3e50;">Welcome to our movie hub!</h2>
        <p style="font-size: 1.1em; line-height: 1.6; color: #555; margin-bottom: 20px;">
            Explore honest opinions and detailed analysis on the latest blockbusters and independent gems. Whether you're a casual viewer or a hardcore cinephile, FRD is designed to help you find your next must-watch film. We believe the best reviews come from real people, for real people.
        </p>
        <a href="reviews.php" class="btn btn-primary" style="background-color: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Browse All Reviews</a>
    </section>

    <aside style="flex: 1; min-width: 300px; background-color: #f8f9fa; padding: 25px; border-radius: 8px; border: 2px solid #e9ecef; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="margin-top: 0; text-align: center; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px;">FEATURED REVIEW</h3>
        
        <?php if ($randomReview): ?>
            <div style="text-align: center;">
                <?php if (!empty($randomReview['image'])): ?>
                    <img src="img/<?=htmlspecialchars($randomReview['image'], ENT_QUOTES, 'UTF-8')?>" alt="Poster" style="width: 100%; max-width: 160px; height: 240px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 15px;">
                <?php else: ?>
                    <img src="img/placeholder.jpg" alt="No Image" style="width: 100%; max-width: 160px; height: 240px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 15px;">
                <?php endif; ?>
            </div>

            <div>
                <strong style="font-size: 1.1em; color: #34495e; display: block; margin-bottom: 5px;">Film: <?=htmlspecialchars($randomReview['filmName'], ENT_QUOTES, 'UTF-8')?></strong>
                <p style="font-style: italic; color: #7f8c8d; font-size: 0.9em; margin: 0 0 10px 0;">
                    By <?=htmlspecialchars($randomReview['name'], ENT_QUOTES, 'UTF-8')?> <br>
                    on <?=htmlspecialchars($randomReview['reviewdate'], ENT_QUOTES, 'UTF-8')?>
                </p>
                <p style="font-size: 0.95em; color: #555; line-height: 1.5; margin-bottom: 20px;">
                    "<?=htmlspecialchars(mb_strimwidth($randomReview['reviewtext'], 0, 100, '...'), ENT_QUOTES, 'UTF-8')?>"
                </p>
                <div style="text-align: center;">
                    <a href="reviews.php?search=<?=urlencode($randomReview['filmName'])?>" style="background-color: #2ecc71; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 0.9em; display: inline-block;">Read Full Review</a>
                </div>
            </div>
        <?php else: ?>
            <p style="text-align: center;">No reviews available yet.</p>
        <?php endif; ?>
    </aside>

</main>
</div>