<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Carta de Entrega de Equipo - CONCENTRA</title>
    <style>
        @page {
            size: letter;
            margin: 0.43in 1in 1in 1in;

        }

        body {
            font-family: "Times New Roman", Times, serif;
            color: #333333;
            margin: 0;
            padding: 0;
            font-size: 11pt;
            line-height: 1.5;

        }

        .logo-container {
            text-align: center;
            margin-bottom: 20px;
            margin-top: 0;

        }

        .logo {
            width: 350px;
            height: auto;
            margin-top: 0;

        }

        .date-header {
            text-align: left;
            font-weight: bold;
            color: #555555;
            margin-bottom: 25px;
        }

        .content-paragraph {
            text-align: justify;
            margin-bottom: 15px;
        }

        /* Reemplazo de div con border-left por tabla nativa para PDF */
        .specs-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: #f8f9fa;
        }

        .specs-table td {
            padding: 12px 15px;
            border-left: 3px solid #0056b3;
        }

        .specs-title {
            margin: 0 0 8px 0;
            color: #0056b3;
            font-size: 11pt;
            font-weight: bold;
        }

        .specs-list {
            margin: 0;
            padding-left: 18px;
        }

        .specs-list li {
            margin-bottom: 4px;
        }

        /* Estructura de Firmas con Tabla Nativa */
        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 50px;
            page-break-inside: avoid; /* Evita que la firma se corte al final de la página */
        }

        .signatures-table td {
            width: 50%;
            vertical-align: top;
        }

        .signature-line {
            border-top: 1px solid #666666;
            width: 50%;
            margin-top: 80px;
            margin-bottom: 6px;
        }

        .person-name {
            font-weight: bold;
        }

        .signature-role {
            font-size: 9pt;
            color: #666666;
        }
        .end-of-page {
            position: absolute;
            bottom: 0.5in;
            left: 0;
            width: 100%;
            height: 150px;
        }
    </style>
</head>

<body>

    <!-- Logo usando ruta pública compatible con Laravel PDF -->
    <div class="logo-container">
        <img src="{{ public_path('images/pdf/1280x1280_concentra.png') }}" class="logo" alt="CONCENTRA Logo">
    </div>

    <!-- Fecha -->
    <div class="date-header">
        09 JUNIO de 2026
    </div>

    <!-- Texto principal -->
    <p class="content-paragraph">
        Yo <strong>{{ 'Elmer' }}</strong>, recibo de parte de <strong>{{ 'CONCENTRA' }}</strong> una laptop marca Dell, modelo Latitude 5490, número de serie 1VWV3X2 con las siguientes especificaciones:
    </p>

    <!-- Especificaciones Técnicas -->
    <table class="specs-table">
        <tr>
            <td>
                <div class="specs-title">Especificaciones del Equipo:</div>
                <ul class="specs-list">
                    <li><strong>Disco Duro:</strong> SSD de 250 GB</li>
                    <li><strong>Memoria RAM:</strong> 16 GB</li>
                    <li><strong>Procesador:</strong> Intel(R) Core i5(TM) 8350u CPU 1.70GHz 1.90GHz</li>
                    <li><strong>Pantalla:</strong> 14 pulgadas</li>
                </ul>
            </td>
        </tr>
    </table>

    <!-- Compromiso -->
    <p class="content-paragraph">
        La cual utilizaré para los trabajos referentes al puesto que ocupo como <strong>{{ 'pSSS' }}</strong> en <strong>{{ 'CONCENTRA' }}</strong>.
    </p>
    <p class="content-paragraph">
        En caso de robo o pérdida parcial o total, los equipos y/o accesorios prestados deberán ser repuestos.
    </p>
    <p class="content-paragraph">
        Texto adicional.
    </p>
    <div class="end-of-page">
    <!-- Firmas -->
        <table class="signatures-table">
            <tr>
                <td style="text-align: left;">
                    <strong>Asignada a:</strong><br>
                    <div class="signature-line"></div>
                    <div class="person-name">{{ 'Elmer' }}</div>
                    <div class="signature-role">{{ 'pSSS' }}</div>
                </td>
                <td style="width: 50%; text-align: right; vertical-align: top;">
                    <strong>Entregada por:</strong><br>
                    <div class="signature-line" style="text-align: right; margin-left: 50%;"></div>
                    <div class="person-name">John Doe</div>
                    <div class="signature-role">HR Manager</div>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>
