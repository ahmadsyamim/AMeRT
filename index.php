<?php
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title><?php echo $title;?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body { font-family: 'Inter', sans-serif;  }
    .hero-section { 
        background: linear-gradient(to right, #FF0000, #1E3A8A);
        background-size: cover;
        background-position: center;
    }
    .btn-green { background-color: #16B981; }
    .btn-green:hover { background-color: #059669; }
    .btn-blue { background-color: #1E3A8A; }
    .btn-blue:hover { background-color: #1E40AF; }
    footer{ border-radius: 6px; padding: 20px; margin-top: 15px;}
    .recycling-item { transition: transform 0.3s ease; }
    .recycling-item:hover { transform: translateY(-5px); }
    .stat-card { transition: all 0.3s ease; }
    .stat-card:hover { 
										transform: translateY(-3px); 
										box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
</style>
</head>
<body class="bg-gray-50 text-gray-800">
<div class="container mx-auto p-4 md:p-8">
    <header class="flex flex-col md:flex-row justify-between items-center bg-white p-4 rounded-xl shadow-lg mb-8">
        <div class="flex justify-between items-center w-full md:w-auto">
            <a href="index.php" class="flex items-center">
                <!-- logo amert -->
				<img src="logo.jpg" alt="Logo" class="w-10 h-10 mr-3 rounded-full">
                <h1 class="text-2xl font-bold text-green-500"><?php echo $title;?></h1>
            </a>
            <button onclick="toggleMenu()" class="md:hidden p-2 rounded-lg hover:bg-green-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 6h16 M4 12h16 M4 18h16"></path>
                </svg>
            </button>
        </div>
        <nav id="mobile-menu" class="mobile-menu md:ml-4 w-full md:w-auto mt-4 md:mt-0 hidden md:block">
			<div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2 w-full">
				<a href="index.php" class="nav-link px-4 py-2 rounded-lg <?php echo isActivePage('index.php'); ?>">Home</a>
				<a href="login_staff.php" class="nav-link px-4 py-2 rounded-lg <?php echo isActivePage('login_staff.php'); ?>">Staff Portal</a>
				<a href="customer.php" class="nav-link px-4 py-2 rounded-lg <?php echo isActivePage('customer.php'); ?>">Customer Portal</a>
				<a href="admin.php" class="nav-link px-4 py-2 rounded-lg <?php echo isActivePage('admin.php'); ?>">Admin Dashboard</a>
				<a href="login.php" class="nav-link px-4 py-2 rounded-lg btn-green text-white font-semibold">Login</a>
			</div>
		</nav>
    </header>

    <main>
        <div class="space-y-8">
            <!-- Hero Section -->
            <section class="relative overflow-hidden py-32 text-center rounded-2xl shadow-2xl bg-gradient-to-br from-emerald-900 via-green-800 to-lime-700">
			  <!-- liquid blobs background -->
			  <div class="absolute inset-0">
				<div class="absolute w-96 h-96 bg-emerald-500/30 rounded-full blur-3xl top-0 left-0 animate-pulse"></div>
				<div class="absolute w-[500px] h-[500px] bg-lime-400/20 rounded-full blur-3xl bottom-0 right-0 animate-[spin_20s_linear_infinite]"></div>
				<div class="absolute w-[400px] h-[400px] bg-white/10 rounded-full blur-2xl top-1/3 left-1/2 transform -translate-x-1/2 animate-[float_6s_ease-in-out_infinite]"></div>
			  </div>

			  <!-- glass card -->
			  <div class="relative z-10 mx-auto max-w-3xl backdrop-blur-2xl bg-white/10 border border-white/20 p-12 rounded-3xl shadow-2xl">
				<h2 class="text-5xl md:text-6xl font-extrabold mb-4 text-white drop-shadow-lg">
				  Welcome to <?php echo $title;?>
				</h2>
				<p class="text-xl mb-8 text-gray-200 leading-relaxed">
				  Revolutionizing recycling through innovation — turning waste into lasting value.
				</p>
				<a href="customer.php"
				   class="inline-block bg-white/20 hover:bg-white/30 text-white font-bold py-3 px-10 rounded-xl text-lg shadow-lg hover:shadow-2xl transition transform hover:scale-105 backdrop-blur-md">
				   Get Started <i class="ml-2 fa-solid fa-arrow-right"></i>
				</a>
			  </div>

			  <!-- floating highlight blob -->
			  <div class="absolute bottom-[-100px] left-1/2 w-[600px] h-[600px] bg-green-400/10 rounded-full blur-[150px] -translate-x-1/2 animate-pulse"></div>
			</section>

			<style>
			@keyframes float 
			{
			  0%, 100% { transform: translateY(0) translateX(-50%); }
			  50% { transform: translateY(-20px) translateX(-50%); }
			}
			</style>
			
			<section class="relative bg-gradient-to-br from-green-900 via-emerald-800 to-lime-700 text-white rounded-2xl shadow-2xl overflow-hidden py-16 px-8">
  <!-- floating orbs background -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-10 left-10 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-green-500/10 rounded-full blur-3xl animate-[spin_25s_linear_infinite]"></div>
  </div>

  <!-- content wrapper -->
  <div class="relative z-10 max-w-5xl mx-auto text-center">
    <h2 class="text-3xl md:text-4xl font-extrabold mb-4 drop-shadow-lg">
      Collaboration with <span class="text-lime-300">Awie Metal</span>
    </h2>

    <p class="text-gray-100 leading-relaxed mb-10 max-w-3xl mx-auto">
      Our partnership with <strong>Awie Metal</strong> merges deep metal recycling expertise with our intelligent waste management technology. 
      Together, we aim to drive operational efficiency, advocate sustainability, and inspire the community to adopt responsible recycling practices.
    </p>

    <!-- glowing glass container for team -->
    <div class="backdrop-blur-xl bg-white/10 border border-white/20 rounded-2xl p-8 shadow-2xl flex flex-wrap justify-center gap-10">
      <!-- Person 1 -->
      <div class="group relative text-center">
        <div class="absolute -inset-1 bg-gradient-to-tr from-lime-400 to-emerald-500 rounded-full blur-lg opacity-0 group-hover:opacity-40 transition duration-500"></div>
        <img src="images/danish.jpg" alt="Danish Hakimi" class="relative w-44 h-44 rounded-full object-cover mx-auto shadow-lg border-4 border-white/30 transition-transform duration-300 group-hover:scale-105">
        <h3 class="mt-4 text-lg font-semibold text-white">Danish Hakimi</h3>
        <p class="text-sm text-lime-200">Programmer</p>
      </div>

      <!-- Person 2 -->
      <div class="group relative text-center">
        <div class="absolute -inset-1 bg-gradient-to-tr from-emerald-400 to-lime-400 rounded-full blur-lg opacity-0 group-hover:opacity-40 transition duration-500"></div>
        <img src="images/farhan.jpg" alt="Iklil Farhan" class="relative w-44 h-44 rounded-full object-cover mx-auto shadow-lg border-4 border-white/30 transition-transform duration-300 group-hover:scale-105">
        <h3 class="mt-4 text-lg font-semibold text-white">Iklil Farhan</h3>
        <p class="text-sm text-lime-200">Team Leader</p>
      </div>

      <!-- Person 3 -->
      <div class="group relative text-center">
        <div class="absolute -inset-1 bg-gradient-to-tr from-green-300 to-lime-500 rounded-full blur-lg opacity-0 group-hover:opacity-40 transition duration-500"></div>
        <img src="images/syafiq.jpg" alt="Syafiq Adlan" class="relative w-44 h-44 rounded-full object-cover mx-auto shadow-lg border-4 border-white/30 transition-transform duration-300 group-hover:scale-105">
        <h3 class="mt-4 text-lg font-semibold text-white">Syafiq Adlan</h3>
        <p class="text-sm text-lime-200">Communication Executive</p>
      </div>
    </div>
  </div>
</section>



            
            <!-- Stats Section -->
<section class="relative rounded-2xl shadow-2xl overflow-hidden py-16 px-8 bg-gradient-to-br from-blue-900 via-emerald-800 to-green-700">
  <!-- Floating background blobs -->
  <div class="absolute inset-0">
    <div class="absolute w-80 h-80 bg-blue-400/20 rounded-full blur-3xl top-10 left-10 animate-pulse"></div>
    <div class="absolute w-[600px] h-[600px] bg-green-400/10 rounded-full blur-3xl bottom-0 right-0 animate-[spin_25s_linear_infinite]"></div>
  </div>

  <div class="relative z-10 text-center text-white">
    <h3 class="text-3xl md:text-4xl font-extrabold mb-4 drop-shadow-lg">Our Impact</h3>
    <p class="text-gray-200 mb-10 max-w-2xl mx-auto">
      Join our growing community in making a difference through responsible recycling practices.
    </p>

    <!-- Stats grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
      
      <!-- Card 1 -->
      <div class="group relative p-8 rounded-2xl backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl hover:scale-105 transition duration-500">
        <div class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-blue-400/20 to-green-300/10 opacity-0 group-hover:opacity-40 blur-xl transition"></div>
        <div class="relative z-10">
          <div class="w-20 h-20 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
            <i class="fa-solid fa-users text-blue-300 text-3xl"></i>
          </div>
          <p class="text-4xl font-extrabold text-blue-300">
            <?php
            $sql = "SELECT COUNT(*) as total_customers FROM customer";
            $result = $connect->query($sql);
            $row = $result->fetch_assoc();
            echo number_format($row['total_customers'] ?? 0, 0);
            ?>
          </p>
          <p class="mt-1 text-gray-200">Community Members</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="group relative p-8 rounded-2xl backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl hover:scale-105 transition duration-500">
        <div class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-green-400/20 to-lime-300/10 opacity-0 group-hover:opacity-40 blur-xl transition"></div>
        <div class="relative z-10">
          <div class="w-20 h-20 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
            <i class="fa-solid fa-weight-scale text-green-300 text-3xl"></i>
          </div>
          <p class="text-4xl font-extrabold text-green-300">
            <?php
            $sql = "SELECT SUM(weight) as total_weight FROM transaction_items ti 
                    JOIN recycling_transactions rt ON ti.transaction_id = rt.transaction_id";
            $result = $connect->query($sql);
            $row = $result->fetch_assoc();
            echo number_format($row['total_weight'] ?? 0, 0);
            ?>
          </p>
          <p class="mt-1 text-gray-200">Kgs Recycled</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="group relative p-8 rounded-2xl backdrop-blur-xl bg-white/10 border border-white/20 shadow-2xl hover:scale-105 transition duration-500">
        <div class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-yellow-400/20 to-orange-300/10 opacity-0 group-hover:opacity-40 blur-xl transition"></div>
        <div class="relative z-10">
          <div class="w-20 h-20 bg-yellow-400/20 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
            <i class="fa-solid fa-coins text-yellow-300 text-3xl"></i>
          </div>
          <p class="text-4xl font-extrabold text-yellow-300">
            <?php
            $sql = "SELECT SUM(total_amount) as total_revenue FROM recycling_transactions";
            $result = $connect->query($sql);
            $row = $result->fetch_assoc();
            echo 'RM' . number_format($row['total_revenue'] ?? 0, 0);
            ?>
          </p>
          <p class="mt-1 text-gray-200">Total Revenue</p>
        </div>
      </div>

    </div>
  </div>
</section>
			
<!-- ================== FLOATING AI BUTTON ================== -->
<button id="aiButton" 
  class="fixed bottom-10 right-10 bg-gradient-to-r from-blue-500 to-cyan-400 hover:from-blue-600 hover:to-cyan-500 text-white p-5 rounded-full shadow-2xl transition-transform duration-300 hover:scale-110">
  <i class="fa-solid fa-robot text-2xl"></i>
</button>

<!-- ================== CAMERA CONTAINER ================== -->
<div id="cameraContainer" 
  class="hidden fixed bottom-28 right-6 border border-white/30 bg-white/10 backdrop-blur-xl p-5 rounded-2xl shadow-[0_0_25px_rgba(0,150,255,0.4)] z-50 w-[380px] transition-all duration-500 scale-95 opacity-0">
  
  <!-- Top bar -->
  <div class="flex justify-between items-center mb-3 border-b border-white/20 pb-2">
    <h2 class="text-cyan-200 font-semibold tracking-wide flex items-center gap-2">
      <i class="fa-solid fa-microchip text-cyan-400"></i> AMeRT AI Scanner
    </h2>
    <button id="closeBtn" class="text-white text-lg font-bold hover:text-red-400 transition">✖</button>
  </div>

  <!-- Camera feed -->
  <div class="relative">
    <video id="cameraFeed" autoplay playsinline class="rounded-xl w-full h-64 border border-white/20 shadow-inner"></video>
    <canvas id="outputCanvas" class="hidden rounded-xl w-full h-64"></canvas>
    <div id="scanOverlay" class="absolute inset-0 rounded-xl overflow-hidden">
      <div class="absolute inset-0 border-2 border-cyan-300/40 animate-pulse rounded-xl"></div>
      <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-cyan-400 to-transparent animate-scan"></div>
    </div>
  </div>

  <!-- Detection result -->
  <div id="resultBox" class="text-cyan-100 text-center mt-3 font-semibold tracking-wide"></div>

  <!-- Control buttons -->
  <div class="flex justify-center gap-3 mt-3">
    <button id="captureBtn" class="bg-cyan-500/20 hover:bg-cyan-500/40 text-white px-4 py-2 rounded-lg border border-cyan-400/40 transition">Capture</button>
    <button id="speakBtn" class="bg-blue-500/20 hover:bg-blue-500/40 text-white px-4 py-2 rounded-lg border border-blue-400/40 transition">🔊 Speak</button>
  </div>
</div>

<!-- ================== STYLES ================== -->
<style>
@keyframes scan {
  0% { top: 0; opacity: 1; }
  50% { top: 100%; opacity: 0.7; }
  100% { top: 0; opacity: 1; }
}
.animate-scan {
  animation: scan 3s linear infinite;
}
</style>

<!-- ✅ Load Roboflow SDK -->
<script src="https://unpkg.com/@roboflow/inference@latest/dist/inference.min.js"></script>



<!-- ✅ AI Live Detection Script -->
<script>
document.addEventListener("DOMContentLoaded", function() 
{
    const aiButton = document.getElementById("aiButton");
    const cameraContainer = document.getElementById("cameraContainer");
    const video = document.getElementById("cameraFeed");
    const resultBox = document.getElementById("resultBox");
    const closeBtn = document.getElementById("closeBtn");

    let stream = null;
    let scanning = false;
    let model = null;

    // Confirm SDK loaded
    console.log("Roboflow SDK:", typeof roboflow);

    // When click AI button
    aiButton.addEventListener("click", async () => 
    {
        cameraContainer.classList.remove("hidden");
        cameraContainer.classList.remove("scale-95", "opacity-0");
        cameraContainer.classList.add("scale-100", "opacity-100");

        try 
        {
            stream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = stream;
            scanning = true;
            await startLiveDetection();
        } 
        catch (err) 
        {
            alert("❌ Failed to access camera: " + err.message);
            console.error(err);
        }
    });

    // When click close
    closeBtn.addEventListener("click", () => 
    {
        scanning = false;
        if (stream) stream.getTracks().forEach(track => track.stop());
        cameraContainer.classList.add("hidden");
        resultBox.textContent = "";
    });

    // Function for detection
    async function startLiveDetection() 
    {
        try 
        {
            resultBox.textContent = "Loading AI model...";
            model = await roboflow
                .auth({
                    publishable_key: "ZWoAedRqBuassvCoog0b"
                })
                .load({
                    model: "amert-image-processing-bjsjn",
                    version: 3
                });

            console.log("✅ Model loaded:", model);
            resultBox.textContent = "Camera ready — scanning live...";

            // Loop detection every second
            while (scanning) 
            {
                const predictions = await model.detect(video);
                console.log("Predictions:", predictions);

                if (predictions.length > 0) 
                {
                    const p = predictions[0];
                    resultBox.innerHTML = `
                        <span class="text-green-400">✅ Detected:</span> 
                        <b>${p.class}</b> 
                        (${(p.confidence * 100).toFixed(1)}%)
                    `;
                } 
                else 
                {
                    resultBox.innerHTML = `
                        <span class="text-red-400">❌ No item detected</span>
                    `;
                }

                await new Promise(r => setTimeout(r, 1000)); // every 1s
            }
        } 
        catch (error) 
        {
            console.error("⚠️ Detection error:", error);
            resultBox.textContent = "⚠️ Detection failed. Check console.";
        }
    }
});
</script>
<script>
document.addEventListener("DOMContentLoaded", async function() {
  console.log("Roboflow object:", typeof roboflow); // test line
  ...
});
</script>



      
            <!-- 🌱 HOW IT WORKS SECTION -->
<!-- How It Works Section with Liquid Glass Effect -->
<div class="relative bg-gradient-to-br from-emerald-600 via-green-600 to-lime-500 p-[2px] rounded-2xl shadow-2xl overflow-hidden mt-10">
  <div class="backdrop-blur-xl bg-white/10 rounded-2xl p-8">
    <h3 class="text-3xl font-bold text-white mb-8 text-center tracking-wide drop-shadow-md">How It Works</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
      <!-- Step 1 -->
      <div class="text-center group">
        <div class="w-24 h-24 bg-gradient-to-tr from-emerald-400 to-lime-300 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
          <i class="fa-solid fa-user-plus text-white text-4xl drop-shadow-md"></i>
        </div>
        <h4 class="font-semibold text-xl text-white mb-2 drop-shadow-md">1. Register</h4>
        <p class="text-emerald-100">Create your account with your basic information and IC number</p>
      </div>

      <!-- Step 2 -->
      <div class="text-center group">
        <div class="w-24 h-24 bg-gradient-to-tr from-lime-400 to-emerald-300 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
          <i class="fa-solid fa-truck-ramp-box text-white text-4xl drop-shadow-md"></i>
        </div>
        <h4 class="font-semibold text-xl text-white mb-2 drop-shadow-md">2. Recycle</h4>
        <p class="text-emerald-100">Bring your recyclables to our collection center for weighing</p>
      </div>
    </div>
  </div>
</div>

<!-- Gallery Section with Liquid Glass + Full Media -->
<div class="relative bg-gradient-to-br from-emerald-600 via-green-600 to-lime-500 p-[2px] rounded-2xl shadow-2xl overflow-hidden mt-10">
  <div class="backdrop-blur-xl bg-white/10 rounded-2xl p-8">
    <h2 class="text-3xl font-bold text-white mb-6 text-center tracking-wide drop-shadow-md">Gallery</h2>

    <div data-core-scroller class="flex space-x-4 overflow-x-auto scrollbar-hide pb-4">
      <!-- Image cards -->
      <img src="images/aluminium 2.JPG" alt="aluminium 2" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/aluminium 3.JPG" alt="aluminium 3" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/aluminium 4.JPG" alt="aluminium 4" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/aluminium 5.JPG" alt="aluminium 5" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/besi.JPG" alt="besi" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/canvas.JPG" alt="canvas" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/compress.JPG" alt="compress" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/e waste.JPG" alt="e waste" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/e waste 2.JPG" alt="e waste 2" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/e waste 3.JPG" alt="e waste 3" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/e waste 4.JPG" alt="e waste 4" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      <img src="images/e waste 5.JPG" alt="e waste 5" class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300" />
      
      <!-- Video -->
      <video src="images/IMG_9657.mov" autoplay muted loop playsinline class="rounded-xl shadow-lg flex-shrink-0 w-64 h-40 object-cover hover:scale-105 transition-transform duration-300"></video>
    </div>
  </div>
</div>


        </div>
    </main>

    <?php include('footer.php');?> <!-- footer -->
</div>

<script>
    function toggleMenu() 
	{
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
        menu.classList.toggle('block');
    }
    
    // Simple animation for stats counting
    document.addEventListener('DOMContentLoaded', function() 
	{
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => 
		{
            card.addEventListener('mouseover', function() 
			{
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 10px 15px -3px rgba(0, 0, 0, 0.1)';
            });
            
            card.addEventListener('mouseout', function() 
			{
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
    });
</script>
</body>
</html>
