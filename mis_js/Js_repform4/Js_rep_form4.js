base   = $('[name="base"]').val();

function abreVentana(url) {
    var elemento = window.event ? window.event.target.closest('a') : null;
    var tituloFinal = (elemento && elemento.title) ? elemento.title : "Reporte POA...";
    var ancho = 1000;
    var alto = 800;
    var posicion_x = (screen.width / 2) - (ancho / 2);
    var posicion_y = (screen.height / 2) - (alto / 2);

    // 1. Abrimos la ventana vacía primero
    var nuevaVentana = window.open('', '_blank', "width=" + ancho + ",height=" + alto + ",menubar=0,toolbar=0,directories=0,scrollbars=no,resizable=no,left=" + posicion_x + ",top=" + posicion_y);

    // 2. Inyectamos un HTML de carga estético mientras llega la respuesta del servidor
    nuevaVentana.document.write(`
        <html>
            <head>
                <title>Cargando Reporte POA...</title>
                <style>
                    body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: #f4f4f4; }
                    .loader-container { text-align: center; }
                    .spinner { border: 8px solid #f3f3f3; border-top: 8px solid #5B9360; border-radius: 50%; width: 60px; height: 60px; animation: spin 1s linear infinite; margin: 0 auto 20px; }
                    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
                    h2 { color: #333; }
                </style>
            </head>
            <body>
                <div class="loader-container">
                    <div class="spinner"></div>
                    <h2>Generando ${tituloFinal}</h2>
                    <p>Por favor, espere un momento.</p>
                </div>
            </body>
        </html>
    `);

    // 3. Redirigimos la ventana a la URL real del reporte
    nuevaVentana.location.href = url;
}




