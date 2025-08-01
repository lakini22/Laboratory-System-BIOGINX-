<?php

// Create a database connection
    $db_host = "localhost";
    $db_name = "biogenixDB";
    $db_user = "root";
    $db_password = "";

    $conn = new mysqli($db_host, $db_user, $db_password, $db_name);

    // Check for connection errors
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    ?>