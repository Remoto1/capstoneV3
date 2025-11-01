<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Inventory</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      display: flex;
      min-height: 100vh;
      margin: 0;
      font-family: "Poppins", sans-serif;
    }



    /* Main background (blurred image fix) */
.main {
  flex: 1;
  padding: 20px;
  color: #fff;
  overflow-y: auto;
  position: relative;
}

/* Create a blurred overlay using ::before */
.main::before {
  content: "";
  position: absolute;
  inset: 0;
  background: url("images/img3.jpg") no-repeat center center fixed;
  background-size: cover;
  filter: blur(5px);
  z-index: -1; /* Keeps blur behind all content */
}

/* Optional overlay tint (for readability) */
.main::after {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.3); /* darken slightly for contrast */
  z-index: -1;
}


    /* Notification Bell */
    .notification {
      position: absolute;
      top: 20px;
      right: 20px;
    }
    .notification button {
      background: transparent;
      border: none;
      font-size: 24px;
      cursor: pointer;
      position: relative;
      color: #5b0297;
    }
    .notification .badge {
      position: absolute;
      top: -6px;
      right: -6px;
      background: red;
      color: #fff;
      font-size: 12px;
      padding: 2px 6px;
      border-radius: 50%;
    }
    .dropdown {
      display: none;
      transform: translateY(-5px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.25);
      position: absolute;
      right: 0;
      background: rgb(143 109 255 / 42%);
      min-width: 280px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      z-index: 1000;
      overflow: hidden;
    }
    .dropdown p {
  margin: 10px;
  padding: 15px 20px;
  background: rgb(180 180 180 / 23%);
  backdrop-filter: blur(10px);
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.3);
  box-shadow: inset -2px 6px 20px 12px rgba(0, 0, 0, 0.15);
  font-size: 18px;
  color: #fff;
  transition: transform 0.2s cubic-bezier(0.02, 1.3, 1, 1.32), box-shadow 0.3s;
}

/* Optional hover effect */
.dropdown p:hover {
  transform: translateY(-3px);
  box-shadow: inset -2px 8px 25px 14px rgba(0, 0, 0, 0.2);
  background: rgb(180 180 180 / 35%);
  cursor: pointer;
}
.dropdown {
  display: none;
  position: absolute;
  right: 0;
  top: 45px;
  min-width: 320px;
  background: rgb(48 44 61 / 7%);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  padding: 10px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
  z-index: 1000;
}


    /* Cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin: 40px 0;
      
    }
  /* === Chart Modal Size Fix === */
#stockPieModal .modal-box {
  max-width: 500px;
  width: 90%;
  margin: auto;
}

    .card {
    background: rgb(180 180 180 / 23%);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 15px;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: inset -2px 6px 20px 12px rgba(0, 0, 0, 0.15);
    transition: 0.1s 
    cubic-bezier(0.02, 1.3, 1, 1.32);
}
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.25);
    }
    .card h3 {
      color: #5b0297;
      margin-bottom: 10px;
    }
    .card p {
      font-size: 22px;
      font-weight: bold;
      color: #fff;
    }
    .emoji {
  font-size: 2.5rem;    
  line-height: 1;        
  vertical-align: center; 
}
    
  </style>
</head>
<body>

<div class="sidebar-container" id="sidebarContainer">
  <div class="sidebar-trigger" id="sidebarTrigger" aria-hidden="true"></div>

  <aside class="sidebar" role="complementary" aria-label="Main sidebar">
    <div class="logo-box">
      <img src="images/logo.png" alt="Logo" style="max-width:180px;">
    </div>
    <h2>Admin Panel</h2>
    <ul>
      <li><a href="index.php">🏠 Dashboard</a></li>
      <li><a href="products.php">📦 Products</a></li>
      <li><a href="stock.php">📊 Stock</a></li>
      <li><a href="reports.php">📑 Reports</a></li>
      <li><a href="settings.php">⚙️ Settings</a></li>
      <li><a href="#" onclick="openUserModal()">➕ Create User</a></li>
      <li><a href="logout.php" style="color: #f94c4c; font-weight: bold;">🚪 Logout</a></li>
    </ul>
  </aside>
