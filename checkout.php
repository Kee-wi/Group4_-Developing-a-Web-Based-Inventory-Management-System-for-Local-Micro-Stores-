<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout</title>
  <style>
    :root{
      --accent:#8ccb3a;
      --muted:#9aa0a6;
      --danger:#e04b4b;
      --card-bg:#fff;
      --page-bg:#f6f7f8;
      --shadow: 0 6px 18px rgba(17,24,39,0.06);
      --rounded:12px;
    }
    body{
      margin:0;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background:var(--page-bg);
      color:#222;
      -webkit-font-smoothing:antialiased;
    }
    .wrap{
      max-width:1100px;
      margin:28px auto;
      display:grid;
      grid-template-columns: 1fr 380px;
      gap:28px;
      padding:18px;
    }

    /* Left column: items */
    .items-card{
      background:var(--card-bg);
      border-radius:var(--rounded);
      padding:22px 22px;
      box-shadow:var(--shadow);
      min-height:380px;
    }
    .items-card h3{ text-align:center; margin:2px 0 14px; font-weight:600;}
    .item{
      display:flex;
      gap:14px;
      align-items:center;
      padding:12px 0;
      border-bottom:1px solid #eee;
    }
    .item:last-child{ border-bottom:0; }
    .thumb{
      width:56px;height:56px;border-radius:8px;background:#f2f4f6;border:1px dashed #e6e9eb;display:flex;align-items:center;justify-content:center;color:#9aa0a6;font-size:12px;
    }
    .meta{flex:1}
    .meta .title{font-weight:600}
    .meta .qty{color:var(--muted);font-size:13px;margin-top:6px}
    .price-wrap{ text-align:right; min-width:110px}
    .price{ color:#1b6f37; font-weight:700}
    .remove{ background:var(--danger); color:#fff; border-radius:16px; padding:6px 10px; border:none; cursor:pointer; font-size:13px }

    .items-bottom{
      margin-top:18px;
      padding-top:10px;
      border-top:1px solid #e8eaec;
      display:flex;
      justify-content:space-between;
      align-items:center;
      font-weight:700;
      font-size:18px;
    }

    /* Right column: payment card */
    .payment-card{
      background:var(--card-bg);
      border-radius:var(--rounded);
      padding:20px;
      box-shadow:var(--shadow);
      height:100%;
      display:flex;
      flex-direction:column;
      justify-content:flex-start;
      gap:10px;
    }
    .payment-card h4{ text-align:center; margin:4px 0 12px; font-weight:600}
    .input-row{
      display:flex; align-items:center; gap:8px;
      padding:10px; border-radius:8px; border:1px solid #eee;
      background:#fbfcfd;
    }
    .input-row input{
      border:0; outline:0; font-size:14px; flex:1; background:transparent;
    }
    .label-muted{ color:var(--muted); font-size:13px; margin-top:6px}
    .totals{ display:flex; flex-direction:column; gap:8px; margin-top:6px; }
    .totals .row{ display:flex; justify-content:space-between; align-items:center; font-size:16px;}
    .totals .row.small{ font-size:13px; color:var(--muted); }
    .totals .total-amt{ font-weight:800; font-size:18px; }

    .actions{ margin-top:18px; display:flex; gap:12px; }
    .btn{
      flex:1;
      padding:12px 14px;
      border-radius:26px;
      border:0;
      cursor:pointer;
      font-weight:700;
    }
    .btn.go{ background:var(--accent); color:#fff; }
    .btn.checkout{ background:#d6d8da; color:#fff; cursor:default; }

    .btn.checkout.enabled{ background:#9aa0a6; cursor:pointer; }

    /* responsive */
    @media (max-width:980px){
      .wrap{ grid-template-columns: 1fr; padding:12px;}
      .payment-card{ order:2; }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="items-card">
      <h3>Items to be sold</h3>

      <div id="itemsList">
        <!-- Items will be loaded dynamically -->
      </div>

      <div class="items-bottom">
        <div>Total</div>
        <div id="leftTotal">₱0</div>
      </div>
    </div>

    <div class="payment-card">
      <h4>Customer's Payment</h4>
      <div class="input-row">
        <input id="cashInput" type="number" min="0" step="0.01" placeholder="[input amount]" oninput="onPaymentInput()" />
      </div>

      <div class="totals">
        <div class="row small"><div>Total</div><div id="totalDisplay">₱0</div></div>
        <div class="row"><div style="font-weight:700">Change</div><div id="changeDisplay" style="font-weight:800">₱0</div></div>
      </div>

      <div class="actions">
        <button class="btn go" onclick="goBack()">Go back</button>
        <button id="checkoutBtn" class="btn checkout" disabled>Checkout</button>
      </div>
    </div>
  </div>

  <script>
    let cart = [];

    function loadCart() {
      const stored = localStorage.getItem('pos_cart_v1');
      cart = stored ? JSON.parse(stored) : [];
      renderCart();
    }

    function renderCart() {
      const itemsList = document.getElementById('itemsList');
      itemsList.innerHTML = '';
      let total = 0;

      cart.forEach(item => {
        const itemTotal = item.quantity * item.price;
        total += itemTotal;

        const itemEl = document.createElement('div');
        itemEl.className = 'item';
        itemEl.setAttribute('data-price', itemTotal);
        itemEl.innerHTML = `
          <div class="thumb">${item.image ? `<img src="${item.image}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">` : 'No image'}</div>
          <div class="meta">
            <div class="title">${item.name}</div>
            <div class="qty">Quantity: ${item.quantity} · <span style="color:#1b6f37;font-weight:700">₱${item.price} each</span></div>
          </div>
          <div class="price-wrap">
            <div class="price">₱${itemTotal.toFixed(2)}</div>
            <button class="remove" onclick="removeItem(${item.id})">Remove</button>
          </div>
        `;
        itemsList.appendChild(itemEl);
      });

      document.getElementById('leftTotal').textContent = '₱' + total.toFixed(2);
      document.getElementById('totalDisplay').textContent = '₱' + total.toFixed(2);
      onPaymentInput();
    }

    function removeItem(id) {
      cart = cart.filter(item => item.id !== id);
      localStorage.setItem('pos_cart_v1', JSON.stringify(cart));
      renderCart();
    }

    function onPaymentInput(){
      const cash = Number(document.getElementById('cashInput').value || 0);
      const total = cart.reduce((sum, item) => sum + (item.quantity * item.price), 0);
      const change = Math.max(0, (cash - total));
      document.getElementById('changeDisplay').textContent = '₱' + change.toFixed(2);
      const btn = document.getElementById('checkoutBtn');
      if (cash >= total && total > 0){
        btn.disabled = false;
        btn.classList.add('enabled');
        btn.textContent = 'Checkout';
      } else {
        btn.disabled = true;
        btn.classList.remove('enabled');
      }
    }

    function goBack(){
      window.history.back();
    }

    document.getElementById('checkoutBtn').addEventListener('click', async function(){
      if(this.disabled) return;

      const total = cart.reduce((sum, item) => sum + (item.quantity * item.price), 0);
      const payment = Number(document.getElementById('cashInput').value);
      const change = Math.max(0, (payment - total));

      const items = cart.map(item => ({
        id: item.id,
        quantity: item.quantity,
        price: item.price
      }));

      try {
        const response = await fetch('transactions_crud.php?action=create', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({
            total: total,
            payment: payment,
            change: change,
            items: JSON.stringify(items)
          })
        });

        const result = await response.json();
        if (result.success) {
          // Clear cart
          cart = [];
          localStorage.removeItem('pos_cart_v1');
          // Open receipt in new tab
          window.open('generate_receipt.php?transaction_id=' + result.transaction_id, '_blank');
          // Redirect current tab to landing page
          window.location.href = 'checkout.php';
        } else {
          alert('Checkout failed: ' + result.message);
        }
      } catch (error) {
        alert('Error during checkout: ' + error.message);
      }
    });

    // init
    loadCart();
  </script>
</body>
</html>
