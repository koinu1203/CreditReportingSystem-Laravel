<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exportar Reportes de Deudas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
            text-align: center;
        }

        .subtitle {
            color: #666;
            font-size: 14px;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            color: #555;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="date"] {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            color: #333;
        }

        input[type="date"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-export {
            width: 100%;
            padding: 14px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 10px;
        }

        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-export:active {
            transform: translateY(0);
        }

        .icon {
            margin-right: 8px;
        }

        .info-box {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 12px 16px;
            border-radius: 4px;
            margin-top: 24px;
            font-size: 13px;
            color: #555;
        }

        .error-message {
            background: #fee;
            border-left: 4px solid #f44;
            padding: 12px 16px;
            border-radius: 4px;
            margin-top: 12px;
            font-size: 13px;
            color: #c33;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Exportar Reportes</h1>
        <p class="subtitle">Selecciona el rango de fechas para generar el reporte</p>

        <form action="{{ url('/reports/export') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="startDate">Fecha de Inicio</label>
                <input 
                    type="date" 
                    id="startDate" 
                    name="startDate" 
                    value="{{ date('Y-m-d') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="endDate">Fecha de Fin</label>
                <input 
                    type="date" 
                    id="endDate" 
                    name="endDate" 
                    value="{{ date('Y-m-d') }}"
                    required
                >
            </div>

            <button type="submit" class="btn-export">
                <span class="icon">📥</span>
                Exportar a Excel
            </button>

            <div class="error-message" id="errorMessage">
                ⚠️ La fecha de inicio no puede ser mayor a la fecha de fin.
            </div>
        </form>
    </div>

    <script>
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');
        const form = document.querySelector('form');
        const errorMessage = document.getElementById('errorMessage');

        // Cuando cambia la fecha de inicio, actualiza el mínimo de la fecha de fin
        startDateInput.addEventListener('change', function() {
            endDateInput.min = this.value;
            validateDates();
        });

        // Cuando cambia la fecha de fin, actualiza el máximo de la fecha de inicio
        endDateInput.addEventListener('change', function() {
            startDateInput.max = this.value;
            validateDates();
        });

        // Validar fechas
        function validateDates() {
            const startDate = new Date(startDateInput.value);
            const endDate = new Date(endDateInput.value);

            if (startDate > endDate) {
                errorMessage.classList.add('show');
                return false;
            } else {
                errorMessage.classList.remove('show');
                return true;
            }
        }

        // Validar antes de enviar el formulario
        form.addEventListener('submit', function(e) {
            if (!validateDates()) {
                e.preventDefault();
            }
        });

        // Establecer valores iniciales
        endDateInput.min = startDateInput.value;
        startDateInput.max = endDateInput.value;
    </script>
</body>
</html>