</div>
<style>
  /* === Centered main dashboard header === */
.dashboard-header {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  margin-top: 0px;
  margin-bottom: 0px;
  text-align: center;
  animation: fadeIn 1s ease-in-out;
}

.main-logo {
  width: 250px;        /* make the logo larger */
  max-width: 290px;    /* responsive cap */
  height: auto;
  margin-bottom: 0px;
  filter: drop-shadow(0 6px 10px rgba(0,0,0,0.4));
  transition: transform 0.4s ease, filter 0.4s ease;
}

.main-logo:hover {
  transform: scale(1.05);
  filter: drop-shadow(0 8px 15px rgba(0,0,0,0.5));
}

.dashboard-title {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  font-size: 1.3rem;
  font-weight: 700;
  color: #ffffff;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  text-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
  background: rgba(180, 180, 180, 0.25);
  backdrop-filter: blur(25px);
  padding: 1px 10px;
  border-radius: 20px;
  box-shadow: inset -2px 6px 15px rgba(0, 0, 0, 0.15),
              0 6px 20px rgba(0, 0, 0, 0.25);
  margin: 40px auto;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  width: fit-content; /* ✨ makes box auto-fit to title */
}

.dashboard-title:hover {
  transform: scale(1.03);
  box-shadow: inset -2px 6px 20px rgba(0, 0, 0, 0.25),
              0 10px 25px rgba(0, 0, 0, 0.3);
}


/* logo styling inside the title */
.dashboard-title img {
  max-width: 330px;           /* adjust to make logo larger or smaller */
  height: auto;
  filter: drop-shadow(0 3px 8px rgba(0,0,0,0.4));
  transition: transform 0.3s ease;
}

.dashboard-title:hover img {
  transform: scale(1.05);
}

.dashboard-title:hover {
  transform: scale(1.03);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
}



/* ---------- Sidebar container & trigger ---------- */
.sidebar-container {
  position: fixed;
  top: 0;
  left: -65px;                /* keep container at left edge so trigger receives hover */
  height: 100vh;
  display: flex;
  align-items: stretch;
  z-index: 1000;
  pointer-events: auto;
}

/* small invisible trigger area on the very left edge */
.sidebar-trigger {
  width: -390px;            /* adjust how far from left edge user needs to move mouse */
  height: 100%;
  background: transparent;
  cursor: pointer;
  display: block;
}

/* ---------- Sidebar (hidden by transform) ---------- */
.sidebar {
  width: 220px;
  height: 100vh;
  background: rgb(180 180 180 / 23%);
  backdrop-filter: blur(10px);
  color: #fff;
  padding: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  border-right: 1px solid rgba(255, 255, 255, 0.3);
  border-radius: 0 20px 20px 0;
  box-shadow: inset -2px 6px 20px 12px rgba(0, 0, 0, 0.15);
  transform: translateX(-196px); /* hide it offscreen (width 220 - trigger 25 ≈ 195) */
  transition: transform 380ms cubic-bezier(0.02, 1.3, 1, 1.32),
  background 300ms ease, box-shadow 300ms ease;
  will-change: transform;
  pointer-events: auto;
}

/* when container has .open, slide sidebar in */
.sidebar-container.open .sidebar {
  transform: translateX(0);
  background: rgb(180 180 180 / 35%);
  box-shadow: inset -2px 8px 25px 14px rgba(0, 0, 0, 0.2);
}

/* ---------- Links & logo box (matching card style) ---------- */
.logo-box {
  background: rgba(255, 255, 255, 0.15);
  padding: 25px;
  border-radius: 30px;
  margin-bottom: 50px;
  box-shadow: inset -2px 6px 15px rgba(0, 0, 0, 0.2);
  transition: transform 220ms ease;
}
.logo-box img { display:center; height:auto; max-width:160px; }

.logo-box:hover { transform: scale(1.03); }

