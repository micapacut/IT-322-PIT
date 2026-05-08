<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parrhesia</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="#">
                <img src="assets/images/parrhesia-mark.svg" alt="Parrhesia logo">
                <span>Parrhesia</span>
            </a>
            <nav class="site-nav">
                <a href="#write">Write</a>
                <a href="#feed">Feed</a>
                <a href="#about">About</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <div class="hero-copy">
                <p class="eyebrow">PARRHESIA</p>
                <h1>Your Community Wall</h1>
                <p>Write instantly, scroll stories, and share your voice with freedom.</p>
                <div class="hero-pills">
                    <span>Anonymous  Posting</span>
                    <span>No Login Required</span>
                    <span>Simple Social Feed</span>
                </div>
            </div>
            <div class="hero-art">
                <img src="assets/images/hero-illustration.svg" alt="People sharing ideas illustration">
            </div>
        </section>

        <section class="app-layout">
            <div class="main-column">
                <section class="composer-card card" id="write">
                    <div class="section-title">
                        <h2>Write a Post</h2>
                        <p>Share thoughts just like posting a status update.</p>
                    </div>
                    <form id="post-form">
                        <div class="field-row">
                            <label for="author_name">Name</label>
                            <input type="text" id="author_name" name="author_name" maxlength="60" placeholder="Your name">
                        </div>

                        <div class="field-row checkbox-row">
                            <input type="checkbox" id="is_anonymous" name="is_anonymous">
                            <label for="is_anonymous">Post as anonymous</label>
                        </div>

                        <div class="field-row">
                            <label for="content">Message</label>
                            <textarea id="content" name="content" rows="4" maxlength="1000" required></textarea>
                        </div>

                        <button type="submit" class="btn primary">Publish Post</button>
                        <p id="form-message" class="message"></p>
                    </form>
                </section>

                <section class="feed-card card" id="feed">
                    <div class="feed-header">
                        <div class="feed-title">
                            <h3>Community Feed</h3>
                            <p>Latest stories from Parrhesia</p>
                        </div>
                        <button id="refresh-btn" class="btn secondary" type="button">Refresh</button>
                    </div>
                    <div id="posts-list" class="posts-list"></div>
                </section>
            </div>

            <aside class="side-column" id="about">
                <section class="card about-card">
                    <div class="section-title">
                        <h2>About Parrhesia</h2>
                    
                    </div>
                    <p>
                        Parrhesia is a digital freedom wall for open dialogue where anyone can post, browse community
                        thoughts, and express ideas with honesty.
                    </p>
                    <div class="about-points">
                        <span>Freedom of expression</span>
                        <span>Anonymous option</span>
                        <span>Simple social feed</span>
                    </div>
                </section>
            </aside>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-wrap">
            <p>Parrhesia &copy; 2026</p>
        </div>
    </footer>

    <template id="post-template">
        <article class="post-item" data-id="">
            <div class="post-top">
                <p class="post-author"></p>
                <p class="post-date"></p>
            </div>
            <p class="post-content"></p>

            <div class="edit-form hidden">
                <textarea class="edit-content" rows="3" maxlength="1000"></textarea>
                <div class="post-actions">
                    <button type="button" class="btn primary save-btn">Save</button>
                    <button type="button" class="btn secondary cancel-btn">Cancel</button>
                </div>
            </div>

            <div class="post-actions">
                <button type="button" class="btn secondary edit-btn">Edit</button>
                <button type="button" class="btn danger delete-btn">Delete</button>
            </div>
        </article>
    </template>

    <script type="module" src="assets/app.js"></script>
</body>
</html>
