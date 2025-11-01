<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
  header("Location: login.php");
  exit();
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stock Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: url('images/img3.jpg') no-repeat center center fixed;
  background-size: cover;
  color: #fff;
}
.main-content {
  margin-left: 8px;
  transition: margin-left 0.3s ease;
  padding: 30px;
      backdrop-filter: blur(5px);
}
.sidebar:hover ~ .main-content { margin-left: 240px; }

.glass-card {
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  box-shadow: 0 4px 30px rgba(0,0,0,0.1);
  padding: 25px;
  color: #fff;
  margin-bottom: 25px;
}
.table-container { overflow-x: auto; border-radius: 15px; }

table {
  width: 100%;
  border-collapse: collapse;
  background: rgba(255,255,255,0.1);
}
th, td {
  padding: 12px;
  border-bottom: 1px solid rgba(255,255,255,0.2);
  color: #fff;
}
th {
  background: rgba(91,2,151,0.4);
  text-align: left;
}
.btn {
  border: none;
  padding: 8px 12px;
  border-radius: 6px;
  cursor: pointer;
  color: white;
  font-weight: 500;
}
.btn-add { background: #aa00ffff; margin-bottom: 15px; }
.btn-update { background: #5b0297; }
.btn-delete { background: #ff4d4d; }

.modal {
  display: none;
  position: fixed;
  z-index: 100;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  justify-content: center;
  align-items: center;
}
.modal-content {
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(20px);
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  animation: fadeInUp 0.3s ease;
  color: #fff;
}
@keyframes fadeInUp { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }

.modal-content input, .modal-content select {
  width: 100%; padding: 10px;
  margin-bottom: 12px;
  border: none;
  border-radius: 8px;
  background: rgba(255,255,255,0.3);
  color: #000;
}
.modal-content button {
  background: #5b0297;
  color: white;
  border: none;
  padding: 10px;
  width: 100%;
  border-radius: 8px;
  cursor: pointer;
}
.close-btn { background: #999; margin-top: 10px; }
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
  <h1>📊 Stock Dashboard</h1>

  <div class="glass-card" onclick="openChartModal()" style="cursor:pointer;text-align:center;">
    <h2>View Product Stock Chart</h2>
    <p>Visualize stock levels by product</p>
  </div>

  <div class="glass-card">
    <h2>📦 Inventory List</h2>
    <button class="btn btn-add" onclick="openAddModal()">➕ Add Product</button>
    <input 
      type="text" 
      id="inventorySearch" 
      placeholder="Search inventory (item, category, stock, expiry...)" 
      style="width:100%;padding:10px;margin:10px 0;border-radius:8px;border:none;background:rgba(255,255,255,0.3);color:#000;">

    <div class="table-container">
      <table id="inventoryTableMain">
        <thead>
          <tr><th>Item</th><th>Category</th><th>Stock</th><th>Expiry</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM products ORDER BY item_name ASC");
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $id = (int)$row['id'];
            $item = htmlspecialchars($row['item_name']);
            $cat  = htmlspecialchars($row['category']);
            $stock = (int)$row['stock'];
            $expiry = htmlspecialchars($row['expiry']);
            echo "<tr>
                    <td>{$item}</td>
                    <td>{$cat}</td>
                    <td>{$stock}</td>
                    <td>{$expiry}</td>
                    <td>
                      <button class='btn btn-update' onclick='openUpdateModal($id, \"$item\", \"$cat\", $stock, \"$expiry\")'>Update</button>
                      <a href=\"delete_product.php?id=$id\" class='btn btn-delete' onclick=\"return confirm('Delete this product?');\">Delete</a>
                    </td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='5'>No products available</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addModal">
  <div class="modal-content" style="width:420px;">
    <h2>➕ Add Product</h2>
    <form id="addProductForm">
  <input type="text" name="item" placeholder="Product Name" required>
  <input type="text" name="category" placeholder="Category" required>
  <input type="number" name="quantity" placeholder="Quantity" min="0" required>
  <input type="date" name="expiry">
  <button type="submit">Add Product</button>
</form>

  </div>
</div>

<!-- Update Modal -->
<div class="modal" id="updateModal">
  <div class="modal-content" style="width:420px;">
    <h2>✏️ Update Product</h2>
    <form id="updateForm">
      <input type="hidden" name="id" id="updateId">
      <input type="text" name="itemName" id="updateItem" required>
      <input type="text" name="category" id="updateCategory" required>
      <input type="number" name="stock" id="updateStock" required>
      <input type="date" name="expiry" id="updateExpiry" required>
      <button type="submit">Save Changes</button>
      <button type="button" class="close-btn" onclick="closeUpdateModal()">Cancel</button>
    </form>
  </div>
</div>

<!-- Chart Modal -->
<div class="modal" id="chartModal">
  <div class="modal-content" style="width:90%;max-width:1000px;height:80vh;">
    <h2>📊 Product Stock Overview</h2>
    <canvas id="stockChart" style="width:100%;height:65vh;"></canvas>
    <button onclick="closeChartModal()" class="close-btn">Close</button>
  </div>
</div>

<?php
$chartData = $conn->query("SELECT item_name, stock FROM products ORDER BY item_name ASC");
$itemNames = [];
$stockValues = [];
while ($row = $chartData->fetch_assoc()) {
  $itemNames[] = $row['item_name'];
  $stockValues[] = (int)$row['stock'];
}
$conn->close();
?>

<script>
const labels = <?php echo json_encode($itemNames); ?>;
const data = <?php echo json_encode($stockValues); ?>;
let chartInstance = null;

function openChartModal() {
  document.getElementById('chartModal').style.display = 'flex';
  if (chartInstance) chartInstance.destroy();
  const ctx = document.getElementById('stockChart').getContext('2d');
  chartInstance = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: labels,
      datasets: [{
        label: 'Stock Quantity',
        data: data,
        backgroundColor: data.map(v => v < 10 ? 'rgba(255,77,77,0.85)' : v <= 30 ? 'rgba(255,200,0,0.85)' : 'rgba(0,200,100,0.85)'),
        borderRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: { y: { beginAtZero: true } }
    }
  });
}
function closeChartModal(){ document.getElementById('chartModal').style.display='none'; }

// UPDATE Modal
function openUpdateModal(id, item, category, stock, expiry){
  document.getElementById('updateId').value=id;
  document.getElementById('updateItem').value=item;
  document.getElementById('updateCategory').value=category;
  document.getElementById('updateStock').value=stock;
  document.getElementById('updateExpiry').value=expiry;
  document.getElementById('updateModal').style.display='flex';
}
function closeUpdateModal(){ document.getElementById('updateModal').style.display='none'; }

// ADD Modal
function openAddModal(){ document.getElementById('addModal').style.display='flex'; }
function closeAddModal(){ document.getElementById('addModal').style.display='none'; }

window.onclick = e => { if (e.target.classList.contains('modal')) e.target.style.display='none'; }

// UPDATE PRODUCT
document.getElementById('updateForm').addEventListener('submit', e => {
  e.preventDefault();
  const formData = new FormData(e.target);
  fetch('update_product.php', { method:'POST', body: formData })
  .then(r => r.text()).then(res => {
    if(res.trim()==='success'){ alert('✅ Product updated successfully!'); location.reload(); }
    else alert('❌ Update failed: '+res);
  });
});

// ADD PRODUCT
document.getElementById('addProductForm').addEventListener('submit', e => {
  e.preventDefault();
  const formData = new FormData(e.target);
  fetch('add_products.php', { method:'POST', body: formData })
  .then(r => r.text()).then(res => {
    if(res.trim()==='success'){ alert('✅ Product added successfully!'); location.reload(); }
    else alert('❌ Add failed: '+res);
  });
});

// SEARCH
const searchInput = document.getElementById('inventorySearch');
const tableRows = document.querySelectorAll('#inventoryTableMain tbody tr');
searchInput.addEventListener('input', () => {
  const filter = searchInput.value.trim().toLowerCase();
  tableRows.forEach(row => {
    const rowText = row.textContent.toLowerCase();
    row.style.display = rowText.includes(filter) ? '' : 'none';
  });
});
</script>
</body>
</html>
