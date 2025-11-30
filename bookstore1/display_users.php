<!DOCTYPE html>
<html>
<head>
    <title>Registered Users Data</title>
    <link rel="stylesheet" type="text/css" href="style.css"> 
    <style>
        /* Specific CSS to center and style the data table */
        .data-table-container { 
            max-width: 900px; 
            margin: 20px auto; 
            padding: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .data-table {
            /* Inherits most styles from style.css's .data-table */
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="data-table-container">
        <h2>Registered Users List (Task 11 Demo)</h2>
        <p>This page connects to the 'bookstoredb' and displays data from the 'users' table.</p>

        <?php
        // 1. Include the configuration file to establish database connection ($pdo object)
        require 'db_config.php'; 

        try {
            // 2. Prepare the SQL Query: Select specific fields, excluding the password
            $sql = 'SELECT id, name, email_id, phone_number FROM users ORDER BY id ASC';
            
            // 3. Execute the query
            $stmt = $pdo->query($sql);
            
            // 4. Fetch all results
            $users = $stmt->fetchAll();

            // 5. Check if any users were found
            if ($users) {
                
                echo '<table class="data-table">';
                echo '<thead><tr>';
                echo '<th>ID</th>';
                echo '<th>Name</th>';
                echo '<th>Email ID</th>';
                echo '<th>Phone Number</th>';
                echo '</tr></thead>';
                echo '<tbody>';

                // 6. Loop through the results and display each user in a table row
                foreach ($users as $user) {
                    echo '<tr>';
                    // htmlspecialchars prevents XSS attacks when displaying user-supplied data
                    echo '<td>' . htmlspecialchars($user['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['email_id']) . '</td>';
                    echo '<td>' . htmlspecialchars($user['phone_number']) . '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody></table>';

            } else {
                // Message if the table is empty
                echo '<p>The users table is currently empty. Please use the Registration page to add users.</p>';
            }

        } catch (PDOException $e) {
            // Error handling for SQL/Database failures
            echo "<p style='color:red;'>Error fetching data: Could not connect to database or execute query.</p>";
            // For development: echo $e->getMessage();
        }
        ?>
    </div>

</body>
</html>