<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "staff") {
    header("Location: login.php");
    exit();
}
include 'db.php';

// Fetch soon-to-expire items
$soonItemsResult = $conn->query("SELECT * FROM products WHERE expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry ASC");
$soonCount = $soonItemsResult->num_rows;

// Fetch all products
$itemsResult = $conn->query("SELECT * FROM products ORDER BY item_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Dashboard | Smart Inventory</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
* { box-sizing: border-box; }
body { 
  display: flex; 
  margin: 0; 
  font-family: "Poppins", sans-serif; 
  min-height: 100vh; 
  background: url("images/img3.jpg") no-repeat center center fixed; 
  background-size: cover; 
  overflow: hidden;
}

/* --- Glass Sidebar --- */
.sidebar {
  width: 220px;
  background: rgba(91, 2, 151, 0.35);
  color: #fff;
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  backdrop-filter: blur(14px);
  border-right: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}
.sidebar img {
  max-width: 140px;
  margin-bottom: 20px;
  background: rgba(255,255,255,0.8);
  padding: 10px;
  border-radius: 10px;
}
.sidebar h2 {
  margin-bottom: 15px;
  font-weight: 600;
  letter-spacing: 1px;
}
.sidebar ul {
  list-style: none;
  padding: 0;
  width: 100%;
}
.sidebar ul li {
  margin: 12px 0;
}
.sidebar ul li a {
  color: #fff;
  text-decoration: none;
  padding: 10px;
  display: block;
  border-radius: 8px;
  transition: all .3s ease;
}
.sidebar ul li a:hover {
  background: rgba(255,255,255,0.2);
  transform: translateX(5px);
}

/* --- Main Area --- */
.main {
  flex: 1;
  padding: 20px;
  overflow-y: auto;
  backdrop-filter: blur(4px);
  background: rgba(255,255,255,0.25);
}
.main h1 {
  color: #5b0297;
  background: rgba(255,255,255,0.7);
  padding: 10px 20px;
  border-radius: 12px;
  display: inline-block;
  box-shadow: 0 4px 12px rgba(0,0,0,.2);
}

/* --- Notification Bell --- */
.notification-bell {
  position: absolute;
  top: 20px;
  right: 30px;
  cursor: pointer;
  font-size: 24px;
  color: #5b0297;
}
.notification-bell .badge {
  position: absolute;
  top: -8px;
  right: -10px;
  background: red;
  color: #fff;
  border-radius: 50%;
  padding: 3px 7px;
  font-size: 12px;
}
.notification-dropdown {
  display: none;
  position: absolute;
  top: 56px;
  right: 20px;
  background: rgba(255,255,255,0.9);
  backdrop-filter: blur(12px);
  width: 320px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,.3);
  z-index: 100;
  max-height: 360px;
  overflow-y: auto;
}
.notification-dropdown h3 {
  margin: 0;
  padding: 10px;
  background: #5b0297;
  color: #fff;
  border-radius: 10px 10px 0 0;
  font-size: 16px;
}
.notification-dropdown ul {
  list-style: none;
  margin: 0;
  padding: 0;
}
.notification-dropdown ul li {
  padding: 10px;
  border-bottom: 1px solid #eee;
  font-size: 14px;
  cursor: pointer;
}
.notification-dropdown ul li:hover {
  background: rgba(91,2,151,0.1);
}

/* --- Cards --- */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
  margin: 20px 0;
}
.card {
  background: rgba(255,255,255,0.35);
  backdrop-filter: blur(10px);
  padding: 15px;
  border-radius: 15px;
  text-align: center;
  border: 1px solid rgba(255,255,255,0.3);
  box-shadow: 0 8px 20px rgba(0,0,0,.15);
  cursor: pointer;
  transition: transform .2s;
}
.card:hover {
  transform: translateY(-4px);
}
.card h3 {
  color: #5b0297;
  margin-bottom: 10px;
}

/* --- Actions & Filters --- */
.actions {
  margin: 20px 0;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 10px;
  align-items: center;
}
.actions input {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  width: 220px;
}

