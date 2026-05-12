<!-- Imagen de fondo -->
<img src="img/login_bg.jpeg" alt="" class="bg-truck" loading="eager">

<!-- Mapa animado -->
<div class="bg-map">
    <canvas id="mapCanvas"></canvas>
</div>
<div class="scanlines"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
<div class="particles" id="particles"></div>

<!-- Formulario -->
<div class="login-container">
    <div class="login-card">

        <!-- Avatar -->
        <div class="login-avatar">
            <i class="bi bi-shield-lock-fill"></i>
        </div>

        <!-- Título -->
        <h1 class="login-title">Bienvenido de nuevo</h1>
        <p class="login-subtitle">Inicia sesión para continuar</p>

        <!-- Alerta de error -->
        <div class="login-alert" id="loginAlert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span id="loginAlertText">Credenciales incorrectas. Inténtalo de nuevo.</span>
        </div>

        <!-- Formulario -->
        <form id="loginForm" class="loginForm" novalidate>

            <!-- Email -->
            <div class="mb-1">
                <label class="form-label-custom" for="email">Usuario</label>
                <div class="input-group-custom">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="text" id="username" name="username" placeholder="Usuario" required>
                </div>
            </div>

            <!-- Contraseña -->
            <div class="mb-0">
                <label class="form-label-custom" for="password">Contraseña</label>
                <div class="input-group-custom">
                    <i class="bi bi-key input-icon"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Mostrar contraseña">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Botón submit -->
            <button type="submit" class="btn-login" id="btnLogin">
                <span class="btn-text">Iniciar sesión</span>
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </button>
        </form>
    </div>
</div>



