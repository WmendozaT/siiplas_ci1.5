  base = $('[name="base"]').val();

    if ($.fn.datepicker) {
        $('#cite_fecha').datepicker({
            dateFormat: 'dd/mm/yy',
            prevText: '<i class="fa fa-chevron-left"></i>',
            nextText: '<i class="fa fa-chevron-right"></i>',
            changeMonth: true,
            changeYear: true,
            dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
        });

        // Abrir el calendario también al hacer clic en el ícono de la izquierda
        $('#btn_calendario_cite').on('click', function() {
            if (!$('#cite_fecha').prop('readonly')) {
                $('#cite_fecha').datepicker('show');
            }
        });


        $('#cite_fecha').datepicker({
            dateFormat: 'dd/mm/yy',
            prevText: '<i class="fa fa-chevron-left"></i>',
            nextText: '<i class="fa fa-chevron-right"></i>',
            changeMonth: true,
            changeYear: true,
            dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic']
        });

        // Abrir el calendario también al hacer clic en el ícono de la izquierda
        $('#btn_calendario_cite').on('click', function() {
            if (!$('#cite_fecha').prop('readonly')) {
                $('#cite_fecha').datepicker('show');
            }
        });
    }

    if ($.fn.datepicker) {
        $('#edit_cite_fecha').datepicker({
            dateFormat: 'dd/mm/yy',
            prevText: '<i class="fa fa-chevron-left"></i>',
            nextText: '<i class="fa fa-chevron-right"></i>',
            changeMonth: true,
            changeYear: true,
            dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
            monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            beforeShow: function(input, inst) {
                // Fuerza el calendario a mostrarse por encima del Modal Bootstrap (z-index > 1050)
                setTimeout(function() {
                    inst.dpDiv.css({
                        'z-index': 99999
                    });
                }, 0);
            }
        });

        // Abrir calendario al hacer clic en el ícono
        $(document).on('click', '#btn_calendario_edit_cite', function() {
            $('#edit_cite_fecha').datepicker('show');
        });
    }

    // BUSCADOR INSTANTÁNEO EN EL LISTADO DE REQUERIMIENTOS
    $(document).on('keyup', '#buscador_items_cert', function() {
        var textoBuscado = $(this).val().toLowerCase().trim();
        var filas = $('#tabla_items_certificacion tbody tr').not('#fila_sin_resultados');
        var coincidencias = 0;

        filas.each(function() {
            var contenidoFila = $(this).text().toLowerCase();
            if (contenidoFila.indexOf(textoBuscado) !== -1) {
                $(this).show();
                coincidencias++;
            } else {
                $(this).hide();
            }
        });

        // Mostrar mensaje si no hay coincidencias
        $('#fila_sin_resultados').remove();
        if (coincidencias === 0 && filas.length > 0) {
            $('#tabla_items_certificacion tbody').append(
                '<tr id="fila_sin_resultados"><td colspan="10" style="text-align: center; padding: 15px; color: #64748b; font-weight: bold;">' +
                    '<i class="fa fa-info-circle"></i> No se encontraron requerimientos que coincidan con "' + $(this).val() + '".' +
                '</td></tr>'
            );
        }
    });

    // LIMPIAR FILTRO DE BÚSQUEDA
    $(document).on('click', '#btn_limpiar_busqueda', function() {
        $('#buscador_items_cert').val('').trigger('keyup').focus();
    });

    // ACTUALIZACIÓN DE "SELECCIONAR TODO" PARA MARCAR SOLO LOS VISIBLES FILTRADOS
    $(document).off('click', '#btn_seleccionar_todo').on('click', '#btn_seleccionar_todo', function() {
        $('#tabla_items_certificacion tbody tr:visible .chk_item_cert:not(:disabled)').prop('checked', true).trigger('change');
    });








  //// valida datos del Cite
  $(document).ready(function() {
    var baseUrl           = $('input[name="base"]').val();
    var guardandoCert     = false; // Bandera de seguridad contra doble clic / duplicidad al guardar
    var requestValidacion = null;

    // =========================================================================
    // 1. VALIDAR CITE Y LISTAR REQUERIMIENTOS EN #contenedor_items_certificacion
    // =========================================================================
    $('#subir_form1').off('click').on('click', function() {
        var prod_id    = $('#prod_id').val();
        var cite_cpoa  = $('#cite_cpoa').val().trim();
        var cite_fecha = $('#cite_fecha').val().trim();

        if (cite_cpoa === '') {
            alert('Por favor, ingrese el Nro. de Nota CITE.');
            $('#cite_cpoa').focus();
            return;
        }
        if (cite_fecha === '') {
            alert('Por favor, ingrese la Fecha de Emisión del CITE.');
            $('#cite_fecha').focus();
            return;
        }

        var btn        = $(this);
        var textoOrig  = btn.html();
        var contenedor = $('#contenedor_items_certificacion');

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> VALIDANDO...');

        var htmlLoading = 
            '<div style="padding: 45px 20px; text-align: center; background: #ffffff; border: 1px solid #cbd5e1; border-top: 4px solid #1e3a8a; border-radius: 4px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);">' +
                '<i class="fa fa-circle-o-notch fa-spin" style="font-size: 48px; color: #1e3a8a; margin-bottom: 12px;"></i>' +
                '<h4 style="margin: 0; font-weight: bold; color: #1e3a8a;">Validando Nota CITE y cargando requerimientos...</h4>' +
                '<p style="margin: 6px 0 0 0; font-size: 12px; color: #64748b;">Consultando ítems alineados al Formulario N° 4, por favor espere...</p>' +
            '</div>';

        contenedor.html(htmlLoading).fadeIn(200);

        if (requestValidacion) {
            requestValidacion.abort();
        }

        requestValidacion = $.ajax({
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
                    $('#cite_cpoa, #cite_fecha').prop('readonly', true).css('background-color', '#f1f5f9');
                    btn.html('<i class="fa fa-check"></i> CITE VALIDADO')
                       .css({ 'background-color': '#15803d', 'border-color': '#15803d' })
                       .prop('disabled', true);
                    $('#btn_editar_cite').fadeIn(200);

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
            error: function(xhr, status) {
                if (status !== 'abort') {
                    btn.prop('disabled', false).html(textoOrig);
                    contenedor.html(
                        '<div class="alert alert-danger" style="font-weight: bold;">' +
                            '<i class="fa fa-times-circle"></i> Error de comunicación con el servidor (' + xhr.status + '). Intente nuevamente.' +
                        '</div>'
                    );
                }
            }
        });
    });

    // =========================================================================
    // 2. HABILITAR MODIFICACIÓN DEL CITE
    // =========================================================================
    $('#btn_editar_cite').off('click').on('click', function() {
        $(this).hide();
        $('#cite_cpoa, #cite_fecha').prop('readonly', false).css('background-color', '#ffffff');
        $('#subir_form1')
            .prop('disabled', false)
            .css({ 'background-color': '#1e3a8a', 'border-color': '#1e3a8a' })
            .html('<i class="fa fa-refresh"></i> ACTUALIZAR CITE');
        $('#cite_cpoa').focus();
    });

    // =========================================================================
    // 3. BUSCADOR INSTANTÁNEO Y BOTONES SELECCIONAR / DESELECCIONAR TODO
    // =========================================================================
    $(document).on('keyup', '#buscador_items_cert', function() {
        var textoBuscado  = $(this).val().toLowerCase().trim();
        var filas         = $('#tabla_items_certificacion tbody tr').not('#fila_sin_resultados');
        var coincidencias = 0;

        filas.each(function() {
            var contenidoFila = $(this).text().toLowerCase();
            if (contenidoFila.indexOf(textoBuscado) !== -1) {
                $(this).show();
                coincidencias++;
            } else {
                $(this).hide();
            }
        });

        $('#fila_sin_resultados').remove();
        if (coincidencias === 0 && filas.length > 0) {
            $('#tabla_items_certificacion tbody').append(
                '<tr id="fila_sin_resultados"><td colspan="10" style="text-align: center; padding: 15px; color: #64748b; font-weight: bold;">' +
                    '<i class="fa fa-info-circle"></i> No se encontraron requerimientos que coincidan con "' + $(this).val() + '".' +
                '</td></tr>'
            );
        }
    });

    $(document).on('click', '#btn_limpiar_busqueda', function() {
        $('#buscador_items_cert').val('').trigger('keyup').focus();
    });

    $(document).on('click', '#btn_seleccionar_todo', function() {
        $('#tabla_items_certificacion tbody tr:visible .chk_item_cert:not(:disabled)')
            .prop('checked', true)
            .prop('indeterminate', false)
            .trigger('change');
    });

    $(document).on('click', '#btn_deseleccionar_todo', function() {
        $('#tabla_items_certificacion tbody tr:visible .chk_item_cert')
            .prop('checked', false)
            .prop('indeterminate', false)
            .trigger('change');
    });

    // =========================================================================
    // 4. CONTROL UNIFICADO DE SELECCIÓN POR FILA Y POR MES INDIVIDUAL
    // =========================================================================
    $(document).on('change', '.chk_item_cert', function() {
        var fila        = $(this).closest('tr');
        var estaMarcado = $(this).is(':checked');

        $(this).prop('indeterminate', false);
        fila.find('.chk_mes_cert:not(:disabled)').prop('checked', estaMarcado);
        actualizarEstilosYTotalCertificacion();
    });

    $(document).on('change', '.chk_mes_cert', function() {
        var fila                  = $(this).closest('tr');
        var totalMesesDisponibles = fila.find('.chk_mes_cert:not(:disabled)').length;
        var mesesMarcados         = fila.find('.chk_mes_cert:checked').length;
        var chkFila               = fila.find('.chk_item_cert');

        if (mesesMarcados === 0) {
            chkFila.prop('checked', false).prop('indeterminate', false);
        } else if (mesesMarcados === totalMesesDisponibles) {
            chkFila.prop('checked', true).prop('indeterminate', false);
        } else {
            chkFila.prop('checked', true).prop('indeterminate', true);
        }

        actualizarEstilosYTotalCertificacion();
    });

    function actualizarEstilosYTotalCertificacion() {
        var montoTotal  = 0;
        var itemsUnicos = {};

        $('.chk_mes_cert').each(function() {
            var label = $(this).closest('.badge-mes-selectable');
            if ($(this).is(':checked')) {
                label.css({ 'background-color': '#dcfce7', 'color': '#15803d', 'border-color': '#16a34a' });
                montoTotal += parseFloat($(this).data('monto')) || 0;
                itemsUnicos[$(this).data('ins-id')] = true;
            } else {
                label.css({ 'background-color': '#f1f5f9', 'color': '#334155', 'border-color': '#cbd5e1' });
            }
        });

        $('#lbl_contador_seleccionados').text(Object.keys(itemsUnicos).length);
        $('#lbl_monto_seleccionado').text(
            montoTotal.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' Bs.'
        );
    }

    // =========================================================================
    // 5. GUARDAR CERTIFICACIÓN (BLINDADO CONTRA DUPLICIDAD DE ENVÍO)
    // =========================================================================
    $(document).on('click', '#btn_certificar_seleccionados', function() {
        // Evita ejecuciones paralelas si el usuario hace doble clic rápido
        if (guardandoCert) {
            return;
        }

        var seleccionPorItem = {};

        $('.chk_mes_cert:checked').each(function() {
            var insId = parseInt($(this).data('ins-id'));
            var mes   = parseInt($(this).data('mes'));
            var monto = parseFloat($(this).data('monto')) || 0;

            if (!seleccionPorItem[insId]) {
                seleccionPorItem[insId] = {
                    ins_id: insId,
                    meses: [],
                    monto_total: 0
                };
            }

            // Evita agregar el mismo mes dos veces en el arreglo
                        if (seleccionPorItem[insId].meses.indexOf(mes) === -1) {
                seleccionPorItem[insId].meses.push(mes);
                seleccionPorItem[insId].monto_total = Math.round((seleccionPorItem[insId].monto_total + monto) * 100) / 100;
            }
        });

        var listaFinal = Object.values(seleccionPorItem);

        if (listaFinal.length === 0) {
            alert('Debe seleccionar al menos un mes de algún requerimiento para certificar.');
            return;
        }

        if (!confirm('¿Confirma generar la Certificación POA por ' + $('#lbl_monto_seleccionado').text() + ' (' + listaFinal.length + ' ítem/s)?')) {
            return;
        }

        guardandoCert = true;
        var btnCert   = $(this);
        var textoOrig = btnCert.html();
        btnCert.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> PROCESANDO CERTIFICACIÓN...');

        $.ajax({
            url: baseUrl + 'index.php/ejecucion/ccertificacion_poa/guardar_certificacion_items',
            type: 'POST',
            dataType: 'json',
            data: {
                prod_id: $('#prod_id').val(),
                cite_cpoa: $('#cite_cpoa').val(),
                cite_fecha: $('#cite_fecha').val(),
                detalle_certificacion: JSON.stringify(listaFinal)
            },
            success: function(response) {
                if (response.respuesta === 'correcto') {
                    alert('Certificación POA registrada exitosamente con el código: ' + response.cpoa_codigo);
                    
                    // Redirecciona directamente al reporte PDF
                    window.location.href = response.url_pdf;
                } else {
                    guardandoCert = false;
                    alert(response.mensaje || 'Error al registrar la certificación.');
                    btnCert.prop('disabled', false).html(textoOrig);
                }
            },
            error: function() {
                guardandoCert = false;
                alert('Error de conexión con el servidor.');
                btnCert.prop('disabled', false).html(textoOrig);
            }
        });
    });
  });


  //// Para editar / Anular Certificacion POA
  $(document).on('click', '#btn_procesar_modal_cpoa', function(e) {
    e.preventDefault();
    var baseUrl           = $('input[name="base"]').val();
    var cpoa_id       = $('#edit_cpoa_id').val();
    var cite_cpoa     = $('#edit_cite_cpoa').val().trim(); //// cite nuevo
    var cite_fecha    = $('#edit_cite_fecha').val().trim(); //// fecha nuevo
    var justificacion = $('#edit_justificacion').val().trim(); /// justificacion
    var tipo_accion   = $('#edit_tipo_accion').val(); // 1 = Modificar, 2 = Anular

    if (cite_cpoa === '') {
        alert('Por favor, ingrese el Nro. de Nota CITE.');
        $('#edit_cite_cpoa').css('border-color', '#dc2626').focus();
        return false;
    }
    if (cite_fecha === '') {
        alert('Por favor, seleccione la Fecha de la Nota CITE.');
        $('#edit_cite_fecha').css('border-color', '#dc2626').focus();
        return false;
    }
    if (justificacion.length < 10) {
        alert('Debe ingresar una Justificación válida (mínimo 10 caracteres).');
        $('#edit_justificacion').css('border-color', '#dc2626').focus();
        return false;
    }

    var msgConfirm = (tipo_accion === '2')
        ? '¿Está seguro de ANULAR esta Certificación POA? Se respaldará el historial y se liberarán los saldos.'
        : '¿Confirma registrar el CITE de modificación e ingresar a editar los ítems certificados?';

    if (!confirm(msgConfirm)) {
        return false;
    }

    var btn       = $(this);
    var textoOrig = btn.html();
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> PROCESANDO...');

    $.ajax({
        url: baseUrl + 'index.php/ejecucion/ccertificacion_poa/anular_certificacion_poa',
        type: 'POST',
        dataType: 'json',
        data: {
            cpoa_id: cpoa_id,
            tipo_accion: tipo_accion,
            cite_cpoa: cite_cpoa,
            cite_fecha: cite_fecha,
            justificacion: justificacion
        },
        success: function(res) {
            if (res.respuesta === 'correcto') {
                sessionStorage.setItem('edicion_cpoa_datos', JSON.stringify({
                    cpoa_id: cpoa_id,
                    cite_cpoa: cite_cpoa,
                    cite_fecha: cite_fecha,
                    justificacion: justificacion
                }));

                $('#modal_modificar_cpoa').modal('hide');
                window.location.href = res.url_destino;
            } else {
                alert(res.mensaje || 'No se pudo procesar la solicitud.');
                btn.prop('disabled', false).html(textoOrig);
            }
        },
        error: function() {
            alert('Error de comunicación con el servidor.');
            btn.prop('disabled', false).html(textoOrig);
        }
    });
});





