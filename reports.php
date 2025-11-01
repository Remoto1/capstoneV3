<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}
include 'db.php';

// Set timezone to Philippine Standard Time
date_default_timezone_set('Asia/Manila');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reports | Smart Inventory</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    display: flex;
    min-height: 100vh;
    background: url("images/img3.jpg") no-repeat center center fixed;
    background-size: cover;
    color: #fff;
}
.sidebar {
    width: 250px;
    background: rgba(91, 2, 151, 0.95);
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 25px 0;
    backdrop-filter: blur(10px);
}
.sidebar img {
    width: 160px;
    margin-bottom: 20px;
    background: #fff;
    border-radius: 15px;
    padding: 10px;
}
.sidebar h2 { color: #fff; margin-bottom: 20px; font-size: 1.3rem; }
.sidebar ul { list-style: none; padding: 0; width: 100%; }
.sidebar ul li { text-align: center; margin: 10px 0; }
.sidebar ul li a {
    color: #fff; text-decoration: none;
    display: block; padding: 10px;
    border-radius: 10px; transition: all 0.3s ease;
}
.sidebar ul li a:hover,
.sidebar ul li a.active {
    background: rgba(255,255,255,0.2);
}
.main {
    flex: 1;
    padding: 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
    backdrop-filter: blur(5px);
}
.dashboard-title {
    font-size: 2.2rem;
    font-weight: 700;
    text-transform: uppercase;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(25px);
    padding: 25px 60px;
    border-radius: 20px;
    color: #fff;
    text-align: center;
    margin-bottom: 40px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}
.report-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
    gap: 30px;
    width: 100%;
    max-width: 1100px;
}
.report-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.report-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}
.report-card h3 {
    color: #fff;
    font-size: 1.4rem;
    margin: 10px 0;
}
.report-card p {
    color: #412d53;
    font-size: 0.95rem;
}
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(10px);
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
.modal-content {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(20px);
    padding: 20px;
    border-radius: 15px;
    width: 85%;
    max-height: 85%;
    overflow-y: auto;
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    color: #000;
}
.modal-content h2 {
    color: #fff;
    margin-bottom: 10px;
}
.close-btn {
    float: right;
    background: #5b0297;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 30px; height: 30px;
    cursor: pointer;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.9);
    border-radius: 12px;
    overflow: hidden;
}
thead th {
    position: sticky;
    top: 0;
    background: #5b0297;
    color: #fff;
    padding: 10px;
    text-align: left;
}
tbody td {
    padding: 8px;
    border-bottom: 1px solid rgba(0,0,0,0.1);
    font-size: 14px;
}
tbody tr:hover {
    background: rgba(91,2,151,0.05);
}
pre { white-space: pre-wrap; font-size: 12px; color: #333; }

</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <div class="dashboard-title">📑 Reports Dashboard</div>

    <form method="GET" class="filters"
  style="
    margin: 25px auto;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 15px 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  "
>
  <input 
    type="date" 
    name="from" 
    value="<?= htmlspecialchars($_GET['from'] ?? '') ?>" 
    placeholder="From"
    style="
      padding: 10px 15px;
      border-radius: 8px;
      border: none;
      outline: none;
      background: rgba(255, 255, 255, 0.9);
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
    "
  >

  <input 
    type="date" 
    name="to" 
    value="<?= htmlspecialchars($_GET['to'] ?? '') ?>" 
    placeholder="To"
    style="
      padding: 10px 15px;
      border-radius: 8px;
      border: none;
      outline: none;
      background: rgba(255, 255, 255, 0.9);
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
    "
  >

  <select 
    name="staff"
    style="
      padding: 10px 15px;
      border-radius: 8px;
      border: none;
      outline: none;
      background: rgba(255, 255, 255, 0.9);
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
    "
  >
    <option value="">All Staff</option>
    <?php
      $users = $conn->query("SELECT DISTINCT user_name FROM product_logs ORDER BY user_name ASC");
      while ($u = $users->fetch_assoc()) {
          $selected = ($_GET['staff'] ?? '') === $u['user_name'] ? 'selected' : '';
          echo "<option value='".htmlspecialchars($u['user_name'])."' $selected>".strtoupper(htmlspecialchars($u['user_name']))."</option>";
      }
    ?>
  </select>

  <select 
    name="action"
    style="
      padding: 10px 15px;
      border-radius: 8px;
      border: none;
      outline: none;
      background: rgba(255, 255, 255, 0.9);
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
    "
  >
    <option value="">All Actions</option>
    <option value="ADD" <?= ($_GET['action'] ?? '')==='ADD'?'selected':''; ?>>ADD</option>
    <option value="UPDATE" <?= ($_GET['action'] ?? '')==='UPDATE'?'selected':''; ?>>UPDATE</option>
    <option value="DELETE" <?= ($_GET['action'] ?? '')==='DELETE'?'selected':''; ?>>DELETE</option>
  </select>

  <button 
    type="submit"
    style="
      background: #5b0297;
      color: #fff;
      border: none;
      padding: 10px 25px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    "
    onmouseover="this.style.background='#430272'"
    onmouseout="this.style.background='#5b0297'"
  >
    Filter
  </button>

  <button 
    type="reset"
    style="
      background: rgba(255,255,255,0.25);
      color: #fff;
      border: 1px solid rgba(255,255,255,0.4);
      padding: 10px 20px;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      font-weight: 500;
      transition: 0.3s;
    "
    onmouseover="this.style.background='rgba(255,255,255,0.4)'"
    onmouseout="this.style.background='rgba(255,255,255,0.25)'"
  >
    Reset
  </button>
</form>


    <div class="report-grid">
        <div class="report-card" onclick="openModal('updateModal')">
            <h3>📝 Update Logs</h3>
            <p>View all product updates made by staff.</p>
        </div>
        <div class="report-card" onclick="openModal('addModal')">
            <h3>➕ Add Logs</h3>
            <p>See products recently added to inventory.</p>
        </div>
        <div class="report-card" onclick="openModal('deleteModal')">
            <h3>🗑️ Delete Logs</h3>
            <p>Check records of deleted products.</p>
        </div>
    </div>
</div>

<!-- UPDATE Modal -->
<div class="modal" id="updateModal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('updateModal')">&times;</button>
    <h2>📝 Update Logs</h2>
    <table>
      <thead><tr><th>ID</th><th>Staff</th><th>Item</th><th>Old Value</th><th>New Value</th><th>Date (PST)</th></tr></thead>
      <tbody>
      <?php
      $where = "1=1";
      if (!empty($_GET['from'])) $where .= " AND DATE(log_time) >= '{$_GET['from']}'";
      if (!empty($_GET['to'])) $where .= " AND DATE(log_time) <= '{$_GET['to']}'";
      if (!empty($_GET['staff'])) $where .= " AND user_name = '".$conn->real_escape_string($_GET['staff'])."'";
      $update = $conn->query("SELECT * FROM product_logs WHERE $where AND action='UPDATE' ORDER BY log_time DESC LIMIT 100");
      if ($update->num_rows) {
          while ($r = $update->fetch_assoc()) {
              $localTime = date("Y-m-d h:i A", strtotime($r['log_time']));
              echo "<tr>
                  <td>{$r['id']}</td>
                  <td>".strtoupper(htmlspecialchars($r['user_name']))."</td>
                  <td>".strtoupper(htmlspecialchars($r['item_name']))."</td>
                  <td><pre>".htmlspecialchars(print_r(json_decode($r['old_value'], true), true))."</pre></td>
                  <td><pre>".htmlspecialchars(print_r(json_decode($r['new_value'], true), true))."</pre></td>
                  <td>{$localTime}</td>
              </tr>";
          }
      } else echo "<tr><td colspan='6'>No update logs found.</td></tr>";
      ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ADD Modal -->
<div class="modal" id="addModal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('addModal')">&times;</button>
    <h2>➕ Add Product Logs</h2>
    <table>
      <thead><tr><th>ID</th><th>Staff</th><th>Item</th><th>Details</th><th>Date (PST)</th></tr></thead>
      <tbody>
      <?php
      $add = $conn->query("SELECT * FROM product_logs WHERE $where AND action='ADD' ORDER BY log_time DESC LIMIT 100");
      if ($add->num_rows) {
          while ($r = $add->fetch_assoc()) {
              $localTime = date("Y-m-d h:i A", strtotime($r['log_time']));
              echo "<tr>
                  <td>{$r['id']}</td>
                  <td>".strtoupper(htmlspecialchars($r['user_name']))."</td>
                  <td>".strtoupper(htmlspecialchars($r['item_name']))."</td>
                  <td><pre>".strtoupper(htmlspecialchars($r['new_value']))."</pre></td>
                  <td>{$localTime}</td>
              </tr>";
          }
      } else echo "<tr><td colspan='5'>No add logs found.</td></tr>";
      ?>
      </tbody>
    </table>
  </div>
</div>

<!-- DELETE Modal -->
<div class="modal" id="deleteModal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal('deleteModal')">&times;</button>
    <h2>🗑️ Delete Logs</h2>
    <table>
      <thead><tr><th>ID</th><th>Staff</th><th>Item</th><th>Details</th><th>Date (PST)</th></tr></thead>
      <tbody>
      <?php
      $delete = $conn->query("SELECT * FROM product_logs WHERE $where AND action='DELETE' ORDER BY log_time DESC LIMIT 100");
      if ($delete->num_rows) {
          while ($r = $delete->fetch_assoc()) {
              $localTime = date("Y-m-d h:i A", strtotime($r['log_time']));
              echo "<tr>
                  <td>{$r['id']}</td>
                  <td>".strtoupper(htmlspecialchars($r['user_name']))."</td>
                  <td>".strtoupper(htmlspecialchars($r['item_name']))."</td>
                  <td><pre>".strtoupper(htmlspecialchars($r['old_value']))."</pre></td>
                  <td>{$localTime}</td>
              </tr>";
          }
      } else echo "<tr><td colspan='5'>No delete logs found.</td></tr>";
      ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function openModal(id){ document.getElementById(id).style.display='flex'; }
function closeModal(id){ document.getElementById(id).style.display='none'; }
</script>

<?php $conn->close(); ?>
</body>
</html>
