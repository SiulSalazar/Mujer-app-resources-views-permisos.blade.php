<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="UTF-8" />
    <!--create custom classes here, you can use all css functionalities, like Flexbox and more-->
    <!--but you can also add styles directly to the elements-->
    <style>
        /* --- Configuración base para PDF (Dompdf) --- */

        @page {
            size: A4;
            margin: 12mm 8mm 14mm 8mm;
        }

        /* Evita que el primer bloque quede pegado arriba después del salto */
        .page-break-before {
            page-break-before: always;
            /* fuerza comenzar en nueva hoja */
            /* padding-top: 12mm; */
            /* crea espacio arriba de la nueva página */
            margin-top: 0;
            /* evita colapso de margen */
            border-top: 1px solid transparent;
            /* truco extra anti-collapsing */
        }

        /* Opcional: evita que párrafo + gráfico se partan */
        .block-keep {
            page-break-inside: avoid;
        }

        html,
        body {
            margin: 0;
            font-size: 12px;
            font-family: Tahoma, Geneva, sans-serif;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        /* Contenedor principal (ajustado para menos margen) */
        .custom-class {
            width: 190mm;
            /* antes 180mm */
            max-width: 100%;
            margin: 0 auto;
        }

        /* Imágenes y gráficos: nunca exceder el ancho */
        img,
        canvas {
            max-width: 100% !important;
            height: auto !important;
        }

        /* Logo 1.5x más grande (60mm -> 90mm) */
        #i7md {
            width: 90mm;
            /* antes 60mm */
            max-width: 100%;
            display: block;
            margin: 5mm auto 0;
            text-align: center;
        }

        h2 {
            font-size: 16px;
        }

        /* Títulos y textos (se respetan tus márgenes) */
        #i4qt {
            font-size: 24px;
            font-weight: 700;
            margin: 20px 25px 0 25px;
        }

        #iots,
        #i51jn,
        #i51jn-2,
        #iots-2,
        #iots-2-2,
        #i5yzj,
        #i5yzj-2,
        #i5yzj-2-2 {
            font-size: 12px;
            margin: 0 25px 0 25px;
        }

        #imkq7,
        #imkq7-2,
        #imkq7-2-2 {
            margin: 0 25px 0 25px;
            font-size: 18px;
            font-weight: 700;
            padding-top: 20px;
        }

        #imkq7-2-2 {
            margin-top: 25px;
        }

        #iyand,
        #iyand-2,
        #iyand-2-2 {
            margin: 0 25px 0 25px;
            font-size: 16px;
        }

        #iybom {
            margin: 0px 0 0 0;
        }

        #iybom-2 {
            margin: 0;
        }

        #im0tl {
            margin: 0 25px 0 40px;
        }

        #im0tl-2 {
            margin: 0 25px 0 40px;
        }

        /* Bloques que tenían ancho fijo en px: hacerlos fluidos */
        #im0tl-2-2 {
            margin: 0 25px 0 40px;
            width: 100%;
            max-width: 100%;
        }

        #iybom-2-2 {
            width: 100%;
        }

        /* Tabla: 100% del contenedor, sin desbordes */
        #iv8e2 {
            width: 680px;
            max-width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
            font-size: 14px;
            text-align: left;
            table-layout: fixed;
        }

        #iv8e2 th,
        #iv8e2 td {
            border: 1px solid #ccc;
            padding: 8px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal;
            width: auto !important;
        }

        /* Evitar anchos rígidos en estas celdas */
        #ig39h,
        #iw95j {
            width: auto !important;
        }

        /* Bordes/celdas */
        #ig39h,
        #idwhj,
        #ih5vi,
        #i40nd,
        #iyeoi,
        #i1ajk,
        #i58pi {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        /* Alineación de bloque del logo/contenido principal */
        #ioe5 {
            text-align: center;
        }

        .justify{
            text-align: justify;
            margin: 20px 35px 0 0 !important;
        }

        h2{
            margin-top: 20px;
        }
    </style>



</head>

