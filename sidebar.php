<?php
// sidebar.php
?>
<style>
.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  height: 100%;
  width: 0.2px;
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(15px);
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
  border-right: 1px solid rgba(255,255,255,0.2);
  overflow: hidden;
  transition: width 0.3s ease;
  z-index: 99;
}
.sidebar:hover {
  width: 240px;
}
.sidebar .logo {
  display: flex;
  align-items: center;
  padding: 20px;
  font-weight: 600;
  color: #fff;
  font-size: 18px;
  white-space: nowrap;
}
.sidebar ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.sidebar ul li {
  margin: 10px 0;
}
.sidebar ul li a {
  display: flex;
  align-items: center;
  text-decoration: none;
  color: #fff;
  padding: 12px 20px;
  font-weight: 500;
  border-radius: 12px;
  transition: background 0.3s, color 0.3s;
}
.sidebar ul li a i {
  font-size: 22px;
  margin-right: 15px;
}
.sidebar ul li a:hover,
.sidebar ul li a.active {
  background: rgba(91, 2, 151, 0.9);
  color: #fff;
  box-shadow: 0 0 12px rgba(91,2,151,0.6);
}
</style>

<div class="sidebar">
  <div class="logo">
    <i class='bx bx-package' style="font-size:24px;margin-right:10px;"></i> MyStock
  </div>
  <ul>
    <li><a href="index.php"><i class='bx bx-home'></i><span>Dashboard</span></a></li>
    <li><a href="products.php"><i class='bx bx-box'></i><span>Products</span></a></li>
    <li><a href="stock.php" class="active"><i class='bx bx-bar-chart'></i><span>Stock</span></a></li>
    <li><a href="reports.php"><i class='bx bx-file'></i><span>Reports</span></a></li>
    <li><a href="logout.php"><i class='bx bx-log-out'></i><span>Logout</span></a></li>
  </ul>
</div>
