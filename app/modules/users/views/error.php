<!-- Fondo -->
<div class="bg-grid"></div>
<div class="scanlines"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
<div class="particles" id="particles"></div>

<!-- Contenido principal -->
<div class="error-container">

    <!-- Icono de alerta -->
    <div class="error-icon">
        <i class="bi bi-exclamation-triangle-fill"></i>
    </div>

    <!-- Código de error — CAMBIAR AQUÍ -->
    <div class="error-code-wrapper">
        <h1><?php echo $data['ErrorCode']; ?></h1>
    </div>

    <!-- Línea separadora -->
    <div class="divider-line"></div>

    <!-- Mensaje de error — CAMBIAR AQUÍ -->
    <p class="error-message">
        ¡Vaya! La página que buscas se ha perdido en el vacío digital.
        No pudimos encontrar el recurso solicitado.
    </p>

    <!-- Terminal decorativa -->
    <div class="terminal-box">
        <div class="terminal-header">
            <div class="terminal-dot red"></div>
            <div class="terminal-dot yellow"></div>
            <div class="terminal-dot green"></div>
        </div>
        <div class="terminal-body">
            <div><span class="prompt">❯</span> <span class="path">~/web</span> <span class="cmd">fetch /requested-page</span></div>
            <div class="output">Error: <?php echo $data['ErrorMessage']; ?></div>
            <div><span class="prompt">❯</span> <span class="cmd">_</span><span class="cursor-blink"></span></div>
        </div>
    </div>

    <!-- Botones de acción -->
    <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="login" class="btn-error">
            <i class="bi bi-house-heart-fill"></i>
            <span>Volver al inicio</span>
        </a>
        <a href="javascript:history.back()" class="btn-error btn-error-secondary">
            <i class="bi bi-arrow-left-circle"></i>
            <span>Página anterior</span>
        </a>
    </div>

    <!-- Footer -->
    <div class="error-footer">
        <span id="timestamp"></span> · Error Reference: <span id="errorRef"></span>
    </div>
</div>