.sidebar h2 { margin-bottom: 14px; font-size: 1.05rem; }

/* nav list */
.sidebar ul {
  list-style: none;
  padding: 0;
  margin: 0;
  width: 95%;
}
.sidebar ul li { margin: 10px 0; }

.sidebar ul li a {
  color: #fff;
  text-decoration: none;
  display: block;
  width: 100%;
  text-align: center;
  padding: 10px;
  border-radius: 10px;
  background: rgb(180 180 180 / 23%);
  border: 1px solid rgba(255, 255, 255, 0.2);
  margin: 5px 0;
  transition: all 240ms cubic-bezier(0.02, 1.3, 1, 1.32);
}
.sidebar ul li a:hover {
  background: rgb(180 180 180 / 35%);
  transform: translateX(25px);
}

/* ensure main content is not overlapped for pointer events - optional */
/* .main { margin-left: 0; }  leave as is unless you want to push content */

/* small accessibility focus states */
.sidebar-trigger:focus { outline: none; }
.sidebar a:focus { outline: 2px solid rgba(255,255,255,0.2); outline-offset: 2px; }
</style>

<script>
/*
  JS: adds/removes .open class with a short hide-delay to prevent flicker.
  Behavior:
    - open immediately on mouseenter of container or trigger
    - close after 250ms when mouse leaves both areas
*/
(function() {
  const container = document.getElementById('sidebarContainer');
  const trigger = document.getElementById('sidebarTrigger');
  let hideTimer = null;
  const HIDE_DELAY = 250; // ms - adjust to taste

  function openSidebar() {
    if (hideTimer) { clearTimeout(hideTimer); hideTimer = null; }
    container.classList.add('open');
  }
  function closeSidebarDelayed() {
    if (hideTimer) clearTimeout(hideTimer);
    hideTimer = setTimeout(() => container.classList.remove('open'), HIDE_DELAY);
  }

  // mouse events for trigger and container
  trigger.addEventListener('mouseenter', openSidebar);
  trigger.addEventListener('focus', openSidebar); // keyboard accessibility if you tab there
  container.addEventListener('mouseenter', openSidebar);

  trigger.addEventListener('mouseleave', closeSidebarDelayed);
  container.addEventListener('mouseleave', closeSidebarDelayed);

  // optional: close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') container.classList.remove('open');
  });
})();
</script>



  <div class="main">
  <h1 class="dashboard-title">
  <img src="images/logo.png" alt="Logo">
  Admin Dashboard
</h1>
  <div class="dashboard-header">
</div>

  

    <!-- Notification Bell -->
    <div class="notification">
      <?php
        $soon = $conn->query("SELECT * FROM products 
                              WHERE expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) 
                              ORDER BY expiry ASC");
        $soonCount = $soon->num_rows;
      ?>
      <button onclick="toggleDropdown()">🔔<?php if ($soonCount > 0) echo '<span class="badge">'.$soonCount.'</span>'; ?></button>
      <div class="dropdown" id="notifDropdown">
        <?php
        if ($soonCount > 0) {
          while ($row = $soon->fetch_assoc()) {
            echo "<p><strong>".strtoupper($row['item_name'])."</strong> expires on ".$row['expiry']."</p>";
          }
        } else {
          echo "<p>No upcoming expiries</p>";
        }
        ?>
      </div>
    </div>

    <!-- Cards Only -->
    <div class="cards">
  <div class="card">
  <h3><span class="emoji">📦</span>Total Products</h3>
  <p>
  <?php
            $count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
            echo $count['total'];
          ?>
         
        </p>
      </div>

     
  <div class="card" style="cursor:pointer;" onclick="openLowStockModal()">
  <h3><span class="emoji">⚠️</span> Low Stock</h3>
  <p>Only a few items left!</p>
  <?php
    $lowStock = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock < 10")->fetch_assoc();
    echo $lowStock['total'] . " Items";
  ?>
</div>

