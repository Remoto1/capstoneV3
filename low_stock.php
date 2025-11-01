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
  <title>Low Stock Products | Inventory</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }

    /* === Background Blur === */
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background: url("images/img3.jpg") no-repeat center center fixed;
      background-size: cover;
      filter: blur(10px);
      z-index: -2;
    }

    /* Dark translucent overlay */
    body::after {
      content: "";
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.35);
      z-index: -1;
    }

    h1 {
      margin-top: 50px;
      background: rgba(180, 180, 180, 0.25);
      backdrop-filter: blur(20px);
      padding: 20px 40px;
      border-radius: 20px;
      box-shadow: inset -2px 6px 15px rgba(0, 0, 0, 0.15),
                  0 6px 20px rgba(0, 0, 0, 0.25);
      text-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
      color: #ffffff;
      font-size: 2.2rem;
      letter-spacing: 1px;
    }

    .table-container {
      width: 90%;
      max-width: 1000px;
      margin: 50px auto;
      background: rgba(180, 180, 180, 0.25);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: inset -2px 6px 20px rgba(0, 0, 0, 0.15),
                  0 8px 25px rgba(0, 0, 0, 0.25);
      overflow: hidden;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: center;
    }

    th, td {
      padding: 15px 20px;
    }

    th {
      background: rgba(91, 2, 151, 0.7);
      color: #fff;
      text-transform: uppercase;
      font-size: 0.95rem;
      letter-spacing: 1px;
    }

    tr {
      transition: background 0.3s ease, transform 0.2s ease;
    }

    tr:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateY(-2px);
    }

    td {
      font-size: 1rem;
      color: #fff;
    }

    td:nth-child(4) {
      font-weight: bold;
      color: #ff6666;
    }

    .back-btn {
      display: inline-block;
      background: rgba(91, 2, 151, 0.8);
      color: #fff;
      padding: 12px 25px;
      border-radius: 10px;
      text-decoration: none;
      margin-bottom: 50px;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .back-btn:hover {
      background: rgba(120, 50, 200, 0.9);
      transform: scale(1.05);
    }

    .empty-msg {
      text-align: center;
      padding: 40px;
      font-size: 1.2rem;
      color: #ddd;
    }
  </style>
</head>
<body>
  <h1>⚠️ Low Stock Products</h1>

  <div class="table-container">
    <table>
      <tr>
        <th>ID</th>
        <th>Item Name</th>
        <th>Category</th>
        <th>Stock</th>
      </tr>
      <?php
        $result = $conn->query("SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC");
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>".htmlspecialchars($row['item_name'])."</td>
                    <td>".htmlspecialchars($row['category'])."</td>
                    <td>{$row['stock']}</td>
                  </tr>";
          }
        } else {
          echo "<tr><td colspan='4' class='empty-msg'>🎉 All products have sufficient stock!</td></tr>";
        }
      ?>
    </table>
  </div>

  <a href='index.php' class='back-btn'>⬅ Back to Dashboard</a>
</body>
</html>
