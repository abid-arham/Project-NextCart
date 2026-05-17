<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Analytics</title>
    <link rel="stylesheet" href="/git/Project-NextCart/public/css/seller.css">
</head>
<body>

<h2>Sales Analytics</h2>
<a href="/git/Project-NextCart/seller/views/dashboard.php">Dashboard</a>

<div style="margin: 15px 0;">
    <label>From:</label>
    <input type="date" id="start_date" value="<?= date('Y-m-01') ?>">
    <label>To:</label>
    <input type="date" id="end_date" value="<?= date('Y-m-d') ?>">
    <button onclick="loadAnalytics()">Load</button>
</div>

<div id="loading" style="display: none; color: gray;">Loading...</div>

<div id="summary" style="display: flex; gap: 20px; margin: 15px 0;">
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; min-width: 150px;">
        <div style="font-size: 13px; color: gray;">Total Revenue</div>
        <div id="revenue" style="font-size: 24px; font-weight: bold;">৳0.00</div>
    </div>
    <div style="border: 1px solid #ccc; padding: 15px; border-radius: 5px; min-width: 150px;">
        <div style="font-size: 13px; color: gray;">Total Orders</div>
        <div id="total_orders" style="font-size: 24px; font-weight: bold;">0</div>
    </div>
</div>

<h3>Top Products</h3>
<table border="1" cellpadding="8" id="top_products_table">
    <thead>
        <tr>
            <th>Product</th>
            <th>Units Sold</th>
            <th>Revenue</th>
        </tr>
    </thead>
    <tbody id="top_products_body">
        <tr><td colspan="3">Select a date range and click Load.</td></tr>
    </tbody>
</table>

<h3>Daily Order Volume</h3>
<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Date</th>
            <th>Orders</th>
        </tr>
    </thead>
    <tbody id="daily_orders_body">
        <tr><td colspan="2">Select a date range and click Load.</td></tr>
    </tbody>
</table>

<script>
function loadAnalytics() {
    const start = document.getElementById('start_date').value;
    const end   = document.getElementById('end_date').value;

    if (!start || !end) {
        alert('Please select both dates.');
        return;
    }

    document.getElementById('loading').style.display = 'block';

    fetch(`/git/Project-NextCart/seller/api/analytics.php?start=${start}&end=${end}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('loading').style.display = 'none';

            document.getElementById('revenue').textContent      = '৳' + data.revenue;
            document.getElementById('total_orders').textContent = data.total_orders;

            // Top products
            const tbody = document.getElementById('top_products_body');
            tbody.innerHTML = '';
            if (data.top_products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="3">No data found.</td></tr>';
            } else {
                data.top_products.forEach(p => {
                    tbody.innerHTML += `<tr>
                        <td>${p.name}</td>
                        <td>${p.total_sold}</td>
                        <td>৳${parseFloat(p.total_revenue).toFixed(2)}</td>
                    </tr>`;
                });
            }

            // Daily orders
            const daily = document.getElementById('daily_orders_body');
            daily.innerHTML = '';
            if (data.daily_orders.length === 0) {
                daily.innerHTML = '<tr><td colspan="2">No data found.</td></tr>';
            } else {
                data.daily_orders.forEach(d => {
                    daily.innerHTML += `<tr>
                        <td>${d.date}</td>
                        <td>${d.orders}</td>
                    </tr>`;
                });
            }
        })
        .catch(error => {
            document.getElementById('loading').style.display = 'none';
            alert('Error loading data. Please try again.');
        });
}

// Auto load on page open
window.onload = loadAnalytics;
</script>

</body>
</html>