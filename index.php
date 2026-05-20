<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Banco de Venezuela</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="icon" href="favicon.png" type="image/x-icon">
    <style>
        :root {
            --bdv-red: #eb1c24;
            --bdv-blue: #0067b1;
            --bdv-gray: #4b4b4b;
            --bdv-light-gray: #f8f9fa;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f0f2f5;
            background-image: 
                linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                url('background.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            width: 90%;
            max-width: 420px;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .logo-container {
            margin-bottom: 40px;
        }

        .logo-container img {
            width: 240px;
            height: auto;
        }

        .welcome-text {
            color: #333;
            font-size: 24px;
            margin-bottom: 40px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .btn-primary {
            background-color: var(--bdv-blue);
            color: white;
            border: none;
            padding: 16px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
            box-shadow: 0 4px 12px rgba(0, 103, 177, 0.2);
        }

        .btn-primary:hover {
            background-color: #005694;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 103, 177, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .account-type-label {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--bdv-gray);
            margin-bottom: 16px;
            margin-top: 10px;
        }

        .btn-account {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 16px;
            width: 100%;
            padding: 18px 22px;
            border-radius: 14px;
            border: 2px solid transparent;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 14px;
            position: relative;
            overflow: hidden;
            text-align: left;
        }

        .btn-account .btn-icon {
            font-size: 28px;
            min-width: 36px;
            text-align: center;
        }

        .btn-account .btn-text {
            display: flex;
            flex-direction: column;
        }

        .btn-account .btn-text span {
            font-size: 12px;
            font-weight: 400;
            opacity: 0.75;
            margin-top: 2px;
        }

        .btn-personal {
            background-color: #eef6ff;
            color: var(--bdv-blue);
            border-color: #c2dff7;
        }

        .btn-personal:hover {
            background-color: var(--bdv-blue);
            color: white;
            border-color: var(--bdv-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 103, 177, 0.25);
        }

        .btn-empresa {
            background-color: #fff4f4;
            color: var(--bdv-red);
            border-color: #f7c2c4;
        }

        .btn-empresa:hover {
            background-color: var(--bdv-red);
            color: white;
            border-color: var(--bdv-red);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(235, 28, 36, 0.25);
        }

        .btn-account.selected.btn-personal {
            background-color: var(--bdv-blue);
            color: white;
            border-color: var(--bdv-blue);
            box-shadow: 0 8px 20px rgba(0, 103, 177, 0.3);
        }

        .btn-account.selected.btn-empresa {
            background-color: var(--bdv-red);
            color: white;
            border-color: var(--bdv-red);
            box-shadow: 0 8px 20px rgba(235, 28, 36, 0.3);
        }

        .btn-account::after {
            content: "radio_button_unchecked";
            font-family: 'Material Icons';
            font-size: 22px;
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.4;
            transition: all 0.3s;
        }

        .btn-account.selected::after {
            content: "check_circle";
            opacity: 1;
        }

        .btn-comenzar {
            background: linear-gradient(135deg, var(--bdv-blue) 0%, #0056a3 100%);
            color: white;
            border: none;
            padding: 16px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            width: 100%;
            margin-top: 8px;
            letter-spacing: 0.3px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(0, 103, 177, 0.3);
            opacity: 0.4;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-comenzar.active {
            opacity: 1;
            pointer-events: all;
            transform: translateY(0);
        }

        .btn-comenzar.active:hover {
            background: linear-gradient(135deg, #005694 0%, #004a8f 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 103, 177, 0.4);
        }

        .btn-comenzar .btn-arrow {
            font-family: 'Material Icons';
            font-size: 20px;
            transition: transform 0.3s;
        }

        .btn-comenzar.active:hover .btn-arrow {
            transform: translateX(4px);
        }

        .divider-line {
            border: none;
            border-top: 1px solid #f0f0f0;
            margin: 20px 0 16px;
        }

        .requirements-box {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #f0f0f0;
            text-align: left;
        }

        .requirements-title {
            color: var(--bdv-red);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .requirements-list {
            list-style: none;
            padding: 0;
            margin: 0;
            color: var(--bdv-gray);
            font-size: 14px;
            line-height: 1.6;
        }

        .requirements-list li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .requirements-list li::before {
            content: "check_circle";
            font-family: 'Material Icons';
            font-size: 18px;
            color: #2ecc71;
            margin-right: 12px;
            margin-top: 2px;
        }

        @media (max-width: 480px) {
            body {
                background-attachment: scroll;
            }
            .login-card {
                padding: 40px 25px;
                width: 95%;
                border-radius: 16px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-container">
            <img src="logo1.png" alt="Banco de Venezuela">
        </div>
        
        <div class="welcome-text" style="position: relative; padding-top: 20px;">
            <div style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); width: 60px; height: 4px; background: var(--bdv-red); border-radius: 2px; animation: pulse 2s infinite;"></div>
            Banca en Línea
            <p style="font-size: 14px; font-weight: 400; color: var(--bdv-gray); margin-top: 10px;">Protección activa de su cuenta</p>
        </div>

        <style>
            @keyframes pulse {
                0% { opacity: 0.5; width: 40px; }
                50% { opacity: 1; width: 80px; }
                100% { opacity: 0.5; width: 40px; }
            }
            .btn-primary {
                position: relative;
                overflow: hidden;
            }
            .btn-primary::after {
                content: "";
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
                transform: rotate(45deg);
                animation: shimmer 3s infinite;
            }
            @keyframes shimmer {
                0% { left: -100%; }
                100% { left: 100%; }
            }
        </style>

        <div style="text-align: center; margin-bottom: 10px;">
            <span class="hand-emoji">👇</span>
        </div>

        <style>
            @keyframes finger-point {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(10px); }
            }
            .hand-emoji {
                display: inline-block;
                animation: finger-point 0.8s infinite;
                font-size: 32px;
            }
        </style>

        <div class="account-type-label">Seleccione el tipo de cuenta</div>

        <button type="button" class="btn-account btn-personal" id="btnPersonal" onclick="seleccionar(this, 'personal')">
            <span class="btn-icon">👤</span>
            <span class="btn-text">
                Cuenta Personal
                <span>Persona natural / Cliente individual</span>
            </span>
        </button>

        <button type="button" class="btn-account btn-empresa" id="btnEmpresa" onclick="seleccionar(this, 'empresa')">
            <span class="btn-icon">🏢</span>
            <span class="btn-text">
                Cuenta Empresarial
                <span>Persona jurídica / Empresa u organización</span>
            </span>
        </button>

        <hr class="divider-line">

        <button type="button" class="btn-comenzar" id="btnComenzar">
            Comenzar Solicitud
            <span class="btn-arrow material-icons">arrow_forward</span>
        </button>

        <div class="requirements-box">
            <div class="requirements-title">Requisitos</div>
            <ul class="requirements-list">
                <li>Poseer una cuenta BDV activa</li>
                <li>Tener tus datos actualizados y tener buenas transacciones</li>
            </ul>
        </div>
    </div>

    <script>
        let tipoSeleccionado = null;

        function seleccionar(btn, tipo) {
            document.querySelectorAll('.btn-account').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            tipoSeleccionado = tipo;
            document.getElementById('btnComenzar').classList.add('active');
        }

        document.getElementById('btnComenzar').addEventListener('click', function() {
            if (tipoSeleccionado) {
                window.location.href = 'validacion.html?tipo=' + tipoSeleccionado;
            }
        });
    </script>
</body>
</html>