<?php include 'inc/header.php'; ?>

  <!-- About Us -->
  <div class="aboutus">
        <div class="para">
        <div style="text-align: center;">
        <a href="view-lab-report.php" style="text-decoration: none; background-color: #3498db; color: #fff; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px;">Back</a>
        <br><br>
       <h1>Lab Report</h1>

    <?php
    
    require_once 'db.php';

    // Process form submission
    if (isset($_POST['reference_number'])) {
        $reference_number = $_POST['reference_number'];

        // SQL query to retrieve data
        $sql = "SELECT * FROM reports WHERE reference_number = '$reference_number'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // Display search results as <h2> headings
                echo "<h2>Reference Number: <span style='color:red;'>" . $row['reference_number'] . "</span></h2>";
                echo "<h2>Report Title: <span style='color:red;'>" . $row['report_title'] . "</span></h2>";
                echo "<h2>Report Issued Date: <span style='color:red;'>" . $row['report_issued_date'] . "</span></h2>";
                echo "<h2>Report Information, </h2> <h3 style='color:red;'>" . $row['report_information'] . "</h3>";
            }
        } else {
            echo "<h2>No results found.</h2>";
        }

        mysqli_close($conn);
    }
    ?>
</div>
</div>
</div>

<!-- Include your footer and JavaScript -->
<?php include 'inc/footer.php'; ?>
    <script src="./js/home.js"></script>
</body>
</html>

