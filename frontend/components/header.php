<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_user = isset($_SESSION['user_id']) ? $_SESSION : null;
$current_role = $_SESSION['role'] ?? "";
$current_name = $_SESSION['user_name'] ?? "";
$page_title   = $page_title ?? "Restaurant System";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> — Restaurant System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #ff6b35;
            --primary-dark: #ff3b2f;
            --dark-bg: #0a0a1a;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--dark-bg);
            color: #fff;
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
        }
        
        /* 3D Canvas Background */
        #bg-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            pointer-events: none;
            display: block;
        }
        
        /* Gradient Overlay */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(10,10,26,0.3) 0%, rgba(5,5,15,0.7) 100%);
            z-index: -1;
            pointer-events: none;
        }
        
        /* Navigation */
        .navbar {
            background: rgba(15, 15, 17, 0.85) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            padding: 0.8rem 0;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
            transition: all 0.3s;
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
            text-shadow: 0 0 10px rgba(255, 107, 53, 0.5);
        }
        
        .nav-link {
            color: #fff !important;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
            transform: translateY(-2px);
        }
        
        /* Main Content */
        main {
            position: relative;
            z-index: 1;
            padding-top: 80px;
            min-height: 100vh;
        }
        
        /* Glass Cards */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            overflow: hidden;
        }
        
        .glass-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-color);
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.2);
        }
        
        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.4);
            color: white;
        }
        
        .btn-outline-custom {
            border: 2px solid var(--primary-color);
            background: transparent;
            border-radius: 50px;
            padding: 10px 28px;
            font-weight: 600;
            color: var(--primary-color);
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-outline-custom:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 70vh;
            display: flex;
            align-items: center;
            text-align: center;
            position: relative;
        }
        
        /* Footer */
        footer {
            background: rgba(15, 15, 17, 0.85);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 50px;
            position: relative;
            z-index: 1;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--dark-bg);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            main {
                padding-top: 70px;
            }
            .hero-section {
                min-height: 50vh;
            }
            .hero-section h1 {
                font-size: 2rem;
            }
            .glass-card {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>

<!-- 3D Canvas Background -->
<canvas id="bg-canvas"></canvas>

<!-- Enhanced 3D Animation Script with Steam & Floating Shapes -->
<script>
(function() {
    const canvas = document.getElementById('bg-canvas');
    if (!canvas) return;
    
    // Scene setup
    const scene = new THREE.Scene();
    scene.background = null;
    scene.fog = new THREE.FogExp2(0x0a0a1a, 0.015);
    
    // Camera
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 6;
    camera.position.y = 1;
    
    // Renderer
    const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    
    // Main Particles (Glowing)
    const particlesCount = 2500;
    const geometry = new THREE.BufferGeometry();
    const positions = new Float32Array(particlesCount * 3);
    const colors = new Float32Array(particlesCount * 3);
    
    // Warm restaurant colors
    const colorPalette = [
        new THREE.Color('#ff6b35'), // Orange
        new THREE.Color('#ff3b2f'), // Red
        new THREE.Color('#ffaa66'), // Light Orange
        new THREE.Color('#ff8c42'), // Warm Orange
        new THREE.Color('#ffb347')  // Peach
    ];
    
    for (let i = 0; i < particlesCount; i++) {
        // Spherical distribution for depth
        const radius = 4 + Math.random() * 4;
        const theta = Math.random() * Math.PI * 2;
        const phi = Math.acos(2 * Math.random() - 1);
        
        positions[i*3] = radius * Math.sin(phi) * Math.cos(theta);
        positions[i*3+1] = radius * Math.sin(phi) * Math.sin(theta) * 0.8;
        positions[i*3+2] = radius * Math.cos(phi);
        
        // Random offset for organic feel
        positions[i*3] += (Math.random() - 0.5) * 1.5;
        positions[i*3+1] += (Math.random() - 0.5) * 1.5;
        positions[i*3+2] += (Math.random() - 0.5) * 1.5;
        
        // Color based on position
        const color = colorPalette[Math.floor(Math.random() * colorPalette.length)].clone();
        const brightness = 0.5 + Math.random() * 0.5;
        color.multiplyScalar(brightness);
        
        colors[i*3] = color.r;
        colors[i*3+1] = color.g;
        colors[i*3+2] = color.b;
    }
    
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
    
    const particleMaterial = new THREE.PointsMaterial({
        size: 0.08,
        vertexColors: true,
        transparent: true,
        opacity: 0.6,
        blending: THREE.AdditiveBlending
    });
    
    const particles = new THREE.Points(geometry, particleMaterial);
    scene.add(particles);
    
    // Steam Particles (Rising)
    const steamCount = 400;
    const steamGeometry = new THREE.BufferGeometry();
    const steamPositions = new Float32Array(steamCount * 3);
    
    for (let i = 0; i < steamCount; i++) {
        steamPositions[i*3] = (Math.random() - 0.5) * 6;
        steamPositions[i*3+1] = Math.random() * 4 - 1;
        steamPositions[i*3+2] = (Math.random() - 0.5) * 5 - 1;
    }
    
    steamGeometry.setAttribute('position', new THREE.BufferAttribute(steamPositions, 3));
    
    const steamMaterial = new THREE.PointsMaterial({
        color: 0xfff3e0,
        size: 0.05,
        transparent: true,
        opacity: 0.3,
        blending: THREE.AdditiveBlending
    });
    
    const steam = new THREE.Points(steamGeometry, steamMaterial);
    scene.add(steam);
    
    // Floating Shapes (Food Icons)
    const shapes = [];
    const shapeColors = [0xff6b35, 0xffaa66, 0xff8c42];
    
    for (let i = 0; i < 60; i++) {
        let geometry;
        const type = Math.floor(Math.random() * 3);
        
        if (type === 0) geometry = new THREE.SphereGeometry(0.12, 8, 8);
        else if (type === 1) geometry = new THREE.BoxGeometry(0.2, 0.2, 0.2);
        else geometry = new THREE.TorusGeometry(0.1, 0.04, 8, 20);
        
        const material = new THREE.MeshStandardMaterial({
            color: shapeColors[Math.floor(Math.random() * shapeColors.length)],
            emissive: 0x442200,
            emissiveIntensity: 0.2,
            roughness: 0.4,
            metalness: 0.1
        });
        
        const shape = new THREE.Mesh(geometry, material);
        shape.position.set(
            (Math.random() - 0.5) * 9,
            Math.random() * 5 - 1,
            (Math.random() - 0.5) * 7 - 2
        );
        shape.userData = {
            speed: 0.003 + Math.random() * 0.005,
            rotSpeed: 0.01 + Math.random() * 0.02,
            floatSpeed: 0.5 + Math.random() * 1,
            offset: Math.random() * Math.PI * 2
        };
        scene.add(shape);
        shapes.push(shape);
    }
    
    // Ambient Light
    const ambientLight = new THREE.AmbientLight(0xfff3e0, 0.5);
    scene.add(ambientLight);
    
    // Mouse Interaction
    let mouseX = 0, mouseY = 0;
    let targetX = 0, targetY = 0;
    
    document.addEventListener('mousemove', (e) => {
        mouseX = (e.clientX / window.innerWidth) - 0.5;
        mouseY = (e.clientY / window.innerHeight) - 0.5;
        targetX = mouseX * 0.8;
        targetY = mouseY * 0.5;
    });
    
    // Animation
    let time = 0;
    
    function animate() {
        requestAnimationFrame(animate);
        time += 0.008;
        
        // Rotate main particles
        particles.rotation.y = time * 0.05;
        particles.rotation.x = Math.sin(time * 0.15) * 0.1;
        
        // Steam rising animation
        const steamPos = steam.geometry.attributes.position.array;
        for (let i = 0; i < steamCount; i++) {
            steamPos[i*3+1] += 0.004;
            if (steamPos[i*3+1] > 4) {
                steamPos[i*3+1] = -2;
                steamPos[i*3] = (Math.random() - 0.5) * 6;
                steamPos[i*3+2] = (Math.random() - 0.5) * 5 - 1;
            }
        }
        steam.geometry.attributes.position.needsUpdate = true;
        
        // Floating shapes animation
        shapes.forEach((shape, i) => {
            shape.position.y += Math.sin(time * 1.2 + shape.userData.offset) * 0.002;
            shape.rotation.x += shape.userData.rotSpeed;
            shape.rotation.y += shape.userData.rotSpeed;
            shape.rotation.z += shape.userData.rotSpeed * 0.5;
        });
        
        // Camera movement with mouse
        camera.position.x += (targetX * 0.5 - camera.position.x) * 0.05;
        camera.position.y += (-targetY * 0.3 - camera.position.y) * 0.05;
        camera.lookAt(0, 0, 0);
        
        renderer.render(scene, camera);
    }
    
    animate();
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });
    
    console.log('3D Background Initialized - Restaurant Theme');
})();
</script>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="/restaurant/frontend/pages/index.php">
            <i class="fas fa-utensils"></i> Restaurant System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/restaurant/frontend/pages/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/restaurant/frontend/pages/menu.php">Menu</a>
                </li>
                
                <?php if (isset($_SESSION['user_id']) && isset($_SESSION['logged_in'])): ?>
                    <?php if ($_SESSION['role'] == 'customer'): ?>
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="/restaurant/frontend/pages/checkout.php">
                                <i class="fas fa-shopping-cart"></i> Cart
                                <span id="cartCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none;">
                                    0
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/restaurant/frontend/pages/my-orders.php">My Orders</a>
                        </li>
                    <?php elseif ($_SESSION['role'] == 'staff'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/restaurant/frontend/pages/staff-dashboard.php">Dashboard</a>
                        </li>
                    <?php elseif ($_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/restaurant/frontend/pages/admin-dashboard.php">Admin Panel</a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm text-white" href="/restaurant/backend/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/restaurant/frontend/pages/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/restaurant/frontend/pages/register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container mt-4">