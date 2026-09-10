<?php 
session_start(); 
include $_SERVER['DOCUMENT_ROOT'] . '/Tamsakay/db.php'; 

// Enable error reporting for debugging 
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 

// Default profile picture URL 
$default_pic_url = "/Tamsakay/View/User/settings/pfp/tamtam.png"; 
$profile_pic_url = $default_pic_url; 
$message = ''; 

// Ensure the user is logged in 
if (isset($_SESSION['user_id'])) { 
    $user_id = $_SESSION['user_id']; 

    // Retrieve user details
    try { 
        $stmt = $db->prepare(" 
            SELECT ur.first_name, ur.last_name, ur.user_name, ur.passenger_type 
            FROM for_user_registration_tbl ur 
            WHERE ur.user_id = ? LIMIT 1"); 
        
        $stmt->bind_param("i", $user_id); 
        $stmt->execute(); 
        $stmt->bind_result($first_name, $last_name, $username, $passenger_type); 
  
        if ($stmt->fetch()) { 
            // User details retrieved
        } 
         
        $stmt->close(); 
    } catch (Exception $e) { 
        echo "Error retrieving user details: " . $e->getMessage(); 
    } 
     
    // Retrieve the user's current profile picture 
    try { 
        $stmt = $db->prepare("SELECT pic_url FROM profile_pic WHERE user_id = ? LIMIT 1"); 
        $stmt->bind_param("i", $user_id); 
        $stmt->execute(); 
        $stmt->bind_result($pic_url); 

        if ($stmt->fetch() && !empty($pic_url)) { 
            $absolute_path = $_SERVER['DOCUMENT_ROOT'] . $pic_url; 

            if (file_exists($absolute_path)) { 
                $profile_pic_url = htmlspecialchars($pic_url); 
            } else { 
                error_log("Profile picture file not found: " . $absolute_path); 
            } 
        } 
        $stmt->close(); 
    } catch (Exception $e) { 
        echo "Error retrieving profile picture: " . $e->getMessage(); 
    } 

    // Handle Profile Picture Upload
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES["profile_pic"])) { 
        $target_dir = "/Tamsakay/View/User/settings/pfp/"; 
        $target_file = $target_dir . uniqid() . '-' . basename($_FILES["profile_pic"]["name"]); 
        $uploadOk = 1; 
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION)); 
  
        if ($check = getimagesize($_FILES["profile_pic"]["tmp_name"])) { 
            $uploadOk = 1; 
        } else { 
            $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>File is not an image.</div>";
            $uploadOk = 0; 
        } 
  
        if ($_FILES["profile_pic"]["size"] > 2000000) { 
            $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>File is too large (max 2MB).</div>";
            $uploadOk = 0; 
        } 
  
        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) { 
            $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Only JPG, JPEG, PNG, and GIF files are allowed.</div>";
            $uploadOk = 0; 
        } 
  
        if ($uploadOk) { 
            try { 
                $stmt = $db->prepare("SELECT pic_url FROM profile_pic WHERE user_id = ? LIMIT 1"); 
                $stmt->bind_param("i", $user_id); 
                $stmt->execute(); 
                $stmt->bind_result($current_pic_url); 
                if ($stmt->fetch() && !empty($current_pic_url)) { 
                    $current_pic_absolute_path = $_SERVER['DOCUMENT_ROOT'] . $current_pic_url; 
  
                    if (file_exists($current_pic_absolute_path)) { 
                        unlink($current_pic_absolute_path); 
                    } 
                } 
                $stmt->close(); 
  
                $stmt = $db->prepare("DELETE FROM profile_pic WHERE user_id = ?"); 
                $stmt->bind_param("i", $user_id); 
                $stmt->execute(); 
                $stmt->close(); 
  
                $absolute_path = $_SERVER['DOCUMENT_ROOT'] . $target_file; 
                if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $absolute_path)) { 
                    $relative_path = str_replace($_SERVER['DOCUMENT_ROOT'], '', $absolute_path); 
  
                    $stmt = $db->prepare("INSERT INTO profile_pic (user_id, pic_url) VALUES (?, ?)"); 
                    $stmt->bind_param("is", $user_id, $relative_path); 
                    if ($stmt->execute()) { 
                        header("Location: " . $_SERVER['PHP_SELF']); 
                        exit(); 
                    } else { 
                        $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error saving profile picture.</div>";
                    } 
                    $stmt->close(); 
                } else { 
                    $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error uploading your file.</div>";
                } 
            } catch (Exception $e) { 
                $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error: " . $e->getMessage() . "</div>";
            } 
        } 
    } 
  
    // Handle Change Password
    if (isset($_POST['change_password'])) { 
        $new_password = $_POST['new_password']; 
         
        try { 
            $stmt = $db->prepare("UPDATE for_user_registration_tbl SET password = ? WHERE user_id = ?"); 
            $stmt->bind_param("si", $new_password, $user_id);  
            if ($stmt->execute()) { 
                $message = "<div class='bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl mb-6'>Password updated successfully.</div>";
            } else { 
                $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error updating password.</div>";
            } 
            $stmt->close(); 
        } catch (Exception $e) { 
            $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error: " . $e->getMessage() . "</div>";
        } 
    } 

    // Handle Change Username 
    if (isset($_POST['change_username'])) { 
        try { 
            $new_username = $_POST['new_username']; 
            $stmt = $db->prepare("UPDATE for_user_registration_tbl SET user_name = ? WHERE user_id = ?"); 
            $stmt->bind_param("si", $new_username, $user_id); 
            if ($stmt->execute()) { 
                header("Location: " . $_SERVER['PHP_SELF']); 
                exit(); 
            } else { 
                $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error updating username.</div>";
            } 
            $stmt->close(); 
        } catch (Exception $e) { 
            $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error: " . $e->getMessage() . "</div>";
        } 
    } 

    // Handle Delete Profile Picture 
    if (isset($_POST['delete_profile_picture'])) { 
        try { 
            $stmt = $db->prepare("DELETE FROM profile_pic WHERE user_id = ?"); 
            $stmt->bind_param("i", $user_id); 
             
           if ($stmt->execute()) {  
               header("Location: " . $_SERVER['PHP_SELF']);  
               exit();  
           } else {  
               $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error deleting profile picture.</div>";
           }  
           $stmt->close();  
       } catch (Exception $e) {  
           $message = "<div class='bg-red-50 text-red-700 px-4 py-3 rounded-xl mb-6'>Error deleting profile picture.</div>";
       }  
   }  

} else {  
   echo "User is not logged in.";  
   exit();  
} 

