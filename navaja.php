<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afeitado a Navaja</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #333;
        }

        header {
            background: #111;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            color: #111;
            border-left: 5px solid #888;
            padding-left: 10px;
        }

        p {
            line-height: 1.7;
            font-size: 18px;
        }

        .image-box {
            width: 100%;
            margin: 20px 0;
            text-align: center;
        }

        .image-box img {
            width: 90%;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .section {
            margin-bottom: 30px;
        }

        .benefits ul {
            padding-left: 20px;
            font-size: 17px;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #111;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .back:hover {
            background: #444;
        }
    </style>
</head>

<body>

<header>Afeitado Tradicional a Navaja</header>

<div class="container">

    <div class="image-box">
        <img src="data:image/jpeg;base64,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" alt=""  style="width: 150px;height: 150px;">
         
    </div>

    <div class="section">
        <h2>¿Qué es el afeitado a navaja?</h2>
        <p>
            El afeitado a navaja es una técnica clásica de barbería que utiliza una navaja recta
            para lograr un corte extremadamente al ras y limpio. Es un proceso preciso, elegante
            y muy valorado por quienes buscan un acabado profesional.
        </p>
    </div>

    <div class="section">
        <h2>¿Cómo se realiza el afeitado?</h2>
        <p>
            El procedimiento se lleva a cabo siguiendo pasos específicos para garantizar
            suavidad, higiene y un resultado perfecto:
        </p>
        <ul>
            <li>Aplicación de toalla caliente para abrir los poros.</li>
            <li>Colocación de espuma o crema especial para suavizar la barba.</li>
            <li>Afeitados a favor y en contra del crecimiento del vello.</li>
            <li>Trabajo detallado en zonas complicadas con movimientos precisos.</li>
            <li>Toalla fría y loción para cerrar poros y evitar irritación.</li>
        </ul>
    </div>

    <div class="section benefits">
        <h2>Beneficios del afeitado a navaja</h2>
        <ul>
            <li>✔ Afeitado extremadamente al ras</li>
            <li>✔ Sensación suave y duradera</li>
            <li>✔ Menos irritación cuando se hace correctamente</li>
            <li>✔ Experiencia relajante y profesional</li>
            <li>✔ Ideal para ocasiones especiales</li>
        </ul>
    </div>

    <div class="section">
        <h2>¿Para quién es recomendable?</h2>
        <p>
            Es ideal para personas con barba dura, piel resistente o para quienes desean un acabado
            perfecto. También es muy solicitado antes de eventos importantes como bodas o sesiones fotográficas.
        </p>
    </div>

    <a class="back" href="index.php">⬅ Volver a Servicios</a>
</div>

</body>
</html>
