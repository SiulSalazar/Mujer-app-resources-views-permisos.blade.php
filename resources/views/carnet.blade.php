<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carnet</title>
    <style>
        body {
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            /* Ajusta el ancho al 100% */
            height: 99%;
            /* Ajusta la altura al 100% */
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #fafafa;
            border: 2px solid #000000;
            /* Añade un borde negro al contorno del carnet */
            box-sizing: border-box;
        }

        .w-layout-blockcontainer {
            width: 100%;
            /* Ajusta el contenedor al 100% del ancho del documento */
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
            margin-left: auto;
            /* Margen automático a la izquierda */
            margin-right: auto;
            /* Margen automático a la derecha */
        }

        .section {
            width: 100%;
            background-color: #233262;
            min-height: 5%;
            /* Ajusta la altura mínima al 5% del contenedor */
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .section-2 {
            width: 100%;
            background-color: #fafafa;
            min-height: 5%;
            /* Ajusta la altura mínima al 5% del contenedor */
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .div-block {
            background-color: #233262;
            border-radius: 50%;
            /* Hace que los elementos sean circulares */
            position: absolute;
            z-index: 9999;
        }

        .div-block {
            background-color: #ffffff;
            width: 50%;
            /* Ajusta el ancho al 50% del contenedor */
            /* Ajusta la altura al 50% del contenedor */
            top: 35%;
            /* Ajusta la posición vertical */
            left: 25%;
            /* Ajusta la posición horizontal */
            overflow: hidden;
            /* Asegura que la imagen no se salga del círculo */

        }

        .div-block-qr {
            background-color: #233262;
            /* Hace que los elementos sean circulares */
            position: absolute;
            z-index: 9999;
        }

        .div-block-qr {
            background-color: #ffffff;
            width: 40%;
            /* Ajusta el ancho al 50% del contenedor */
            /* Ajusta la altura al 50% del contenedor */
            top: 35%;
            /* Ajusta la posición vertical */
            left: 30%;
            /* Ajusta la posición horizontal */
            overflow: hidden;
            /* Asegura que la imagen no se salga del círculo */
        }


        .div-block-3 {
            background-color: #233262;
            border-radius: 50%;
            /* Hace que los elementos sean circulares */
            position: absolute;
            z-index: 2;
        }

        .div-block-3 {
            width: 55%;
            /* Ajusta el ancho al 55% del contenedor */
            height: 37%;
            /* Ajusta la altura al 55% del contenedor */
            top: 52.5%;
            /* Ajusta la posición vertical */
            left: 50%;
            /* Ajusta la posición horizontal */
            overflow: hidden;
            /* Asegura que la imagen no se salga del círculo */
            transform: translate(-50%, -50%);
        }

        .div-block-7 {
            background-color: #00A668;
            border-radius: 50%;
            /* Hace que los elementos sean circulares */
            position: absolute;
            z-index: 2;
        }

        .div-block-7 {
            width: 60%;
            /* Ajusta el ancho al 55% del contenedor */
            height: 40%;
            /* Ajusta la altura al 55% del contenedor */
            top: 52.5%;
            /* Ajusta la posición vertical */
            left: 50%;
            /* Ajusta la posición horizontal */
            overflow: hidden;
            /* Asegura que la imagen no se salga del círculo */
            transform: translate(-50%, -50%);
        }

        .div-block img {
            width: 100%;
            height: 53%;
        }

        .div-block-2 {
            background-color: #233262;
            width: 70%;
            /* Ajusta el ancho al 70% del contenedor */
            height: 18%;
            /* Ajusta la altura al 5% del contenedor */
            position: absolute;
            top: 30%;
            /* Ajusta la posición vertical al 30% del contenedor */
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
        }

        .div-block-4 {
            width: 80%;
            text-align: center;
            position: relative;
            top: 25%;
            left: 10%;
            /* Ajusta la posición vertical 20px debajo del div-block */
            z-index: 800;
        }

        .div-block-12 {
            width: 70%;
            text-align: center;
            position: relative;
            top: 35%;
            left: 15%;
            /* Ajusta la posición vertical 20px debajo del div-block */
            z-index: 800;
        }


        .heading {
            color: #000;
            font-size: 30pt;
            margin-bottom: 2px;
            margin-top: 0;
        }

        .heading-1 {
            color: #ffffff;
            font-size: 22pt;
            text-align: center;
            /* Centra horizontalmente el texto */
            line-height: 6.5vh;
            /* Centra verticalmente el texto */
        }

        .heading-2 {
            color: #233262;
            font-size: 20pt;
            text-align: center;
            /* Centra horizontalmente el texto */
            line-height: 6.5vh;
            /* Centra verticalmente el texto */
        }

        .heading-8 {
            color: #d31212;
            font-size: 20pt;
            text-align: center;
            /* Centra horizontalmente el texto */
            line-height: 6.5vh;
            /* Centra verticalmente el texto */
        }

        .heading-3 {
            color: #233262;
            font-size: 20pt;
            text-align: center;
            /* Centra horizontalmente el texto */
            line-height: 6.5vh;
            /* Centra verticalmente el texto */
            font-weight: bold;
        }

        .div-block-5 {
            background-color: #FDC300;
            border-radius: 10%;
            width: 10%;
            /* Ajusta el ancho al 10% del contenedor */
            height: 6.5%;
            /* Ajusta la altura al 10% del contenedor */
            position: absolute;
            top: 90%;
            /* Ajusta la posición vertical al 38% del contenedor */
            left: 20%;
            transform: translateX(-50%);
            z-index: 9998;
            /* Ajusta el z-index para que esté delante de todos los demás elementos */
            display: block;
            overflow: hidden;
        }

        .div-block-8 {
            background-color: #00A668;
            border-radius: 5%;
            width: 60%;
            height: 6.5%;
            position: absolute;
            top: 90%;
            left: 57%;
            transform: translateX(-50%);
            z-index: 9998;
            display: flex;
            justify-content: center;
            /* Centra horizontalmente el contenido */
            align-items: center;
            /* Centra verticalmente el contenido */
        }

        .image-6 {
            border-radius: 50%;
            width: auto;
            /* Ajusta el ancho al 1% del contenedor */

            /* Ajusta el margen */
        }

        .image-11 {
            width: 800px;
            /* Establece el ancho deseado */
            height: auto;
            /* Ajusta la altura automáticamente */
            margin-left: 3%;
            margin-top: 2%;
            margin-bottom: 2%;
            /* Centra horizontalmente */
            display: block;
            /* Para evitar márgenes adicionales */
        }
        
        
    </style>
</head>
<body>
    <div class="container">
        <div class="w-layout-blockcontainer">
            <div class="section"> 
                <a href="{{ $lgmuni }}" target="_blank">
                    <img src="{{ $lgmuni }}" loading="lazy" alt="" class="image-3">
                </a>
            </div>
            <div class="div-block-2"></div>
            <div class="div-block-7"></div>
            <div class="div-block-3"></div>
            <div class="div-block">
                <a href="{{ $userImage }}" target="_blank">
                    <img src="{{ $userImage }}" loading="lazy" alt="" class="image-5">
                </a>
            </div>
            <div class="div-block-4">
                <h1 class="heading">{{ $nombre }}</h1>
                <h1 class="heading">{{ $apellido }}</h1>
                <h1 class="heading">{{ $ci }}</h1>
            </div>
            <div class="div-block-5">
                <a href="{{ $hoj }}" target="_blank">
                    <img src="{{ $hoj }}" loading="lazy" alt="" class="image-6">
                </a>
            </div>
            <div class="div-block-8">
                <h1 class="heading-1">RECICLADOR AUTORIZADO</h1>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="w-layout-blockcontainer">
            <div class="section-2">
                <a href="{{ $lgeco }}" target="_blank">
                    <img src="{{ $lgeco }}" loading="lazy" alt="" class="image-11">
                </a>
            </div>
            <div class="div-block-qr">
                <a href="{{ $qrImage }}" target="_blank">
                    <img src="{{ $qrImage }}" loading="lazy" alt="" class="image-5">
                </a>
            </div>
            <div class="div-block-12">
                <h1 class="heading-2">Esta credencial es exclusiva de la</h1>
                <h1 class="heading-3">ASOCIACION DE RECICLADORES</h1>
                <h1 class="heading-2">Su uso es personal e instransferible</h1>
                <h1 class="heading-8">En caso de perdida devolver a la dirección de gestión ambiental e higiene</h1>
            </div>
        </div>
    </div>
</body>
</html>