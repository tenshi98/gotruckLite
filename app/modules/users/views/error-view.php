<!-- Base -->
<link rel="stylesheet" type="text/css" href="<?php echo 'vendor/bootstrap/css/bootstrap.min.css'; ?>">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Archivos de la Plataforma -->
<link rel="stylesheet" type="text/css" href="<?php echo 'css/error.css?get='.time(); ?>">

<?php require_once('error.php'); ?>

<!-- Vendor JS Files -->
<script type="text/javascript" src="<?php echo 'vendor/bootstrap/js/bootstrap.bundle.min.js'; ?>"></script>

<script>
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

    // ── Timestamp y referencia ──
    function setFooterInfo() {
        const now = new Date();
        document.getElementById('timestamp').textContent = now.toLocaleString('es-ES');
        document.getElementById('errorRef').textContent = 'ERR-' + Math.random().toString(36).substring(2, 8).toUpperCase();
    }

    // ── Efecto de escritura en terminal ──
    function typeWriterEffect() {
        const cmdLine = document.querySelector('.terminal-body .cmd:last-of-type');
        if (!cmdLine) return;

        const originalText = cmdLine.textContent;
        cmdLine.textContent = '';
        let i = 0;

        // Solo animar después de un pequeño retraso
        setTimeout(() => {
            function type() {
                if (i < originalText.length) {
                    cmdLine.textContent += originalText.charAt(i);
                    i++;
                    setTimeout(type, 100 + Math.random() * 150);
                }
            }
            type();
        }, 800);
    }

    // ── Inicializar ──
    document.addEventListener('DOMContentLoaded', () => {
        createParticles();
        setFooterInfo();
    });
</script>