$(document).ready(function() {
    pageSetUp();
    var request = null; // Control global para abortar peticiones previas
    // 1. EVENTO: SELECCIÓN DE REGIONAL (#dep_id)
    $("#dep_id").change(function () {

        $("#dep_id option:selected").each(function () {
            var elegido = $(this).val();

            // Si selecciona la opción vacía por defecto
            if (elegido === '') {
                $('#ue').slideUp();
                $('#tp').slideUp();
                $("#dist_id").html('');
                $("#lista_consolidado").html('');
                return;
            }

            if (elegido != 0) { // REGIONAL (1 al 9)
                $('#ue').slideDown();
                $('#tp').slideDown();

                $.post(base + "index.php/rep/get_seguimiento_da", { elegido: elegido, accion: 'distrital' }, function(data) {
                    $("#dist_id").html(data);
                    $("#tp_id").html('');
                    $('#lista_consolidado').html(
                    '<div style="padding: 40px 20px; text-align: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 2px; margin-top: 15px;">' +
                        '<i class="fa fa-circle-o-notch fa-spin" style="font-size: 50px; color: #1c7368; margin-bottom: 8px;"></i>' +
                        '<p style="margin: 5px 0 0 0; font-size: 10px; color: #64748b;">Por favor seleccione Regional o Distrital ...</p>' +
                    '</div>'
                  );
                });
            } else { // INSTITUCIONAL NACIONAL (0)
                var dep_id  = 0;
                var dist_id = 0;
                var tp_id   = 4;

                $('#ue').slideUp();
                $('#tp').slideUp();

                $('#lista_consolidado').html(
                    '<div style="padding: 40px 20px; text-align: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 9px; margin-top: 15px;">' +
                        '<i class="fa fa-circle-o-notch fa-spin" style="font-size: 120px; color: #1c7368; margin-bottom: 12px;"></i>' +
                        '<h4 style="margin: 0; font-weight: bold; color: #334155;">Cargando Reporte Consolidado POA Institucional...</h4>' +
                        '<p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">Por favor espere un momento...</p>' +
                    '</div>'
                );

                var url = base + "index.php/reporte_evalform4/crep_evalform4/get_cuadro_evaluacion_form4";

                if (request) {
                    request.abort();
                }

                request = $.ajax({
                    url: url,
                    type: "POST",
                    dataType: 'json',
                    data: { dep_id: dep_id, dist_id: dist_id, tp_id: tp_id }
                });

                request.done(function (response) {
                    if (response.respuesta == 'correcto') {
                        // 1. Insertar la estructura HTML (contiene todas las pestañas, gráficos y tablas)
                        $('#lista_consolidado').html(response.tabla).show();

                        // 2. Renderizar los gráficos de área y de pastel
                        setTimeout(function() {
                            dibujarGraficosAreaForm4(response);
                            dibujarGraficosPastelForm4(response);
                        }, 200);

                        // 3. Reajustar dimensiones de los pasteles al hacer clic en las pestañas #sC y #sB
                        $('a[href="#sC"], a[href="#sB"]').off('shown.bs.tab').on('shown.bs.tab', function () {
                            dibujarGraficosPastelForm4(response);
                        });
                    } else {
                        $('#lista_consolidado').html('<div class="alert alert-danger">No se pudieron cargar los datos.</div>');
                        if (typeof alertify !== 'undefined') {
                            alertify.error("ERROR AL LISTAR");
                        }
                    }
                });
            }
        });
    });

    // 2. EVENTO: SELECCIÓN DE DISTRITAL (#dist_id)
    $("#dist_id").change(function () {
        $("#dist_id option:selected").each(function () {
            var dep_id  = $("#dep_id").val();
            var dist_id = $(this).val();
            var tp_id   = (dist_id == 0) ? 1 : 2; // 1: Consolidado Regional, 2: Distrital

            if (dist_id === '' || dist_id === null) {
                $("#lista_consolidado").html('');
                return;
            }

            $.post(base + "index.php/rep/get_seguimiento_da", { elegido: dist_id, accion: 'tipo' }, function(data) {
                $("#tp_id").html(data);

                $('#lista_consolidado').html(
                    '<div style="padding: 40px 20px; text-align: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; margin-top: 15px;">' +
                        '<i class="fa fa-circle-o-notch fa-spin" style="font-size: 120px; color: #1c7368; margin-bottom: 12px;"></i>' +
                        '<h4 style="margin: 0; font-weight: bold; color: #334155;">Cargando Reporte Consolidado POA...</h4>' +
                        '<p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">Por favor espere un momento...</p>' +
                    '</div>'
                );

                var url = base + "index.php/reporte_evalform4/crep_evalform4/get_cuadro_evaluacion_form4";

                if (request) {
                    request.abort();
                }

                request = $.ajax({
                    url: url,
                    type: "POST",
                    dataType: 'json',
                    data: { dep_id: dep_id, dist_id: dist_id, tp_id: tp_id }
                });

                request.done(function (response) {
                    if (response.respuesta == 'correcto') {
                        // 1. Insertar la estructura HTML (contiene todas las pestañas, gráficos y tablas)
                        $('#lista_consolidado').html(response.tabla).show();

                        // 2. Renderizar los gráficos de área y de pastel
                        setTimeout(function() {
                            dibujarGraficosAreaForm4(response);
                            dibujarGraficosPastelForm4(response);
                        }, 200);

                        // 3. Reajustar dimensiones de los pasteles al hacer clic en las pestañas #sC y #sB
                        $('a[href="#sC"], a[href="#sB"]').off('shown.bs.tab').on('shown.bs.tab', function () {
                            dibujarGraficosPastelForm4(response);
                        });
                    } else {
                        $('#lista_consolidado').html('<div class="alert alert-danger">No se pudieron cargar los datos.</div>');
                        if (typeof alertify !== 'undefined') {
                            alertify.error("ERROR AL LISTAR");
                        }
                    }
                });
            });
        });
    });



    function dibujarGraficosAreaForm4(response) {
        var categorias = ['', '1er. Trimestre', '2do. Trimestre', '3er. Trimestre', '4to. Trimestre'];

        // 1. GRÁFICO IZQUIERDO (#grafico_trimestral): VALORES ABSOLUTOS
        if (document.getElementById('grafico_trimestral')) {
            new Highcharts.Chart({
                chart: { renderTo: 'grafico_trimestral', type: 'area', backgroundColor: '#ffffff' },
                title: { text: 'EVALUACIÓN POA ACUMULADO AL '+response.trimestre+' / ' + response.gestion, style: { fontSize: '13px', fontWeight: 'bold' } },
                credits: { enabled: false },
                exporting: { enabled: false },
                xAxis: { categories: categorias, tickmarkPlacement: 'on' },
                yAxis: { title: { text: 'Nro. de Act. Programadas y Cumplidas' } },
                tooltip: { shared: true, valueSuffix: ' Act.' },
                plotOptions: {
                    area: {
                        fillOpacity: 0.75,
                        lineWidth: 1.5,
                        marker: { enabled: true, radius: 4, symbol: 'square' },
                        dataLabels: { enabled: true, format: '{y} Act.', style: { fontSize: '9.5px', fontWeight: 'bold' } }
                    }
                },
                series: [
                    { name: 'N° ACT. PROGRAMADAS', data: response.prog_abs, color: '#5b9bd5', fillColor: 'rgba(91, 155, 213, 0.55)' },
                    { name: 'N° ACT. CUMPLIDAS',   data: response.cump_abs, color: '#15803d', fillColor: 'rgba(21, 128, 61, 0.90)' }
                ]
            });
        }

        // 2. GRÁFICO DERECHO (#grafico_anual): PORCENTAJES RESPECTO A LA GESTIÓN
        if (document.getElementById('grafico_anual')) {
            new Highcharts.Chart({
                chart: { renderTo: 'grafico_anual', type: 'area', backgroundColor: '#ffffff' },
                title: { text: 'EVALUACIÓN POA (%) - GESTIÓN ' + response.gestion, style: { fontSize: '13px', fontWeight: 'bold' } },
                credits: { enabled: false },
                exporting: { enabled: false },
                xAxis: { categories: categorias, tickmarkPlacement: 'on' },
                yAxis: { min: 0, max: 115, title: { text: '% de Act. Programadas y Cumplidas' } },
                tooltip: { shared: true, valueSuffix: ' %' },
                plotOptions: {
                    area: {
                        fillOpacity: 0.75,
                        lineWidth: 1.5,
                        marker: { enabled: true, radius: 4, symbol: 'square' },
                        dataLabels: { enabled: true, format: '{y} %', style: { fontSize: '9.5px', fontWeight: 'bold' } }
                    }
                },
                series: [
                    { name: '% ACT. PROGRAMADAS', data: response.prog_porc, color: '#5b9bd5', fillColor: 'rgba(91, 155, 213, 0.55)' },
                    { name: '% ACT. CUMPLIDAS',   data: response.cump_porc, color: '#15803d', fillColor: 'rgba(21, 128, 61, 0.90)' }
                ]
            });
        }
    }


    //// Dibujar Grafico de Pastel
    function dibujarGraficosPastelForm4(response) {
        function crearPastel(renderId, titulo, datos) {
            var contenedor = document.getElementById(renderId);
            if (!contenedor || !datos) return;

            var optimo         = parseInt(datos.optimo) || 0;
            var bueno          = parseInt(datos.bueno) || 0;
            var regular        = parseInt(datos.regular) || 0;
            var insatisfactorio= parseInt(datos.insatisfactorio) || 0;

            new Highcharts.Chart({
                chart: {
                    renderTo: renderId,
                    type: 'pie',
                    backgroundColor: '#ffffff',
                    style: { fontFamily: "'Segoe UI', Roboto, Helvetica, Arial, sans-serif" },
                    spacingTop: 15,
                    spacingBottom: 15
                },
                title: {
                    text: titulo,
                    style: { fontSize: '13px', fontWeight: 'bold', color: '#0f172a', textTransform: 'uppercase' }
                },
                subtitle: {
                    text: 'Distribución según parámetro de eficacia - ' + (response.trimestre || ''),
                    style: { fontSize: '11px', color: '#64748b' }
                },
                credits: { enabled: false },
                exporting: { enabled: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.92)',
                    borderWidth: 0,
                    borderRadius: 6,
                    style: { color: '#ffffff', fontSize: '11px' },
                    pointFormat: 'Cantidad: <b>{point.y}</b> ({point.percentage:.1f}%)'
                },
                legend: {
                    align: 'center',
                    verticalAlign: 'bottom',
                    layout: 'horizontal',
                    itemStyle: { fontSize: '10px', fontWeight: '600', color: '#334155' },
                    itemMarginBottom: 4,
                    symbolRadius: 5,
                    labelFormatter: function () {
                        var pct = this.percentage ? this.percentage.toFixed(1) : '0.0';
                        return this.name + ': <b>' + this.y + '</b> (' + pct + '%)';
                    }
                },
                plotOptions: {
                    pie: {
                        allowPointSelect: true,
                        cursor: 'pointer',
                        innerSize: '45%', // Estilo dona moderno (ponlo en '0%' si lo prefieres pastel cerrado)
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        dataLabels: {
                            enabled: true,
                            format: '{point.y} ({point.percentage:.1f}%)',
                            distance: -24,
                            style: {
                                fontSize: '10px',
                                fontWeight: 'bold',
                                color: '#ffffff',
                                textOutline: 'none'
                            },
                            filter: {
                                property: 'percentage',
                                operator: '>',
                                value: 3 // Oculta etiquetas internas en porciones muy pequeñas para evitar amontonamiento
                            }
                        },
                        showInLegend: true
                    }
                },
                series: [{
                    name: 'Total',
                    data: [
                        { name: 'ÓPTIMO (100%)',               y: optimo,          color: '#10b981' },
                        { name: 'BUENO (76% - 99%)',          y: bueno,           color: '#0284c7' },
                        { name: 'REGULAR (51% - 75%)',        y: regular,         color: '#f59e0b' },
                        { name: 'INSATISFACTORIO (0% - 50%)', y: insatisfactorio, color: '#ef4444' }
                    ]
                }]
            });
        }

        // 1. Pastel Pestaña #sC: Unidades Organizacionales / Proyectos
        crearPastel(
            'grafico_pastel_unidades',
            response.tit_graf_pastel+' - ' + response.gestion,
            response.pastel_proyectos
        );

        // 2. Pastel Pestaña #sB: Apertura Programática (Programas)
        crearPastel(
            'grafico_pastel_programas',
            'CUMPLIMIENTO POR APERTURA PROGRAMÁTICA - ' + response.gestion,
            response.pastel_programas
        );
    }


});