<body><!--This html is just an example, add here you full custom html-->
    <link rel="stylesheet" href="https://unpkg.com/tailwindcss@1.9.6/dist/tailwind.min.css" />
    </br></br></br></br>
    <div class="custom-class">
        <div id="ioe5"><img src="data:image/png;base64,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" id="i7md" /></div>
        </br></br>
        <h1 id="i4qt">REPORTE DE RENDIMIENTO</h1>
        <p id="iots"><b>Funcionario: </b>{funcionario.nombre}</p>
        <p id="iots-2"><b>Cargo: </b>{funcionario.cargo}</p>
        <p id="iots-2-2"><b>Departamento: </b>{funcionario.departamento}</p>
        <p id="i51jn"><b id="i3rte">Fecha de generación del reporte:</b> {fechaGeneracion}</p>
        <p id="i51jn-2"><b id="i3rte-2">Periodo abarcado</b> {periodoAbarcado}</p>
        </br></br>
    </div>
    <div class="custom-class">
        <div id="iybom-2-2">
            <h2 id="imkq7-2-2">RESULTADOS GENERALES</h2>
            <div id="im0tl-2-2">
                <h3 id="iyand-2-2">{Titulo del primer grafico}</h3>
                <table id="iv8e2">
                    <thead>
                        <tr>
                            <th id="ig39h">Procesos totales</th>
                            <th id="idwhj">Procesos completos</th>
                            <th id="ih5vi">Procesos abiertos</th>
                            <th id="i40nd-3">Procesos abiertos (%)</th>
                            <th id="i40nd">Procesos devueltos</th>
                            <th id="i40nd-2">Procesos devueltos (%)</th>
                            <th id="i40nd-2-2">Promedio general devueltos (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><!-- reemplaza los valores o usa variables Blade -->
                            <td id="iw95j">{funcionario.procesosTotaltes}</td>
                            <td id="iyeoi">{funcionario.procesosCompletos}</td>
                            <td id="i1ajk">{funcionario.procesosAbiertos}</td>
                            <td id="i1ajk-2">{funcionario.procesosAbiertosPorc}</td>
                            <td id="i58pi">{funcionario.procesosDevueltos}</td>
                            <td id="i58pi-2">{funcionario.procesosDevueltosPorc}</td>
                            <td id="i58pi-3">{promedioGeneralDevueltos}</td>
                        </tr>
                    </tbody>
                </table>
                <p id="i5yzj-2-2" class="justify">Según los resultados obtenidos, el/la funcionario(a) {funcionario.name}, quien se desempeña en el cargo
                    de {funcionario.cargo}, registró un total de {funcionario.procesosTotaltes} procesos durante el periodo de {periodoAbarcado}. De
                    ellos, {funcionario.procesosCompletos} fueron concluidos, {funcionario.procesosAbiertos} permanecen actualmente abiertos
                    y {funcionario.procesosDevueltos} fueron devueltos para ajustes o ampliaciones. En consecuencia, se determina una eficiencia
                    de {funcionario.eficiencia} y una eficacia de {funcionario.eficacia}, indicadores que reflejan de manera integral el desempeño
                    en el periodo evaluado.
                </p>
            </div>
        </div>
        <div id="iybom" class="page-break-before block-keep">
            <h2 id="imkq7">EFICIENCIA</h2>
            <div id="im0tl" class="block-keep">
                <h3 id="iyand">{Titulo del segundo grafico}</h3>
                <img alt="Gráfico KPI" width="760" src="https://quickchart.io/chart?c={type:'bar',data:{labels:['Ene','Feb','Mar','Abr','May','Jun'],datasets:[{label:'Casos cerrados',data:[12,19,7,15,22,18]},{label:'SLA (%)',data:[85,90,88,92,87,93]}]}}" id="i6qeq" />    
                <p id="i5yzj" class="justify">
                    El promedio de eficiencia reportado por {funcionario.name} asciende a {funcionario.eficienciaProm} durante
                    el periodo de {periodoAbarcado}, lo que se traduce en un desempeño {funcionario.desempeño}. Este indicador, observado
                    durante el periodo evaluado, evidencia {funcionarioEficienciaConclusion}.
                </p>
            </div>
        </div>
        <div id="iybom-2">
            <h2 id="imkq7-2">EFICACIA</h2>
            <div id="im0tl-2">
                <h3 id="iyand-2">{Titulo del tercer grafico}</h3>
                <img alt="Gráfico KPI" width="760" src="https://quickchart.io/chart?c={type:'bar',data:{labels:['Ene','Feb','Mar','Abr','May','Jun'],datasets:[{label:'Casos cerrados',data:[12,19,7,15,22,18]},{label:'SLA (%)',data:[85,90,88,92,87,93]}]}}" id="i6qeq-2" />
                <p id="i5yzj-2" class="justify">El promedio de eficacia reportado por {funcionario.name} asciende a {funcionario.eficaciaProm} durante el
                    periodo de {periodoAbarcado}, lo que se traduce en un desempeño {funcionario.desempeño}. Este indicador, observado durante
                    el periodo evaluado, evidencia {funcionarioEficaciaConclusion} y permite valorar el grado de cumplimiento de los objetivos
                    alcanzado.
                </p>
            </div>
        </div>
        <!-- Conclusión final -->
        <div class="page-break-before block-keep" style="margin:30px 25px 0 25px;">
            <h2 style="font-family: Tahoma, Geneva, sans-serif; font-size: 18px; font-weight: 700;">CONCLUSIÓN</h2>
            <p style="font-family: Tahoma, Geneva, sans-serif; font-size: 12px; margin:0;" class="justify">
                En síntesis, durante {periodoAbarcado} el/la funcionario(a) {funcionario.name} mostró niveles de eficiencia de
                {funcionario.eficiencia} y eficacia de {funcionario.eficacia}. Estos resultados, en conjunto con los indicadores de
                procesos abiertos ({funcionario.procesosAbiertosPorc}) y devueltos ({funcionario.procesosDevueltosPorc}), permiten
                identificar {conclusionGeneralHallazgo} y recomiendan {conclusionGeneralRecomendacion} para consolidar mejoras sostenibles.
            </p>
        </div>
    </div><!-- Scripts -->
</body>

</html>