/* 💜 Purple Buttons with Glow */
button,
.actions button,
.update-btn,
.modal-content button {
  background: linear-gradient(135deg, #7b4cde, #9d70ff);
  color: #fff;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  padding: 10px 16px;
  font-weight: 500;
  box-shadow: 0 0 10px rgba(123, 76, 222, 0.5);
  transition: all 0.3s ease;
}
button:hover,
.actions button:hover,
.update-btn:hover,
.modal-content button:hover {
  background: linear-gradient(135deg, #8c5eff, #b18aff);
  box-shadow: 0 0 15px rgba(123, 76, 222, 0.8);
  transform: translateY(-2px);
}

/* --- Table --- */
.table-container {
  background: rgba(255,255,255,0.6);
  backdrop-filter: blur(10px);
  padding: 0;
  border-radius: 12px;
  margin-bottom: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,.12);
  max-height: 420px;
  overflow-y: auto;
}
table {
  width: 100%;
  border-collapse: collapse;
}
thead th {
  padding: 10px;
  background: #5b0297;
  color: #fff;
  position: sticky;
  top: 0;
  z-index: 2;
  text-align: left;
}
tbody td {
  padding: 10px;
  border-bottom: 1px solid #e6e6e6;
}

/* --- Modal --- */
.modal {
  display: none;
  position: fixed;
  top:0; left:0;
  width:100%; height:100%;
  background: rgba(0,0,0,0.5);
  justify-content:center;
  align-items:center;
  z-index:9999;
}
.modal-content {
  background: rgba(255,255,255,0.95);
  padding:20px;
  border-radius:12px;
  width:380px;
  backdrop-filter: blur(12px);
  box-shadow: 0 6px 18px rgba(0,0,0,.2);
}
.modal-content h2 {
  margin-top:0;
  color:#5b0297;
}
.modal-content input {
  width:90%;
  padding:10px;
  margin:8px 0;
  border-radius:6px;
  border:1px solid #ccc;
}
.modal-content button.cancel {
  background:#ccc !important;
  color:#000 !important;
  box-shadow:none;
  transition:none;
}
.modal-content button.cancel:hover {
  background:#bbb !important;
  transform:none;
}

@media (max-width: 700px) {
  .sidebar { display: none; }
  body { flex-direction: column; }
}
</style>

</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <img src="images/logo.png" alt="Logo">
    <h2>Staff Panel</h2>
    <ul>
      <li><a href="staff_dashboard.php">🏠 Dashboard</a></li>
      <li><a href="logout.php" style="color:#ffb6c1;font-weight:600;">🚪 Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main">
    <div class="notification-bell" id="notifBell">🔔
      <?php if ($soonCount > 0): ?>
        <span class="badge"><?php echo $soonCount; ?></span>
      <?php endif; ?>
    </div>

    <div class="notification-dropdown" id="notificationDropdown">
      <h3>Soon to Expire</h3>
      <ul>
        <?php if ($soonCount > 0): ?>
          <?php while ($r = $soonItemsResult->fetch_assoc()): ?>
            <li onclick="highlightProduct('row-<?php echo $r['id']; ?>')">
              <strong><?php echo strtoupper(htmlspecialchars($r['item_name'])); ?></strong> — 
              Expires on <?php echo htmlspecialchars($r['expiry']); ?>
            </li>
          <?php endwhile; ?>
        <?php else: ?>
          <li>No soon-to-expire items</li>
        <?php endif; ?>
      </ul>
    </div>

    <h1>Welcome, <?php echo strtoupper($_SESSION["username"]); ?> 👋</h1>

    <div class="cards">
      <div class="card clickable" data-type="all">
        <h3>Total Products</h3>
        <p><?php echo $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total']; ?></p>
      </div>
      <div class="card clickable" data-type="low">
        <h3>Low Stock</h3>
        <p><?php echo $conn->query("SELECT COUNT(*) AS total FROM products WHERE stock < 10")->fetch_assoc()['total']; ?> ITEMS</p>
      </div>
      <div class="card clickable" data-type="soon">
        <h3>Soon to Expire</h3>
        <p><?php echo $soonCount; ?> ITEMS</p>
      </div>
    </div>

    <div class="actions">
      <input type="text" id="search" placeholder="Search products...">
      <button onclick="openAddModal()">Add Product</button>
    </div>

    <div class="table-container" id="inventoryContainer">
      <table id="inventoryTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>ITEM</th>
            <th>CATEGORY</th>
            <th>STOCK</th>
            <th>EXPIRY</th>
            <th>ACTIONS</th>
          </tr>
        </thead>
        <tbody id="inventoryBody">
          <?php
          if ($itemsResult->num_rows > 0) {
            while ($row = $itemsResult->fetch_assoc()) {
              echo "<tr id='row-{$row['id']}'>
                      <td>{$row['id']}</td>
                      <td>" . strtoupper(htmlspecialchars($row['item_name'])) . "</td>
                      <td>" . strtoupper(htmlspecialchars($row['category'])) . "</td>
                      <td>{$row['stock']}</td>
                      <td>{$row['expiry']}</td>
                      <td><button class='update-btn' onclick=\"openUpdateModal({$row['id']}, '{$row['item_name']}', '{$row['category']}', {$row['stock']}, '{$row['expiry']}')\">Update</button></td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='6'>NO PRODUCTS FOUND</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Product Modal -->
  <div class="modal" id="productModal">
    <div class="modal-content">
      <h2 id="modalTitle">Add Product</h2>
      <form id="productForm">
        <input type="hidden" name="id" id="productId">
    <input type="text" name="itemName" id="itemName" placeholder="Item name" required>
<input type="text" name="category" id="category" placeholder="Category" required>
<input type="number" name="stock" id="stock" placeholder="Stock" required>
<input type="date" name="expiry" id="expiry" required>
        <button type="submit" id="submitBtn">Save</button>
        <button type="button" onclick="closeModal()" style="background:#ccc;color:#000;">Cancel</button>
      </form>
    </div>
  </div>

<script>
const bell = document.getElementById('notifBell');
const dropdown = document.getElementById('notificationDropdown');
bell.addEventListener('click', e => {
  e.stopPropagation();
  dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});
document.addEventListener('click', e => {
  if (!dropdown.contains(e.target) && !bell.contains(e.target)) dropdown.style.display = 'none';
});

function highlightProduct(rowId) {
  const row = document.getElementById(rowId);
  if (row) {
    row.scrollIntoView({ behavior: 'smooth', block: 'center' });
    row.style.background = '#fff066';
    setTimeout(() => row.style.background = '', 2000);
  }
}

function openAddModal() {
  document.getElementById('modalTitle').innerText = 'Add Product';
  document.getElementById('submitBtn').innerText = 'Save';
  document.getElementById('productForm').reset();
  document.getElementById('productId').value = '';
  document.getElementById('productModal').style.display = 'flex';
}
function openUpdateModal(id, item, cat, stock, expiry) {
  document.getElementById('modalTitle').innerText = 'Update Product';
  document.getElementById('submitBtn').innerText = 'Update';
  document.getElementById('productId').value = id;
  document.getElementById('itemName').value = item;
  document.getElementById('category').value = cat;
  document.getElementById('stock').value = stock;
  document.getElementById('expiry').value = expiry;
  document.getElementById('productModal').style.display = 'flex';
}
function closeModal() {
  document.getElementById('productModal').style.display = 'none';
}

document.getElementById('productForm').addEventListener('submit', e => {
  e.preventDefault();
  const id = document.getElementById('productId').value.trim();
  const fd = new FormData(e.target);
  // Use add_products.php for new items, update_product.php for existing ones
fetch(id ? 'update_product.php' : 'add_products.php', {
  method: 'POST',
  body: fd
})
.then(res => res.text())
.then(data => {
  console.log('Server Response:', data);
  if (data.trim() === 'success') {
    alert('✅ Product added successfully!');
    closeModal();
    location.reload();
  } else {
    alert('⚠️ ' + data);
  }
})
.catch(err => alert('❌ Network Error: ' + err)); 

});

document.getElementById('search').addEventListener('keyup', function(){
  const val = this.value.toLowerCase();
  document.querySelectorAll('#inventoryBody tr').forEach(r => {
    r.style.display = r.innerText.toLowerCase().includes(val) ? '' : 'none';
  });
});

</script>
</body>
</html>
<?php $conn->close(); ?>