</a>

     <div class="card" style="cursor:pointer;" onclick="openExpiringSoonModal()">
  <h3><span class="emoji">📆</span>Expiring Soon</h3>
  <p><?php echo $soonCount; ?> Items</p>
</div>


      <div class="card" style="cursor:pointer;" onclick="openOutOfStockModal()">
  <h3><span class="emoji">📉</span>Out of Stock</h3>
  <p>
    <?php
      $out = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock = 0")->fetch_assoc();
      echo $out['total'] . " Items";
    ?>
  </p>
</div>
<!-- INVENTORY CHART CARDS -->
<div class="card" style="cursor:pointer;" onclick="openCategoryChartModal()">
  <h3><span class="emoji">📊</span> Category Bar Chart</h3>
  <p>View stock by category</p>
</div>

<div class="card" style="cursor:pointer;" onclick="openStockPieModal()">
  <h3><span class="emoji">🥧</span> Stock Distribution</h3>
  <p>View item distribution</p>
</div>


    </div>
  </div>

  <!-- 🌟 Enhanced User Modal -->
<div class="user-modal" id="userModal">
  <div class="user-modal-content">
    <h2>Create User</h2>
    <form id="userForm">
      <input type="email" name="email" placeholder="Enter Email" required>
      <input type="text" name="username" placeholder="Enter Username" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <select name="role" required>
        <option value="">Select Role</option>
        <option value="staff">Staff</option>
        <option value="admin">Admin</option>
      </select>
      <p id="userMsg" class="user-msg"></p>
      <div class="modal-buttons">
        <button type="submit" class="create-btn">Create</button>
        <button type="button" class="cancel-btn" onclick="closeUserModal()">Cancel</button>
      </div>
    </form>
    
  </div>
</div>
<!-- CATEGORY BAR CHART MODAL -->
<div id="categoryChartModal" class="modal-overlay" style="display:none;">
  <div class="modal-box">
    <h2>📊 Inventory by Category</h2>
    <canvas id="barChart" width="800" height="400"></canvas>
    <button class="close-btn" onclick="closeCategoryChartModal()">Close</button>
  </div>
</div>

<!-- STOCK PIE CHART MODAL -->
<div id="stockPieModal" class="modal-overlay" style="display:none;">
  <div class="modal-box">
    <h2>🥧 Stock Distribution</h2>
    <canvas id="pieChart" width="400" height="400"></canvas>
    <button class="close-btn" onclick="closeStockPieModal()">Close</button>
  </div>
</div>


<style>
/* 🌙 Modal overlay (blurred background) */
.user-modal {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.55);
  backdrop-filter: blur(6px);
  justify-content: center;
  align-items: center;
  z-index: 1000;
  animation: fadeIn 0.3s ease-in-out;
}

/* 🌈 Modal box (glass card style) */
.user-modal-content {
  background: rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.3);
  box-shadow: 0 8px 40px rgba(0, 0, 0, 0.3);
  padding: 30px 40px;
  border-radius: 20px;
  width: 350px;
  text-align: center;
  color: #fff;
  transform: scale(0.9);
  animation: popIn 0.4s ease forwards;
}

/* 🧠 Headings */
.user-modal-content h2 {
  color: #fff;
  font-weight: 600;
  margin-bottom: 20px;
  text-shadow: 0 0 10px rgba(91, 2, 151, 0.5);
}

/* 📝 Inputs and Select */
.user-modal-content input,
.user-modal-content select {
  width: 100%;
  padding: 10px 12px;
  margin-bottom: 12px;
  border-radius: 10px;
  border: none;
  outline: none;
  font-size: 14px;
  background: rgba(255, 255, 255, 0.25);
  color: #fff;
  transition: background 0.3s ease;
}

.user-modal-content input::placeholder {
  color: #e3d8ff;
}

.user-modal-content input:focus,
.user-modal-content select:focus {
  background: rgba(255, 255, 255, 0.4);
}

/* 🎨 Buttons */
.modal-buttons {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-top: 10px;
}

.create-btn {
  background: #5b0297;
  border: none;
  color: #fff;
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s;
}

