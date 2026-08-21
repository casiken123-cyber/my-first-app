<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StefaShop - Shopping Bag Summary</title>
    <style>
        body { background-color: #f0fdf4; font-family: system-ui, -apple-system, sans-serif; color: #0f172a; margin: 0; }
        nav { background: white; border-bottom: 1px solid #e2e8f0; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 22px; font-weight: 800; color: #0f172a; text-decoration: none; }
        .logo-dark { color: #10b981; }
        
        main { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        h1 { font-size: 24px; font-weight: 800; margin-bottom: 24px; }
        
        .cart-wrapper { display: grid; grid-template-columns: 1fr 340px; gap: 32px; }
        .cart-items-panel { background: white; border: 1px solid #e2e8f0; border-radius: 24px; padding: 16px 32px; }
        
        .item-row { display: flex; align-items: center; justify-content: space-between; padding: 24px 0; border-bottom: 1px solid #f1f5f9; }
        .item-row:last-child { border-bottom: none; }
        .item-details { display: flex; align-items: center; gap: 16px; width: 40%; }
        .item-thumb { width: 70px; height: 70px; background: #f1f5f9; border-radius: 12px; overflow: hidden; }
        .item-name { font-size: 15px; font-weight: 700; margin: 0; }
        .item-cat { font-size: 12px; color: #64748b; margin-top: 2px; }
        
        .qty-box { display: flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #f8fafc; }
        .qty-btn { background: none; border: none; width: 32px; height: 32px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .qty-btn:hover { background: #e2e8f0; }
        .qty-val { width: 32px; text-align: center; font-size: 14px; font-weight: 600; }
        .item-price { font-size: 16px; font-weight: 800; width: 100px; text-align: right; }
        
        .checkout-side { background: white; border: 1px solid #e2e8f0; border-radius: 24px; padding: 32px; height: fit-content; }
        .total-box { display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; margin-bottom: 20px; }
        .checkout-btn { background: #0f172a; color: white; display: block; text-decoration: none; text-align: center; width: 100%; padding: 14px 0; border-radius: 12px; font-size: 14px; font-weight: 600; }
        .checkout-btn:hover { background: #1e293b; }
    </style>
</head>
<body>

    <nav>
        <a href="/shop" class="logo">STEFA<span class="logo-dark">SHOP</span></a>
        <div class="nav-links">
            <a href="/shop" style="text-decoration: none; color: #64748b; font-size: 14px; font-weight: 500;">← Back to Catalog</a>
        </div>
    </nav>

    <main>
        <h1>Your Shopping Bag Summary</h1>
        
        <div class="cart-wrapper">
            <!-- Left Panel: Automated Dynamic Items Container -->
            <div class="cart-items-panel" id="cart-list-container">
                <!-- JavaScript handles item boxes injection here -->
            </div>

            <!-- Right Panel: Dynamic Subtotal Sidebar Summaries -->
            <div class="checkout-side">
                <div class="total-box">
                    <span style="color: #64748b; font-weight: 500;">Cart Subtotal:</span>
                    <span style="font-size: 18px; font-weight: 800;" id="cart-grand-total">$0.00</span>
                </div>
                <a href="/checkout" class="checkout-btn">Proceed to Shipping Info →</a>
            </div>
        </div>
    </main>

    <!-- Dynamic Cart Inventory Display Processor Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const listContainer = document.getElementById("cart-list-container");
            const totalDisplay = document.getElementById("cart-grand-total");
            
            // Fetch selected choices inside laptop background storage memory
            let cartItems = JSON.parse(localStorage.getItem("stefashop_cart")) || [];

            if (cartItems.length === 0) {
                listContainer.innerHTML = `<p style="color: #64748b; text-align: center; padding: 40px 0;">Your shopping cart bag is currently empty.</p>`;
                totalDisplay.innerText = "$0.00";
                return;
            }

            let htmlContent = "";
            let runningSumTotal = 0;

            // Loop items and build custom rows
            cartItems.forEach((item, index) => {
                runningSumTotal += item.price;
                htmlContent += `
                    <div class="item-row">
                        <div class="item-details">
                            <div class="item-thumb">
                                <img src="${item.image}" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                            <div>
                                <p class="item-name">${item.name}</p>
                                <p class="item-cat">Category: ${item.category}</p>
                            </div>
                        </div>
                        <div class="qty-box">
                            <button class="qty-btn" onclick="alert('Quantity minimized')">-</button>
                            <span class="qty-val">${item.quantity}</span>
                            <button class="qty-btn" onclick="alert('Quantity updated')">+</button>
                        </div>
                        <div class="item-price">$${item.price.toFixed(2)}</div>
                    </div>
                `;
            });

            // Deliver dynamic summaries output cards structures
            listContainer.innerHTML = htmlContent;
            totalDisplay.innerText = "$" + runningSumTotal.toFixed(2);
        });
    </script>

</body>
</html>
