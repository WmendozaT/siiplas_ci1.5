  base = $('[name="base"]').val();


  function doSearch(){
    var tableReg = document.getElementById('datos');
    var searchText = document.getElementById('searchTerm').value.toLowerCase();
    var cellsOfRow="";
    var found=false;
    var compareWith="";

    // Recorremos todas las filas con contenido de la tabla
    for (var i = 1; i < tableReg.rows.length; i++){
      cellsOfRow = tableReg.rows[i].getElementsByTagName('td');
      found = false;
      // Recorremos todas las celdas
      for (var j = 0; j < cellsOfRow.length && !found; j++){
        compareWith = cellsOfRow[j].innerHTML.toLowerCase();
        // Buscamos el texto en el contenido de la celda
        if (searchText.length == 0 || (compareWith.indexOf(searchText) > -1)){
          found = true;
        }
      }
      if(found) {
        tableReg.rows[i].style.display = '';
      } else {
        // si no ha encontrado ninguna coincidencia, esconde la
        // fila de la tabla
        tableReg.rows[i].style.display = 'none';
      }
    }
  }



$(document).ready(function() {
    var baseUrl = $('input[name="base"]').val();

    // 1. VALIDAR DATOS DEL CITE Y GENERAR LISTADO DE ÍTEMS CON LOADING VISUAL
    $('#subir_form1').on('click', function() {
        var prod_id    = $('#prod_id').val();
        var cite_cpoa  = $('#cite_cpoa').val().trim();
        var cite_fecha = $('#cite_fecha').val().trim();

        if (cite_cpoa === '') {
            alert('Por favor, ingrese el Nro. de CITE de solicitud.');
            $('#cite_cpoa').focus();
            return;
        }
        if (cite_fecha === '') {
            alert('Por favor, seleccione la Fecha del CITE.');
            $('#cite_fecha').focus();
            return;
        }

        var btn         = $(this);
        var textoOrig   = btn.html();
        var contenedor  = $('#contenedor_items_certificacion');

        // A. Cambiar estado del botón a "Validando..." y deshabilitarlo
        btn.prop('disabled', true)
           .html('<i class="fa fa-spinner fa-spin"></i> VALIDANDO...');

        // B. Mostrar pantalla de carga (Loading) en el área donde aparecerá el listado
        var htmlLoading = 
            '<div style="padding: 45px 20px; text-align: center; background: #ffffff; border: 1px solid #cbd5e1; border-top: 4px solid #1e3a8a; border-radius: 5px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">' +
                '<i class="fa fa-circle-o-notch fa-spin" style="font-size: 55px; color: #1c7368; margin-bottom: 12px;"></i>' +
                '<h4 style="margin: 0; font-weight: bold; color: #1e3a8a;">Validando Nota CITE y cargando requerimientos...</h4>' +
                '<p style="margin: 6px 0 0 0; font-size: 12px; color: #64748b;">Consultando ítems alineados al Formulario N° 4, por favor espere un momento...</p>' +
            '</div>';

        contenedor.html(htmlLoading).fadeIn(200);

        // C. Ejecutar petición AJAX al controlador
        $.ajax({
            url: baseUrl + 'index.php/ejecucion/ccertificacion_poa/valida_datos_cite',
            type: 'POST',
            dataType: 'json',
            data: {
                prod_id: prod_id,
                cite_cpoa: cite_cpoa,
                cite_fecha: cite_fecha
            },
            success: function(response) {
                if (response.respuesta === 'correcto') {
                    // Bloquear campos de CITE para evitar cambios accidentalmente
                    $('#cite_cpoa, #cite_fecha').prop('readonly', true).css('background-color', '#f1f5f9');
                    btn.html('<i class="fa fa-check"></i> CITE VALIDADO')
                       .removeClass('btn-primary')
                       .addClass('btn-success')
                       .prop('disabled', true);

                    // Reemplazar el loading por la ficha formal y el listado de ítems
                    contenedor.hide().html(response.tabla_items).fadeIn(350);
                } else {
                    btn.prop('disabled', false).html(textoOrig);
                    contenedor.html(
                        '<div class="alert alert-danger" style="font-weight: bold;">' +
                            '<i class="fa fa-exclamation-triangle"></i> ' + (response.mensaje || 'Error al validar los datos del CITE.') +
                        '</div>'
                    );
                }
            },
            error: function() {
                btn.prop('disabled', false).html(textoOrig);
                contenedor.html(
                    '<div class="alert alert-danger" style="font-weight: bold;">' +
                        '<i class="fa fa-times-circle"></i> Error de comunicación con el servidor. Intente nuevamente.' +
                    '</div>'
                );
            }
        });
    });
});
