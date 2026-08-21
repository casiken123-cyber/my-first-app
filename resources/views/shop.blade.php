<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stefa - Premium Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #12181B;
            --ink-soft: #4A5459;
            --cloud: #F5F6F2;
            --panel: #FFFFFF;
            --line: #E1E4DE;
            --mango: #FF7A29;
            --mango-dark: #E15F0F;
            --teal: #0E4C47;
            --teal-soft: #E6EFEE;
            --radius-lg: 14px;
            --radius-md: 10px;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--cloud);
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--ink);
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, .display { font-family: 'Space Grotesk', sans-serif; }

        /* Top Navigation Header Component Layout */
        nav {
            background: var(--panel);
            border-bottom: 1px solid var(--line);
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--ink);
            text-decoration: none;
            letter-spacing: -0.01em;
        }
        .logo-span { color: var(--mango); }
        .search-bar {
            background: var(--cloud);
            border: 1.5px solid var(--line);
            padding: 11px 18px;
            border-radius: var(--radius-md);
            width: 340px;
            font-size: 14px;
            outline: none;
            font-family: inherit;
            color: var(--ink);
            transition: border-color 0.15s, background 0.15s;
        }
        .search-bar:focus { border-color: var(--mango); background: white; }
        .nav-links a {
            text-decoration: none;
            color: var(--ink-soft);
            font-weight: 500;
            font-size: 14px;
            margin-left: 26px;
            transition: color 0.15s;
            display: inline-flex;
            align-items: center;
        }
        .nav-links a:hover { color: var(--ink); }

        /* Main Content Grid Wrapper */
        .container {
            display: flex;
            max-width: 1260px;
            margin: 40px auto;
            padding: 0 24px;
            gap: 28px;
            align-items: flex-start;
        }
        @media (max-width: 800px) {
            .container { flex-direction: column; }
        }

        /* Sidebar Menu Categories Module */
        .sidebar {
            background: var(--teal);
            color: white;
            border-radius: var(--radius-lg);
            padding: 28px;
            width: 220px;
            min-width: 220px;
        }
        @media (max-width: 800px) {
            .sidebar { width: 100%; min-width: 0; }
        }
        .sidebar h2 {
            font-size: 13px;
            font-weight: 600;
            margin: 0 0 18px 0;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #B9CFCC;
        }
        .filter-group { display: flex; flex-direction: column; gap: 4px; }
        .filter-link {
            text-decoration: none;
            color: #CFE0DE;
            font-size: 14px;
            font-weight: 500;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            transition: background 0.15s, color 0.15s;
        }
        .filter-link:hover, .filter-link.active {
            background: rgba(255, 122, 41, 0.16);
            color: white;
        }

        /* Right Side: Wide Marketplace Rows View */
        .content-area { flex: 1; width: 100%; display: block; }
        .catalog-title {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 24px 0;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .catalog-title::before {
            content: "";
            width: 8px;
            height: 8px;
            background: var(--mango);
            border-radius: 2px;
            display: inline-block;
        }

        /* 🚀 SIDE-BY-SIDE GRID CONTROLS */
        .grid { display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; gap: 22px; justify-content: flex-start; align-items: stretch; width: 100%; }

        /* MATCHING CARD BOX HEIGHTS */
        .card {
            background: var(--panel);
            border-radius: var(--radius-lg);
            border: 1px solid var(--line);
            overflow: hidden;
            transition: transform 0.15s, border-color 0.15s;
            width: 270px;
            min-width: 270px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .card:hover { transform: translateY(-4px); border-color: var(--mango); }
        .img-box { width: 100%; height: 220px; background: var(--cloud); overflow: hidden; display: block; border-bottom: 1px solid var(--line); }
        .img-box img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .card-body { padding: 20px; display: flex; flex-direction: column; gap: 12px; }
        .card-body h3 { font-size: 15px; font-weight: 700; margin: 0; letter-spacing: -0.01em; }
        .card-body .tag {
            background: var(--teal-soft);
            color: var(--teal);
            font-family: 'IBM Plex Mono', monospace;
            font-size: 10px;
            font-weight: 600;
            padding: 4px 9px;
            border-radius: 6px;
            width: fit-content;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .card-body .desc { font-size: 13px; color: var(--ink-soft); margin: 0; line-height: 1.5; min-height: 40px; }

        .flex-row { display: flex; justify-content: space-between; align-items: center; margin-top: 6px; }
        .price { font-family: 'IBM Plex Mono', monospace; font-size: 17px; font-weight: 600; color: var(--ink); }
        .btn {
            background: var(--ink);
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s;
            font-family: 'Inter', sans-serif;
        }
        .btn:hover { background: var(--mango-dark); }
        .btn:active { transform: scale(0.97); }
        .card { cursor: pointer; }

        /* Product Detail Overlay Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(18, 24, 27, 0.45);
            backdrop-filter: blur(2px);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: var(--panel);
            border-radius: 20px;
            max-width: 800px;
            width: 100%;
            max-height: 88vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 24px 60px -12px rgba(18, 24, 27, 0.25), 0 8px 24px -8px rgba(18, 24, 27, 0.12);
            border: 1px solid #EEF0EB;
        }
        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: var(--cloud);
            color: var(--ink-soft);
            font-size: 15px;
            cursor: pointer;
            z-index: 2;
            transition: background 0.15s, color 0.15s;
        }
        .modal-close:hover { background: var(--line); color: var(--ink); }
        .modal-top { display: flex; gap: 0; flex-wrap: wrap; }
        .modal-img {
            width: 320px;
            min-width: 260px;
            flex: 1;
            height: 320px;
            background: var(--cloud);
            margin: 20px 0 20px 20px;
            border-radius: 14px;
            overflow: hidden;
        }
        .modal-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .modal-info { flex: 1; min-width: 260px; padding: 40px 40px 40px 32px; }
        .modal-info .tag {
            margin-bottom: 14px;
            background: var(--cloud);
            color: var(--ink-soft);
            border: none;
        }
        .modal-info h2 { font-size: 24px; margin: 0 0 12px 0; letter-spacing: -0.01em; font-weight: 700; }
        .modal-rating { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--ink-soft); margin-bottom: 18px; }
        .modal-rating .stars { color: #E0A400; letter-spacing: 1px; }
        .modal-price { font-family: 'IBM Plex Mono', monospace; font-size: 24px; font-weight: 600; margin-bottom: 20px; letter-spacing: -0.02em; }
        .modal-desc { font-size: 14px; color: var(--ink-soft); line-height: 1.7; margin-bottom: 28px; }
        .modal-info .btn { width: 100%; padding: 15px; font-size: 14px; border-radius: 12px; }

        .modal-reviews { padding: 36px 40px 40px; border-top: 1px solid #F0F1EC; }
        .modal-reviews h3 { font-size: 15px; font-weight: 700; margin: 0 0 18px 0; color: var(--ink-soft); text-transform: uppercase; letter-spacing: 0.04em; font-family: 'Inter', sans-serif; }
        .review-empty {
            font-size: 13px;
            color: var(--ink-soft);
            background: var(--cloud);
            border: none;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
        }
        .review-item { border-bottom: 1px solid #F0F1EC; padding: 18px 4px; }
        .review-item:first-child { padding-top: 4px; }
        .review-item:last-child { border-bottom: none; padding-bottom: 4px; }
        .review-item .review-head { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        .review-item .review-stars { color: #E0A400; font-size: 12px; }
        .review-item p { margin: 4px 0 0; font-size: 13px; color: var(--ink-soft); line-height: 1.6; }
    </style>
</head>
<body>

    <!-- Top Navigation Header Component Layout -->
    <nav>
        <a href="/shop" class="logo">S<span class="logo-span">TEFA</span></a>
        <input type="text" class="search-bar" placeholder="Search product name...">
        <div class="nav-links" id="header-nav-menu">
            <!-- JavaScript dynamically replaces with your logo layout links below -->
            <a href="/shop" style="color: var(--ink); font-weight: 700;">Products</a>
            <a href="/login">Log-In</a>
            <a href="/login">Sign-Up</a>
        </div>
    </nav>

    <!-- Main Content Grid Wrapper -->
    <div class="container">
        <!-- Sidebar Menu Categories Module -->
        <aside class="sidebar">
            <h2>Categories</h2>
            <div class="filter-group">
                <a href="/shop" class="filter-link active">All Products</a>
                <a href="/shop?category=Sneakers" class="filter-link">Sneakers</a>
                <a href="/shop?category=Audio" class="filter-link">Audio</a>
                <a href="/shop?category=Accessories" class="filter-link">Accessories</a>
            </div>
        </aside>

        <!-- Right Side: Wide Marketplace Rows View -->
        <main class="content-area">
            <h1 class="catalog-title">Catalog Collection</h1>

            <div class="grid">
                @forelse($products as $product)
                    <div class="card"
                         onclick="openProductModal(this)"
                         data-id="{{ $product->id }}"
                         data-name="{{ $product->name }}"
                         data-price="{{ $product->price }}"
                         data-image="{{ $product->image_url }}"
                         data-category="{{ $product->category }}"
                         data-description="{{ $product->description }}"
                         @if(isset($product->reviews) && count($product->reviews))
                         data-reviews='{{ json_encode($product->reviews->map(fn($r) => ["author" => $r->author_name ?? "Verified Buyer", "rating" => $r->rating, "comment" => $r->comment])) }}'
                         @endif
                    >
                        <div class="img-box">
                            <img src="{{ $product->image_url }}">
                        </div>
                        <div class="card-body">
                            <h3>{{ $product->name }}</h3>
                            <span class="tag">{{ $product->category }}</span>
                            <p class="desc">{{ $product->description }}</p>
                            <div class="flex-row">
                                <span class="price">${{ number_format($product->price, 2) }}</span>
                                <button class="btn" onclick="event.stopPropagation(); addProductToCart('{{ $product->name }}', '{{ $product->price }}', '{{ $product->image_url }}', '{{ $product->category }}')">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color: var(--ink-soft); font-size: 14px;">No storefront items captured in database table rows.</p>
                @endforelse
            </div>
        </main>
    </div>

    <!-- Product Details Overlay Modal (populated dynamically from the clicked card's data-*) -->
    <div class="modal-overlay" id="product-modal" onclick="if(event.target === this) closeProductModal()">
        <div class="modal-box">
            <button class="modal-close" onclick="closeProductModal()">✕</button>
            <div class="modal-top">
                <div class="modal-img"><img id="modal-img" src="" alt=""></div>
                <div class="modal-info">
                    <span class="tag" id="modal-category"></span>
                    <h2 id="modal-name"></h2>
                    <div class="modal-rating">
                        <span class="stars" id="modal-stars">☆☆☆☆☆</span>
                        <span id="modal-rating-text">No reviews yet</span>
                    </div>
                    <div class="modal-price" id="modal-price"></div>
                    <p class="modal-desc" id="modal-desc"></p>
                    <button class="btn" id="modal-add-btn">Add to Cart</button>
                </div>
            </div>
            <div class="modal-reviews">
                <h3 id="modal-reviews-heading">Reviews</h3>
                <div id="modal-reviews-list"></div>
            </div>
        </div>
    </div>

    <!-- Active Session Token State Switcher Script -->
    <script>
        // Check session memory to swap layout links for the user logo avatar picture badge instantly
        if (localStorage.getItem('user_authenticated') === 'true') {
            const navMenu = document.getElementById('header-nav-menu');
            if (navMenu) {
                navMenu.innerHTML = `
                    <a href="/shop" style="color: var(--ink); font-weight: 700; margin-right: 5px;">Products</a>
                    <a href="/checkout">Checkout</a>

                    <!-- 👤 Circular User Profile Logo Avatar Icon link badge -->
                    <a href="/profile" style="padding: 0; margin-left: 10px;" title="Go to My Profile">
                        <img src="https://unsplash.com" 
                             style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid #FF7A29; box-shadow: 0 2px 4px rgba(0,0,0,0.1); vertical-align: middle;">
                    </a>
                `;
            }
        }

        function addProductToCart(name, price, imageUrl, category) {
            let cartItems = JSON.parse(localStorage.getItem('stefashop_cart')) || [];
            let newItem = { name: name, price: parseFloat(price), image: imageUrl, category: category, quantity: 1 };
            cartItems.push(newItem);
            localStorage.setItem('stefashop_cart', JSON.stringify(cartItems));
            alert(name + ' successfully added to your shopping cart summary!');
        }

        // Product Details Modal: reads the clicked card's data-* attributes and
        // renders description, price, and (if present) reviews/ratings for that product.
        function openProductModal(cardEl) {
            const name = cardEl.dataset.name;
            const price = cardEl.dataset.price;
            const image = cardEl.dataset.image;
            const category = cardEl.dataset.category;
            const description = cardEl.dataset.description;

            document.getElementById('modal-img').src = image;
            document.getElementById('modal-img').alt = name;
            document.getElementById('modal-category').innerText = category;
            document.getElementById('modal-name').innerText = name;
            document.getElementById('modal-price').innerText = '$' + parseFloat(price).toFixed(2);
            document.getElementById('modal-desc').innerText = description;

            const addBtn = document.getElementById('modal-add-btn');
            addBtn.onclick = function() { addProductToCart(name, price, image, category); };

            // Reviews: only rendered if the backend actually supplied a data-reviews
            // payload for this product (see the isset(product.reviews) check
            // in the Blade loop). Otherwise we show an honest empty state rather
            // than fabricating ratings.
            const reviewsList = document.getElementById('modal-reviews-list');
            const starsEl = document.getElementById('modal-stars');
            const ratingText = document.getElementById('modal-rating-text');
            const reviewsHeading = document.getElementById('modal-reviews-heading');
            reviewsList.innerHTML = '';

            let reviews = [];
            if (cardEl.dataset.reviews) {
                try { reviews = JSON.parse(cardEl.dataset.reviews); } catch (e) { reviews = []; }
            }

            if (reviews.length > 0) {
                const avg = reviews.reduce((sum, r) => sum + Number(r.rating || 0), 0) / reviews.length;
                starsEl.innerText = '★'.repeat(Math.round(avg)) + '☆'.repeat(5 - Math.round(avg));
                ratingText.innerText = avg.toFixed(1) + ' (' + reviews.length + ' review' + (reviews.length > 1 ? 's' : '') + ')';
                reviewsHeading.innerText = 'Reviews (' + reviews.length + ')';

                reviews.forEach(r => {
                    const item = document.createElement('div');
                    item.className = 'review-item';
                    const stars = '★'.repeat(Number(r.rating || 0)) + '☆'.repeat(5 - Number(r.rating || 0));
                    item.innerHTML = `
                        <div class="review-head">
                            <span>${r.author || 'Verified Buyer'}</span>
                            <span class="review-stars">${stars}</span>
                        </div>
                        <p></p>
                    `;
                    item.querySelector('p').innerText = r.comment || '';
                    reviewsList.appendChild(item);
                });
            } else {
                starsEl.innerText = '☆☆☆☆☆';
                ratingText.innerText = 'No reviews yet';
                reviewsHeading.innerText = 'Reviews';
                reviewsList.innerHTML = '<div class="review-empty">No reviews yet for this product.</div>';
            }

            document.getElementById('product-modal').classList.add('open');
        }

        function closeProductModal() {
            document.getElementById('product-modal').classList.remove('open');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeProductModal();
        });
    </script>

</body>
</html>