<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login_user.php");
    exit();
}

// Database connection
include $_SERVER['DOCUMENT_ROOT'] . '/Tamsakay/db.php';

// Initialize variables
$is_user_in_log = false;
$user_id = intval($_SESSION['user_id']);
$first_name = "User";

// Fetch the username from for_user_registration_tbl
$username_query = "SELECT first_name FROM for_user_registration_tbl WHERE user_id = ?";
if ($stmt = $db->prepare($username_query)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($fetched_username);
    if ($stmt->fetch()) {
        $first_name = $fetched_username;
    }
    $stmt->close();
}

$user_location = null;
$valid_locations = ['HED', 'BED', 'MAINGATE'];

// Fetch the user's location from passenger_logs_hed_tbl
$sql = "SELECT location FROM passenger_logs_hed_tbl WHERE user_id = ?";
if ($stmt = $db->prepare($sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($location);
    if ($stmt->fetch()) {
        $is_user_in_log = true;
        $user_location = $location;
    }
    $stmt->close();
}

// Double-check if user_id exists in passenger_logs_hed_tbl
$sql = "SELECT COUNT(*) as count FROM passenger_logs_hed_tbl WHERE user_id = ?";
if ($stmt = $db->prepare($sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    if ($row['count'] > 0) {
        $is_user_in_log = true;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamsakay | User Dashboard</title>
    <link rel="icon" type="image/x-icon" href="/Tamsakay/Tamsakay Logo.png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        .btn-primary {
            transition: all 0.25s ease;
        }
        
        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(4, 120, 87, 0.35);
        }
        
        .btn-primary:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen">

    <!-- ===== NAVBAR ===== -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-18">
                
                <!-- Logo + Brand -->
                <div class="flex items-center gap-3">
                    <img src="/Tamsakay/Tamsakay Logo.png" alt="Tamsakay" class="h-10 w-10 object-contain">
                    <span class="text-xl font-bold text-emerald-800 tracking-tight">Tamsakay</span>
                </div>

                <!-- Desktop Links -->
                <div class="hidden md:flex items-center gap-6">
                    <a href="dashboard_user.php" class="text-sm font-medium text-emerald-700 hover:text-emerald-900">Dashboard</a>
                    <a href="settings/settings_user.php" class="text-sm font-medium text-gray-600 hover:text-emerald-700">Settings</a>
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
                    <a href="dashboard_user.php" class="px-3 py-2 rounded-lg text-sm font-medium text-emerald-700 bg-emerald-50">Dashboard</a>
                    <a href="settings/settings_user.php" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Settings</a>
                    <a href="logout.php" class="px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">

        <!-- Welcome Section -->
        <div class="mb-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900">
                Welcome, <span class="text-emerald-700"><?php echo htmlspecialchars($first_name); ?></span>! 😊
            </h1>
            <p class="mt-2 text-gray-600 text-lg">Ready to ride like a Tamaraw?</p>
        </div>

        <!-- Action Buttons Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 mb-10">
            <h2 class="text-lg font-semibold text-gray-900 mb-5">Quick Actions</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                
                <!-- Scan QR -->
                <a href="scanner.php" class="btn-primary flex items-center justify-center gap-2 px-6 py-4 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold rounded-xl shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                    </svg>
                    Scan QR Code
                </a>

                <!-- Waiting Room HED -->
                <a href="/Tamsakay/View/Admin/qr/User/waiting_room_hed.php" 
                   class="btn-primary flex items-center justify-center px-6 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl shadow-sm
                   <?php echo ($is_user_in_log && $user_location === 'HED') ? '' : 'opacity-45 cursor-not-allowed pointer-events-none'; ?>">
                    Go to Waiting Room HED
                </a>

                <!-- Waiting Room BED -->
                <a href="/Tamsakay/View/Admin/qr/User/waiting_room_bed.php" 
                   class="btn-primary flex items-center justify-center px-6 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl shadow-sm
                   <?php echo ($is_user_in_log && $user_location === 'BED') ? '' : 'opacity-45 cursor-not-allowed pointer-events-none'; ?>">
                    Go to Waiting Room BED
                </a>

                <!-- Waiting Room Gate -->
                <a href="/Tamsakay/View/Admin/qr/User/waiting_room_gate.php" 
                   class="btn-primary flex items-center justify-center px-6 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl shadow-sm
                   <?php echo ($is_user_in_log && $user_location === 'MAINGATE') ? '' : 'opacity-45 cursor-not-allowed pointer-events-none'; ?>">
                    Go to Waiting Room Gate
                </a>

                <!-- Waiting Room Waltermart -->
                <a href="/Tamsakay/View/Admin/qr/User/waiting_room_walter.php" 
                   class="btn-primary flex items-center justify-center px-6 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl shadow-sm
                   <?php echo ($is_user_in_log && $user_location === 'WALTERMART') ? '' : 'opacity-45 cursor-not-allowed pointer-events-none'; ?>">
                    Go to Waiting Room Waltermart
                </a>
            </div>
        </div>

        <!-- Available Drivers Section -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Available Drivers</h2>

            <?php
            $available_drivers = "
                SELECT 
                    for_driver_registration_tbl.driver_first_name, 
                    for_driver_registration_tbl.driver_last_name, 
                    driver_status.Online_status,
                    create_shuttle_tbl.vehicle_type, 
                    driver_status.status_driver, 
                    driver_profile_pic.picture_url AS driver_picture_url
                FROM for_driver_registration_tbl 
                INNER JOIN create_shuttle_tbl ON for_driver_registration_tbl.driver_id = create_shuttle_tbl.driver_id
                INNER JOIN driver_status ON for_driver_registration_tbl.driver_id = driver_status.driver_id
                LEFT JOIN driver_profile_pic ON for_driver_registration_tbl.driver_id = driver_profile_pic.driver_id
                WHERE driver_status.Online_status = 'Online'
            ";

            $execute = mysqli_query($db, $available_drivers);

            if (!$execute) {
                echo '<div class="bg-red-50 text-red-700 p-4 rounded-xl">Error in query: ' . mysqli_error($db) . '</div>';
            } else {
                if (mysqli_num_rows($execute) > 0) {
                    echo '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">';
                    
                    while ($row = mysqli_fetch_assoc($execute)) {
                        $driver_first_name = $row['driver_first_name'];
                        $driver_last_name  = $row['driver_last_name'];
                        $driver_picture_url = $row['driver_picture_url'] ?? '/Tamsakay/View/Driver/settings_driver/pfp/driver_tamtam.png';
                        $vehicle_type = $row['vehicle_type'];
                        $status_driver = $row['status_driver'];
                        ?>
                        
                        <!-- Driver Card -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                            <div class="p-6 text-center">
                                <img 
                                    src="<?php echo htmlspecialchars($driver_picture_url); ?>" 
                                    alt="Driver Picture" 
                                    class="w-28 h-28 rounded-full object-cover mx-auto border-4 border-emerald-100 shadow-sm"
                                >
                                
                                <h3 class="mt-4 text-xl font-bold text-gray-900">
                                    <?php echo htmlspecialchars($driver_first_name . ' ' . $driver_last_name); ?>
                                </h3>
                                
                                <div class="mt-4 space-y-2 text-sm">
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="text-gray-500">Status:</span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            <?php echo htmlspecialchars($status_driver); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="text-gray-500">Shuttle:</span>
                                        <span class="font-medium text-orange-600">
                                            <?php echo htmlspecialchars($vehicle_type); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php
                    }
                    
                    echo '</div>';
                } else {
                    echo '
                    <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
                        <div class="text-5xl mb-4">😔</div>
                        <p class="text-lg text-gray-600 font-medium">No drivers are currently online.</p>
                        <p class="text-sm text-gray-400 mt-1">Please check back later.</p>
                    </div>';
                }
            }
            ?>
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

    <!-- Mobile Menu Script -->
    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

</body>
</html>