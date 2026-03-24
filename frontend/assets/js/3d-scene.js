// 3d-scene.js - Hot Food Steam + Floating Icons for Restaurant Website
let scene, camera, renderer;
let steamMesh, particles;
let foods = [];
let mouseX = 0,
  mouseY = 0;
let targetX = 0,
  targetY = 0;

function init3DScene() {
  const canvas = document.getElementById("bg-canvas");
  if (!canvas) return;

  // Scene setup
  scene = new THREE.Scene();
  camera = new THREE.PerspectiveCamera(
    75,
    window.innerWidth / window.innerHeight,
    0.1,
    100,
  );
  camera.position.z = 5;

  renderer = new THREE.WebGLRenderer({
    canvas: canvas,
    alpha: true,
    antialias: true,
  });
  renderer.setSize(window.innerWidth, window.innerHeight);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

  // Gentle ambient light (warm tone)
  const ambientLight = new THREE.AmbientLight(0xfff3e0, 0.6);
  scene.add(ambientLight);

  // Add Steam / Smoke Effect
  steamMesh = createSteamEffect();
  scene.add(steamMesh);

  // Add Soft Background Particles (cloud feel)
  particles = createSoftParticles();
  scene.add(particles);

  // Add Floating Food Icons
  loadAndAddFoods();

  // Mouse movement listener
  document.addEventListener("mousemove", onMouseMove);

  // Handle resize
  window.addEventListener("resize", onWindowResize);

  animate();
}

// ====================== STEAM / SMOKE EFFECT ======================
function createSteamEffect() {
  const count = 250;
  const positions = new Float32Array(count * 3);
  const sizes = new Float32Array(count);

  for (let i = 0; i < count; i++) {
    positions[i * 3] = (Math.random() - 0.5) * 8; // X
    positions[i * 3 + 1] = Math.random() * 4 - 1; // Y (start lower)
    positions[i * 3 + 2] = (Math.random() - 0.5) * 6; // Z

    sizes[i] = Math.random() * 0.18 + 0.08;
  }

  const geometry = new THREE.BufferGeometry();
  geometry.setAttribute("position", new THREE.BufferAttribute(positions, 3));
  geometry.setAttribute("size", new THREE.BufferAttribute(sizes, 1));

  const material = new THREE.PointsMaterial({
    color: 0xfff3e0, // warm steam white
    size: 0.15,
    transparent: true,
    opacity: 0.25,
    depthWrite: false,
    blending: THREE.AdditiveBlending, // heat glow
  });

  const steam = new THREE.Points(geometry, material);
  steam.userData = {
    velocity: new Float32Array(count).map(() => Math.random() * 0.008 + 0.003),
  };
  return steam;
}

// ====================== SOFT CLOUD PARTICLES ======================
function createSoftParticles() {
  const count = 180;
  const positions = new Float32Array(count * 3);

  for (let i = 0; i < count; i++) {
    positions[i * 3] = (Math.random() - 0.5) * 12;
    positions[i * 3 + 1] = Math.random() * 6 - 1;
    positions[i * 3 + 2] = (Math.random() - 0.5) * 10;
  }

  const geometry = new THREE.BufferGeometry();
  geometry.setAttribute("position", new THREE.BufferAttribute(positions, 3));

  const material = new THREE.PointsMaterial({
    color: 0xffd166,
    size: 0.09,
    transparent: true,
    opacity: 0.12,
    depthWrite: false,
    blending: THREE.AdditiveBlending,
  });

  return new THREE.Points(geometry, material);
}

// ====================== FLOATING FOOD ICONS ======================
function loadAndAddFoods() {
  const textureLoader = new THREE.TextureLoader();

  // Replace these paths with your actual images (put them in assets/images/)
  const foodImages = [
    "assets/images/pizza.png",
    "assets/images/burger.png",
    "assets/images/sushi.png",
    "assets/images/ramen.png", // add more if you want
  ];

  foodImages.forEach((path, index) => {
    textureLoader.load(path, (texture) => {
      const geometry = new THREE.PlaneGeometry(1.2, 1.2);
      const material = new THREE.MeshBasicMaterial({
        map: texture,
        transparent: true,
        side: THREE.DoubleSide,
        depthWrite: false,
      });

      const food = new THREE.Mesh(geometry, material);

      food.position.set(
        (Math.random() - 0.5) * 7,
        Math.random() * 3 - 1,
        (Math.random() - 0.5) * 5 - 2,
      );

      food.rotation.x = Math.random() * 0.3 - 0.15;
      food.userData = {
        speed: 0.008 + Math.random() * 0.006,
        offset: index * 2,
      };

      scene.add(food);
      foods.push(food);
    });
  });
}

// ====================== ANIMATION LOOP ======================
function animate() {
  requestAnimationFrame(animate);

  const time = Date.now() * 0.001;

  // Gentle mouse parallax
  targetX = mouseX * 0.0008;
  targetY = mouseY * 0.0006;
  camera.position.x += (targetX - camera.position.x) * 0.05;
  camera.position.y += (targetY - camera.position.y) * 0.05;
  camera.lookAt(0, 0, 0);

  // === Steam rising effect ===
  if (steamMesh) {
    const positions = steamMesh.geometry.attributes.position.array;
    const velocities = steamMesh.userData.velocity;

    for (let i = 0; i < positions.length / 3; i++) {
      positions[i * 3 + 1] += velocities[i]; // move up

      // Reset when too high
      if (positions[i * 3 + 1] > 5) {
        positions[i * 3 + 1] = -2;
        positions[i * 3] = (Math.random() - 0.5) * 8;
      }
    }
    steamMesh.geometry.attributes.position.needsUpdate = true;
  }

  // === Floating foods ===
  foods.forEach((food, i) => {
    if (!food) return;
    food.position.y += Math.sin(time * 1.2 + food.userData.offset) * 0.003;
    food.rotation.y = Math.sin(time * 0.6 + i) * 0.15;
    food.rotation.z = Math.cos(time * 0.4 + i) * 0.08;
  });

  // Very slow rotation of whole scene for life
  scene.rotation.y = Math.sin(time * 0.07) * 0.03;

  renderer.render(scene, camera);
}

// ====================== EVENT HANDLERS ======================
function onMouseMove(event) {
  mouseX = event.clientX - window.innerWidth / 2;
  mouseY = event.clientY - window.innerHeight / 2;
}

function onWindowResize() {
  if (!camera || !renderer) return;
  camera.aspect = window.innerWidth / window.innerHeight;
  camera.updateProjectionMatrix();
  renderer.setSize(window.innerWidth, window.innerHeight);
}

// Start the scene
window.addEventListener("load", init3DScene);
