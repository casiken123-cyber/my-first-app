<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StefaShop - Customer Profile Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #12181B;
            --ink-soft: #4A5459;
            --ink-faint: #8B9490;
            --cloud: #F5F6F2;
            --panel: #FFFFFF;
            --line: #ECEEE8;
            --mango: #FF7A29;
            --mango-dark: #E15F0F;
            --mango-soft: #FFF1E7;
            --teal: #0E4C47;
            --teal-soft: #E6EFEE;
            --danger: #C43D3D;
            --danger-soft: #FBE9E7;
            --success: #1E8E5A;
            --success-soft: #E5F3EA;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-md: 10px;
            --shadow-soft: 0 8px 24px -8px rgba(18, 24, 27, 0.08), 0 2px 8px -2px rgba(18, 24, 27, 0.04);
            --shadow-lift: 0 20px 40px -12px rgba(18, 24, 27, 0.14), 0 4px 12px -4px rgba(18, 24, 27, 0.06);
        }

        * { box-sizing: border-box; }

        body {
            background: var(--cloud);
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--ink);
            margin: 0;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .display { font-family: 'Space Grotesk', sans-serif; }
        .mono { font-family: 'IBM Plex Mono', monospace; }

        nav {
            background: var(--panel);
            border-bottom: 1px solid var(--line);
            padding: 18px 40px;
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
        .logo-accent { color: var(--mango); }
        .nav-links a {
            text-decoration: none;
            color: var(--ink-soft);
            font-weight: 500;
            font-size: 14px;
            margin-left: 28px;
            transition: color 0.15s;
        }
        .nav-links a:hover { color: var(--ink); }

        main {
            max-width: 1100px;
            margin: 56px auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 40px;
        }
        @media (max-width: 780px) {
            main { grid-template-columns: 1fr; }
        }

        /* Sidebar — centered identity block */
        .profile-card {
            background: var(--teal);
            color: white;
            border-radius: var(--radius-xl);
            padding: 40px 28px 28px;
            height: fit-content;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            box-shadow: var(--shadow-lift);
        }
        .avatar-container { width: 84px; height: 84px; margin: 0 0 16px; }
        .avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--mango);
            display: block;
        }
        .profile-card h3 { margin: 0; font-size: 20px; font-weight: 700; letter-spacing: -0.01em; line-height: 1.2; }
        .profile-card p {
            margin: 6px 0 0;
            color: #B9CFCC;
            font-size: 11px;
            font-family: 'IBM Plex Mono', monospace;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .sidebar-menu { display: flex; flex-direction: column; align-items: stretch; gap: 4px; margin-top: 28px; width: 100%; text-align: left; }
        .sidebar-link {
            text-decoration: none;
            color: #CFE0DE;
            font-size: 14px;
            font-weight: 500;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            transition: background 0.15s, color 0.15s;
        }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255, 122, 41, 0.16); color: white; }
        .style-logout {
            color: #F3A9A0 !important;
            margin-top: 18px;
            border-top: 1px solid rgba(255,255,255,0.14);
            padding-top: 18px !important;
        }
        .style-logout:hover { background: rgba(196, 61, 61, 0.18) !important; color: #FFD3CD !important; }

        /* Content workspace */
        .workspace { display: flex; flex-direction: column; gap: 24px; }

        .tab-bar {
            display: flex;
            background: var(--panel);
            padding: 6px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-soft);
            gap: 4px;
        }
        .tab-btn {
            flex: 1;
            background: none;
            border: none;
            padding: 12px;
            font-size: 13px;
            font-weight: 600;
            color: var(--ink-soft);
            cursor: pointer;
            border-radius: var(--radius-md);
            transition: all 0.15s;
            font-family: 'Inter', sans-serif;
        }
        .tab-btn.active { background: var(--cloud); color: var(--ink); }

        .tab-panel { display: none; flex-direction: column; gap: 24px; }
        .tab-panel.active { display: flex; }

        .details-panel {
            background: var(--panel);
            border-radius: var(--radius-xl);
            padding: 40px;
            box-shadow: var(--shadow-soft);
        }
        h2 {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 28px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 0.01em;
            text-transform: uppercase;
            color: var(--ink-soft);
        }
        h2::before { content: ""; width: 7px; height: 7px; background: var(--mango); border-radius: 2px; display: inline-block; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        @media (max-width: 560px) { .form-row { grid-template-columns: 1fr; } }
        .form-group { display: flex; flex-direction: column; gap: 7px; }
        .form-group.full-width { grid-column: span 2; }
        @media (max-width: 560px) { .form-group.full-width { grid-column: span 1; } }

        label { font-size: 12px; font-weight: 600; color: var(--ink-soft); text-transform: uppercase; letter-spacing: 0.04em; }
        input, select, textarea {
            padding: 13px 15px;
            border-radius: var(--radius-md);
            border: 1.5px solid var(--line);
            font-size: 14px;
            outline: none;
            background: var(--cloud);
            color: var(--ink);
            font-family: inherit;
            transition: border-color 0.15s, background 0.15s;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--mango); background: white; }

        /* Orders */
        .order-item-box {
            border-radius: var(--radius-lg);
            padding: 24px;
            margin-bottom: 18px;
            background: var(--panel);
            box-shadow: var(--shadow-soft);
        }
        .order-item-box:last-child { margin-bottom: 0; }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--line);
            padding-bottom: 16px;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 8px;
        }
        .order-header strong { font-family: 'IBM Plex Mono', monospace; font-size: 14px; font-weight: 600; letter-spacing: -0.01em; }
        .order-header span.date { color: var(--ink-faint); font-size: 12px; margin-left: 10px; }

        .status-badge {
            font-family: 'IBM Plex Mono', monospace;
            background: var(--teal-soft);
            color: var(--teal);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-block;
        }
        .status-badge.complete { background: var(--success-soft); color: var(--success); }

        .order-body { display: flex; justify-content: space-between; align-items: center; font-size: 14px; flex-wrap: wrap; gap: 12px; }
        .order-body p.item-name { margin: 0; font-weight: 600; font-size: 15px; }
        .order-body p.item-sub { margin: 4px 0 0; color: var(--ink-soft); font-size: 13px; }
        .order-body p.item-sub.fulfilled { color: var(--success); font-weight: 600; }

        .action-flex { display: flex; gap: 12px; align-items: center; }
        .price-tag { font-family: 'IBM Plex Mono', monospace; font-weight: 600; font-size: 15px; }

        .save-btn {
            background: var(--ink);
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s, transform 0.1s;
            width: fit-content;
            text-decoration: none;
            text-align: center;
            font-family: 'Inter', sans-serif;
        }
        .save-btn:hover { background: #2A3438; }
        .save-btn:active { transform: scale(0.98); }
        .save-btn.green-btn { background: var(--mango); }
        .save-btn.green-btn:hover { background: var(--mango-dark); }
        .save-btn.secondary-btn { background: var(--cloud); color: var(--ink); }
        .save-btn.secondary-btn:hover { background: var(--line); }
        .save-btn.danger-btn { background: var(--danger-soft); color: var(--danger); }
        .save-btn.danger-btn:hover { background: #F5D2CE; }

        #review-form-box h4 { font-size: 14px; font-weight: 700; margin: 0 0 16px 0; }

        /* Star rating — vanilla JS equivalent of the MUI HoverRating component */
        .star-rating { display: flex; gap: 4px; }
        .star-rating .star { font-size: 26px; line-height: 1; cursor: pointer; color: var(--line); transition: color 0.1s, transform 0.1s; user-select: none; }
        .star-rating .star:hover { transform: scale(1.08); }
        .star-rating .star.filled { color: #E0A400; }
        .star-rating-label { font-size: 13px; color: var(--ink-soft); margin-top: 8px; }

        /* Checkout tab: card grid */
        .card-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 560px) { .card-grid { grid-template-columns: 1fr; } }
        .info-card {
            background: var(--cloud);
            border-radius: var(--radius-lg);
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .info-card h4 { margin: 0; font-size: 14px; font-weight: 700; }
        .info-card p { margin: 0; font-size: 13px; color: var(--ink-soft); line-height: 1.6; }
        .info-card .save-btn { margin-top: 8px; }
    </style>
</head>
<body>

    <nav>
        <a href="/shop" class="logo">STEFA<span class="logo-accent">SHOP</span></a>
        <div class="nav-links">
            <a href="/shop">Marketplace</a>
            <a href="/checkout">Checkout</a>
        </div>
    </nav>

    <main>
        <!-- Sidebar Summary Badge -->
        <aside class="profile-card">
            <div class="avatar-container">
                <img src="https://unsplash.com" class="avatar-img">
            </div>
            <h3>Stefan Dev</h3>
            <p>Account Profile</p>

            <div class="sidebar-menu">
                <a href="#" class="sidebar-link active" onclick="switchTab('info-section', this); return false;">Account Settings</a>
                <a href="#" class="sidebar-link" onclick="switchTab('orders-section', this); return false;">Order History</a>
                <a href="#" class="sidebar-link" onclick="switchTab('checkout-section', this); return false;">Checkout Info</a>
                <a href="/cart" class="sidebar-link">Cart</a>
                <a href="/shop" class="sidebar-link style-logout" onclick="localStorage.removeItem('user_authenticated');">Log Out</a>
            </div>
        </aside>

        <!-- Main Account Options Workspace -->
        <section class="workspace">

            <div class="tab-bar">
                <button class="tab-btn active" onclick="switchTab('info-section', this)">Account Settings</button>
                <button class="tab-btn" onclick="switchTab('orders-section', this)">Order History</button>
                <button class="tab-btn" onclick="switchTab('checkout-section', this)">Checkout Info</button>
            </div>

            <!-- TAB 1: Personal Profile Management Form -->
            <div id="info-section" class="tab-panel active">
                <div class="details-panel">
                    <h2>Account Information</h2>
                    <form id="profile-info-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full User Name</label>
                                <input type="text" id="input-full-name" value="Stefan Dev" required>
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" value="stefan@example.com" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Contact Phone Number</label>
                                <input type="text" placeholder="+63 917 123 4567" value="+63 917 123 4567" required>
                            </div>
                            <div class="form-group">
                                <label>Default Shipping Region / City</label>
                                <input type="text" placeholder="Tagoloan, Misamis Oriental" value="Tagoloan, Misamis Oriental" required>
                            </div>
                        </div>

                        <div class="form-group full-width" style="margin-bottom: 24px;">
                            <label>Current Delivery Street Address</label>
                            <input type="text" placeholder="House/Apartment Number, Street Name, Barangay Name" value="123 Emerald Street, Zone 4, Barangay Center" required>
                        </div>

                        <button type="submit" class="save-btn green-btn">Update Profile Details</button>
                    </form>
                </div>
            </div>

            <!-- TAB 2: Order History, Details, and Cancellation Modules -->
            <div id="orders-section" class="tab-panel">
                <div class="details-panel">
                    <h2>Order History</h2>

                    <!-- Order Log entry 1 (Active) -->
                    <div class="order-item-box">
                        <div class="order-header">
                            <div>
                                <strong>#STF-82941</strong>
                                <span class="date">Placed on: August 20, 2026</span>
                            </div>
                            <span class="status-badge">Processing Delivery</span>
                        </div>
                        <div class="order-body">
                            <div>
                                <p class="item-name">Volt Retro Sneakers (1x)</p>
                                <p class="item-sub">Fulfillment Type: Free Standard Shipping</p>
                            </div>
                            <div class="action-flex">
                                <span class="price-tag">$120.00</span>
                                <button class="save-btn danger-btn" onclick="alert('Cancellation request received for Order #STF-82941. Processing system business validation metrics...'); this.closest('.order-item-box').remove();">Cancel Order</button>
                            </div>
                        </div>
                    </div>

                    <!-- Order Log entry: Delivered Item + Product Review Module -->
                    <div class="order-item-box">
                        <div class="order-header">
                            <div>
                                <strong>#STF-71042</strong>
                                <span class="date">Placed on: July 12, 2026</span>
                            </div>
                            <span class="status-badge complete">Delivered</span>
                        </div>

                        <div class="order-body">
                            <div>
                                <p class="item-name">Wireless Sound Headphones (1x)</p>
                                <p class="item-sub fulfilled">✓ Transaction Fulfilled</p>
                            </div>
                            <div class="action-flex">
                                <span class="price-tag">$89.00</span>
                                <button type="button" class="save-btn secondary-btn" onclick="document.getElementById('review-form-box').style.display = 'block'; this.style.display = 'none';">Leave a Review</button>
                            </div>
                        </div>

                        <!-- Hidden Review Form Box (Slides open on button click) -->
                        <div id="review-form-box" style="display: none; margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--line);">
                            <h4>Write Your Product Review</h4>
                            <form id="review-form">
                                <div style="display: grid; grid-template-columns: 1fr; gap: 20px; margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label>Product Star Rating Score</label>
                                        <div class="star-rating" data-rating-for="review-rating-value">
                                            <span class="star" data-value="1">★</span>
                                            <span class="star" data-value="2">★</span>
                                            <span class="star" data-value="3">★</span>
                                            <span class="star" data-value="4">★</span>
                                            <span class="star" data-value="5">★</span>
                                        </div>
                                        <div class="star-rating-label">Select a rating</div>
                                        <input type="hidden" id="review-rating-value" name="rating" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Written Feedback Comments</label>
                                        <textarea rows="3" placeholder="Share your experience using this item here..." required style="resize: none;"></textarea>
                                    </div>
                                </div>
                                <button type="submit" class="save-btn green-btn">Submit Feedback</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: Checkout Info -->
            <div id="checkout-section" class="tab-panel">
                <div class="details-panel">
                    <h2>Checkout Information</h2>
                    <div class="card-grid">
                        <div class="info-card">
                            <h4>Shipping Address</h4>
                            <p>Stefan Dev<br>123 Emerald Street, Zone 4, Barangay Center<br>Tagoloan, Misamis Oriental</p>
                            <button type="button" class="save-btn secondary-btn" onclick="switchTab('info-section', document.querySelector('.tab-btn'))">Edit in Account Settings</button>
                        </div>
                        <div class="info-card">
                            <h4>Payment Method</h4>
                            <p>Visa ending in 4242<br>Expires 12/27</p>
                            <button type="button" class="save-btn secondary-btn" onclick="alert('Payment method editing is not yet available.')">Update Payment Method</button>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </main>

    <!-- Smart Profile Persistence Handler Script -->
    <script>
        function switchTab(sectionId, btnEl) {
            document.querySelectorAll('.tab-panel').forEach(function (panel) { panel.classList.remove('active'); });
            document.getElementById(sectionId).classList.add('active');

            document.querySelectorAll('.tab-btn').forEach(function (btn) { btn.classList.remove('active'); });
            document.querySelectorAll('.sidebar-link').forEach(function (link) { link.classList.remove('active'); });

            document.querySelectorAll('.tab-bar .tab-btn').forEach(function (btn, i) {
                var order = ['info-section', 'orders-section', 'checkout-section'];
                if (order[i] === sectionId) btn.classList.add('active');
            });
            document.querySelectorAll('.sidebar-menu .sidebar-link').forEach(function (link) {
                if (link.getAttribute('onclick') && link.getAttribute('onclick').indexOf("'" + sectionId + "'") !== -1) {
                    link.classList.add('active');
                }
            });
        }

        // Vanilla JS hover-star rating (mirrors the MUI HoverRating component's
        // hover-preview + label behavior, adapted to this app's existing stack).
        function initStarRating(container) {
            var stars = container.querySelectorAll('.star');
            var wrapper = container.parentElement;
            var labelEl = wrapper.querySelector('.star-rating-label');
            var hiddenInputId = container.getAttribute('data-rating-for');
            var hiddenInput = document.getElementById(hiddenInputId);
            var labels = { 1: 'Bad', 2: 'Poor', 3: 'Average', 4: 'Good', 5: 'Excellent' };
            var selected = 0;

            function render(value) {
                stars.forEach(function (s) {
                    var v = Number(s.getAttribute('data-value'));
                    s.classList.toggle('filled', v <= value);
                });
                labelEl.textContent = value ? (value + ' / 5 \u2014 ' + labels[value]) : 'Select a rating';
            }

            stars.forEach(function (s) {
                s.addEventListener('mouseenter', function () {
                    render(Number(s.getAttribute('data-value')));
                });
                s.addEventListener('click', function () {
                    selected = Number(s.getAttribute('data-value'));
                    if (hiddenInput) hiddenInput.value = selected;
                    render(selected);
                });
            });

            container.addEventListener('mouseleave', function () {
                render(selected);
            });

            render(selected);
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.star-rating').forEach(initStarRating);

            var nameInput = document.getElementById('input-full-name');
            var profileForm = document.getElementById('profile-info-form');
            var sidebarDisplayName = document.querySelector('.profile-card h3');

            var savedName = localStorage.getItem('stefashop_user_name');
            if (savedName && nameInput) {
                nameInput.value = savedName;
                if (sidebarDisplayName) sidebarDisplayName.innerText = savedName;
            }

            if (profileForm) {
                profileForm.addEventListener('submit', function (event) {
                    event.preventDefault();
                    var typedName = nameInput.value;
                    localStorage.setItem('stefashop_user_name', typedName);
                    if (sidebarDisplayName) sidebarDisplayName.innerText = typedName;
                    alert('Profile Updated');
                });
            }

            var reviewForm = document.getElementById('review-form');
            if (reviewForm) {
                reviewForm.addEventListener('submit', function (event) {
                    event.preventDefault();
                    alert('Thank you! Your verified buyer review feedback score has been saved safely.');
                    document.getElementById('review-form-box').innerHTML = '<p style="color: #1E8E5A; font-weight: 600; margin: 0;">\u2713 Review submitted successfully! Thank you for your feedback.</p>';
                });
            }
        });
    </script>
</body>
</html>