$db->close();  
?> 

<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Tamsakay | Settings</title> 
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
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px -4px rgba(4, 120, 87, 0.3);
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }
        
        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 2rem;
            border-radius: 1rem;
            width: 90%;
            max-width: 420px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head> 
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen"> 

    <!-- ===== NAVBAR ===== -->
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <div class="flex items-center gap-3">
                    <img src="/Tamsakay/Tamsakay Logo.png" alt="Tamsakay" class="h-10 w-10 object-contain">
                    <span class="text-xl font-bold text-emerald-800 tracking-tight">Tamsakay</span>
                </div>

                <div class="hidden md:flex items-center gap-6">
                    <a href="/Tamsakay/View/User/dashboard_user.php" class="text-sm font-medium text-gray-600 hover:text-emerald-700">Dashboard</a>
                    <a href="settings_user.php" class="text-sm font-medium text-emerald-700">Settings</a>
                    <a href="/Tamsakay/View/User/logout.php" class="text-sm font-medium text-red-600 hover:text-red-700">Logout</a>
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
                    <a href="/Tamsakay/View/User/dashboard_user.php" class="px-3 py-2 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">Dashboard</a>
                    <a href="settings_user.php" class="px-3 py-2 rounded-lg text-sm font-medium text-emerald-700 bg-emerald-50">Settings</a>
                    <a href="/Tamsakay/View/User/logout.php" class="px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">

        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Settings</h1>
            <p class="mt-1 text-gray-600">Manage your profile and account preferences</p>
        </div>

        <!-- Success / Error Messages -->
        <?php if (!empty($message)) echo $message; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- ===== LEFT: PROFILE CARD ===== -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center">
                    
                    <!-- Profile Picture -->
                    <div class="relative inline-block">
                        <img 
                            src="<?= htmlspecialchars($profile_pic_url); ?>" 
                            onerror="this.onerror=null; this.src='/Tamsakay/View/User/settings/pfp/tamtam.png';"  
                            alt="Profile Picture"
                            class="w-32 h-32 rounded-full object-cover mx-auto border-4 border-emerald-100 shadow-md"
                        >
                    </div>

                    <!-- User Info -->
                    <div class="mt-5">
                        <p class="text-sm text-emerald-600 font-medium">@<?= htmlspecialchars($username) ?></p>
                        <h2 class="text-xl font-bold text-gray-900 mt-1">
                            <?= htmlspecialchars($first_name) ?> <?= htmlspecialchars($last_name) ?>
                        </h2>
                        <p class="mt-2 text-sm text-gray-500">
                            Passenger Type: 
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 ml-1">
                                <?= htmlspecialchars($passenger_type) ?>
                            </span>
                        </p>
                    </div>

                    <!-- Upload Form -->
                    <form action="" method="POST" enctype="multipart/form-data" class="mt-6 space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1 text-left">Change Profile Picture</label>
                            <input 
                                type="file" 
                                name="profile_pic" 
                                accept="image/*" 
                                required
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100"
                            >
                        </div>
                        <button type="submit" class="btn-primary w-full py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold rounded-xl">
                            Upload New Picture
                        </button>
                    </form>

                    <!-- Delete Picture -->
                    <form action="" method="POST" class="mt-3">
                        <button 
                            type="submit" 
                            name="delete_profile_picture" 
                            class="w-full py-2.5 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-xl border border-red-200 transition"
                            onclick="return confirm('Are you sure you want to delete your profile picture?')"
                        >
                            Delete Profile Picture
                        </button>
                    </form>
                </div>
            </div>

            <!-- ===== RIGHT: ACCOUNT MANAGEMENT ===== -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Account Actions Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Account Management</h3>

                    <div class="space-y-4">
                        <!-- Change Password Button -->
                        <button 
                            id="openPasswordModal"
                            class="btn-primary w-full sm:w-auto px-6 py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold rounded-xl"
                        >
                            Change Password
                        </button>

                        <!-- Change Username Button -->
                        <button 
                            id="openModalBtn"
                            class="btn-primary w-full sm:w-auto px-6 py-3 bg-white hover:bg-gray-50 text-emerald-800 font-semibold rounded-xl border-2 border-emerald-600 ml-0 sm:ml-3"
                        >
                            Change Username
                        </button>
                    </div>
                </div>

                <!-- Navigation Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-5">Navigation</h3>
                    
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/Tamsakay/View/User/dashboard_user.php" 
                           class="btn-primary flex-1 text-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl">
                            ← Back to Dashboard
                        </a>
                        
                        <a href="/Tamsakay/View/User/logout.php" 
                           class="flex-1 text-center px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-xl border border-red-200 transition">
                            Logout
                        </a>
                    </div>
                </div>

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

    <!-- ===== CHANGE PASSWORD MODAL ===== -->
    <div id="passwordModal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold text-gray-900">Change Password</h3>
                <span class="close text-2xl text-gray-400 hover:text-gray-600 cursor-pointer">&times;</span>
            </div>
            
            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input 
                        type="password" 
                        name="new_password" 
                        required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                        placeholder="Enter new password"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                        placeholder="Confirm new password"
                    >
                </div>
                <button 
                    type="submit" 
                    name="change_password"
                    class="w-full py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold rounded-xl transition"
                >
                    Update Password
                </button>
            </form>
        </div>
    </div>

    <!-- ===== CHANGE USERNAME MODAL ===== -->
    <div id="changeUsernameModal" class="modal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold text-gray-900">Change Username</h3>
                <span class="close" id="closeModalBtn" class="text-2xl text-gray-400 hover:text-gray-600 cursor-pointer">&times;</span>
            </div>
            
            <form action="" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Username</label>
                    <input 
                        type="text" 
                        name="new_username" 
                        required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none"
                        placeholder="Enter new username"
                    >
                </div>
                <button 
                    type="submit" 
                    name="change_username"
                    class="w-full py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold rounded-xl transition"
                >
                    Update Username
                </button>
            </form>
        </div>
    </div>

    <!-- ===== SCRIPTS ===== -->
    <script>
        // Mobile menu toggle
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Modal elements
        const changeUsernameModal = document.getElementById("changeUsernameModal");
        const passwordModal = document.getElementById("passwordModal");
        const openUsernameBtn = document.getElementById("openModalBtn");
        const openPasswordBtn = document.getElementById("openPasswordModal");
        const closeUsernameSpan = document.getElementById("closeModalBtn");
        const closePasswordSpan = document.getElementsByClassName("close")[0];

        // Open modals
        openUsernameBtn.onclick = function() {
            changeUsernameModal.style.display = "block";
        }
        openPasswordBtn.onclick = function() {
            passwordModal.style.display = "block";
        }

        // Close modals
        closeUsernameSpan.onclick = function() {
            changeUsernameModal.style.display = "none";
        }
        closePasswordSpan.onclick = function() {
            passwordModal.style.display = "none";
        }

        // Close when clicking outside
        window.onclick = function(event) {
            if (event.target == changeUsernameModal) {
                changeUsernameModal.style.display = "none";
            } else if (event.target == passwordModal) {
                passwordModal.style.display = "none";
            }
        }
    </script>

</body> 
</html>