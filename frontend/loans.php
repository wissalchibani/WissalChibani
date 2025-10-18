<?php
// gets the customer ID from the URL
$customerID = $_GET['id']; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Loans</title>
  <link rel="stylesheet" href="styles/loans.css" />
</head>
<body>
  <!-- top bar layout -->
  <nav class="navbar">
    <div class="navbar-left">
      <span class="logo">SHW BANK</span>
    </div>
    <div class="navbar-center">
      <h1>Loans</h1>
    </div>
    <div class="navbar-right">
      <!-- back button to customer dashboard -->
      <a href="customerDashboard.php?id=<?php echo $customerID; ?>" class="back-btn">← Back</a>
    </div>
  </nav>

  <div class="container">
    <!-- sidebar layout -->
    <aside class="sidebar">
      <ul>
        <li class="active" onclick="showSection('application')">Loan Application</li>
        <li onclick="showSection('status')">Loan Status</li>
      </ul>
    </aside>

    <!-- main content area -->
    <section class="content">
      <!-- loan application form section -->
      <div id="applicationSection">
        <h2>Loan Application Form</h2>
        <form id="loanForm" action="../backend/loansApplication.php" method="POST">
          <!-- send customer ID with the form -->
          <input type="hidden" name="id" value="<?php echo $customerID; ?>" />
          <fieldset>
            <legend>Loan Application</legend>

            <!-- loan amount input -->
            <label>Loan Amount ($)</label>
            <input type="text" name="Amount" placeholder="e.g. 10000" required />

            <!-- loan duration input -->
            <label>Loan Duration (Months)</label>
            <input type="number" name="Duration" placeholder="e.g. 24" required />

            <!-- default loan status -->
            <input type="hidden" name="Status" value="Pending" />
          </fieldset>
          <!-- submit the loan form -->
          <button type="submit">Send Application</button>
        </form>
      </div>

      <!-- loan status section -->
      <div id="statusSection" style="display: none;">
        <h2>Loan Status</h2>
        <?php
        // connect to the database
        include '../backend/connect.php';

        // getting loan data for this customer (non-prepared version)
        $query = "SELECT loan_id, amount, status 
                  FROM loans 
                  WHERE customer_id = $customerID";
        $result = $conn->query($query);

        // if there are loans, it shows them in a table
        if ($result && $result->num_rows > 0) {
          echo "<table class='status-table'>
                  <thead>
                    <tr>
                      <th>Loan ID</th>
                      <th>Amount</th>
                      <th>Status</th>
                    </tr>
                  </thead><tbody>";
          while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['loan_id']}</td>
                    <td>$" . number_format($row['amount'], 2) . "</td>
                    <td>{$row['status']}</td>
                  </tr>";
          }
          echo "</tbody></table>";
        } else {
          echo "<p>No loan applications found.</p>";
        }

        // close the connection
        $conn->close();
        ?>
      </div>
    </section>
  </div>

  <!-- JavaScript to switch between sections -->
  <script>
    function showSection(sectionId) {
      document.getElementById("applicationSection").style.display = (sectionId === 'application') ? 'block' : 'none';
      document.getElementById("statusSection").style.display = (sectionId === 'status') ? 'block' : 'none';
    }
  </script>
</body>
</html>
