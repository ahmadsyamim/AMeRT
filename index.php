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
            <div class="hero-section text-white text-center py-16 rounded-xl shadow-2xl">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Welcome to <?php echo $title;?></h2>
                <p class="text-xl mb-8 max-w-2xl mx-auto">Transforming waste into resources through efficient recycling management and rewarding eco-friendly practices</p>
                <a href="customer.php" class="inline-block mt-4 btn-green text-white font-bold py-3 px-8 rounded-lg text-lg shadow-lg hover:shadow-xl transition">Get Started <i class="ml-2 fa-solid fa-arrow-right"></i></a>
            </div>
			
			 <div class="bg-white p-6 rounded-xl shadow-2xl">
                add collaboration description here (tell about collab kitaornag with awie metal)
            </div>
            
            <!-- Stats Section -->
            <div class="bg-white p-6 rounded-xl shadow-2xl">
                <h3 class="text-2xl font-bold text-blue-800 mb-6 text-center">Our Impact</h3>
                <p class="text-gray-600 mb-8 text-center">Join our growing community in making a difference through responsible recycling practices.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="stat-card bg-blue-200 p-6 rounded-lg text-center">
					<!-- the blue thing -->
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-users text-blue-600 text-2xl"></i>
                        </div>
                        <p class="text-3xl font-bold text-blue-600">
                            <?php
							// kira total customer by retrieve data from db
                            $sql = "SELECT COUNT(*) as total_customers FROM customer";
                            $result = $connect->query($sql);
                            $row = $result->fetch_assoc();
                            echo number_format($row['total_customers'] ?? 0, 0);
                            ?>
                        </p>
                        <p class="text-gray-600">Community Members</p>
                    </div>
                    
                    <div class="stat-card bg-green-200 p-6 rounded-lg text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-weight-scale text-green-600 text-2xl"></i>
                        </div>
                        <p class="text-3xl font-bold text-green-600">
                            <?php
                            $sql = "SELECT SUM(weight) as total_weight FROM transaction_items ti 
                                    JOIN recycling_transactions rt ON ti.transaction_id = rt.transaction_id";
                            $result = $connect->query($sql);
                            $row = $result->fetch_assoc();
                            echo number_format($row['total_weight'] ?? 0, 0);
                            ?>
                        </p>
                        <p class="text-gray-600">Kgs Recycled</p>
                    </div>
                    
                    <div class="stat-card bg-yellow-200 p-6 rounded-lg text-center">
                        <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-coins text-yellow-600 text-2xl"></i>
                        </div>
                        <p class="text-3xl font-bold text-yellow-600">
                            <?php
                            $sql = "SELECT SUM(total_amount) as total_revenue FROM recycling_transactions";
                            $result = $connect->query($sql);
                            $row = $result->fetch_assoc();
                            echo 'RM' . number_format($row['total_revenue'] ?? 0, 0);
                            ?>
                        </p>
                        <p class="text-gray-600">Total Revenue</p>
                    </div>
                </div>
            </div>
			
<!-- ================== FLOATING AI BUTTON ================== -->
<button id="aiButton" 
  class="fixed bottom-10 right-10 bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg transition">
  Ask AMeRT AI
</button>

<!-- ================== CAMERA CONTAINER ================== -->
<div id="cameraContainer" 
  class="hidden fixed bottom-28 right-6 border-2 border-blue-600 bg-black p-3 rounded-xl shadow-xl z-50">
  
  <!-- Top bar -->
  <div class="flex justify-between items-center mb-2">
    <h2 class="text-white font-semibold">AMeRT AI Scanner</h2>
    <button id="closeBtn" class="text-white text-xl font-bold hover:text-red-500">✖</button>
  </div>

  <!-- Camera feed -->
  <video id="cameraFeed" autoplay playsinline class="rounded-lg w-80 h-64"></video>
  <canvas id="outputCanvas" class="hidden rounded-lg w-80 h-64"></canvas>

  <!-- Detection result -->
  <div id="resultBox" class="text-white text-center mt-2 font-semibold"></div>
</div>

<!-- ✅ Load Roboflow Inference Library -->
<script src="https://cdn.roboflow.com/inference/inference-latest.js"></script>

<script>
const API_URL = "https://detect.roboflow.com/amert-image-processing-bjsjn/3";
const API_KEY = "ZWoAedRqBuassvCoog0b";

const aiButton = document.getElementById("aiButton");
const cameraContainer = document.getElementById("cameraContainer");
const closeBtn = document.getElementById("closeBtn");
const video = document.getElementById("cameraFeed");
const resultBox = document.getElementById("resultBox");

let stream = null;
let scanning = false;

aiButton.addEventListener("click", async () => 
{
  cameraContainer.classList.remove("hidden");

  try 
  {
    stream = await navigator.mediaDevices.getUserMedia({ video: true });
    video.srcObject = stream;
    scanning = true;
    startScanning();
  } 
  catch (err) 
  {
    alert("Failed to access camera: " + err.message);
  }
});

closeBtn.addEventListener("click", () => 
{
  cameraContainer.classList.add("hidden");
  scanning = false;
  if (stream) 
  {
    const tracks = stream.getTracks();
    tracks.forEach(track => track.stop());
  }
  resultBox.textContent = "";
});

