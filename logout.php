<?php
session_start();
$_SESSION = [];
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerrando sesión | G-M SISTEM</title>

    <link rel="icon" type="image/png" href="/cfsistem/public/assets/logo.png">
    <link rel="shortcut icon" href="/cfsistem/public/assets/logo.ico" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           RESET
           ============================================================ */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --gray-50: #fbfbfd;
            --gray-100: #f5f5f7;
            --gray-200: #e8e8ed;
            --gray-300: #d2d2d7;
            --gray-400: #a1a1a6;
            --gray-500: #86868b;
            --gray-600: #6e6e73;
            --gray-700: #48484a;
            --gray-800: #2c2c2e;
            --gray-900: #1d1d1f;

            --blue: #0071e3;
            --blue-light: #4aa3ff;
            --blue-dark: #005bb8;
        }

        html,
        body {
            height: 100%;
            width: 100%;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'Segoe UI', sans-serif;
            background: #000;
            color: #fff;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            letter-spacing: -0.011em;
        }

        /* ============================================================
           FONDO: GRADIENTE MUY SUTIL
           ============================================================ */
        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse at 20% 30%, rgba(0, 113, 227, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 70%, rgba(120, 160, 220, 0.1) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(30, 30, 40, 1) 0%, #05050a 100%);
        }

        /* ============================================================
           NAVIDAD: CIELO ESTRELLADO + LLUVIA DE ESTRELLAS
           ============================================================ */
        .sky {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        /* Estrellas fijas que parpadean */
        .twinkle {
            position: absolute;
            border-radius: 50%;
            background: #fff;
            animation: twinkle 2.4s ease-in-out infinite;
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: .15;
                transform: scale(.8);
            }

            50% {
                opacity: .9;
                transform: scale(1.4);
            }
        }

        /* Estrellas fugaces */
        .meteor {
            position: absolute;
            width: 120px;
            height: 2px;
            border-radius: 2px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0), #fff);
            filter: drop-shadow(0 0 6px rgba(255, 230, 150, .9));
            transform: translate(0, 0) rotate(35deg);
            opacity: 0;
            animation: meteor linear infinite;
        }

        /* Cabeza brillante de la estrella */
        .meteor::after {
            content: '';
            position: absolute;
            right: -2px;
            top: -2px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 0 10px 3px rgba(255, 220, 120, .8);
        }

        @keyframes meteor {
            0% {
                opacity: 0;
                transform: translate(0, 0) rotate(35deg);
            }

            10% {
                opacity: 1;
            }

            80% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                transform: translate(900px, 630px) rotate(35deg);
            }
        }

        /* ============================================================
           ESCENA CENTRAL
           ============================================================ */
        .scene {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 42px;
            animation: sceneIn 1s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes sceneIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* ============================================================
           CONTENEDOR DEL LOGO + MENSAJE
           ============================================================ */
        .grid-wrap {
            position: relative;
            width: 180px;
            height: 180px;
        }

        /* ============================================================
           LOGO 2x2 — VENTANAS QUE SE CIERRAN
           ============================================================ */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            width: 180px;
            height: 180px;
            perspective: 800px;
            transform-style: preserve-3d;
            animation: gridFloat 4s ease-in-out infinite;
        }

        @keyframes gridFloat {

            0%,
            100% {
                transform: translateY(0) rotateX(0deg);
            }

            50% {
                transform: translateY(-6px) rotateX(2deg);
            }
        }

        .quad {
            position: relative;
            border-radius: 14px;
            background: linear-gradient(145deg, #0071e3 0%, #005bb8 100%);
            box-shadow:
                0 8px 24px rgba(0, 113, 227, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.25),
                inset 0 -2px 6px rgba(0, 0, 0, 0.15);
            transform-origin: center center;
            transform-style: preserve-3d;
            overflow: hidden;
            animation: fadeQuad 1s ease-in-out forwards;
            will-change: opacity, transform, filter;
        }

        /* Cuadrante 1 (arriba izq) — se desvanece primero */
        .quad:nth-child(1) {
            animation-delay: 1.2s;
            --origin: 0% 0%;
        }

        /* Cuadrante 2 (arriba der) */
        .quad:nth-child(2) {
            animation-delay: 1.6s;
            --origin: 100% 0%;
        }

        /* Cuadrante 3 (abajo izq) */
        .quad:nth-child(3) {
            animation-delay: 2.0s;
            --origin: 0% 100%;
        }

        /* Cuadrante 4 (abajo der) */
        .quad:nth-child(4) {
            animation-delay: 2.4s;
            --origin: 100% 100%;
        }

        /* Brillo superior tipo cristal */
        .quad::before {
            content: '';
            position: absolute;
            top: 0;
            left: 10%;
            right: 10%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.9), transparent);
        }

        /* Reflejo interno diagonal */
        .quad::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg,
                    rgba(255, 255, 255, 0.2) 0%,
                    transparent 40%,
                    transparent 60%,
                    rgba(0, 0, 0, 0.15) 100%);
        }

        /* Animación: cada cuadro se encoge y desvanece como si se cerrara */
        @keyframes fadeQuad {
            0% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
                filter: blur(0);
            }

            40% {
                opacity: 1;
                transform: scale(0.98) rotate(0.5deg);
                filter: blur(0);
            }

            100% {
                opacity: 0;
                transform: scale(0.2) rotate(-8deg);
                filter: blur(8px);
            }
        }

        /* ============================================================
           MENSAJE FELIZ NAVIDAD
           ============================================================ */
        .navidad {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            white-space: nowrap;
            opacity: 0;
            animation: navidadIn 1s cubic-bezier(.34, 1.56, .64, 1) 3s forwards;
        }

        .navidad-emoji {
            font-size: 3rem;
            line-height: 1;
            margin-bottom: 10px;
            animation: navidadBounce 1.6s ease-in-out 4s infinite;
        }

        .navidad-text {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            background: linear-gradient(90deg, #ff6b6b, #ffd86b, #6bff9e);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 14px rgba(255, 215, 100, .45));
        }

        @keyframes navidadIn {
            0% {
                opacity: 0;
                transform: scale(.5) translateY(10px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes navidadBounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        /* ============================================================
           TEXTO DE ESTADO
           ============================================================ */
        .status {
            text-align: center;
            animation: fadeIn 1s ease-out 0.4s backwards;
        }

        .status-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff;
            letter-spacing: -0.025em;
            margin-bottom: 8px;
        }

        .status-subtitle {
            font-size: 0.88rem;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.55);
            letter-spacing: -0.01em;
        }

        .status-subtitle .dot {
            display: inline-block;
            animation: dotBlink 1.4s ease-in-out infinite;
        }

        .status-subtitle .dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .status-subtitle .dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes dotBlink {

            0%,
            60%,
            100% {
                opacity: 0.25;
            }

            30% {
                opacity: 1;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============================================================
           BARRA DE PROGRESO
           ============================================================ */
        .progress {
            width: 200px;
            height: 3px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            overflow: hidden;
            animation: fadeIn 1s ease-out 0.6s backwards;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #0071e3 0%, #4aa3ff 100%);
            border-radius: 3px;
            animation: progressFill 4.5s linear forwards;
            animation-delay: 0.5s;
            box-shadow: 0 0 10px rgba(74, 163, 255, 0.6);
        }

        @keyframes progressFill {
            from {
                width: 0%;
            }

            to {
                width: 100%;
            }
        }

        /* ============================================================
           LOGO DE MARCA (abajo)
           ============================================================ */
        .brand {
            position: fixed;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.72rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            animation: fadeIn 1s ease-out 0.8s backwards;
        }

        .brand-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
        }

        /* ============================================================
           FUNDIDO FINAL A NEGRO
           ============================================================ */
        .curtain {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: #000;
            opacity: 0;
            pointer-events: none;
            animation: curtainFade 1s ease-in forwards;
            animation-delay: 5.2s;
        }

        @keyframes curtainFade {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* ============================================================
           RESPONSIVE
           ============================================================ */
        @media (max-width: 480px) {
            .grid-wrap {
                width: 140px;
                height: 140px;
            }

            .grid {
                width: 140px;
                height: 140px;
                gap: 8px;
            }

            .status-title {
                font-size: 1.25rem;
            }

            .scene {
                gap: 34px;
            }

            .navidad-text {
                font-size: 1.5rem;
            }

            .navidad-emoji {
                font-size: 2.4rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- Fondo -->
    <div class="bg"></div>

    <!-- Cielo navideño: estrellas + lluvia de estrellas -->
    <div class="sky" id="sky"></div>

    <!-- Escena -->
    <div class="scene">

        <!-- Grid 2x2 tipo "ventanas" + mensaje navideño -->
        <div class="grid-wrap">
            <div class="grid">
                <div class="quad"></div>
                <div class="quad"></div>
                <div class="quad"></div>
                <div class="quad"></div>
            </div>

            <div class="navidad">
                <div class="navidad-emoji">🎄</div>
                <div class="navidad-text">¡Feliz Navidad!</div>
            </div>
        </div>

        <!-- Texto -->
        <div class="status">
            <div class="status-title">Cerrando sesión</div>
            <div class="status-subtitle">
                Finalizando de forma segura
                <span class="dot">.</span><span class="dot">.</span><span class="dot">.</span>
            </div>
        </div>

        <!-- Barra -->
        <div class="progress">
            <div class="progress-bar"></div>
        </div>

    </div>

    <!-- Marca inferior -->
    <div class="brand">
        <span>G-M Sistem</span>
        <span class="brand-dot"></span>
        <span><?php echo date('Y'); ?></span>
    </div>

    <!-- Fundido final -->
    <div class="curtain"></div>

    <script>
        // Generar cielo: estrellas parpadeantes + estrellas fugaces
        (function crearCielo() {
            const sky = document.getElementById('sky');
            const rand = (min, max) => Math.random() * (max - min) + min;

            // Estrellas fijas
            for (let i = 0; i < 70; i++) {
                const s = document.createElement('span');
                const size = rand(1, 3);
                s.className = 'twinkle';
                s.style.cssText = `
                    width:${size}px; height:${size}px;
                    top:${rand(0, 100)}%; left:${rand(0, 100)}%;
                    animation-delay:${rand(0, 3)}s;
                    animation-duration:${rand(1.6, 3.4)}s;
                `;
                sky.appendChild(s);
            }

            // Lluvia de estrellas fugaces
            for (let i = 0; i < 18; i++) {
                const m = document.createElement('span');
                m.className = 'meteor';
                m.style.cssText = `
                    top:${rand(-10, 45)}%;
                    left:${rand(-10, 80)}%;
                    animation-duration:${rand(1.4, 2.8)}s;
                    animation-delay:${rand(0, 5)}s;
                `;
                sky.appendChild(m);
            }
        })();

        // Redirigir tras la animación
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 6000);
    </script>

</body>

</html>