.create-btn:hover {
  background: #3f006f;
}

.cancel-btn {
  background: transparent;
  border: 1px solid #fff;
  color: #fff;
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s;
}

.cancel-btn:hover {
  background: rgba(255,255,255,0.2);
}

/* ✅ Message */
.user-msg {
  margin-top: 10px;
  font-size: 14px;
}

/* ✨ Animations */
@keyframes fadeIn {
  from {opacity: 0;}
  to {opacity: 1;}
}

@keyframes popIn {
  from {opacity: 0; transform: scale(0.8);}
  to {opacity: 1; transform: scale(1);}
}

/* 📱 Responsive */
@media (max-width: 400px) {
  .user-modal-content {
    width: 90%;
    padding: 20px;
  }
}
</style>

<script>
// 🟣 Show modal
function openUserModal() {
  document.getElementById('userModal').style.display = 'flex';
}

// 🟣 Hide modal
function closeUserModal() {
  document.getElementById('userModal').style.display = 'none';
  document.getElementById('userMsg').innerText = '';
  document.getElementById('userForm').reset();
}

// 🟣 Submit user form
document.getElementById('userForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch('create_user.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    const msg = document.getElementById('userMsg');
    if (data.trim() === 'success') {
      msg.style.color = 'lightgreen';
      msg.innerText = '✅ User created successfully!';
      setTimeout(() => {
        closeUserModal();
        location.reload();
      }, 1500);
    } else {
      msg.style.color = 'red';
      msg.innerText = '⚠️ ' + data;
    }
  })
  .catch(() => {
    const msg = document.getElementById('userMsg');
    msg.style.color = 'red';
    msg.innerText = '⚠️ Something went wrong!';
  });
});
</script>

  <script>
    // Notification Dropdown Toggle
    function toggleDropdown() {
      let dropdown = document.getElementById("notifDropdown");
      dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }
    window.onclick = function(e) {
      if (!e.target.matches('.notification button')) {
        let dropdown = document.getElementById("notifDropdown");
        if (dropdown.style.display === "block") dropdown.style.display = "none";
      }
    }

    // User Modal Controls
    function openUserModal() {
      document.getElementById("userModal").style.display = "flex";
    }
    function closeUserModal() {
      document.getElementById("userModal").style.display = "none";
    }

    // Create User Submit
    document.getElementById("userForm").addEventListener("submit", function(e) {
      e.preventDefault();
      let formData = new FormData(this);
      fetch("create_user.php", { method: "POST", body: formData })
      .then(res => res.text())
      .then(data => {
        if (data.trim() === "success") {
          alert("User created successfully!");
          closeUserModal();
        } else {
          alert("Error: " + data);
        }
      });
    });
  </script>
  <!-- LOW STOCK MODAL -->