function imprimirGraficoYTablaForm4(idGrafico, idContenedorTabla, tipoReporte) {
    if (typeof html2pdf === 'undefined') {
        alert('Error: No se encuentra cargada la librería html2pdf.');
        return;
    }

    var svgElement = document.querySelector('#' + idGrafico + ' svg');
    if (!svgElement) {
        alert('Error: El gráfico aún no se ha renderizado.');
        return;
    }

    // 1. Limpiar textos y evitar paréntesis problemáticos en html2canvas
    var tituloH2        = jQuery('#wid-id-3 h2').first().text().trim();
    var subtituloAmbito = tituloH2.replace(/Evaluación del Formulario N° 4 \(Actividades\)\s*-\s*/i, '').trim() || 'INSTITUCIONAL C.N.S.';
    var periodoTexto    = jQuery('.smart-form header b').first().text().replace(/CONSOLIDADO EVALUACIÓN POA\s*-\s*/i, '').trim() || 'GESTIÓN ' + new Date().getFullYear();
    var subtituloRep    = (tipoReporte === 'Acumulado_Actividades')
        ? 'REPORTE ACUMULADO DE ACTIVIDADES PROGRAMADAS VS. CUMPLIDAS'
        : 'REPORTE DE AVANCE PORCENTUAL (%) RESPECTO A LA GESTIÓN';

    // Función auxiliar para preparar texto seguro para html2canvas (evita que encime paréntesis o guiones)
    function textoSeguroPdf(str) {
        return str.replace(/\s+/g, ' ').trim().replace(/ /g, '&nbsp;');
    }

    var baseUrl = (typeof base !== 'undefined' && base !== '') ? base : (jQuery('input[name="base"]').val() || '');
    var ahora   = new Date();
    var fechaStr = String(ahora.getDate()).padStart(2, '0') + '/' + String(ahora.getMonth() + 1).padStart(2, '0') + '/' + ahora.getFullYear();
    var horaStr  = String(ahora.getHours()).padStart(2, '0') + ':' + String(ahora.getMinutes()).padStart(2, '0');

    // 2. MEMBRETE INSTITUCIONAL (Ancho derecho ampliado a 24% para que no recorte Fecha/Estado)
    var cabeceraMembreteHtml = 
    '<table style="width: 100%; margin-bottom: 10px; border-collapse: collapse; table-layout: fixed; font-family: Helvetica, Arial, sans-serif;">' +
        '<tr>' +
            // Logo Izquierdo (16%)
            '<td style="width: 16%; vertical-align: middle; text-align: left; padding-left: 4px;">' +
                '<img src="' + baseUrl + 'assets/ifinal/caja.png" style="height: 56px; width: auto; object-fit: contain;">' +
            '</td>' +
            // Títulos Centrales (60%)
            '<td style="width: 60%; text-align: center; vertical-align: middle;">' +
                '<div style="font-size: 14.5px; margin: 0 0 4px 0; color: #1e3a8a; font-weight: bold; text-transform: uppercase; line-height: 1.2;">' + textoSeguroPdf('CUADRO DE EVALUACIÓN POA') + '</div>' +
                '<div style="font-size: 9.5px; margin: 0 0 3px 0; color: #0284c7; font-weight: bold; text-transform: uppercase; line-height: 1.2;">' + textoSeguroPdf(subtituloAmbito) + '</div>' +
                '<div style="font-size: 8.5px; margin: 0 0 3px 0; color: #475569; font-weight: bold; text-transform: uppercase; line-height: 1.2;">' + textoSeguroPdf(periodoTexto) + '</div>' +
                '<div style="font-size: 8px; margin: 0; color: #64748b; text-transform: uppercase; line-height: 1.2;">' + textoSeguroPdf(subtituloRep) + '</div>' +
            '</td>' +
            // Metadatos Derecha (24% para evitar cortes)
            '<td style="width: 24%; text-align: right; vertical-align: middle; font-size: 8.5px; color: #475569; line-height: 1.5; padding-right: 4px;">' +
                '<div><b>Fecha:&nbsp;&nbsp;</b>' + fechaStr + '</div>' +
                '<div><b>Hora:&nbsp;&nbsp;</b>' + horaStr + '</div>' +
                '<div><b>Estado:&nbsp;&nbsp;</b>Finalizado</div>' +
            '</td>' +
        '</tr>' +
    '</table>' +
    '<div style="width: 100%; height: 2px; background: linear-gradient(to right, #1e3a8a, #0284c7); margin-bottom: 12px;"></div>';

    // 3. BANNER DE CALIFICACIÓN (Con line-height amplio y fuente de 8.5px para que quepa en 1 sola línea sin encimarse)
    var bannerEl   = jQuery('#banner_calificacion_form4');
    var bannerHtml = '';
    if (bannerEl.length > 0) {
        var colorBanner = bannerEl.css('background-color') || '#1c7368';
        var porcentaje  = bannerEl.find('div').eq(0).text().replace(/\s+/g, ' ').trim();
        var textoCalif  = bannerEl.find('div').eq(1).text().replace(/\s+/g, ' ').trim();

        bannerHtml = 
            '<div style="width: 100%; background-color: ' + colorBanner + '; color: #ffffff; text-align: center; padding: 9px 8px; border-radius: 5px; margin-bottom: 12px; font-family: Helvetica, Arial, sans-serif; box-sizing: border-box;">' +
                '<div style="font-size: 22px; font-weight: bold; line-height: 1.2; margin-bottom: 3px;">' + textoSeguroPdf(porcentaje) + '</div>' +
                '<div style="font-size: 8.5px; font-weight: bold; line-height: 1.3; letter-spacing: 0.2px;">' + textoSeguroPdf(textoCalif) + '</div>' +
            '</div>';
    }

    // 4. CLONAR Y ESCALAR EL SVG AL ANCHO EXACTO DEL CONTENEDOR (690px) PARA QUE EL MARCO DERECHO NO SOBRESALGA
    var svgClone      = svgElement.cloneNode(true);
    var anchoOriginal = parseFloat(svgElement.getAttribute('width')) || 550;
    var altoOriginal  = parseFloat(svgElement.getAttribute('height')) || 400;

    var anchoPdf = 685;
    var altoPdf  = 335;

    svgClone.setAttribute('width', anchoPdf);
    svgClone.setAttribute('height', altoPdf);
    svgClone.setAttribute('viewBox', '0 0 ' + anchoOriginal + ' ' + altoOriginal);
    svgClone.setAttribute('preserveAspectRatio', 'none');

    var svgData = new XMLSerializer().serializeToString(svgClone);
    var imgSrc  = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgData)));

    var graficoHtml = 
        '<div style="width: 100%; text-align: center; border: 1px solid #cbd5e1; border-radius: 5px; padding: 8px 6px; margin-bottom: 12px; background: #ffffff; box-sizing: border-box;">' +
            '<img src="' + imgSrc + '" style="width: 100%; height: ' + altoPdf + 'px; display: block; margin: 0 auto;" />' +
        '</div>';

    // 5. CLONAR TABLA INFERIOR CON COLGROUP EQUILIBRADO PARA QUE NO SE CORTEN LOS ENCABEZADOS NI BADGES
    var tablaContainer = document.getElementById(idContenedorTabla);
    var tablaHtml      = '';

    if (tablaContainer) {
        var clonDiv = tablaContainer.cloneNode(true);
        clonDiv.removeAttribute('id');

        jQuery(clonDiv).find('div').first().css({
            'font-family': 'Helvetica, sans-serif',
            'font-size': '9px',
            'font-weight': 'bold',
            'color': '#1e3a8a',
            'margin-bottom': '5px'
        });

        var tablaEl = clonDiv.querySelector('table');
        if (tablaEl) {
            tablaEl.removeAttribute('class');
            tablaEl.style.width          = '100%';
            tablaEl.style.tableLayout    = 'fixed';
            tablaEl.style.borderCollapse = 'collapse';
            tablaEl.style.fontFamily     = 'Helvetica, sans-serif';
            tablaEl.style.boxSizing      = 'border-box';

            // Definir anchos exactos: 24% primera columna + 19% cada uno de los 4 trimestres = 100%
            var colgroup = 
                '<colgroup>' +
                    '<col style="width: 24%;">' +
                    '<col style="width: 19%;">' +
                    '<col style="width: 19%;">' +
                    '<col style="width: 19%;">' +
                    '<col style="width: 19%;">' +
                '</colgroup>';
            jQuery(tablaEl).prepend(colgroup);

            jQuery(tablaEl).find('th, td').each(function() {
                var spanEl = jQuery(this).find('span');
                if (spanEl.length > 0) {
                    var txtBadge = spanEl.text().replace(/\s+/g, ' ').trim();
                    spanEl.html(textoSeguroPdf(txtBadge)).css({
                        'font-size': '6.8px',
                        'padding': '3px 2px',
                        'display': 'inline-block',
                        'width': '94%',
                        'line-height': '1.2'
                    });
                } else {
                    var txt = jQuery(this).text().replace(/\s+/g, ' ').trim();
                    jQuery(this).html(textoSeguroPdf(txt));
                }

                jQuery(this).css({
                    'border': '1px solid #cbd5e1',
                    'padding': '5px 3px',
                    'font-size': '7.8px',
                    'line-height': '1.2'
                });
            });
        }
        tablaHtml = clonDiv.innerHTML;
    }

    // 6. CONTENEDOR RAÍZ CON ANCHO EXACTO (700px) PARA HOJA CARTA VERTICAL (MÁRGENES 12mm)
    var contenedor = document.createElement('div');
    contenedor.style.fontFamily      = 'Helvetica, Arial, sans-serif';
    contenedor.style.width           = '700px';
    contenedor.style.margin          = '0 auto';
    contenedor.style.backgroundColor = '#ffffff';
    contenedor.style.boxSizing       = 'border-box';
    contenedor.innerHTML             = cabeceraMembreteHtml + bannerHtml + graficoHtml + tablaHtml;

    // 7. CONFIGURACIÓN DE DESCARGA PDF
    var opciones = {
        margin:      new Array(10, 12, 12, 12),
        filename:    'Reporte_Form4_' + tipoReporte + '.pdf',
        image:       { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, scrollX: 0, scrollY: 0, useCORS: true, logging: false },
        jsPDF:       { unit: 'mm', format: 'letter', orientation: 'portrait' }
    };

    // 8. GENERAR PDF CON PIE DE PÁGINA
    html2pdf().set(opciones).from(contenedor).toPdf().get('pdf').then(function (pdf) {
        var totalPaginas = pdf.internal.getNumberOfPages();
        var anchoPagina  = pdf.internal.pageSize.getWidth();
        var altoPagina   = pdf.internal.pageSize.getHeight();

        for (var i = 1; i <= totalPaginas; i++) {
            pdf.setPage(i);
            pdf.setFont('helvetica', 'normal');
            pdf.setFontSize(8);
            pdf.setTextColor(100, 116, 139);
            pdf.text('Fecha de impresión: ' + new Date().toLocaleDateString('es-ES'), 12, altoPagina - 6);
            pdf.text('Página ' + i + ' de ' + totalPaginas, anchoPagina - 12, altoPagina - 6, { align: 'right' });
        }
    }).save();
}
