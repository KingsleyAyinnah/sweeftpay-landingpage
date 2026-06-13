<section style="padding: 80px 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">
            <div>
                <a href="index.php?page=services" style="color: var(--primary); display: flex; align-items: center; gap: 8px; margin-bottom: 24px; font-weight: 500;">
                    ← Back to Services
                </a>
                <h1 style="font-size: 48px; margin-bottom: 24px;">Pay Bills with Ease</h1>
                <p style="color: var(--text-muted); font-size: 18px; margin-bottom: 32px;">Fast, secure, and reliable bill payments for your home and business utilities.</p>
                
                <div style="display: flex; gap: 20px; margin-bottom: 40px;">
                    <div style="flex: 1; padding: 24px; border-radius: 16px; border: 1px solid var(--border); text-align: center;">
                        <img src="assets/icons/electricity.png" alt="" width="32" style="margin-bottom: 12px;">
                        <h4 style="margin-bottom: 8px;">Electricity</h4>
                        <p style="font-size: 13px; color: var(--text-muted);">Prepaid & Postpaid</p>
                    </div>
                    <div style="flex: 1; padding: 24px; border-radius: 16px; border: 1px solid var(--border); text-align: center;">
                        <img src="assets/icons/tv.png" alt="" width="32" style="margin-bottom: 12px;">
                        <h4 style="margin-bottom: 8px;">TV/Cable</h4>
                        <p style="font-size: 13px; color: var(--text-muted);">DSTV, GOTV, Startimes</p>
                    </div>
                </div>
            </div>

            <div style="background: var(--white); padding: 40px; border-radius: 24px; border: 1px solid var(--border); box-shadow: var(--shadow-lg);">
                <form action="#" method="POST">
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Bill Category</label>
                        <select id="bill_type" style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border); background: var(--bg-light);">
                            <option value="electricity">Electricity Bill</option>
                            <option value="tv">TV Subscription</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Provider</label>
                        <select style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border); background: var(--bg-light);">
                            <option>Select Provider</option>
                            <option>IKEDC (Ikeja Electric)</option>
                            <option>EKEDC (Eko Electric)</option>
                            <option>AEDC (Abuja Electric)</option>
                            <option>DSTV</option>
                            <option>GOTV</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Meter/IUC Number</label>
                        <input type="text" placeholder="Enter Account/Meter Number" style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border);">
                    </div>
                    <div style="margin-bottom: 32px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Amount</label>
                        <input type="number" placeholder="Enter Amount" style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border);">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">Proceed to Payment</button>
                </form>
            </div>
        </div>
    </div>
</section>