<div id="lowStockModal" class="modal-overlay" style="display:none;">
  <div class="modal-box">
    <h2>⚠️ Low Stock Products</h2>
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Category</th>
            <th>Stock</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $result = $conn->query("SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC");
            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>".htmlspecialchars($row['item_name'])."</td>
                        <td>".htmlspecialchars($row['category'])."</td>
                        <td style='color:#ff6666;font-weight:bold;'>{$row['stock']}</td>
                      </tr>";
              }
            } else {
              echo "<tr><td colspan='4' class='empty-msg'>🎉 All products are well-stocked!</td></tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
    <button class="close-btn" onclick="closeLowStockModal()">Close</button>
  </div>
</div>

<style>
  /* Glassy modal overlay */
  .modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 2000;
    animation: fadeIn 0.4s ease;
  }

  .modal-box {
    width: 90%;
    max-width: 900px;
    background: rgba(180, 180, 180, 0.25);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 25px;
    box-shadow: inset -2px 6px 20px rgba(0, 0, 0, 0.15),
                0 8px 25px rgba(0, 0, 0, 0.25);
    color: #fff;
    position: relative;
    animation: slideIn 0.5s ease;
    max-height: none;
  overflow: visible;
  }

  .modal-box h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #ffffff;
    font-size: 1.8rem;
    text-shadow: 0 0 10px rgba(0,0,0,0.3);
  }

  .table-container {
  overflow: visible;        /* No scrollbars */
  max-height: none;         /* Allow full height */
  border-radius: 15px;
}


  table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
  }

  th, td {
    padding: 12px 16px;
  }

  th {
    background: rgba(91, 2, 151, 0.7);
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
  }

  tr {
    transition: background 0.3s ease;
  }

  tr:hover {
    background: rgba(255, 255, 255, 0.1);
  }

  td {
    border-bottom: 1px solid rgba(255,255,255,0.1);
  }

  .empty-msg {
    text-align: center;
    padding: 20px;
    font-size: 1.1rem;
    color: #ddd;
  }

  .close-btn {
    display: block;
    margin: 20px auto 0;
    background: rgba(91, 2, 151, 0.9);
    border: none;
    color: #fff;
    padding: 10px 25px;
    border-radius: 10px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
  }

  .close-btn:hover {
    background: rgba(120, 50, 200, 0.9);
    transform: scale(1.05);
  }

  @keyframes fadeIn {
    from {opacity: 0;}
    to {opacity: 1;}
  }

  @keyframes slideIn {
    from {transform: translateY(50px); opacity: 0;}
    to {transform: translateY(0); opacity: 1;}
  }
  /* Highlight fade animation for expiring soon rows */
tr[style*="rgba"] {
  transition: background 0.4s ease, transform 0.13s ease;
}
tr[style*="rgba"]:hover {
  transform: scale(1.01);
  box-shadow: 0 0 10px rgba(255,255,255,0.2);
}

</style>

<script>
  function openExpiringSoonModal() {
  document.getElementById("expiringSoonModal").style.display = "flex";
}

function closeExpiringSoonModal() {
  document.getElementById("expiringSoonModal").style.display = "none";
}

// Optional: Close if clicking outside the modal
window.addEventListener("click", function(e) {
  const modal = document.getElementById("expiringSoonModal");
  if (e.target === modal) {
    closeExpiringSoonModal();
  }
});

  function openLowStockModal() {
    document.getElementById("lowStockModal").style.display = "flex";
  }

  function closeLowStockModal() {
    document.getElementById("lowStockModal").style.display = "none";
  }

  // Optional: close modal when clicking outside the box
  window.addEventListener("click", function(e) {
    const modal = document.getElementById("lowStockModal");
    const box = document.querySelector(".modal-box");
    if (e.target === modal && !box.contains(e.target)) {
      closeLowStockModal();
    }
  });
</script>
<!-- EXPIRING SOON MODAL -->
<div id="expiringSoonModal" class="modal-overlay" style="display:none;">
  <div class="modal-box">
    <h2>⏳ Expiring Soon (Within 30 Days)</h2>
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Category</th>
            <th>Expiry Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $result = $conn->query("
              SELECT *, DATEDIFF(expiry, CURDATE()) AS days_left 
              FROM products 
              WHERE expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
              ORDER BY expiry ASC
            ");

            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                $daysLeft = (int)$row['days_left'];
                $bgColor = "";
                $status = "";

                if ($daysLeft <= 7) {
                  $bgColor = "rgba(255, 60, 60, 0.25)";
                  $status = "🚨 Expiring in $daysLeft days";
                } elseif ($daysLeft <= 14) {
                  $bgColor = "rgba(255, 165, 0, 0.25)";
                  $status = "⚠️ Expiring in $daysLeft days";
                } else {
                  $bgColor = "rgba(255, 255, 100, 0.25)";
                  $status = "⏳ Expiring in $daysLeft days";
                }

                echo "<tr style='background:$bgColor;'>
                        <td>{$row['id']}</td>
                        <td>".htmlspecialchars($row['item_name'])."</td>
                        <td>".htmlspecialchars($row['category'])."</td>
                        <td style='color:#ffcc66;font-weight:bold;'>{$row['expiry']}</td>
                        <td>$status</td>
                      </tr>";
              }
            } else {
              echo '<tr><td colspan="5" class="empty-msg">✅ No products expiring soon!</td></tr>';
            }
          ?>
        </tbody>
      </table>
    </div>
    <button class="close-btn" onclick="closeExpiringSoonModal()">Close</button>
  </div>
