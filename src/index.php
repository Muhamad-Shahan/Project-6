<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo Management System</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('zoo.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            margin: 0;
            padding: 0;
            color: #ffffff; /* Ensure text is visible on the background */
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.7); /* Semi-transparent background */
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: #000000; /* Ensure text inside container is readable */
        }

        .logo {
            text-align: center;
            margin: 20px 0;
        }

        .logo img {
            max-width: 20%;
            height: auto;
            border-radius: 50%; /* Make the image round */
        }

        .menu {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .menu-section {
            flex: 1;
            min-width: 300px;
            margin: 10px;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            position: relative;
            background-color: rgba(255, 255, 255, 0.6); /* Same opacity for all sections */
        }

        .menu-section:hover {
            transform: translateY(-10px);
        }

        .menu-section h2 {
            font-size: 1.5em;
            margin-bottom: 20px;
            color: #00796b;
            border-bottom: 2px solid #80cbc4;
            padding-bottom: 5px;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 15px;
        }

        a {
            text-decoration: none;
            color: #ffffff;
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            background-color: #00796b;
            transition: background-color 0.3s ease;
        }

        a:hover {
            background-color: #004d40;
        }

        @media (max-width: 768px) {
            .menu-section {
                width: 100%;
                margin: 10px 0;
            }

            .logo img {
                max-width: 30%; /* Increase size on smaller screens */
            }
        }

        @media (max-width: 480px) {
            .logo img {
                max-width: 40%; /* Further increase size on the smallest screens */
            }
        }
    </style>
</head>
<body>
    <div class="logo">
        <img src="logo.jpg" alt="Zoo Logo">
    </div>
    <div class="container">
        <div class="menu">
            <div class="menu-section animal-management">
                <h2>Animal Management</h2>
                <ul>
                    <li><a href="animal/create.php">Add Animal</a></li>
                    <li><a href="animal/read.php">View Animals</a></li>
                    <!-- <li><a href="animal/update.php">Update Animal</a></li> -->
                    <li><a href="animal/delete.php">Delete Animal</a></li>
                </ul>
            </div>
            <div class="menu-section visitor-management">
                <h2>Visitor Management</h2>
                <ul>
                    <li><a href="visitor/create.php">Add Visitor</a></li>
                    <li><a href="visitor/read.php">View Visitors</a></li>
                    <!-- <li><a href="visitor/update.php">Update Visitor</a></li> -->
                    <li><a href="visitor/delete.php">Delete Visitor</a></li>
                </ul>
            </div>
            <div class="menu-section staff-management">
                <h2>Staff Management</h2>
                <ul>
                    <li><a href="staff/create.php">Add Staff</a></li>
                    <li><a href="staff/read.php">View Staff</a></li>
                    <!-- <li><a href="staff/update.php">Update Staff</a></li> -->
                    <li><a href="staff/delete.php">Delete Staff</a></li>
                </ul>
            </div>
            <div class="menu-section ticket-management">
                <h2>Ticket Management</h2>
                <ul>
                    <li><a href="ticket/create.php">Issue Ticket</a></li>
                    <li><a href="ticket/read.php">View Tickets</a></li>
                    <!-- <li><a href="ticket/update.php">Update Ticket</a></li> -->
                    <li><a href="ticket/delete.php">Delete Ticket</a></li>
                </ul>
            </div>
            <div class="menu-section health-record-management">
                <h2>Health Record Management</h2>
                <ul>
                    <li><a href="healthrecord/create.php">Add Health Record</a></li>
                    <li><a href="healthrecord/read.php">View Health Records</a></li>
                    <!-- <li><a href="healthrecord/update.php">Update Health Record</a></li> -->
                    <li><a href="healthrecord/delete.php">Delete Health Record</a></li>
                </ul>
            </div>
            <div class="menu-section maintenance-management">
                <h2>Maintenance Management</h2>
                <ul>
                    <li><a href="maintenance/create.php">Add Maintenance Record</a></li>
                    <li><a href="maintenance/read.php">View Maintenance Records</a></li>
                    <!-- <li><a href="maintenance/update.php">Update Maintenance Record</a></li> -->
                    <li><a href="maintenance/delete.php">Delete Maintenance Record</a></li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
