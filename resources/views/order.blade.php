<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StefaShop - Checkout Fulfillment</title>
    <style>
        body { background-color: #f0fdf4; font-family: system-ui, -apple-system, sans-serif; color: #0f172a; margin: 0; }
        nav { background: white; border-bottom: 1px solid #e2e8f0; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 22px; font-weight: 800; color: #0f172a; text-decoration: none; }
        .logo-dark { color: #10b981; }
        
        main { max-width: 1100px; margin: 40px auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 380px; gap: 32px; }
        .checkout-block { background: white; border: 1px solid #e2e8f0; border-radius: 24px; padding: 32px; margin-bottom: 24px; }
        h2 { font-size: 18px; font-weight: 800; margin: 0 0 20px 0; display: flex; align-items: center; gap: 10px; }
        .step-num { background: #10b981; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; }
        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        label { font-size: 13px; font-weight: 600; color: #475569; }
        input, select { padding: 12px 16px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 14px; outline: none; background: #f8fafc; }
        input:focus, select:focus { border-color: #10b981; background: white; }
        
        /* Payment Selection Options */
        .pay-options { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .pay-card { border: 2px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; gap: 12px; cursor: pointer; font-weight: 600; font-size: 14px; }
        .pay-card input { margin: 0; }
        .pay-card.active { border-color: #10b981; background: #f0fdf4; }

        /* Sidebar Summary Panel */
        .summary-sidebar { background: white; border: 1px solid #e2e8f0; border-radius: 24px; padding: 32px; height: fit-content; position: sticky; top: 20px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 14px; color: #64748b; margin-bottom: 12px; }
        .total-row { display: flex; justify-content: space-between; font-size: 18px; font-weight: 800; color: #0f172a; border-top: 1px dashed #e2e8f0; padding-top: 16px; margin-top: 16px; }
        .place-order-btn { background: #10b981; color: white; width: 100%; border: none; padding: 16px; border-radius: 12px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 20px; transition: background 0.2s; }
        .place-order-btn:hover { background: #059669; }
    </style>
</head>
<body>

    <nav>
        <a href="/shop" class="logo">STEFA<span class="logo-dark">SHOP</span></a>
        <div style="font-size: 14px; color: #64748b; font-weight: 500;">Secure Checkout Gateway</div>
    </nav>

    <main>
        <!-- Left Side: Shipping Form & Billing Details -->
        <section>
            <!-- Step 1: Shipping Address -->
            <div class="checkout-block">
                <h2><span class="step-num">1</span> Shipping Information</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label>Recipient Full Name</label>
                        <input type="text" placeholder="Stefan Dev" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Phone Number</label>
                        <input type="text" placeholder="+63 917 123 4567" required>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 16px;">
                    <label>Street Address / Apartment / Suite</label>
                    <input type="text" placeholder="123 Emerald Street, Barangay Center" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>City / Municipality</label>
                        <input type="text" placeholder="Tagoloan" required>
                    </div>
                    <div class="form-group">
                        <label>Postal Zip Code</label>
                        <input type="text" placeholder="9001" required>
                    </div>
                </div>
            </div>

            <!-- Step 2: Payment Collection -->
            <div class="checkout-block">
                <h2><span class="step-num">2</span> Payment Method Selection</h2>
                <div class="pay-options">
                    <label class="pay-card active">
                        <input type="radio" name="payment" checked>
                        <span>Cash on Delivery (COD)</span>
                    </label>
                    <label class="pay-card">
                        <input type="radio" name="payment">
                        <span>Credit / Debit Card</span>
                    </label>
                </div>
            </div>
        </section>

        <!-- Right Side: Order Summary Calculation -->
        <aside class="summary-sidebar">
            <h3 style="margin: 0 0 20px 0; font-size: 16px; font-weight: 800;">Order Summary</h3>
            <div class="summary-row">
                <span>Items Subtotal</span>
                <span style="font-weight: 600; color: #0f172a;">$120.00</span>
            </div>
            <div class="summary-row">
                <span>Estimated Shipping Cost</span>
                <span style="color: #10b981; font-weight: 600;">FREE</span>
            </div>
            <div class="summary-row">
                <span>Tax Calculation</span>
                <span style="font-weight: 600; color: #0f172a;">$0.00</span>
            </div>
            
            <div class="total-row">
                <span>Total Amount Due</span>
                <span>$120.00</span>
            </div>

            <button class="place-order-btn" onclick="alert('Order successfully processed! Generated Unique Transaction Receipt ID: #STF-82941. Estimated delivery window: 3-5 business days.'); window.location.href='/shop';">
                Submit & Authorize Order
            </button>
        </aside>
    </main>

</body>
</html>
