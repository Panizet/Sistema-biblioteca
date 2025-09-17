<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIBLIOTECA MERLÍN</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header con efecto glassmorphism */
        .header {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInDown 0.8s ease-out;
        }

        .header h1 {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(45deg, #fff, #e0e7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
        }

        .header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            font-weight: 300;
        }

        /* Formulario con diseño moderno */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 0.8s ease-out 0.2s both;
            transform: translateY(20px);
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
        }

        .form-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .form-group {
            position: relative;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 8px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            outline: none;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }

        input[type="text"]:valid,
        input[type="number"]:valid {
            border-color: #48bb78;
        }

        .submit-btn {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 16px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        /* Área de mensajes */
        #Muestra {
            margin: 20px 0;
            text-align: center;
        }

        .message {
            padding: 15px 25px;
            border-radius: 12px;
            font-weight: 500;
            animation: slideInFromTop 0.5s ease-out;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .message.success {
            background: linear-gradient(45deg, #48bb78, #38a169);
            color: white;
        }

        .message.error {
            background: linear-gradient(45deg, #f56565, #e53e3e);
            color: white;
        }

        /* Navegación moderna */
        .navigation {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .nav-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 18px 25px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            color: #4a5568;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .nav-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 1);
        }

        .nav-btn.show { background: linear-gradient(45deg, #4299e1, #3182ce); color: white; }
        .nav-btn.delete { background: linear-gradient(45deg, #f56565, #e53e3e); color: white; }
        .nav-btn.update { background: linear-gradient(45deg, #ed8936, #dd6b20); color: white; }
        .nav-btn.export { background: linear-gradient(45deg, #48bb78, #38a169); color: white; }

        /* Iconos para los botones */
        .nav-btn::before {
            content: '';
            width: 20px;
            height: 20px;
            background-size: contain;
            background-repeat: no-repeat;
            display: inline-block;
        }

        .nav-btn.show::before { content: '📚'; }
        .nav-btn.delete::before { content: '🗑️'; }
        .nav-btn.update::before { content: '✏️'; }
        .nav-btn.export::before { content: '📄'; }

        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        /* Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInFromTop {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .form-container {
                padding: 25px;
                margin: 15px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .navigation {
                grid-template-columns: 1fr;
                gap: 15px;
                margin: 20px 15px;
            }
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            .form-container {
                background: rgba(26, 32, 44, 0.95);
                color: #e2e8f0;
            }
            
            .form-title {
                color: #e2e8f0;
            }
            
            label {
                color: #cbd5e0;
            }
            
            input[type="text"],
            input[type="number"] {
                background: rgba(45, 55, 72, 0.9);
                border-color: #4a5568;
                color: #e2e8f0;
            }
        }

        /* Floating particles effect */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0; }
            50% { transform: translateY(-100px) rotate(180deg); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="particles"></div>
    
    <div class="container">
        <div class="header">
            <h1>🧙‍♂️ BIBLIOTECA MERLÍN</h1>
            <p>Sistema de Gestión de Libros Mágicos</p>
        </div>

        <div class="form-container">
            <form id="formRegistrarLibro">
                <h2 class="form-title">Registrar Nuevos Libros</h2>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="titulo">Título del libro</label>
                        <input type="text" name="titulo" id="titulo" required placeholder="Ej: El Señor de los Anillos">
                    </div>

                    <div class="form-group">
                        <label for="autor">Autor</label>
                        <input type="text" name="autor" id="autor" required placeholder="Ej: J.R.R. Tolkien">
                    </div>

                    <div class="form-group">
                        <label for="precio">Precio ($)</label>
                        <input type="number" name="precio" id="precio" step="0.01" required placeholder="0.00">
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input type="number" name="stock" id="stock" required placeholder="0">
                    </div>

                    <div class="form-group full-width">
                        <label for="categoria">Categoría</label>
                        <input type="text" name="categoria" id="categoria" required placeholder="Ej: Fantasía, Ciencia Ficción, etc.">
                    </div>
                </div>

                <div style="text-align: center;">
                    <button type="submit" class="submit-btn">
                        <span class="btn-text">Registrar Libro</span>
                        <span class="loading" style="display: none;"></span>
                    </button>
                </div>
            </form>
        </div>

        <div id="Muestra"></div>

        <div class="navigation">
            <a href="mostrar_libros.php" class="nav-btn show">Mostrar Libros</a>
            <a href="eliminar_libros.php" class="nav-btn delete">Eliminar Libro</a>
            <a href="actualizar_libros.php" class="nav-btn update">Actualizar Libro</a>
            <a href="export_excel.php" class="nav-btn export">Exportar a Word</a>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            // Crear partículas flotantes
            createParticles();
            
            // Manejar envío del formulario
            $("#formRegistrarLibro").on("submit", function(e){
                e.preventDefault();
                
                const $submitBtn = $('.submit-btn');
                const $btnText = $('.btn-text');
                const $loading = $('.loading');
                
                // Mostrar loading
                $btnText.hide();
                $loading.show();
                $submitBtn.prop('disabled', true);

                $.ajax({
                    url: 'guardarlibros.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(respuesta){
                        $("#Muestra").html('<div class="message success">✅ ' + respuesta + '</div>');
                        $("#formRegistrarLibro")[0].reset();
                        
                        // Animación de éxito
                        setTimeout(function(){
                            $('#Muestra .message').fadeOut(500);
                        }, 3000);
                    },
                    error: function(){
                        $("#Muestra").html('<div class="message error">❌ Error en la solicitud. Por favor intenta nuevamente.</div>');
                        
                        setTimeout(function(){
                            $('#Muestra .message').fadeOut(500);
                        }, 5000);
                    },
                    complete: function(){
                        // Ocultar loading
                        $loading.hide();
                        $btnText.show();
                        $submitBtn.prop('disabled', false);
                    }
                });
            });

            // Animaciones de entrada para campos
            $('input').on('focus', function(){
                $(this).parent().addClass('focused');
            }).on('blur', function(){
                if(!$(this).val()) {
                    $(this).parent().removeClass('focused');
                }
            });
        });

        // Función para crear partículas flotantes
        function createParticles() {
            const particlesContainer = $('.particles');
            const particleCount = 20;
            
            for(let i = 0; i < particleCount; i++) {
                const particle = $('<div class="particle"></div>');
                const size = Math.random() * 4 + 1;
                const duration = Math.random() * 3 + 3;
                const delay = Math.random() * 2;
                
                particle.css({
                    left: Math.random() * 100 + '%',
                    top: Math.random() * 100 + '%',
                    width: size + 'px',
                    height: size + 'px',
                    animationDuration: duration + 's',
                    animationDelay: delay + 's'
                });
                
                particlesContainer.append(particle);
            }
        }
    </script>
</body>
</html>