<script>
    // ── Generar mapa de calles procedural ──
    function drawMap() {
        const canvas = document.getElementById('mapCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        const tileW = 2000;
        const tileH = 2000;

        canvas.width = window.innerWidth + 400;
        canvas.height = window.innerHeight + 400;

        const w = canvas.width;
        const h = canvas.height;

        ctx.clearRect(0, 0, w, h);

        // Generar calles con semilla pseudo-aleatoria
        function seededRandom(seed) {
            let x = Math.sin(seed) * 10000;
            return x - Math.floor(x);
        }

        // ── Avenidas principales (horizontales y verticales) ──
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.7)';
        ctx.lineWidth = 3;

        const majorSpacingX = 200;
        const majorSpacingY = 180;

        for (let x = 0; x < w; x += majorSpacingX) {
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, h);
            ctx.stroke();
        }

        for (let y = 0; y < h; y += majorSpacingY) {
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.lineTo(w, y);
            ctx.stroke();
        }

        // ── Calles secundarias ──
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.35)';
        ctx.lineWidth = 1.2;

        const minorSpacingX = 60;
        const minorSpacingY = 55;

        for (let x = 0; x < w; x += minorSpacingX) {
            // Saltar algunas calles para que no sea uniforme
            if (seededRandom(x * 7) > 0.65) continue;
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, h);
            ctx.stroke();
        }

        for (let y = 0; y < h; y += minorSpacingY) {
            if (seededRandom(y * 13) > 0.6) continue;
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.lineTo(w, y);
            ctx.stroke();
        }

        // ── Calles diagonales ──
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.45)';
        ctx.lineWidth = 2;

        for (let i = 0; i < 8; i++) {
            const startX = seededRandom(i * 31) * w;
            const startY = seededRandom(i * 47) * h;
            const angle = (seededRandom(i * 73) * 60 - 30) * Math.PI / 180;
            const length = 400 + seededRandom(i * 97) * 600;

            ctx.beginPath();
            ctx.moveTo(startX, startY);
            ctx.lineTo(startX + Math.cos(angle) * length, startY + Math.sin(angle) * length);
            ctx.stroke();
        }

        // ── Autopista / ruta principal curva ──
        ctx.strokeStyle = 'rgba(255, 220, 100, 0.6)';
        ctx.lineWidth = 4;
        ctx.setLineDash([12, 8]);

        for (let r = 0; r < 2; r++) {
            ctx.beginPath();
            const offset = seededRandom(r * 199) * 400;
            for (let x = -100; x < w + 100; x += 5) {
                const y = h * 0.3 + r * h * 0.4 + Math.sin((x + offset) * 0.005) * 120 + Math.cos((x + offset) * 0.002) * 60;
                if (x === -100) ctx.moveTo(x, y);
                else ctx.lineTo(x, y);
            }
            ctx.stroke();
        }
        ctx.setLineDash([]);

        // ── Bloques / edificios ──
        ctx.fillStyle = 'rgba(255, 255, 255, 0.08)';
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.2)';
        ctx.lineWidth = 0.5;

        for (let bx = 0; bx < w; bx += majorSpacingX) {
            for (let by = 0; by < h; by += majorSpacingY) {
                if (seededRandom(bx * by + 42) > 0.5) continue;
                const margin = 12;
                const bw = majorSpacingX - margin * 2 - seededRandom(bx + by) * 30;
                const bh = majorSpacingY - margin * 2 - seededRandom(bx * by) * 25;
                ctx.fillRect(bx + margin, by + margin, bw, bh);
                ctx.strokeRect(bx + margin, by + margin, bw, bh);
            }
        }

        // ── Parques / áreas verdes ──
        ctx.fillStyle = 'rgba(100, 200, 120, 0.12)';
        ctx.strokeStyle = 'rgba(100, 200, 120, 0.25)';
        ctx.lineWidth = 1;

        for (let p = 0; p < 12; p++) {
            const px = seededRandom(p * 59) * w;
            const py = seededRandom(p * 83) * h;
            const pw = 40 + seededRandom(p * 107) * 80;
            const ph = 30 + seededRandom(p * 131) * 60;

            ctx.beginPath();
            ctx.roundRect(px, py, pw, ph, 6);
            ctx.fill();
            ctx.stroke();

            // Árboles
            ctx.fillStyle = 'rgba(80, 180, 100, 0.2)';
            for (let t = 0; t < 4; t++) {
                const tx = px + 8 + seededRandom(p * 1000 + t * 37) * (pw - 16);
                const ty = py + 8 + seededRandom(p * 2000 + t * 53) * (ph - 16);
                ctx.beginPath();
                ctx.arc(tx, ty, 3 + seededRandom(p * 3000 + t) * 4, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.fillStyle = 'rgba(100, 200, 120, 0.12)';
        }

        // ── Redondeles / rotondas ──
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.5)';
        ctx.lineWidth = 2;

        for (let c = 0; c < 6; c++) {
            const cx = seededRandom(c * 71 + 500) * w;
            const cy = seededRandom(c * 89 + 600) * h;
            const cr = 15 + seededRandom(c * 103 + 700) * 15;

            ctx.beginPath();
            ctx.arc(cx, cy, cr, 0, Math.PI * 2);
            ctx.stroke();

            // Punto central
            ctx.fillStyle = 'rgba(255, 255, 255, 0.3)';
            ctx.beginPath();
            ctx.arc(cx, cy, 3, 0, Math.PI * 2);
            ctx.fill();
        }

        // ── Nombres de calles ──
        ctx.font = '8px "JetBrains Mono", monospace';
        ctx.fillStyle = 'rgba(255, 255, 255, 0.4)';

        const streetNames = ['Av. Libertador', 'Ruta 9', 'Av. del Sol', 'Calle Central', 'Blvd. Norte', 'Av. Puerto', 'Ruta 2', 'Diagonal Sur', 'Av. Camionero', 'Calle 12', 'Pje. San Martín', 'Av. Industrial', 'Ruta Nacional', 'Av. del Mar', 'Calle Río', 'Blvd. Oeste'];

        for (let x = 0, ni = 0; x < w; x += majorSpacingX) {
            const name = streetNames[ni % streetNames.length];
            const yPos = 30 + seededRandom(x * 17) * (majorSpacingY - 40);
            ctx.save();
            ctx.translate(x + 8, yPos);
            ctx.rotate(-Math.PI / 2);
            ctx.fillText(name, 0, 0);
            ctx.restore();
            ni++;
        }

        // ── Coordenadas GPS en bordes ──
        ctx.font = '7px "JetBrains Mono", monospace';
        ctx.fillStyle = 'rgba(255, 255, 255, 0.25)';

        for (let x = 0; x < w; x += majorSpacingX) {
            const lng = (-58.5 + (x / w) * 0.5).toFixed(3);
            ctx.fillText(lng + '°W', x + 4, 14);
        }

        for (let y = 0; y < h; y += majorSpacingY) {
            const lat = (-34.6 + (y / h) * 0.3).toFixed(3);
            ctx.fillText(lat + '°S', 4, y + 12);
        }

        // ── Ruta de camión (línea punteada animada) ──
        ctx.strokeStyle = 'rgba(255, 180, 50, 0.5)';
        ctx.lineWidth = 2.5;
        ctx.setLineDash([6, 10]);

        ctx.beginPath();
        const routeStartX = seededRandom(999) * w * 0.3;
        const routeStartY = seededRandom(888) * h;
        ctx.moveTo(routeStartX, routeStartY);

        for (let s = 1; s <= 8; s++) {
            const rx = routeStartX + s * (w / 10) + (seededRandom(s * 211) - 0.5) * 100;
            const ry = routeStartY + (seededRandom(s * 311) - 0.5) * 300;
            ctx.lineTo(rx, ry);
        }
        ctx.stroke();
        ctx.setLineDash([]);

        // Puntos de parada en la ruta
        ctx.fillStyle = 'rgba(255, 180, 50, 0.6)';
        const stopPoints = [
            [routeStartX, routeStartY],
            [routeStartX + w * 0.25, routeStartY - 80],
            [routeStartX + w * 0.55, routeStartY + 60],
            [routeStartX + w * 0.8, routeStartY - 40]
        ];

        stopPoints.forEach(([sx, sy]) => {
            ctx.beginPath();
            ctx.arc(sx, sy, 5, 0, Math.PI * 2);
            ctx.fill();

            // Anillo exterior
            ctx.strokeStyle = 'rgba(255, 180, 50, 0.3)';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.arc(sx, sy, 9, 0, Math.PI * 2);
            ctx.stroke();
            ctx.strokeStyle = 'rgba(255, 180, 50, 0.5)';
        });
    }

    // ── Generar partículas ──
    function createParticles() {
        const container = document.getElementById('particles');
        const count = 25;

        for (let i = 0; i < count; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = (80 + Math.random() * 20) + '%';
            particle.style.animationDuration = (5 + Math.random() * 10) + 's';
            particle.style.animationDelay = (Math.random() * 8) + 's';
            particle.style.width = (2 + Math.random() * 3) + 'px';
            particle.style.height = particle.style.width;
            container.appendChild(particle);
        }
    }

    // ── Elementos ──
    const usernameInput  = document.getElementById('username');
    const passwordInput  = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const loginForm      = document.getElementById('loginForm');
    const btnLogin       = document.getElementById('btnLogin');
    const loginAlert     = document.getElementById('loginAlert');

    // ── Submit del formulario ──
    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const user     = usernameInput.value.trim();
        const password = passwordInput.value;

        // Ocultar alerta previa
        loginAlert.classList.remove('show');

        // Validación básica
        if (!user || !password) {
            loginAlert.querySelector('#loginAlertText').textContent = 'Por favor completa todos los campos.';
            loginAlert.classList.add('show');
            return;
        }

        // Animacion carga
        btnLogin.classList.add('loading');
        btnLogin.disabled = true;

        try {
            // Se obtienen los datos del formulario
            const formData = new FormData(this);
            const data     = Object.fromEntries(formData.entries());
            // Envio los datos
            const response = await fetch('api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok && result.status === 200) {
                // Se quita la animacion
                btnLogin.classList.remove('loading');
                btnLogin.disabled = false;
                // Redirigir al usuario tras el login exitoso
                setTimeout(() => window.location.href = 'principal', 500);
            } else {
                // Se quita la animacion
                btnLogin.classList.remove('loading');
                btnLogin.disabled = false;
                // Error de credenciales
                loginAlert.querySelector('#loginAlertText').textContent = result.message || 'Credenciales incorrectas. Inténtalo de nuevo.';
                loginAlert.classList.add('show');
            }
        } catch (error) {
            // Se quita la animacion
            btnLogin.classList.remove('loading');
            btnLogin.disabled = false;
            // Error de credenciales
            loginAlert.querySelector('#loginAlertText').textContent = 'Error de conexión con el servidor.';
            loginAlert.classList.add('show');
        }
    });

    // ── Toggle contraseña ──
    togglePassword.addEventListener('click', () => {
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        togglePassword.querySelector('i').classList.toggle('bi-eye');
        togglePassword.querySelector('i').classList.toggle('bi-eye-slash');
    });

    // ── Inicializar ──
    createParticles();
    drawMap();
    window.addEventListener('resize', drawMap);

</script>

