<section style="padding: 80px 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">
            <div>
                <a href="index.php?page=services" style="color: var(--primary); display: flex; align-items: center; gap: 8px; margin-bottom: 24px; font-weight: 500;">
                    ← Back to Services
                </a>
                <h1 style="font-size: 48px; margin-bottom: 24px;">Swap & Exchange</h1>
                <p style="color: var(--text-muted); font-size: 18px; margin-bottom: 32px;">Securely swap your digital assets and funds to Naira at competitive rates.</p>
                
                <div style="background: var(--bg-light); padding: 30px; border-radius: 20px; border-left: 4px solid var(--primary);">
                    <h4 style="margin-bottom: 12px;">Current Rates</h4>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 15px;">
                        <span>PayPal (Withdrawal)</span>
                        <span style="font-weight: 600;">₦1,450/$</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 15px;">
                        <span>iTunes Gift Card</span>
                        <span style="font-weight: 600;">₦1,200/$</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 15px;">
                        <span>Steam Gift Card</span>
                        <span style="font-weight: 600;">₦1,250/$</span>
                    </div>
                </div>
            </div>

            <div style="background: var(--white); padding: 40px; border-radius: 24px; border: 1px solid var(--border); box-shadow: var(--shadow-lg);">
                <form action="#" method="POST">
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">What are you swapping?</label>
                        <select style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border); background: var(--bg-light);">
                            <option>Select Asset</option>
                            <option>PayPal Funds</option>
                            <option>iTunes Gift Card</option>
                            <option>Amazon Gift Card</option>
                            <option>Steam Gift Card</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Amount ($)</label>
                        <input type="number" placeholder="Enter Amount in USD" style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border);">
                    </div>
                    <div style="background: var(--primary-light); padding: 20px; border-radius: 12px; margin-bottom: 32px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 14px; color: var(--primary);">You Receive:</span>
                            <span style="font-size: 24px; font-weight: 700; color: var(--primary);">₦0.00</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">Initiate Swap</button>
                </form>
            </div>
        </div>
    </div>
</section>
