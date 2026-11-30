base = $('[name="base"]').val();
gestion = $('[name="gestion"]').val();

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


    jQuery(document).ready(function() {
        if (typeof window.datosEvalACP !== 'undefined' && window.datosEvalACP.categorias.length > 0) {
            var datos        = window.datosEvalACP;
            var altoDinamico = Math.max(350, datos.categorias.length * 38);
            var tp='';
            if(datos.dat_tp==1){
                var tp='priorizados';
            }

            jQuery('#container1, #container2').css('height', altoDinamico + 'px');

            // Dibujar Gráfico 1: Cumplimiento Trimestral ACP
            dibujarGraficoBarrasHorizontal(
                'container1',
                'CUMPLIMIENTO DE FORM N° 1 '+tp+' AL ' + datos.trimestre + ' - ' + datos.gestion,
                datos.categorias,
                datos.valoresTrm,
                '#38bdf8'
            );

            // Dibujar Gráfico 2: Cumplimiento Anual / Gestión ACP
            dibujarGraficoBarrasHorizontal(
                'container2',
                'CUMPLIMIENTO DE FORM N° 1 ACUMULADO '+tp+' A LA GESTIÓN  ' + datos.gestion,
                datos.categorias,
                datos.valoresGes,
                '#10b981'
            );
        }
    });



 //// dibuja el Grafico de las Operaciones Form 2
    function dibujarGraficoBarrasHorizontal(renderId, titulo, categorias, valores, colorBarra) {
        if (!document.getElementById(renderId)) {
            return;
        }

        // Cálculo dinámico del ancho (grosor) de cada barra según cantidad de operaciones
        var totalOps = categorias.length;
        var grosorBarra = 16;

        if (totalOps <= 3) {
            grosorBarra = 40;
        } else if (totalOps <= 6) {
            grosorBarra = 26;
        } else if (totalOps <= 10) {
            grosorBarra = 20;
        }

        // AJUSTE CLAVE: Leer los objetos {y, color, borderColor, borderWidth} enviados desde PHP
        var datosEstilizados = valores.map(function(val) {
            if (typeof val === 'object' && val !== null) {
                return {
                    y: parseFloat(val.y) || 0,
                    color: val.color || colorBarra,
                    borderColor: val.borderColor || 'transparent',
                    borderWidth: val.borderWidth || 0
                };
            }

            // Respaldo por si algún otro gráfico envía solo números simples
            var numero = parseFloat(val) || 0;
            return { y: numero, color: colorBarra };
        });

        new Highcharts.Chart({
            chart: {
                renderTo: renderId,
                type: 'bar',
                backgroundColor: '#ffffff',
                style: { fontFamily: "'Segoe UI', Roboto, Helvetica, Arial, sans-serif" },
                spacingTop: 15,
                spacingBottom: 15
            },
            title: {
                text: titulo,
                align: 'left',
                margin: 20,
                style: { fontSize: '13px', fontWeight: '700', color: '#0f172a', textTransform: 'uppercase' }
            },
            credits: { enabled: false },
            xAxis: {
                categories: categorias,
                lineColor: '#cbd5e1',
                tickLength: 0,
                labels: {
                    style: { fontSize: '11px', fontWeight: '600', color: '#334155' }
                }
            },
            yAxis: {
                min: 0,
                max: 108,
                tickInterval: 20,
                gridLineColor: '#f1f5f9',
                gridLineDashStyle: 'Dash',
                title: {
                    text: 'Porcentaje de Cumplimiento (%)',
                    style: { fontSize: '11px', color: '#64748b', fontWeight: '600' }
                },
                labels: {
                    format: '{value}%',
                    style: { fontSize: '10px', color: '#64748b' }
                },
                plotLines: [{
                    value: 100,
                    color: '#94a3b8',
                    dashStyle: 'ShortDot',
                    width: 1.5,
                    zIndex: 3
                }]
            },
            legend: { enabled: false },
            tooltip: {
                backgroundColor: 'rgba(15, 23, 42, 0.92)',
                borderWidth: 0,
                borderRadius: 6,
                style: { color: '#ffffff', fontSize: '11px' },
                headerFormat: '<span style="font-size: 11px; font-weight: bold; color: #38bdf8;">{point.key}</span><br/>',
                pointFormat: 'Cumplimiento: <b>{point.y}%</b>'
            },
            plotOptions: {
                bar: {
                    borderRadius: 5,
                    pointWidth: grosorBarra,
                    // Se quitó borderWidth: 0 fijo aquí para permitir el borde gris en las barras blancas
                    dataLabels: {
                        enabled: true,
                        format: '{y}%',
                        align: 'left',
                        x: 6,
                        style: {
                            fontSize: (totalOps <= 4) ? '11px' : '10px',
                            fontWeight: '700',
                            color: '#1e293b',
                            textOutline: 'none'
                        }
                    }
                }
            },
            series: [{
                name: 'Cumplimiento',
                data: datosEstilizados
            }]
        });
    }


    //// Exportar Los graficos de cumplimiento
    function imprimirGraficoIndividual(idGrafico, idBanner, tipoReporte,tp_acp) {
    if (typeof html2pdf === 'undefined') {
        alert('Error: No se encuentra cargada la librería html2pdf.');
        return;
    }

    var svgElement = document.querySelector('#' + idGrafico + ' svg');
    if (!svgElement) {
        alert('Error: El gráfico aún no se ha renderizado.');
        return;
    }

    // 1. Tomar el título real de la vista (#wid-id-3 h2)
    var tituloPrincipal = jQuery('#wid-id-3 h2').first().text().trim() || 'Evaluación del Formulario N° 1 (Acción de Corto Plazo)';
    var subtituloTipo   = (tipoReporte === 'Trimestral') ? 'REPORTE DE CUMPLIMIENTO TRIMESTRAL '+tp_acp+'' : 'REPORTE DE CUMPLIMIENTO ANUAL / GESTIÓN '+tp_acp+'';

    // 2. Extraer datos y color del banner seleccionado
    var bannerEl    = jQuery('#' + idBanner);
    var colorBanner = bannerEl.css('background-color') || '#1c7368';
    var porcentaje  = bannerEl.find('div').eq(0).text().trim() || '0.0%';
    var textoCalif  = bannerEl.find('div').eq(1).text().trim() || '';

    // 3. Escalado proporcional para garantizar que quepa en 1 SOLA HOJA Carta
    var svgClone      = svgElement.cloneNode(true);
    var anchoOriginal = parseFloat(svgElement.getAttribute('width')) || 700;
    var altoOriginal  = parseFloat(svgElement.getAttribute('height')) || 550;

    var anchoMaxPx = 700;
    var altoMaxPx  = 560; // Tope para dejar espacio al banner y a la leyenda en 1 página

    var escala   = Math.min(anchoMaxPx / anchoOriginal, altoMaxPx / altoOriginal);
    var anchoPdf = Math.round(anchoOriginal * escala);
    var altoPdf  = Math.round(altoOriginal * escala);

    svgClone.setAttribute('width', anchoPdf);
    svgClone.setAttribute('height', altoPdf);
    svgClone.setAttribute('viewBox', '0 0 ' + anchoOriginal + ' ' + altoOriginal);

    var svgData = new XMLSerializer().serializeToString(svgClone);
    var imgSrc  = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgData)));

    // 4. Armar contenedor aislado para el PDF
    var contenedorLimpio = document.createElement('div');
    contenedorLimpio.style.fontFamily      = 'Helvetica, Arial, sans-serif';
    contenedorLimpio.style.width           = '100%';
    contenedorLimpio.style.backgroundColor = '#ffffff';
    contenedorLimpio.style.letterSpacing   = 'normal';
    contenedorLimpio.style.wordSpacing     = 'normal';

    var bannerHtml = 
        '<div style="background-color: ' + colorBanner + '; color: #ffffff; text-align: center; padding: 9px 12px; border-radius: 5px; margin-bottom: 10px;">' +
            '<div style="font-size: 26px; font-weight: bold; line-height: 1.1;">' + porcentaje + '</div>' +
            '<div style="font-size: 10px; font-weight: bold; margin-top: 2px;">' + textoCalif + '</div>' +
        '</div>';

    var graficoHtml = 
        '<div style="width: 100%; text-align: center; border: 1px solid #cbd5e1; border-radius: 5px; padding: 8px 4px; margin-bottom: 12px;">' +
            '<img src="' + imgSrc + '" style="width: ' + anchoPdf + 'px; height: ' + altoPdf + 'px; display: block; margin: 0 auto;" />' +
        '</div>';

    // 5. Leyenda horizontal en 4 columnas (Evita desbordar a una segunda hoja)
       // 5. Leyenda horizontal con espacios duros (&nbsp;) para que html2canvas nunca pegue las palabras
    var tituloLeyenda = (tipoReporte === 'Trimestral')
        ? 'RANGO&nbsp;DE&nbsp;CUMPLIMIENTO&nbsp;TRIMESTRAL:'
        : 'RANGO&nbsp;DE&nbsp;CUMPLIMIENTO&nbsp;ANUAL&nbsp;/&nbsp;GESTIÓN:';

    var textoSinProg = (tipoReporte === 'Trimestral')
        ? 'Sin&nbsp;prog.&nbsp;Trimestre'
        : 'Sin&nbsp;prog.&nbsp;Gestión';

    var estiloCelda = 'display: table-cell; width: 25%; vertical-align: middle; font-family: Helvetica, sans-serif; font-size: 8.5px; color: #0f172a; white-space: nowrap;';

    var leyendaHtml = 
        '<div style="width: 100%; border-top: 1.5px solid #1e293b; border-bottom: 1.5px solid #1e293b; padding: 6px 6px; background-color: #f8fafc; box-sizing: border-box;">' +
            '<div style="font-family: Helvetica, sans-serif; font-size: 8.5px; font-weight: bold; color: #1e3a8a; margin-bottom: 5px;">' +
                tituloLeyenda +
            '</div>' +
            '<div style="display: table; width: 100%; table-layout: fixed;">' +
                '<div style="' + estiloCelda + '">' +
                    '<span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #ffffff; border: 1.5px solid #64748b; vertical-align: middle; margin-right: 5px;"></span>' +
                    '&nbsp;&nbsp;<b>' + textoSinProg + '</b>' +
                '</div>' +
                '<div style="' + estiloCelda + '">' +
                    '<span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #ef4444; border: 1px solid #991b1b; vertical-align: middle; margin-right: 5px;"></span>' +
                    '&nbsp;&nbsp;<b>0%&nbsp;a&nbsp;50%</b>' +
                '</div>' +
                '<div style="' + estiloCelda + '">' +
                    '<span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #f59e0b; border: 1px solid #b45309; vertical-align: middle; margin-right: 5px;"></span>' +
                    '&nbsp;&nbsp;<b>51%&nbsp;a&nbsp;80%</b>' +
                '</div>' +
                '<div style="' + estiloCelda + '">' +
                    '<span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #10b981; border: 1px solid #047857; vertical-align: middle; margin-right: 5px;"></span>' +
                    '&nbsp;&nbsp;<b>81%&nbsp;a&nbsp;100%</b>' +
                '</div>' +
            '</div>' +
        '</div>';


    contenedorLimpio.innerHTML = bannerHtml + graficoHtml + leyendaHtml;

    // 6. Configurar descarga PDF
    var nombreArchivo = 'Grafico_ACP_' + tipoReporte + '_Form1.pdf';
    var opciones = {
        margin:      new Array(26, 12, 12, 12),
        filename:    nombreArchivo,
        image:       { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, scrollX: 0, scrollY: 0, useCORS: true, logging: false },
        jsPDF:       { unit: 'mm', format: 'letter', orientation: 'portrait' }
    };

    // 7. Generar PDF con cabecera y pie de página institucional
    html2pdf().set(opciones).from(contenedorLimpio).toPdf().get('pdf').then(function (pdf) {
        var totalPaginas = pdf.internal.getNumberOfPages();
        var anchoPagina  = pdf.internal.pageSize.getWidth();
        var altoPagina   = pdf.internal.pageSize.getHeight();

        for (var i = 1; i <= totalPaginas; i++) {
            pdf.setPage(i);

            pdf.setFillColor(240, 249, 255);
            pdf.setDrawColor(186, 230, 253);
            pdf.roundedRect(12, 7, anchoPagina - 24, 15, 2, 2, 'FD');

            pdf.setFont('helvetica', 'bold');
            pdf.setFontSize(10);
            pdf.setTextColor(30, 58, 138);
            pdf.text(tituloPrincipal, anchoPagina / 2, 13.5, { align: 'center' });

            pdf.setFontSize(8.5);
            pdf.setTextColor(2, 132, 199);
            pdf.text(subtituloTipo, anchoPagina / 2, 19, { align: 'center' });

            pdf.setFont('helvetica', 'normal');
            pdf.setFontSize(8);
            pdf.setTextColor(100, 116, 139);
            pdf.text('Fecha de impresión: ' + new Date().toLocaleDateString('es-ES'), 12, altoPagina - 6);
            pdf.text('Página ' + i + ' de ' + totalPaginas, anchoPagina - 12, altoPagina - 6, { align: 'right' });
        }
    }).save();
}



    //// Exportar Operaciones Intiucional en Excel
    function exportarExcelInstitucional_form1(btnElement) {
        var boton = (typeof btnElement !== 'undefined' && btnElement) ? jQuery(btnElement) : jQuery('#btn_exportar_excel');
        var textoOriginal = boton.html();
        var url = base + "index.php/exportar_form1";

        // 1. Activar estado Loading y deshabilitar botón para evitar múltiples clics
        boton.prop('disabled', true)
             .css('opacity', '0.85')
             .html('<i class="fa fa-spinner fa-spin"></i> GENERANDO CONSOLIDADO FORM 2 INSTITUCIONAL EN EXCEL...');

        // 2. Descargar el archivo en segundo plano mediante fetch
        fetch(url)
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Error en la respuesta del servidor');
                }

                // Extraer el nombre exacto del archivo desde la cabecera Content-Disposition de PHP
                var disposition = response.headers.get('Content-Disposition');
                var filename = 'Consolidado_Formulario_N1_Institucional.xls';
                if (disposition && disposition.indexOf('filename=') !== -1) {
                    var matches = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/.exec(disposition);
                    if (matches != null && matches[1]) {
                        filename = matches[1].replace(/['"]/g, '');
                    }
                }

                return response.blob().then(function(blob) {
                    return { blob: blob, filename: filename };
                });
            })
            .then(function(archivo) {
                // 3. Crear enlace temporal y disparar la descarga en el navegador
                var downloadUrl = window.URL.createObjectURL(archivo.blob);
                var a = document.createElement('a');
                a.style.display = 'none';
                a.href = downloadUrl;
                a.download = archivo.filename;
                document.body.appendChild(a);
                a.click();

                // Limpiar memoria y restaurar botón
                window.URL.revokeObjectURL(downloadUrl);
                document.body.removeChild(a);
                
                if (typeof alertify !== 'undefined') {
                    alertify.success("Archivo Excel descargado correctamente.");
                }
            })
            .catch(function(error) {
                console.error('Error al exportar Excel:', error);
                if (typeof alertify !== 'undefined') {
                    alertify.error("Error al generar el archivo Excel.");
                } else {
                    alert("Ocurrió un error al generar el archivo Excel.");
                }
            })
            .finally(function() {
                // 4. Restaurar el botón a su estado original (éxito o error)
                boton.prop('disabled', false)
                     .css('opacity', '1')
                     .html(textoOriginal);
            });
    }
