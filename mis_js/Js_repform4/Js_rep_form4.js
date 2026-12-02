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
                    $("#lista_consolidado").html('');
                });
            } else { // INSTITUCIONAL NACIONAL (0)
                var dep_id  = 0;
                var dist_id = 0;
                var tp_id   = 4;

                $('#ue').slideUp();
                $('#tp').slideUp();

                $('#lista_consolidado').html(
                    '<div style="padding: 40px 20px; text-align: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; margin-top: 15px;">' +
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
                        $('#lista_consolidado').fadeIn(600).html(response.tabla);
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
                      // 1. Insertar la estructura HTML (contiene #grafico_trimestral, #grafico_anual y las tablas)
                      $('#lista_consolidado').html(response.tabla).show();

                      // 2. Renderizar ambos gráficos Highcharts una vez montados los contenedores en el DOM
                      setTimeout(function() {
                          dibujarGraficosAreaForm4(response);
                      }, 200);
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
            title: { text: 'EVALUACIÓN POA ACUMULADO - GESTIÓN ' + response.gestion, style: { fontSize: '13px', fontWeight: 'bold' } },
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


});
















$(function() {
    var requestConsolidado = null; // Control global para abortar peticiones previas si cambian rápido
    var requestDistritales = null;

    // Función centralizada para cargar el reporte consolidado (Institucional, Regional o Distrital)
    function cargarConsolidadoForm4(dep_id, dist_id, tp_id, tituloCarga) {
        var baseUrl    = jQuery('input[name="base"]').val();
        var contenedor = jQuery('#lista_consolidado');
        var portada    = jQuery('#portada_eval_poa');

        portada.hide();

        // Indicador visual de carga centrado (idéntico a tu estilo)
        contenedor.html(
            '<div style="padding: 40px 20px; text-align: center; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; margin-top: 15px;">' +
                '<i class="fa fa-circle-o-notch fa-spin" style="font-size: 150px; color: #1c7368; margin-bottom: 12px;"></i>' +
                '<h4 style="margin: 0; font-weight: bold; color: #334155;">' + tituloCarga + '</h4>' +
                '<p style="margin: 5px 0 0 0; font-size: 12px; color: #64748b;">Por favor espere un momento...</p>' +
            '</div>'
        ).show();

        // Cancela petición previa en curso para evitar cruces de datos
        if (requestConsolidado != null) {
            requestConsolidado.abort();
        }

        requestConsolidado = jQuery.ajax({
            url: baseUrl + "index.php/reporte_evalform4/crep_evalform4/get_cuadro_evaluacion_form4",
            type: "POST",
            dataType: "json",
            data: {
                dep_id: dep_id,
                dist_id: dist_id,
                tp_id: tp_id
            }
        });

        requestConsolidado.done(function (response) {
            if (response.respuesta === 'correcto') {
                contenedor.html(response.tabla);
            } else {
                contenedor.html('');
                if (typeof alertify !== 'undefined') {
                    alertify.error("ERROR AL RECUPERAR INFORMACIÓN");
                }
            }
        });

        requestConsolidado.fail(function (jqXHR, textStatus) {
            if (textStatus !== 'abort') {
                contenedor.html('<div class="alert alert-danger"><i class="fa fa-times-circle"></i> Error de comunicaci&oacute;n con el servidor.</div>');
            }
        });
    }

    // 1. EVENTO: SELECCIÓN DE DIRECCIÓN ADMINISTRATIVA (REGIONAL)
    jQuery("#dep_id").on("change", function () {
        var dep_id  = jQuery(this).val();
        var baseUrl = jQuery('input[name="base"]').val();

        // Si selecciona "-- SELECCIONE REGIONAL --" (vacío)
        if (dep_id === '') {
            if (requestConsolidado != null) requestConsolidado.abort();
            jQuery('#ue').slideUp();
            jQuery('#dist_id').html('');
            jQuery('#lista_consolidado').html('');
            jQuery('#portada_eval_poa').fadeIn(300);
            return;
        }

        // Si selecciona "0.- INSTITUCIONAL C.N.S."
        if (dep_id == 0) {
            jQuery('#ue').slideUp();
            jQuery('#dist_id').html('<option value="0">0.- INSTITUCIONAL</option>');
            cargarConsolidadoForm4(0, 0, 4, 'Consultando y Actualizando Consolidado POA Institucional');
        } 
        // Si selecciona una REGIONAL (1 al 9)
        else {
            jQuery('#ue').slideDown();
            jQuery('#dist_id').html('<option value="">Cargando Unidades Ejecutoras...</option>');
            jQuery('#lista_consolidado').html('');
            jQuery('#portada_eval_poa').hide();

            if (requestDistritales != null) {
                requestDistritales.abort();
            }

            requestDistritales = jQuery.post(baseUrl + "index.php/rep/get_seguimiento_da", { elegido: dep_id, accion: 'distrital' }, function (data) {
                jQuery("#dist_id").html(data);

                // Si el combo devuelve por defecto "0" (Consolidado Regional), lo carga automáticamente
                var distSeleccionado = jQuery("#dist_id").val();
                if (distSeleccionado !== '' && distSeleccionado !== null) {
                    var tp_id = (distSeleccionado == 0) ? 1 : 2;
                    cargarConsolidadoForm4(dep_id, distSeleccionado, tp_id, 'Consultando y Actualizando Consolidado de la Regional');
                }
            });
        }
    });

    // 2. EVENTO: SELECCIÓN DE UNIDAD EJECUTORA (DISTRITAL)
    jQuery("#dist_id").on("change", function () {
        var dep_id  = jQuery('#dep_id').val();
        var dist_id = jQuery(this).val();

        if (dist_id === '' || dist_id === null) {
            jQuery('#lista_consolidado').html('');
            return;
        }

        var tp_id  = (dist_id == 0) ? 1 : 2; // 1: Consolidado Regional, 2: Distrital
        var titulo = (dist_id == 0) 
            ? 'Consultando y Actualizando Consolidado de la Regional' 
            : 'Consultando y Actualizando Evaluaci&oacute;n POA Distrital';

        cargarConsolidadoForm4(dep_id, dist_id, tp_id, titulo);
    });
});