</div>

<script>
function openExpiringSoonModal() {
  document.getElementById("expiringSoonModal").style.display = "flex";
}

function closeExpiringSoonModal() {
  document.getElementById("expiringSoonModal").style.display = "none";
}

// Optional: close modal by clicking outside
window.addEventListener("click", function(e) {
  const modal = document.getElementById("expiringSoonModal");
  if (e.target === modal) {
    closeExpiringSoonModal();
  }
});
</script>
<!-- OUT OF STOCK MODAL -->
<div id="outOfStockModal" class="modal-overlay" style="display:none;">
  <div class="modal-box">
    <h2>📉 Out of Stock Products</h2>
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Category</th>
            <th>Stock</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $result = $conn->query("SELECT * FROM products WHERE stock = 0 ORDER BY item_name ASC");
            if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                echo "<tr style='background: rgba(255, 80, 80, 0.25);'>
                        <td>{$row['id']}</td>
                        <td>".htmlspecialchars($row['item_name'])."</td>
                        <td>".htmlspecialchars($row['category'])."</td>
                        <td style='color:#ff5555;font-weight:bold;'>{$row['stock']}</td>
                      </tr>";
              }
            } else {
              echo '<tr><td colspan="4" class="empty-msg">🎉 No products are out of stock!</td></tr>';
            }
          ?>
        </tbody>
      </table>
    </div>
    <button class="close-btn" onclick="closeOutOfStockModal()">Close</button>
  </div>
</div>

<script>
  function openOutOfStockModal() {
    document.getElementById("outOfStockModal").style.display = "flex";
  }

  function closeOutOfStockModal() {
    document.getElementById("outOfStockModal").style.display = "none";
  }

  // Optional: Close when clicking outside
  window.addEventListener("click", function(e) {
    const modal = document.getElementById("outOfStockModal");
    if (e.target === modal) {
      closeOutOfStockModal();
    }
  });
</script>
<script>
// === BAR & PIE CHART MODALS ===
function openCategoryChartModal() {
  document.getElementById("categoryChartModal").style.display = "flex";
  loadCategoryChart();
}

function closeCategoryChartModal() {
  document.getElementById("categoryChartModal").style.display = "none";
}

function openStockPieModal() {
  document.getElementById("stockPieModal").style.display = "flex";
  loadStockPieChart();
}

function closeStockPieModal() {
  document.getElementById("stockPieModal").style.display = "none";
}

// === CHART.JS DATA LOADING ===
function loadCategoryChart() {
  const ctx = document.getElementById("barChart").getContext("2d");

  fetch("get_chart_data.php?type=bar")
    .then(res => res.json())
    .then(data => {
      new Chart(ctx, {
        type: "bar",
        data: {
          labels: data.labels,
          datasets: [{
            label: "Stock per Category",
            data: data.values,
            backgroundColor: "rgba(91, 2, 151, 0.7)",
            borderRadius: 8
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: false },
            title: { display: true, text: "Total Stock by Category" }
          }
        }
      });
    });
}

function loadStockPieChart() {
  const ctx = document.getElementById("pieChart").getContext("2d");

  fetch("get_chart_data.php?type=pie")
    .then(res => res.json())
    .then(data => {
      new Chart(ctx, {
        type: "pie",
        data: {
          labels: data.labels,
          datasets: [{
            label: "Stock Distribution",
            data: data.values,
            backgroundColor: [
              "#5b0297", "#7e57c2", "#b388ff", "#9575cd", "#d1c4e9"
            ]
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { position: "bottom" },
            title: { display: true, text: "Inventory Stock Distribution" }
          }
        }
      });
    });
}
</script>


</body>
</html>
