<?php
require_once 'db.php';

?>


    <?php include 'inc/header.php'; ?>

    <!-- About Us -->
    <div class="aboutus">
        <div class="para">
        <a href="show-tests.php" style="text-decoration: none; color: #007bff; font-weight: bold;">Click to Show all Tests</a>
            <div style="text-align: center;">
                <h1>Book a Test</h1>
                <form method="POST" action="submitBooking.php">
                    <select id="text" name="test_type">
                        <option value="" disabled selected>Select your Test Type</option>
                        <?php
                        // Loop through the database results and generate <option> elements
                        $sql = "SELECT test_title, id FROM tests";
                        $result = $conn->query($sql);
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['id'] . "'>" . $row['test_title'] . "</option>";
                        }
                        ?>
                    </select>
                    <br>
                    <select id="text" name="test_time">
                        <option value="" disabled selected>Select your Time</option>
                        <option value="morning">Morning (8 AM - 12 PM)</option>
                        <option value="evening">Evening (1 PM - 5 PM)</option>
                    </select><br>
                    <div style="text-align: center;">
                        <input type="submit" value="Submit" style="margin: 0 auto;">
                    </div>
                </form>
                <p>The tests can be done only in the morning from 8 am - 12 pm and in the evening from 1 pm - 5 pm.</p>
            </div>
        </div>
    </div>

    <!-- Include your footer and JavaScript -->
    <?php include 'inc/footer.php'; ?>
    <script src="./js/home.js"></script>
</body>
</html>