async function scanFrame(video) 
{
  const canvas = document.createElement("canvas");
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext("2d");
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

  const blob = await new Promise(resolve => canvas.toBlob(resolve, "image/jpeg"));
  const formData = new FormData();
  formData.append("file", blob);

  try 
  {
    const res = await fetch(`${API_URL}?api_key=${API_KEY}`, {
      method: "POST",
      body: formData
    });

    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();
    console.log(data);

    if (data?.predictions?.length > 0) 
    {
      const detected = data.predictions[0].class;
      resultBox.textContent = "✅ Detected: " + detected;
    } 
    else 
    {
      resultBox.textContent = "❌ No detection";
    }

  } 
  catch (err) 
  {
    console.error(err);
    resultBox.textContent = "⚠️ Scan failed";
  }
}

async function startScanning() 
{
  while (scanning) 
  {
    await scanFrame(video);
    await new Promise(r => setTimeout(r, 2000)); // scan every 2 seconds
  }
}
</script>
<!--
<script>
  // ===============================
  // AMeRT AI Live Object Detection
  // ===============================
  const API_INFO = {
    model: "amert-image-processing-bjsjn", // 👈 Replace if your model ID differs
    version: 3,
    publishable_key: "rf_oPdggW92N4R6u4Fne3oB9AkWdHc2"
  };

  const aiButton = document.getElementById("aiButton");
  const closeBtn = document.getElementById("closeBtn");
  const cameraContainer = document.getElementById("cameraContainer");
  const video = document.getElementById("cameraFeed");
  const canvas = document.getElementById("outputCanvas");
  const ctx = canvas.getContext("2d");
  const resultBox = document.getElementById("resultBox");

  let model, scanning = false, stream;

  // ===== Load camera and AI =====
  async function initScanner()
  {
    try {
      // Show container
      cameraContainer.classList.remove("hidden");

      // Access camera
      stream = await navigator.mediaDevices.getUserMedia({ video: true });
      video.srcObject = stream;

      // Load model from Roboflow
      model = await roboflow.load(API_INFO);
      scanning = true;
      scanFrame();
    } 
    catch (err) {
      alert("Camera or model failed to load.");
      console.error(err);
    }
  }

  // ===== Live detection =====
  async function scanFrame()
  {
    if (!model || !scanning) return;

    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    const predictions = await model.detect(video);

    // Clear and redraw frame
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    // Draw boxes & show label
    if (predictions.length > 0)
    {
      resultBox.textContent = `Detected: ${predictions[0].class} (${(predictions[0].confidence * 100).toFixed(1)}%)`;
      predictions.forEach(pred =>
      {
        ctx.strokeStyle = "#00FF00";
        ctx.lineWidth = 2;
        ctx.strokeRect(
          pred.bbox.x - pred.bbox.width / 2,
          pred.bbox.y - pred.bbox.height / 2,
          pred.bbox.width,
          pred.bbox.height
        );
        ctx.fillStyle = "#00FF00";
        ctx.fillText(pred.class, pred.bbox.x, pred.bbox.y - 5);
      });
    } 
    else {
      resultBox.textContent = "No object detected.";
    }

    requestAnimationFrame(scanFrame);
  }

  // ===== Stop camera =====
  function stopScanner()
  {
    scanning = false;
    if (stream) stream.getTracks().forEach(track => track.stop());
    cameraContainer.classList.add("hidden");
    resultBox.textContent = "";
  }

  // ===== Event listeners =====
  aiButton.addEventListener("click", initScanner);
  closeBtn.addEventListener("click", stopScanner);
</script>
-->

            
            <!-- How It Works Section -->
            <div class="bg-white p-6 rounded-xl shadow-2xl">
                <h3 class="text-2xl font-bold text-blue-800 mb-6 text-center">How It Works</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-user-plus text-blue-600 text-3xl"></i>
                        </div>
                        <h4 class="font-semibold text-lg mb-2">1. Register</h4>
                        <p class="text-gray-600">Create your account with your basic information and IC number</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-truck-ramp-box text-green-600 text-3xl"></i>
                        </div>
                        <h4 class="font-semibold text-lg mb-2">2. Recycle</h4>
                        <p class="text-gray-600">Bring your recyclables to our collection center for weighing</p>
                    </div>
                </div>
            </div>
			
			<div class="bg-white p-6 rounded-xl shadow-2xl">
				<h2 class="text-xl font-semibold mb-4">Gallery</h2>
  
				<div data-core-scroller class="rf-card-scroller flex space-x-4 overflow-x-auto scrollbar-hide">
					<!-- Image cards -->
					<img src="images/aluminium 2.JPG" 
					 alt="Image 1" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover"/>
					 
					<img src="images/aluminium 3.JPG" 
					 alt="Image 2" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					<img src="images/aluminium 4.JPG" 
					 alt="Image 3" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					<img src="images/aluminium 5.JPG" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/besi.JPG" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/canvas.JPG" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/compress.HEIC" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/e waste.HEIC" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/e waste 2.HEIC" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/e waste 3.HEIC" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/e waste 4.HEIC" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/e waste 5.HEIC" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <img src="images/e waste 4.HEIC" 
					 alt="Image 4" 
					 class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover" />
					 
					 <video 
					  src="images/IMG_9657.mov" 
					  autoplay 
					  muted 
					  loop 
					  playsinline
					  class="rounded-xl shadow-md flex-shrink-0 w-64 h-40 object-cover">
					</video>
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
