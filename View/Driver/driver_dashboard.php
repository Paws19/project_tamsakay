<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/Tamsakay/db.php';

// Ensure driver is logged in
if (!isset($_SESSION['driver_logged_in']) || $_SESSION['driver_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['driver_id'])) {
    echo 'Driver ID not set in session.';
    exit();
}

$driver_id = $_SESSION['driver_id'];

// Retrieve driver's first name
$retrieve_firstname = "SELECT driver_first_name FROM for_driver_registration_tbl WHERE driver_id = ?";
if ($stmt = $db->prepare($retrieve_firstname)) {
    $stmt->bind_param("i", $driver_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $driver_first_name = $row['driver_first_name'];
    } else {
        echo '<div class="alert alert-danger">Driver not found.</div>';
        exit();
    }
} else {
    echo '<div class="alert alert-danger">Error retrieving driver first name.</div>';
    exit();
}

// Handle status update
if (isset($_POST['status'])) {
    $status = $_POST['status'];
    $driver_id = $_SESSION['driver_id'] ?? null;

    if ($driver_id === null) {
        echo json_encode(["success" => false, "message" => "Driver ID is missing."]);
        exit;
    }

    $insert_query = "
        INSERT INTO driver_status (driver_id, status_driver, Online_status) 
        VALUES (?, ?, 'Online') 
        ON DUPLICATE KEY UPDATE 
            status_driver = VALUES(status_driver),
            Online_status = 'Online'
    ";

    if ($stmt = $db->prepare($insert_query)) {
        $stmt->bind_param("is", $driver_id, $status);

        if ($stmt->execute()) {
            echo '<script>
                alert("Status updated successfully!\\nStatus: ' . addslashes($status) . '");
                window.location="driver_dashboard.php";
            </script>';
        } else {
            echo json_encode(["success" => false, "message" => "Error updating status: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Failed to prepare statement."]);
    }
}

// Query to count passengers per location
$SELECT = "SELECT location, COUNT(*) as total_passenger 
           FROM passenger_logs_hed_tbl 
           WHERE location IN ('HED', 'BED', 'MAINGATE', 'WALTERMART') 
           GROUP BY location";

$execute = mysqli_query($db, $SELECT);

$passengerCounts = [
    'HED' => 0, 
    'BED' => 0, 
    'MAINGATE' => 0, 
    'WALTERMART' => 0
];

while ($row = mysqli_fetch_assoc($execute)) {
    $location = $row['location'];
    $passengerCounts[$location] = $row['total_passenger'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamsakay | Driver Dashboard</title>
    <link rel="icon" type="image/x-icon" href="/Tamsakay/Tamsakay Logo.png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        .btn-action {
            transition: all 0.25s ease;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen">

    <!-- ===== NAVBAR ===== -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <img src="/Tamsakay/Tamsakay Logo.png" alt="Tamsakay" class="h-10 w-10 object-contain">
                    <span class="text-xl font-bold text-emerald-800 tracking-tight">Tamsakay</span>
                </div>

                <!-- Desktop Links -->
                <div class="hidden md:flex items-center gap-6">
                    <a href="driver_dashboard.php" class="text-sm font-medium text-emerald-700">Dashboard</a>
                    <a href="/Tamsakay/View/Driver/settings_driver/setting_driver.php" class="text-sm font-medium text-gray-600 hover:text-emerald-700">Settings</a>
                    <a href="logout.php" class="text-sm font-medium text-red-600 hover:text-red-700">Logout</a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="flex flex-col gap-2 pt-2">
                    <a href="driver_dashboard.php" class="px-3 py-2 rounded-lg text-sm font-medium text-emerald-700 bg-emerald-50">Dashboard</a>
                    <a href="/Tamsakay/View/Driver/settings_driver/setting_driver.php" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Settings</a>
                    <a href="logout.php" class="px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">

        <!-- Welcome -->
        <div class="mb-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                Hi, <span class="text-emerald-700"><?php echo htmlspecialchars($driver_first_name); ?></span>! 😊
            </h1>
            <p class="mt-2 text-gray-600 text-lg">Manage your shuttle status and drop-offs</p>
        </div>

        <!-- ===== PASSENGER COUNTS ===== -->
        <div class="mb-12">
            <h2 class="text-xl font-bold text-gray-900 mb-5">Waiting Passengers</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- HED -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="font-bold text-lg">H</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">HED</h3>
                    <p id="hed-count" class="text-3xl font-extrabold text-emerald-700 mt-2">
                        <?php echo $passengerCounts['HED']; ?>
                    </p>
                    <p class="text-sm text-gray-500 mt-1">students waiting</p>
                    <button onclick="dropOff('HED')" 
                            class="btn-action mt-5 w-full py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold rounded-xl">
                        Drop Off
                    </button>
                </div>

                <!-- BED -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition">
                    <div class="w-12 h-12 bg-cyan-100 text-cyan-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="font-bold text-lg">B</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">BED</h3>
                    <p id="bed-count" class="text-3xl font-extrabold text-cyan-700 mt-2">
                        <?php echo $passengerCounts['BED']; ?>
                    </p>
                    <p class="text-sm text-gray-500 mt-1">students waiting</p>
                    <button onclick="dropOff('BED')" 
                            class="btn-action mt-5 w-full py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white font-semibold rounded-xl">
                        Drop Off
                    </button>
                </div>

                <!-- MAIN GATE -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition">
                    <div class="w-12 h-12 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="font-bold text-lg">G</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Main Gate</h3>
                    <p id="maingate-count" class="text-3xl font-extrabold text-amber-700 mt-2">
                        <?php echo $passengerCounts['MAINGATE']; ?>
                    </p>
                    <p class="text-sm text-gray-500 mt-1">students waiting</p>
                    <button onclick="dropOff('MAINGATE')" 
                            class="btn-action mt-5 w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-xl">
                        Drop Off
                    </button>
                </div>

                <!-- WALTERMART -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition">
                    <div class="w-12 h-12 bg-lime-100 text-lime-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="font-bold text-lg">W</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Walter Mart</h3>
                    <p id="walter-count" class="text-3xl font-extrabold text-lime-700 mt-2">
                        <?php echo $passengerCounts['WALTERMART']; ?>
                    </p>
                    <p class="text-sm text-gray-500 mt-1">students waiting</p>
                    <button onclick="dropOff('WALTERMART')" 
                            class="btn-action mt-5 w-full py-2.5 bg-lime-600 hover:bg-lime-700 text-white font-semibold rounded-xl">
                        Drop Off
                    </button>
                </div>

            </div>
        </div>

        <!-- ===== STATUS SECTION ===== -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-2">Update Your Status</h2>
            <p class="text-gray-600 mb-6">Let students know where you are</p>

            <form method="POST">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    
                    <button type="submit" name="status" value="On Break" 
                            class="btn-action py-4 px-6 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl">
                        On Break
                    </button>

                    <button type="submit" name="status" value="On the Way HED" 
                            class="btn-action py-4 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl">
                        On the Way → HED
                    </button>

                    <button type="submit" name="status" value="On the Way MAINGATE" 
                            class="btn-action py-4 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl">
                        On the Way → Main Gate
                    </button>

                    <button type="submit" name="status" value="On the Way WALTERMART" 
                            class="btn-action py-4 px-6 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl">
                        On the Way → Walter Mart
                    </button>

                    <button type="submit" name="status" value="Not Available" 
                            class="btn-action py-4 px-6 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-xl">
                        Not Available
                    </button>
                </div>
            </form>

            <div class="mt-8 p-4 bg-gray-50 rounded-xl text-center">
                <p class="text-sm text-gray-500">Current Status</p>
                <p id="current-status" class="text-xl font-bold text-emerald-700 mt-1">
                    <?php echo isset($status) ? htmlspecialchars($status) : "None"; ?>
                </p>
            </div>
        </div>

    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-emerald-900 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <p class="text-center text-sm font-medium">
                &copy; 2024 Tamsakay. All rights reserved.
            </p>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script>
        // Mobile menu toggle
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Drop Off function
        function dropOff(location) {
            $.ajax({
                type: "POST",
                url: "drop_off.php",
                data: { location: location },
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        // Update the correct count element
                        let countId = location.toLowerCase() + '-count';
                        if (location === 'WALTERMART') {
                            countId = 'walter-count';
                        }
                        document.getElementById(countId).innerText = "0";
                        alert(response.message);
                    } else {
                        alert("Error: " + response.message);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.log("AJAX error:", textStatus, errorThrown);
                    alert("Failed to update drop-off. Please try again.");
                }
            });
        }
    </script>

</body>
</html>