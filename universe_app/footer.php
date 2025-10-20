    </main>
    <!-- Footer -->
    <footer class="w-full py-8 text-center text-gray-500 text-sm">
        <p>&copy; 2024 CosmoPedia. Dibuat dengan cinta untuk alam semesta.</p>
    </footer>

    <!-- JavaScript to handle data and 3D models -->
    <script>
document.addEventListener('DOMContentLoaded', () => {

    // Embed PHP data into JavaScript
    const cosmicData = <?php echo json_encode($cosmicData); ?>;
    // index.php bagian atas
    const jsonData = <?php echo file_get_contents('data.json'); ?>;


    // Function to create and manage a 3D canvas
    const create3DScene = (canvasId, isGalaxy = false) => {
        const canvas = document.getElementById(canvasId);
        if (!canvas) {
            return null;
        }

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, canvas.clientWidth / canvas.clientHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({
            canvas: canvas,
            antialias: true,
            alpha: true
        });
        renderer.setSize(canvas.clientWidth, canvas.clientHeight);

        const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
        scene.add(ambientLight);
        const pointLight = new THREE.PointLight(0xffffff, 1);
        pointLight.position.set(5, 5, 5);
        scene.add(pointLight);

        let object;
        if (isGalaxy) {
            const starGeometry = new THREE.BufferGeometry();
            const starVertices = [];
            const starMaterial = new THREE.PointsMaterial({
                color: 0xffffff,
                size: 0.05
            });
            for (let i = 0; i < 5000; i++) {
                starVertices.push(THREE.MathUtils.randFloatSpread(20), THREE.MathUtils.randFloatSpread(20),
                    THREE.MathUtils.randFloatSpread(20));
            }
            starGeometry.setAttribute('position', new THREE.Float32BufferAttribute(starVertices, 3));
            object = new THREE.Points(starGeometry, starMaterial);
        } else {
            const geometry = new THREE.SphereGeometry(1, 64, 64);
            const material = new THREE.MeshLambertMaterial({
                color: 0x0077ff
            });
            object = new THREE.Mesh(geometry, material);
        }
        scene.add(object);
        camera.position.z = 3;

        const onResize = () => {
            const width = canvas.clientWidth;
            const height = canvas.clientHeight;
            renderer.setSize(width, height);
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
        };
        window.addEventListener('resize', onResize);

        let isDragging = false;
        let previousMousePosition = {
            x: 0,
            y: 0
        };

        const onInteractionStart = (e) => {
            isDragging = true;
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            previousMousePosition = {
                x: clientX,
                y: clientY
            };
        };
        const onInteractionEnd = () => {
            isDragging = false;
        };
        const onInteractionMove = (e) => {
            if (isDragging) {
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                const deltaX = clientX - previousMousePosition.x;
                const deltaY = clientY - previousMousePosition.y;
                object.rotation.y += deltaX * 0.005;
                object.rotation.x += deltaY * 0.005;
                previousMousePosition = {
                    x: clientX,
                    y: clientY
                };
            }
        };

        canvas.addEventListener('mousedown', onInteractionStart);
        canvas.addEventListener('touchstart', onInteractionStart);
        window.addEventListener('mouseup', onInteractionEnd);
        window.addEventListener('touchend', onInteractionEnd);
        canvas.addEventListener('mousemove', onInteractionMove);
        canvas.addEventListener('touchmove', onInteractionMove);

        const animate = () => {
            requestAnimationFrame(animate);
            if (!isDragging) {
                object.rotation.y += 0.001;
            }
            renderer.render(scene, camera);
        };
        animate();

        return renderer;
    };

    // Function to dynamically render content from data

    // footer.php di dalam <script>
    const cosmicData = <?php echo json_encode($cosmicData); ?>;

    const renderContent = () => {
        const galaxyContainer = document.getElementById('galaxy-container');
        const planetContainer = document.getElementById('planet-container');

        if (!galaxyContainer || !planetContainer) return;

        const galaxies = cosmicData.filter(item => item.type === 'galaxy');
        const planets = cosmicData.filter(item => item.type === 'planet');

        // Render Galaxies
        galaxies.forEach(item => {
            const section = document.createElement('div');
            section.className = 'grid md:grid-cols-2 gap-12 items-center mb-16 last:mb-0';
            section.innerHTML = `
                        <div class="relative w-full h-80 bg-slate-900 rounded-3xl overflow-hidden shadow-xl">
                            <canvas id="canvas-${item.id}" class="absolute inset-0 w-full h-full"></canvas>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold mb-4 text-white">${item.title}</h3>
                            <p class="text-gray-400 leading-relaxed mb-4">${item.description}</p>
                            <ul class="list-disc list-inside text-gray-400 space-y-2">
                                ${item.facts.map(fact => `<li>${fact}</li>`).join('')}
                            </ul>
                        </div>
                    `;
            galaxyContainer.appendChild(section);
            create3DScene(`canvas-${item.id}`, true);
        });

        // Render Planets
        planets.forEach((item, index) => {
            const section = document.createElement('div');
            const isReversed = index % 2 !== 0;
            section.className =
                `grid md:grid-cols-2 gap-12 items-center mb-16 last:mb-0 ${isReversed ? 'md:flex-row-reverse' : ''}`;
            section.innerHTML = `
                        <div class="p-6 ${isReversed ? 'md:order-1' : 'md:order-2'}">
                            <h3 class="text-2xl font-bold mb-4 text-white">${item.title}</h3>
                            <p class="text-gray-400 leading-relaxed mb-4">${item.description}</p>
                            <ul class="list-disc list-inside text-gray-400 space-y-2">
                                ${item.facts.map(fact => `<li>${fact}</li>`).join('')}
                            </ul>
                        </div>
                        <div class="relative w-full h-80 bg-slate-950 rounded-3xl overflow-hidden shadow-xl ${isReversed ? 'md:order-2' : 'md:order-1'}">
                            <canvas id="canvas-${item.id}" class="absolute inset-0 w-full h-full"></canvas>
                        </div>
                    `;
            planetContainer.appendChild(section);
            create3DScene(`canvas-${item.id}`);
        });
    };

    renderContent();
});
    </script>
    </body>

    </html>