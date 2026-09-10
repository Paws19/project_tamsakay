<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamsakay | Shuttle Service</title>
    <link rel="icon" type="image/x-icon" href="/Tamsakay/Tamsakay Logo.png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 40%, #a7f3d0 100%);
        }
        
        .btn-primary {
            transition: all 0.25s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(4, 120, 87, 0.4);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- ===== NAVBAR ===== -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                <a href="https://feucavite.edu.ph/" class="flex items-center gap-3">
                    <img 
                        src="https://www.feucavite.edu.ph/wp-content/uploads/2023/12/feucavite-newseal71522-2.png" 
                        alt="FEU Cavite" 
                        class="h-10 md:h-12 w-auto object-contain"
                    >
                </a>
                
                <div class="hidden sm:block">
                    <span class="text-sm font-medium text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-full">
                        Official Shuttle Service
                    </span>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero-gradient relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20 lg:py-24">
            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                
                <!-- Left Content -->
                <div class="text-center lg:text-left order-2 lg:order-1">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight tracking-tight">
                        Tamsakay<br>
                        <span class="text-emerald-700">Shuttle Service</span>
                    </h1>
                    
                    <p class="mt-4 text-xl sm:text-2xl font-semibold text-emerald-800">
                        Ride Like a Tamaraw: Strong, Fast, and Furious!
                    </p>
                    
                    <p class="mt-6 text-base sm:text-lg text-gray-700 leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Tamsakay Shuttle Service is a web application designed to keep students informed about their shuttle driver's status. Whether the driver is on their way, unavailable, or taking a break, you will always be updated in real-time. While waiting for your shuttle, you can also enjoy fun mini-games to pass the time.
                        <br><br>
                        To get started, please register to access all features of the Tamsakay Shuttle Service. Your journey begins here!
                    </p>
                    
                    <!-- Buttons -->
                    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="login_user.php" 
                           class="btn-primary inline-flex items-center justify-center px-8 py-3.5 bg-emerald-700 hover:bg-emerald-800 text-white font-semibold rounded-xl shadow-md">
                            Log in to Tamsakay here
                        </a>
                        
                        <a href="registration_user.php" 
                           class="btn-primary inline-flex items-center justify-center px-8 py-3.5 bg-white hover:bg-gray-50 text-emerald-800 font-semibold rounded-xl border-2 border-emerald-700 shadow-sm">
                            Register to Tamsakay here
                        </a>
                    </div>
                </div>
                
                <!-- Right Side - Logo -->
                <div class="order-1 lg:order-2 flex justify-center">
                    <div class="relative">
                        <div class="absolute inset-0 bg-emerald-200 rounded-full blur-3xl opacity-40 scale-90"></div>
                        <img 
                            src="/Tamsakay/Tamsakay Logo.png" 
                            alt="Tamsakay Logo" 
                            class="relative w-56 sm:w-72 md:w-80 lg:w-96 h-auto drop-shadow-xl"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-emerald-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <p class="text-sm sm:text-base font-medium tracking-wide">
                    &copy; 2024 Tamsakay. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>