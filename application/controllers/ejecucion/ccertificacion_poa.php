<?php
class Ccertificacion_poa extends CI_Controller {
  public $rol = array('1' => '3','2' => '4');
  public function __construct (){
      parent::__construct();
      if($this->session->userdata('fun_id')!=null & $this->session->userdata('fun_estado')!=3){
      $this->load->library('pdf2');
      $this->load->model('programacion/model_proyecto');
      $this->load->model('ejecucion/model_certificacion');
      $this->load->model('modificacion/model_modrequerimiento'); /// Gestion 2020 aun en uso
      $this->load->model('programacion/insumos/model_insumo'); /// gestion 2020 aun en uso

      $this->load->model('mantenimiento/model_funcionario');
      $this->load->model('menu_modelo');
      $this->load->model('Users_model','',true);
      $this->load->library('security');
      $this->gestion = $this->session->userData('gestion');
      $this->adm = $this->session->userData('adm');
      $this->dep_id = $this->session->userData('dep_id');
      $this->dist = $this->session->userData('dist');
      $this->dist_tp = $this->session->userData('dist_tp');
      $this->tp_adm = $this->session->userData('tp_adm');
      $this->fun_id = $this->session->userData('fun_id');
      $this->verif_ppto = $this->session->userData('verif_ppto'); /// AnteProyecto Ptto POA : 0, Ptto Aprobado Sigep : 1
      $this->load->library('certificacionpoa');

      $this->fecha_entrada = strtotime("31-05-2021 00:00:00");
      }
      else{
          $this->session->sess_destroy();
          redirect('/','refresh');
      }
    }



    /*------ LISTA DE POAS APROBADOS -------*/
    public function list_poas_aprobados(){
      if($this->rolfunn(3)){
        $data['menu']=$this->certificacionpoa->menu(4);
        $data['resp']=$this->session->userdata('funcionario');
        $data['reg'] = $this->model_proyecto->dep_dist($this->dist);
        $data['res_dep']=$this->certificacionpoa->tp_resp();
        $data['titulo']='SELECCIONAR ALINEACIÓN ACTIVIDAD - '.$this->gestion.'';
        $data['proyectos']=$this->certificacionpoa->list_pinversion(4); /// Proyectos de Inversion
        $data['operacion']=$this->certificacionpoa->list_unidades_es(4); /// Gasto Corriente

        $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/list_poas_aprobados', $data);
      }
      else{
        redirect('admin/dashboard');
      }   
    }


  /*--- GET LISTA DE CERTIFICACIONES POR ITEMS ---*/
  public function get_lista_certificaciones_por_items(){
    if($this->input->is_ajax_request() && $this->input->post()){
      $post = $this->input->post();
      $ins_id = $this->security->xss_clean($post['ins_id']); // ins id
      $insumo= $this->model_insumo->get_requerimiento($ins_id); /// Datos requerimientos productos

        $tabla='';
        $ins_certificado=$this->model_certificacion->verif_insumo_certificados($ins_id);
        if(count($ins_certificado)!=0){
          $tabla.='
            <b style="font-size:15px;">'.$insumo[0]['par_codigo'].' - '.$insumo[0]['ins_detalle'].'</b>
            <center>
              <table>
                <tr>';
                foreach ($ins_certificado as $row){
                  $tabla.='
                  <td>
                    <center>
                      <table class="table table-bordered" style="width:85%;">
                        <tr>
                          <td align=center>
                            <b>'.$row['cpoa_codigo'].'</b>
                          </td>
                        </tr>
                        <tr>
                          <td align=center>
                            <a href="javascript:abreVentana(\''. site_url("").'/cert/rep_cert_poa/'.$row['cpoa_id'].'\');" title="CERTIFICADO POA APROBADO"><img src="'.base_url().'assets/ifinal/pdf.png" WIDTH="60" HEIGHT="60"/></a>
                          </td>
                        </tr>
                      </table>
                    </center>
                  </td>';
                }
            $tabla.='
                </tr>
              </table>
            </center>';
        }

      $result = array(
        'respuesta' => 'correcto',
        'lista'=>$tabla,
      );

      echo json_encode($result);
    }else{
        show_404();
    }
  }


  /*---- formulario Datos Cite 2027 -----*/
  public function list_items_cert($prod_id){
    $form4=$this->model_producto->get_producto_id($prod_id);
    if(count($form4)!=0){
        $data['menu']=$this->certificacionpoa->menu(4);
        $data['formulario'] = '
        <input name="base" type="hidden" value="' . base_url() . '">
        <div class="row">
            <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <div style="background: #ffffff; border: 1px solid #cbd5e1; border-top: 4px solid #1e3a8a; border-radius: 4px; padding: 14px 20px; margin-bottom: 18px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);">
                    
                    <!-- Subtítulo discreto superior -->
                    <div style="font-size: 11px; font-weight: bold; color: #475569; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 10px; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">
                        <i class="fa fa-university" style="color: #1e3a8a;"></i> Solicitud de Certificación POA &mdash; Registro de Nota CITE Oficial
                    </div>

                    <form method="post">
                        <input type="hidden" name="prod_id" id="prod_id" value="' . $form4[0]['prod_id'] . '">
                        
                        <div class="row" style="display: flex; align-items: flex-end; flex-wrap: wrap;">
                            
                            <!-- Campo 1: Nro. Nota CITE -->
                            <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4" style="margin-bottom: 4px;">
                                <label style="font-size: 10.5px; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 4px; display: block;">
                                    Nro. de Nota CITE <span style="color: #dc2626;">*</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-addon" style="background-color: #f8fafc; border-color: #cbd5e1; color: #1e3a8a;">
                                        <i class="fa fa-file-text-o"></i>
                                    </span>
                                    <input type="text" name="cite_cpoa" id="cite_cpoa" class="form-control" maxlength="25" placeholder="Ej. CITE/CNS/N° 015/2026" style="text-transform: uppercase; font-weight: 600; color: #0f172a; border-color: #cbd5e1; letter-spacing: 0.3px;">
                                </div>
                            </div>

                            <!-- Campo 2: Fecha de Nota CITE -->
                            <div class="col-xs-12 col-sm-3 col-md-3 col-lg-3" style="margin-bottom: 4px;">
                                <label style="font-size: 10.5px; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 4px; display: block;">
                                    Fecha de Emisión CITE <span style="color: #dc2626;">*</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-addon" style="background-color: #f8fafc; border-color: #cbd5e1; color: #1e3a8a;">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                    <input type="text" name="cite_fecha" id="cite_fecha" class="form-control datepicker" data-dateformat="dd/mm/yy" onKeyUp="this.value=formateafecha(this.value);" value="' . date('d/m/Y') . '" placeholder="dd/mm/aaaa" style="font-weight: 600; color: #0f172a; border-color: #cbd5e1;">
                                </div>
                            </div>

                            <!-- Grupo de Botones Formales (Validar, Editar y Salir en la misma línea) -->
                            <div class="col-xs-12 col-sm-5 col-md-5 col-lg-5" style="margin-bottom: 4px; text-align: right;">
                                <button type="button" name="subir_form1" id="subir_form1" class="btn btn-primary btn-sm" style="background-color: #1e3a8a; border: 1px solid #1e3a8a; font-weight: 600; padding: 5px 14px; letter-spacing: 0.3px;">
                                    <i class="fa fa-check-square-o"></i> VALIDAR CITE
                                </button>
                                
                                <button type="button" id="btn_editar_cite" class="btn btn-warning btn-sm" style="display: none; font-weight: 600; padding: 5px 12px; margin-left: 4px;" title="Modificar datos del CITE">
                                    <i class="fa fa-pencil"></i> MODIFICAR
                                </button>

                                <a class="btn btn-default btn-sm" href="' . base_url() . 'index.php/cert/list_poas" style="background-color: #f8fafc; border: 1px solid #cbd5e1; color: #334155; font-weight: 600; padding: 5px 14px; margin-left: 6px; letter-spacing: 0.3px;">
                                    <i class="fa fa-arrow-left"></i> SALIR
                                </a>
                            </div>

                        </div>
                    </form>
                </div>
            </article>
        </div>

        <!-- CONTENEDOR DINÁMICO: Ficha Formal de CITE + Listado de Ítems -->
        <div class="row">
            <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <div id="contenedor_items_certificacion" style="display: none;"></div>
            </article>
        </div>';


        $this->load->view('admin/certificacion_poa/form_cert_poa', $data);
    }
    else{
      echo "Error !!!";
    }
  }


  //// Valida Datos del Cite
  public function valida_datos_cite() {
      if ($this->input->is_ajax_request() && $this->input->post()) {
          $prod_id    = intval($this->input->post('prod_id'));
          $cite_cpoa  = strtoupper(trim($this->security->xss_clean($this->input->post('cite_cpoa'))));
          $cite_fecha = trim($this->security->xss_clean($this->input->post('cite_fecha')));

          // 1. Validar que los campos obligatorios no lleguen vacíos
          if ($prod_id <= 0 || empty($cite_cpoa) || empty($cite_fecha)) {
              echo json_encode(array(
                  'respuesta' => 'error',
                  'mensaje'   => 'Debe completar el Nro. de Nota CITE y la Fecha de emisión.'
              ));
              return;
          }

          // 2. Obtener los datos de la actividad del Formulario N° 4
          $datos_form4 = $this->model_producto->get_producto_id($prod_id);
          if (empty($datos_form4)) {
              echo json_encode(array(
                  'respuesta' => 'error',
                  'mensaje'   => 'No se encontró la actividad del Formulario N° 4 seleccionada.'
              ));
              return;
          }

          // 3. Obtener los requerimientos / insumos alineados al Form. 4
          $lista_insumos = $this->model_certificacion->lista_requerimientos_form4($prod_id);

          if (empty($lista_insumos)) {
              echo json_encode(array(
                  'respuesta' => 'error',
                  'mensaje'   => 'Esta actividad no cuenta con requerimientos o saldos disponibles para certificar en la gestión ' . $this->gestion . '.'
              ));
              return;
          }

          $cod_act  = $datos_form4[0]['prod_cod'];
          $desc_act = $datos_form4[0]['prod_producto'];
          $unidad_responsable = $datos_form4[0]['prod_unidades'];

          $meses_cortos = array(
              1 => 'ENE', 2 => 'FEB', 3 => 'MAR', 4 => 'ABR', 
              5 => 'MAY', 6 => 'JUN', 7 => 'JUL', 8 => 'AGO', 
              9 => 'SEP', 10 => 'OCT', 11 => 'NOV', 12 => 'DIC'
          );

          // 4. Armar Ficha Formal de Datos Validados + Barra de Acciones + Tabla de Ítems
          $html = '
          <div class="well" style="background: #ffffff; border: 1px solid #cbd5e1; border-top: 4px solid #1c7368; border-radius: 4px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);">
              <input name="base" type="hidden" value="' . base_url() . '">
              <!-- FICHA FORMAL DE CABECERA -->
              <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 12px 16px; margin-bottom: 15px;">
                  <div style="font-size: 11.5px; font-weight: bold; color: #1e3a8a; text-transform: uppercase; border-bottom: 1px solid #cbd5e1; padding-bottom: 6px; margin-bottom: 10px;">
                      <i class="fa fa-shield"></i> Comprobante de Validación de Nota CITE &mdash; Gestión ' . $this->gestion . '
                  </div>
                  <table style="width: 100%; font-size: 11.5px; border-collapse: collapse;">
                      <tr>
                          <td style="width: 16%; padding: 4px 0; color: #64748b; font-weight: bold;">NRO. NOTA CITE:</td>
                          <td style="width: 34%; padding: 4px 0;">
                              <span class="label label-primary" style="font-size: 11px; padding: 3px 8px; background-color: #1e3a8a;">' . htmlspecialchars($cite_cpoa) . '</span>
                          </td>
                          <td style="width: 16%; padding: 4px 0; color: #64748b; font-weight: bold;">FECHA DE EMISIÓN:</td>
                          <td style="width: 34%; padding: 4px 0; color: #0f172a; font-weight: bold;">
                              <i class="fa fa-calendar-check-o" style="color: #15803d;"></i> ' . htmlspecialchars($cite_fecha) . '
                          </td>
                      </tr>
                      <tr>
                          <td style="padding: 6px 0 2px 0; color: #64748b; font-weight: bold; vertical-align: top;">ACTIVIDAD FORM. 4:</td>
                          <td colspan="3" style="padding: 6px 0 2px 0; color: #1e293b;">
                              <b>[' . htmlspecialchars($cod_act) . ']</b> ' . htmlspecialchars($desc_act) . '
                          </td>
                      </tr>
                      <tr>
                          <td style="padding: 6px 0 2px 0; color: #64748b; font-weight: bold; vertical-align: top;">UNIDAD RESPONSABLE:</td>
                          <td colspan="3" style="padding: 6px 0 2px 0; color: #1e293b;">
                              ' . htmlspecialchars($unidad_responsable) . '
                          </td>
                      </tr>
                  </table>
              </div>

              <!-- BARRA SUPERIOR DE SELECCIÓN MASIVA Y CERTIFICACIÓN -->
              <!-- BARRA SUPERIOR DE SELECCIÓN MASIVA, BUSCADOR Y CERTIFICACIÓN -->
              <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; padding: 9px 14px; background-color: #f0f9ff; border: 1px solid #bae6fd; border-radius: 4px;">
                  
                  <!-- Botones Seleccionar / Deseleccionar -->
                  <div>
                      <button type="button" id="btn_seleccionar_todo" class="btn btn-default btn-sm" style="font-weight: 600; border-color: #94a3b8; background: #ffffff;">
                          <i class="fa fa-check-square-o" style="color: #0284c7;"></i> SELECCIONAR TODO
                      </button>
                      <button type="button" id="btn_deseleccionar_todo" class="btn btn-default btn-sm" style="font-weight: 600; border-color: #94a3b8; background: #ffffff; margin-left: 5px;">
                          <i class="fa fa-square-o" style="color: #64748b;"></i> DESELECCIONAR TODO
                      </button>
                  </div>

                  <!-- Buscador Instantáneo -->
                  <div style="min-width: 250px; flex-grow: 1; max-width: 340px;">
                      <div class="input-group input-group-sm">
                          <span class="input-group-addon" style="background-color: #ffffff; border-color: #94a3b8; color: #1e3a8a;">
                              <i class="fa fa-search"></i>
                          </span>
                          <input type="text" id="buscador_items_cert" class="form-control" placeholder="Buscar por partida, detalle o mes..." style="border-color: #94a3b8;">
                          <span class="input-group-btn">
                              <button type="button" id="btn_limpiar_busqueda" class="btn btn-default" title="Limpiar filtro" style="border-color: #94a3b8;">
                                  <i class="fa fa-times" style="color: #64748b;"></i>
                              </button>
                          </span>
                      </div>
                  </div>

                  <!-- Contador y Monto -->
                  <div style="font-size: 12px; color: #1e3a8a;">
                      Ítems Seleccionados: <b id="lbl_contador_seleccionados" style="font-size: 14px;">0</b> &nbsp;&nbsp;|&nbsp;&nbsp;
                      Monto Total: <b id="lbl_monto_seleccionado" style="color: #15803d; font-size: 14px;">0.00 Bs.</b>
                  </div>

                  <!-- Botón Certificar -->
                  <div>
                      <button type="button" id="btn_certificar_seleccionados" class="btn btn-success btn-sm" style="background-color: #15803d; border: none; font-weight: bold; padding: 7px 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                          <i class="fa fa-certificate"></i> CERTIFICAR ÍTEMS SELECCIONADOS
                      </button>
                  </div>
              </div>

              <!-- TABLA DE REQUERIMIENTOS (Con id="tabla_items_certificacion") -->
              <div class="table-responsive">
                  <table id="tabla_items_certificacion" class="table table-bordered table-hover" style="width: 100%; font-size: 11px; border-collapse: collapse;">
                      <thead>
                          <tr style="background-color: #1e3a8a; color: #000000; height: 34px; text-transform: uppercase; font-size: 9.5px;">
                              <th style="width: 3.5%; text-align: center; vertical-align: middle;">SEL.</th>
                              <th style="width: 3.5%; text-align: center; vertical-align: middle;">#</th>
                              <th style="width: 7%; text-align: center; vertical-align: middle;">PARTIDA</th>
                              <th style="width: 20%; text-align: center; vertical-align: middle; padding-left: 8px;">DETALLE DEL REQUERIMIENTO</th>
                              <th style="width: 8%; text-align: center; vertical-align: middle;">UNIDAD MEDIDA</th>
                              <th style="width: 7%; text-align: center; vertical-align: middle;">CANTIDAD</th>
                              <th style="width: 9%; text-align: center; vertical-align: middle;">PRECIO UNIT.</th>
                              <th style="width: 10%; text-align: center; vertical-align: middle;">TOTAL PROG.</th>
                              <th style="width: 10%; text-align: center; vertical-align: middle;">CERTIFICADO</th>
                              <th style="width: 10%; text-align: center; vertical-align: middle;">SALDO DISPONIBLE</th>
                              <th style="width: 20%; text-align: center; vertical-align: middle;">OBSERVACIÓN</th>
                          </tr>
                      </thead>
                      <tbody>';

          $nro = 0;
          $sum_total = 0; $sum_cert = 0; $sum_saldo = 0;

          foreach ($lista_insumos as $row) {
              $nro++;
              $total_prog = floatval($row['ins_costo_total']);
              $certif     = floatval($row['ins_monto_certificado']);
              $saldo      = isset($row['saldo_disponible']) ? floatval($row['saldo_disponible']) : ($total_prog - $certif);

              $sum_total += $total_prog;
              $sum_cert  += $certif;
              $sum_saldo += $saldo;

              // Etiquetas de meses programados (> 0)
              $badges_meses = '<div class="contenedor-meses-item" style="margin-top: 5px; display: flex; flex-wrap: wrap; gap: 4px;">';

                for ($m = 1; $m <= 12; $m++) {
                    $monto_m = isset($row['mes_' . $m]) ? floatval($row['mes_' . $m]) : 0;
                    
                    // Si tu consulta también trae lo ya certificado por mes (ej. cert_mes_1), puedes verificar si ya está agotado:
                    // $ya_certificado_m = isset($row['cert_mes_' . $m]) ? floatval($row['cert_mes_' . $m]) : 0;
                    // $saldo_m = $monto_m - $ya_certificado_m;

                    if ($monto_m > 0) {
                        $badges_meses .= '
                        <label class="badge-mes-selectable" title="' . $meses_cortos[$m] . ': ' . number_format($monto_m, 2) . ' Bs." 
                               style="display: inline-flex; align-items: center; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; font-size: 9px; font-weight: bold; padding: 2px 6px; border-radius: 4px; cursor: pointer; margin: 0; user-select: none;">
                            <input type="checkbox" class="chk_mes_cert" 
                                   data-ins-id="' . $row['ins_id'] . '" 
                                   data-mes="' . $m . '" 
                                   data-monto="' . $monto_m . '" 
                                   style="margin: 0 4px 0 0; width: 12px; height: 12px; cursor: pointer;">
                            <span>' . $meses_cortos[$m] . ' <small style="font-weight:normal;">(' . number_format($monto_m, 0) . ')</small></span>
                        </label>';
                    }
                }
                $badges_meses .= '</div>';

              $sin_saldo    = ($saldo <= 0);
              $disabled_chk = $sin_saldo ? 'disabled' : '';
              $bg_fila      = $sin_saldo ? 'background-color: #fef2f2; color: #94a3b8;' : '';

              $html .= '
                          <tr style="' . $bg_fila . '">
                              <td style="text-align: center; vertical-align: middle;">
                                  <input type="checkbox" class="chk_item_cert" value="' . $row['ins_id'] . '" data-monto="' . $saldo . '" ' . $disabled_chk . ' style="width: 16px; height: 16px; cursor: pointer;">
                              </td>
                              <td style="text-align: center; vertical-align: middle; font-weight: bold;">' . $nro . '</td>
                              <td style="text-align: center; vertical-align: middle; font-weight: bold; color: #1e3a8a; font-size:15px;">' . htmlspecialchars($row['par_codigo']) . '</td>
                              <td style="vertical-align: middle; padding: 6px 8px;">
                                  <div>' . htmlspecialchars($row['ins_detalle']) . '</div>
                                  <div style="margin-top: 3px;">' . $badges_meses . '</div>
                              </td>
                                                          <td style="text-align: center; vertical-align: middle;">' . htmlspecialchars($row['ins_unidad_medida']) . '</td>
                              <td style="text-align: right; vertical-align: middle;">' . number_format(floatval($row['ins_cant_requerida']), 2) . '</td>
                              <td style="text-align: right; vertical-align: middle;">' . number_format(floatval($row['ins_costo_unitario']), 2) . '</td>
                              <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #334155;">' . number_format($total_prog, 2) . '</td>
                              <td style="text-align: right; vertical-align: middle; color: #d97706;">' . number_format($certif, 2) . '</td>
                              <td style="text-align: right; vertical-align: middle; font-weight: bold; background-color: ' . ($sin_saldo ? '#fee2e2' : '#f0fdf4') . '; color: ' . ($sin_saldo ? '#dc2626' : '#15803d') . ';">
                                  ' . number_format($saldo, 2) . '
                              </td>
                              <td style="text-align:left;">
                                '.$row['ins_observacion'].'
                              </td>
                          </tr>';
          }

          $html .= '
                      </tbody>
                      <tfoot>
                          <tr style="background-color: #f1f5f9; font-weight: bold; border-top: 2px solid #cbd5e1;">
                              <td colspan="7" style="text-align: right; padding: 7px 10px; color: #1e3a8a;">TOTALES PRESUPUESTARIOS (Bs.):</td>
                              <td style="text-align: right; padding: 7px 6px; color: #0f172a;">' . number_format($sum_total, 2) . '</td>
                              <td style="text-align: right; padding: 7px 6px; color: #d97706;">' . number_format($sum_cert, 2) . '</td>
                              <td style="text-align: right; padding: 7px 6px; color: #15803d; font-size: 11.5px;">' . number_format($sum_saldo, 2) . '</td>
                              <td></td>
                          </tr>
                      </tfoot>
                  </table>
              </div>
          </div>';

          echo json_encode(array(
              'respuesta'   => 'correcto',
              'tabla_items' => $html
          ));
      } else {
          show_404();
      }
  }




  //// Guardar Items Certificados 2027
  public function guardar_certificacion_items() {
      if (!$this->input->is_ajax_request() || !$this->input->post()) {
          show_404();
          return;
      }

      $prod_id     = intval($this->input->post('prod_id'));
      $cite_cpoa   = strtoupper(trim($this->security->xss_clean($this->input->post('cite_cpoa'))));
      $cite_fecha  = trim($this->security->xss_clean($this->input->post('cite_fecha')));
      $items       = json_decode($this->input->post('detalle_certificacion'), true);
      
      $jef_id = 0;
      if ($this->dep_id == 10) { // Oficina Nacional
          $jefatura = $this->model_funcionario->get_jefe_DNP();
          $jef_id   = !empty($jefatura) ? intval($jefatura[0]['jef_id']) : 0;
      }

      // 1. Validaciones iniciales
      if ($prod_id <= 0 || empty($cite_cpoa) || empty($cite_fecha) || empty($items) || !is_array($items)) {
          echo json_encode(array(
              'respuesta' => 'error',
              'mensaje'   => 'Datos incompletos o ningún requerimiento/mes seleccionado.'
          ));
          return;
      }

      // 2. Validar Form. 4 y Unidad Responsable
      $datos_form4 = $this->model_producto->get_producto_id($prod_id);
      if (empty($datos_form4)) {
          echo json_encode(array('respuesta' => 'error', 'mensaje' => 'Actividad del Formulario N° 4 no encontrada.'));
          return;
      }

      $com_id             = intval($datos_form4[0]['com_id']);
      $unidad_responsable = $this->model_componente->get_componente($com_id, $this->gestion);
      if (empty($unidad_responsable)) {
          echo json_encode(array('respuesta' => 'error', 'mensaje' => 'Unidad Responsable no encontrada.'));
          return;
      }

      $proy_id = intval($unidad_responsable[0]['proy_id']);
      $aper_id = isset($unidad_responsable[0]['aper_id']) ? intval($unidad_responsable[0]['aper_id']) : 0;

      // 3. Evitar duplicidad de CITE en la misma actividad
      // $existe_cite = $this->db->select('cpoa_id')
      //     ->where('prod_id', $prod_id)
      //     ->where('cpoa_cite', $cite_cpoa)
      //     ->where('cpoa_gestion', intval($this->gestion))
      //     ->where('cpoa_estado !=', 3)
      //     ->get('public.certificacionpoa')
      //     ->row_array();

      // if (!empty($existe_cite)) {
      //     echo json_encode(array(
      //         'respuesta' => 'error',
      //         'mensaje'   => 'La Nota CITE "' . $cite_cpoa . '" ya fue registrada anteriormente en esta actividad.'
      //     ));
      //     return;
      // }

      // 4. Mapear selección [ins_id => [mes1, mes2...]]
      $mapa_seleccion = array();
      foreach ($items as $item) {
          $ins_id = intval($item['ins_id']);
          if ($ins_id > 0 && !empty($item['meses']) && is_array($item['meses'])) {
              $meses_limpios = array_filter(array_unique(array_map('intval', $item['meses'])), function($m) {
                  return $m >= 1 && $m <= 12;
              });
              if (!empty($meses_limpios)) {
                  $mapa_seleccion[$ins_id] = $meses_limpios;
              }
          }
      }

      if (empty($mapa_seleccion)) {
          echo json_encode(array('respuesta' => 'error', 'mensaje' => 'No se detectaron meses válidos para certificar.'));
          return;
      }

      // 5. Consultar en lote meses disponibles (estado_cert = 0) junto con los datos de public.insumos
      $registros_bd = $this->db->select('t.tins_id, t.ins_id, t.mes_id, t.ipm_fis, i.ins_detalle, i.ins_cant_requerida, i.ins_costo_unitario, i.ins_costo_total')
          ->from('public.temporalidad_prog_insumo t')
          ->join('public.insumos i', 'i.ins_id = t.ins_id', 'inner')
          ->where_in('t.ins_id', array_keys($mapa_seleccion))
          ->where('t.g_id', intval($this->gestion))
          ->where('COALESCE(t.estado_cert, 0) =', 0)
          ->where('t.ipm_fis >', 0)
          ->get()
          ->result_array();

      $tins_a_certificar = array();
      $resumen_insumos   = array();

      foreach ($registros_bd as $reg) {
          $ins_id  = intval($reg['ins_id']);
          $mes_id  = intval($reg['mes_id']);
          $tins_id = intval($reg['tins_id']);
          $monto   = floatval($reg['ipm_fis']);

          if (isset($mapa_seleccion[$ins_id]) && in_array($mes_id, $mapa_seleccion[$ins_id])) {
              $tins_a_certificar[] = $tins_id;

              if (!isset($resumen_insumos[$ins_id])) {
                  $resumen_insumos[$ins_id] = array(
                      'detalle'         => $reg['ins_detalle'],
                      'precio_unitario' => floatval($reg['ins_costo_unitario']),
                      'cant_requerida'  => floatval($reg['ins_cant_requerida']),
                      'costo_total'     => floatval($reg['ins_costo_total']),
                      'monto_cert'      => 0,
                      'tins_ids'        => array() // <-- CORREGIDO: Inicializado para enlazar en cert_temporalidad_prog_insumo
                  );
              }
              $resumen_insumos[$ins_id]['monto_cert'] += $monto;
              $resumen_insumos[$ins_id]['tins_ids'][]  = $tins_id; // <-- CORREGIDO: Guarda cada tins_id del ítem
          }
      }

      if (empty($tins_a_certificar) || empty($resumen_insumos)) {
          echo json_encode(array(
              'respuesta' => 'error',
              'mensaje'   => 'Los meses seleccionados ya fueron certificados previamente o no tienen saldo disponible.'
          ));
          return;
      }

      // 6. Formatear fechas
      $f_parts   = explode('/', $cite_fecha);
      $fecha_sql = (count($f_parts) == 3) ? $f_parts[2] . '-' . $f_parts[1] . '-' . $f_parts[0] . ' 00:00:00' : date('Y-m-d H:i:s');
      $ahora_sql = date('Y-m-d H:i:s');

      // 7. Iniciar Transacción Atómica
      $this->db->trans_start();

      // A. Insertar cabecera en public.certificacionpoa (estado 0 para que _generar_codigo_interno lo procese)
      $data_cabecera = array(
          'proy_id'               => $proy_id,
          'aper_id'               => $aper_id,
          'com_id'                => $com_id,
          'prod_id'               => $prod_id,
          'cpoa_fecha'            => $ahora_sql,
          'cpoa_solicitado_fecha' => $ahora_sql,
          'cpoa_gestion'          => intval($this->gestion),
          'cpoa_estado'           => 0,
          'fun_id'                => intval($this->fun_id),
          'cpoa_cite'             => $cite_cpoa,
          'jef_id'                => $jef_id,
          'cite_fecha'            => $fecha_sql,
          'sol_id'                => null
      );
      $this->db->insert('public.certificacionpoa', $data_cabecera);
      $cpoa_id = $this->db->insert_id();

      // B. Insertar cada ítem en certificacionpoadetalle y preparar enlace con cert_temporalidad_prog_insumo
      $lote_enlace_temporalidad = array();

      foreach ($resumen_insumos as $ins_id => $info) {
          $monto_cert = round($info['monto_cert'], 2);
          $p_unit     = $info['precio_unitario'];
          $cant_cert  = ($p_unit > 0) ? round($monto_cert / $p_unit, 2) : $info['cant_requerida'];

          // 1. Insertar detalle y capturar su cpoad_id generado
          $this->db->insert('public.certificacionpoadetalle', array(
              'cpoa_id'                  => $cpoa_id,
              'ins_id'                   => $ins_id,
              'cpoad_detalle'            => $info['detalle'],
              'cpoad_cantidad'           => $cant_cert,
              'cpoad_precio_referencial' => $p_unit,
              'cpoad_precio_total'       => $monto_cert,
              'cpoad_estado'             => 1,
              'fun_id'                   => intval($this->fun_id)
          ));
          $cpoad_id = $this->db->insert_id();

          // 2. Preparar enlace (cpoad_id, tins_id) para public.cert_temporalidad_prog_insumo
          foreach ($info['tins_ids'] as $tins_id) {
              $lote_enlace_temporalidad[] = array(
                  'cpoad_id' => $cpoad_id,
                  'tins_id'  => $tins_id
              );
          }

          // 3. Actualizar acumulados en public.insumos
          $this->db->set('ins_monto_certificado', 'COALESCE(ins_monto_certificado, 0) + ' . $monto_cert, false);
          $this->db->set('ins_cant_certificada', 'COALESCE(ins_cant_certificada, 0) + ' . $cant_cert, false);
          $this->db->set('ins_cpoa', 1);
          $this->db->where('ins_id', $ins_id);
          $this->db->update('public.insumos');
      }

      // C. Inserción masiva en cert_temporalidad_prog_insumo
      if (!empty($lote_enlace_temporalidad)) {
          $this->db->insert_batch('public.cert_temporalidad_prog_insumo', $lote_enlace_temporalidad);
      }

      // D. Marcar estado_cert = 1 en temporalidad_prog_insumo
      $this->db->where_in('tins_id', $tins_a_certificar);
      $this->db->update('public.temporalidad_prog_insumo', array('estado_cert' => 1));

      // E. Generar código oficial cpoa_codigo y actualizar conf_modificaciones_distrital
      $codigo_generado = $this->_generar_codigo_interno($cpoa_id);
      if ($codigo_generado === false) {
          $this->db->trans_rollback();
          echo json_encode(array(
              'respuesta' => 'error',
              'mensaje'   => 'No se pudo generar el código correlativo distrital. Operación cancelada.'
          ));
          return;
      }

      $this->db->trans_complete();

      // 8. Respuesta final
      if ($this->db->trans_status() === FALSE) {
          echo json_encode(array(
              'respuesta' => 'error',
              'mensaje'   => 'Error al registrar la certificación en la base de datos. Se revirtieron los cambios.'
          ));
      } else {
          echo json_encode(array(
              'respuesta'   => 'correcto',
              'cpoa_id'     => $cpoa_id,
              'cpoa_codigo' => $codigo_generado,
              'url_pdf'     => site_url('ejecucion/ccertificacion_poa/reporte_certificacion_poa/' . $cpoa_id)
          ));
      }
  }







  //// Genera codigo de Certificacion POA 2027 -> llevar a libreria
  private function _generar_codigo_interno($cpoa_id) {
    $get_cpoa = $this->model_certificacion->get_datos_certificacion_poa($cpoa_id);
    if (empty($get_cpoa) || intval($get_cpoa[0]['cpoa_estado']) !== 0) {
        return false;
    }

    $dist_id     = $get_cpoa[0]['dist_id'];
    $verificando = $this->model_modrequerimiento->verif_modificaciones_distrital($dist_id);
    if (empty($verificando)) {
        return false;
    }

    $nro_cpoa  = intval($verificando[0]['cert_poa']) + 2;
    $separador = ($this->gestion > 2026) ? '/' : '.';
    $prefijo   = 'DNP.' . $get_cpoa[0]['adm'] . $separador . $get_cpoa[0]['abrev'];

    // Garantizar que el código sea 100% único (si ya existe, avanza al siguiente número)
    $codigo = $prefijo . str_pad($nro_cpoa, 4, '0', STR_PAD_LEFT);
    while (count($this->model_certificacion->get_codigo_certpoa($codigo)) > 0) {
        $nro_cpoa++;
        $codigo = $prefijo . str_pad($nro_cpoa, 4, '0', STR_PAD_LEFT);
    }

    // 1. Actualizar cabecera de certificación (cpoa_codigo y estado = 1)
    $this->db->where('cpoa_id', $cpoa_id);
    $this->db->update('public.certificacionpoa', array(
        'cpoa_codigo' => $codigo,
        'cpoa_estado' => 1,
        'fun_id'      => intval($get_cpoa[0]['fun_id'])
    ));

    // 2. Actualizar correlativo en conf_modificaciones_distrital
    $this->db->where('mod_id', intval($verificando[0]['mod_id']));
    $this->db->update('public.conf_modificaciones_distrital', array(
        'cert_poa' => $nro_cpoa
    ));

    return $codigo;
  }


  //// Ver Reporte Certificacion POA 2027
  public function reporte_certificacion_poa($cpoa_id = 0) {
      $cpoa_id = intval($cpoa_id);
      if ($cpoa_id <= 0) {
          $this->session->set_flashdata('danger', 'IDENTIFICADOR DE CERTIFICACIÓN POA NO VÁLIDO.');
          redirect('ejec/menu_cpoa');
          return;
      }

      $certificacion = $this->model_certificacion->get_datos_certificacion_poa($cpoa_id);

      if (!empty($certificacion)) {
          $cert        = $certificacion[0];
          $codigo_cpoa = !empty($cert['cpoa_codigo']) ? $cert['cpoa_codigo'] : 'S/C';
          $cite_cpoa   = !empty($cert['cpoa_cite']) ? $cert['cpoa_cite'] : 'S/N';
          $estado_cpoa = intval($cert['cpoa_estado']);

          $data['menu']   = $this->certificacionpoa->menu(4);
          $data['titulo'] = '
              <h1 style="margin: 0; font-size: 18px; color: #1e3a8a;">
                  <b>RESPONSABLE : ' . strtoupper($this->session->userdata('funcionario')) . '</b> 
                  <small style="color: #64748b;">&rarr; ' . $this->certificacionpoa->tp_resp() . '</small>
              </h1>';

          // Botón de Reversión visible solo si la certificación está Aprobada (estado 2) o Solicitada (estado 1)
          $btn_reversion = '';
          if (in_array($estado_cpoa, array(1, 2))) {
              $btn_reversion = '
              <a class="btn btn-warning btn-sm" href="' . site_url('cert/ajustar_cpoa_rev/' . $cpoa_id) . '" title="Ajustar Certificación POA por Reversión" style="font-weight: bold;">
                  <i class="fa fa-history"></i> AJUSTAR POR REVERSIÓN
              </a>';
          }

          // Tarjeta de resumen superior + Visor PDF responsivo
          $url_pdf = site_url('cert/ver_certificacionpoa/' . $cpoa_id);

          // Dentro de reporte_certificacion_poa($cpoa_id):
          $fecha_cite_actual = !empty($cert['cite_fecha']) ? date('d/m/Y', strtotime($cert['cite_fecha'])) : date('d/m/Y');

          $data['cuerpo'] = '
          <input name="base" type="hidden" value="' . base_url() . '">
          <div style="background: #ffffff; border: 1px solid #cbd5e1; border-top: 4px solid #1e3a8a; border-radius: 5px; padding: 12px 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
              
              <!-- BARRA SUPERIOR DE INFORMACIÓN Y ACCIONES -->
              <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0;">
                  <div style="font-size: 12.5px; color: #1e293b;">
                      <span class="label label-success" style="font-size: 11px; padding: 4px 8px; background-color: #15803d;">
                          <i class="fa fa-check-circle"></i> CÓDIGO: ' . htmlspecialchars($codigo_cpoa) . '
                      </span>
                      <span style="margin-left: 12px; color: #475569;">
                          <b>NOTA CITE:</b> <span id="lbl_cite_actual">' . htmlspecialchars($cite_cpoa) . '</span>
                      </span>
                  </div>

                  <div>
                      <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal_modificar_cpoa" style="font-weight: bold; color: #ffffff; background-color: #d97706; border-color: #d97706;">
                          <i class="fa fa-edit"></i> MODIFICAR / ANULAR CERTIFICACIÓN
                      </button>
                      <a class="btn btn-primary btn-sm" href="' . site_url('cert/form_items/' . intval($cert['prod_id'])) . '" title="Registrar Nueva Certificación en esta Actividad" style="background-color: #1c7368; border-color: #1c7368; font-weight: bold;">
                          <i class="fa fa-plus-circle"></i> NUEVA CERTIFICACIÓN
                      </a>
                      ' . $btn_reversion . '
                      <a href="' . $url_pdf . '" target="_blank" class="btn btn-info btn-sm" style="font-weight: bold;">
                          <i class="fa fa-external-link"></i> ABRIR PDF EN PESTAÑA NUEVA
                      </a>
                      <a class="btn btn-default btn-sm" href="' . site_url('ejec/menu_cpoa') . '" title="Volver al Menú Principal" style="font-weight: bold;">
                          <i class="fa fa-arrow-left"></i> SALIR
                      </a>
                  </div>
              </div>

              <!-- CONTENEDOR DINÁMICO DONDE SE DESPLIEGA EL LISTADO DE ÍTEMS AL EDITAR -->
              <div id="contenedor_edicion_cpoa" style="display: none; margin-bottom: 15px;"></div>

              <!-- VISOR PDF -->
              <div id="contenedor_visor_pdf">
                  <iframe id="ipdf" src="' . $url_pdf . '" style="width: 100%; height: calc(100vh - 220px); min-height: 680px; border: 1px solid #cbd5e1; border-radius: 4px;" frameborder="0"></iframe>
              </div>
          </div>

          <!-- MODAL DE EDICIÓN O ANULACIÓN DE CERTIFICACIÓN POA -->
            <div class="modal fade" id="modal_modificar_cpoa" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog" role="document">
                  <div class="modal-content" style="border-top: 4px solid #d97706; border-radius: 5px;">
                      <div class="modal-header" style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 18px;">
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                          <h4 class="modal-title" style="font-weight: bold; color: #1e3a8a; font-size: 14px;">
                              <i class="fa fa-file-text-o"></i> MODIFICACIÓN O ANULACIÓN DE CERTIFICACIÓN POA (' . htmlspecialchars($codigo_cpoa) . ')
                          </h4>
                      </div>
                      <div class="modal-body" style="padding: 16px 20px;">
                          <form id="form_modal_edicion_cpoa">
                              <input type="hidden" id="edit_cpoa_id" value="' . $cpoa_id . '">
                              <input type="hidden" id="edit_prod_id" value="' . intval($cert['prod_id']) . '">

                              <!-- Tipo de Operación -->
                              <div class="form-group" style="margin-bottom: 12px;">
                                  <label style="font-size: 11px; font-weight: bold; color: #1e293b; text-transform: uppercase;">Tipo de Operación <span style="color:red;">*</span></label>
                                  <select id="edit_tipo_accion" class="form-control input-sm" style="font-weight: bold; color: #1e3a8a;">
                                      <option value="1">MODIFICAR DATOS / ÍTEMS Y MESES CERTIFICADOS</option>
                                      <option value="2">ANULAR COMPLETAMENTE LA CERTIFICACIÓN POA</option>
                                  </select>
                              </div>

                              <div class="row">
                                  <div class="col-xs-12 col-sm-7">
                                      <div class="form-group" style="margin-bottom: 12px;">
                                          <label style="font-size: 11px; font-weight: bold; color: #1e293b; text-transform: uppercase;">Nro. Nota CITE de Solicitud <span style="color:red;">*</span></label>
                                          <input type="text" id="edit_cite_cpoa" class="form-control input-sm" maxlength="30" value="' . htmlspecialchars($cite_cpoa) . '" style="text-transform: uppercase; font-weight: bold;">
                                      </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-5">
                                      <div class="form-group" style="margin-bottom: 12px;">
                                          <label style="font-size: 11px; font-weight: bold; color: #1e293b; text-transform: uppercase;">Fecha CITE <span style="color:red;">*</span></label>
                                          <input type="text" id="edit_cite_fecha" class="form-control input-sm datepicker" data-dateformat="dd/mm/yy" value="' . $fecha_cite_actual . '" style="font-weight: bold;">
                                      </div>
                                  </div>
                              </div>

                              <div class="form-group" style="margin-bottom: 5px;">
                                  <label style="font-size: 11px; font-weight: bold; color: #1e293b; text-transform: uppercase;">Justificación Técnica / Administrativa <span style="color:red;">*</span></label>
                                  <textarea id="edit_justificacion" class="form-control" rows="3" maxlength="1000" placeholder="Describa el motivo de la modificación o anulación de la certificación POA..." style="text-transform: uppercase; font-size: 11.5px;"></textarea>
                              </div>
                          </form>
                      </div>
                      <div class="modal-footer" style="background-color: #f8fafc; padding: 10px 18px;">
                          <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="font-weight: bold;">CANCELAR</button>
                          <button type="button" id="btn_procesar_modal_cpoa" class="btn btn-warning btn-sm" style="background-color: #d97706; border: none; font-weight: bold; padding: 6px 15px;">
                              <i class="fa fa-arrow-right"></i> CONTINUAR Y DESPLEGAR ÍTEMS
                          </button>
                      </div>
                  </div>
              </div>
          </div>';

          $this->load->view('admin/certificacion_poa/ver_certificado_poa', $data);
      } else {
          $this->session->set_flashdata('danger', 'NO SE ENCONTRARON DATOS DE LA CERTIFICACIÓN POA SOLICITADA.');
          redirect('ejec/menu_cpoa');
      }
  }



    


    //// Modificacion y Anular Certificacion POA
    public function procesar_modificacion_o_anulacion_cpoa() {
        if (!$this->input->is_ajax_request() || !$this->input->post()) {
            show_404();
            return;
        }

        $cpoa_id       = intval($this->input->post('cpoa_id'));
        $tipo_accion   = intval($this->input->post('tipo_accion')); // 1 = Modificar (tp_anulado=2), 2 = Anular (tp_anulado=3)
        $cite          = strtoupper(trim($this->security->xss_clean($this->input->post('cite_cpoa'))));
        $cite_fecha    = trim($this->security->xss_clean($this->input->post('cite_fecha')));
        $justificacion = strtoupper(trim($this->security->xss_clean($this->input->post('justificacion'))));

        // 1. Validar datos recibidos
        if ($cpoa_id <= 0 || empty($cite) || empty($cite_fecha) || strlen($justificacion) < 10) {
            echo json_encode(array(
                'respuesta' => 'error',
                'mensaje'   => 'Datos incompletos. Debe ingresar CITE, fecha y justificación válida.'
            ));
            return;
        }

        // 2. Obtener datos actuales de la Certificación POA e Ítems
        $cpoa  = $this->model_certificacion->get_datos_certificacion_poa($cpoa_id);
        $items = $this->model_certificacion->lista_items_certificados($cpoa_id);

        if (empty($cpoa)) {
            echo json_encode(array('respuesta' => 'error', 'mensaje' => 'No se encontró la Certificación POA.'));
            return;
        }

        // Formatear fecha dd/mm/yyyy -> yyyy-mm-dd
        $f_parts   = explode('/', $cite_fecha);
        $fecha_sql = (count($f_parts) == 3) ? $f_parts[2] . '-' . $f_parts[1] . '-' . $f_parts[0] . ' 00:00:00' : date('Y-m-d H:i:s');

        // Definir tipo de respaldo según tu lógica original (2 = Modificado, 3 = Eliminado/Anulado)
        $tp_anulado = ($tipo_accion === 2) ? 3 : 2;

        // 3. Iniciar Transacción Atómica
        $this->db->trans_start();

        // A. Registrar respaldo histórico en certificacionpoa_anulado
        $cert_anulado = $this->model_certificacion->certificado_anulado($cpoa_id);
        if (empty($cert_anulado)) {
            $data_anulado = array(
                'cite'               => $cite,
                'justificacion'      => $justificacion,
                'cpoa_id'            => $cpoa_id,
                'cpoa_codigo'        => $cpoa[0]['cpoa_codigo'],
                'cpoa_fecha'         => $cpoa[0]['cpoa_fecha'],
                'fun_id'             => $cpoa[0]['fun_id'],
                'cpoa_recomendacion' => $cpoa[0]['cpoa_recomendacion'],
                'marca_original'     => $cpoa[0]['cpoa_sello'], // 1 = con sello, 0 = sin sello
                'tp_anulado'         => $tp_anulado
            );
            $this->db->insert('public.certificacionpoa_anulado', $data_anulado);
            $cpoaa_id = $this->db->insert_id();
        } else {
            $cpoaa_id = intval($cert_anulado[0]['cpoaa_id']);
        }

        // B. Respaldar ítems y meses en insumos_certificados_anulado y cert_prog_mes_anulados
        $cpoad_ids = array();
        foreach ($items as $row) {
            $cpoad_ids[] = intval($row['cpoad_id']);
            $monto_item  = isset($row['cpoad_precio_total']) ? floatval($row['cpoad_precio_total']) : floatval($row['monto_certificado']);

            $data_ins_anulado = array(
                'cpoaa_id'           => $cpoaa_id,
                'ins_id'             => $row['ins_id'],
                'ins_detalle'        => $row['ins_detalle'],
                'ins_cant_requerida' => $row['ins_cant_requerida'],
                'ins_costo_unitario' => $row['ins_costo_unitario'],
                'ins_costo_total'    => $row['ins_costo_total'],
                'ins_unidad_medida'  => $row['ins_unidad_medida'],
                'par_codigo'         => $row['par_codigo'],
                'monto_certificado'  => $monto_item,
                'g_id'               => $this->gestion
            );
            $this->db->insert('public.insumos_certificados_anulado', $data_ins_anulado);
            $cpoaad_id = $this->db->insert_id();

            for ($i = 1; $i <= 12; $i++) {
                $val_mes = isset($row['mes' . $i]) ? floatval($row['mes' . $i]) : 0;
                if ($val_mes != 0) {
                    $this->db->insert('public.cert_prog_mes_anulados', array(
                        'cpoaad_id' => $cpoaad_id,
                        'mes_id'    => $i,
                        'ipma_fis'  => $val_mes
                    ));
                }
            }
        }

        // C. Si es ANULACIÓN TOTAL ($tipo_accion == 2), liberar meses (estado_cert = 0) y descontar saldos en insumos
        if ($tipo_accion === 2 && !empty($cpoad_ids)) {
            $enlaces = $this->db->select('tins_id')->where_in('cpoad_id', $cpoad_ids)->get('public.cert_temporalidad_prog_insumo')->result_array();
            $tins_ids = array_column($enlaces, 'tins_id');

            if (!empty($tins_ids)) {
                $this->db->where_in('tins_id', $tins_ids);
                $this->db->update('public.temporalidad_prog_insumo', array('estado_cert' => 0));
            }

            $this->db->where_in('cpoad_id', $cpoad_ids);
            $this->db->delete('public.cert_temporalidad_prog_insumo');

            foreach ($items as $row) {
                $ins_id     = intval($row['ins_id']);
                $monto_desc = isset($row['cpoad_precio_total']) ? floatval($row['cpoad_precio_total']) : floatval($row['monto_certificado']);
                $cant_desc  = isset($row['cpoad_cantidad']) ? floatval($row['cpoad_cantidad']) : 0;

                $this->db->set('ins_monto_certificado', 'GREATEST(COALESCE(ins_monto_certificado, 0) - ' . $monto_desc . ', 0)', false);
                $this->db->set('ins_cant_certificada', 'GREATEST(COALESCE(ins_cant_certificada, 0) - ' . $cant_desc . ', 0)', false);
                $this->db->where('ins_id', $ins_id);
                $this->db->update('public.insumos');
            }

            $this->db->where('cpoa_id', $cpoa_id);
            $this->db->update('public.certificacionpoadetalle', array('cpoad_estado' => 3));
        }

        // D. Actualizar cabecera certificacionpoa según tu regla institucional (-CE, sello = 0)
        $codigo_actual = $cpoa[0]['cpoa_codigo'];
        $nuevo_codigo  = (strpos($codigo_actual, '-CE') === false) ? $codigo_actual . '-CE' : $codigo_actual;

        $update_cpoa = array(
            'cpoa_estado' => ($tipo_accion === 2) ? 3 : 2, // 3 = Anulado/Devengado, 2 = Modificado
            'cpoa_codigo' => $nuevo_codigo,
            'fun_id'      => $this->fun_id,
            'cpoa_ref'    => 1, // 1: Editado
            'cpoa_sello'  => 0  // 0: sin sello para proceso administrativo
        );
        $this->db->where('cpoa_id', $cpoa_id);
        $this->db->update('public.certificacionpoa', $update_cpoa);

        // E. Registrar CITE de modificación en cite_mod_requerimientos
        $data_cite_mod = array(
            'com_id'           => $cpoa[0]['com_id'],
            'cite_nota'        => $cite,
            'cite_fecha'       => $fecha_sql,
            'fun_id'           => $this->fun_id,
            'g_id'             => $this->gestion,
            'cpoaa_id'         => $cpoaa_id,
            'cite_observacion' => $justificacion,
            'num_ip'           => $this->input->ip_address(),
            'nom_ip'           => gethostbyaddr($_SERVER['REMOTE_ADDR'])
        );
        $this->db->insert('public.cite_mod_requerimientos', $data_cite_mod);

        // F. Incrementar contador de modificaciones en conf_modificaciones_distrital
        $verificando = $this->model_modrequerimiento->verif_modificaciones_distrital($cpoa[0]['dist_id']);
        if (!empty($verificando)) {
            $nro_mod = intval($verificando[0]['cert_poa_mod']) + 1;
            $this->db->where('mod_id', $verificando[0]['mod_id']);
            $this->db->update('public.conf_modificaciones_distrital', array('cert_poa_mod' => $nro_mod));
        }

        $this->db->trans_complete();

        // 4. Responder al JavaScript con la URL de redirección exacta
        if ($this->db->trans_status() === FALSE) {
            echo json_encode(array(
                'respuesta' => 'error',
                'mensaje'   => 'Ocurrió un error en la base de datos al procesar la solicitud.'
            ));
        } else {
            $url_destino = ($tipo_accion === 2)
                ? site_url('cert/ver_certificacionpoa_anulado/' . $cpoa_id)
                : site_url('ejecucion/ccertificacion_poa/form_editar_items/' . $cpoa_id);

            echo json_encode(array(
                'respuesta'   => 'correcto',
                'cpoaa_id'    => $cpoaa_id,
                'url_destino' => $url_destino
            ));
        }
    }

    //// Formulario de Edicion de Certificacion POA
    public function form_editar_items($cpoa_id = 0) {
    $cpoa_id = intval($cpoa_id);
    if ($cpoa_id <= 0) {
        $this->session->set_flashdata('danger', 'IDENTIFICADOR DE CERTIFICACIÓN NO VÁLIDO.');
        redirect('ejec/menu_cpoa');
        return;
    }

    // 1. Obtener datos generales de la Certificación POA
    $certificacion = $this->model_certificacion->get_datos_certificacion_poa($cpoa_id);
    if (empty($certificacion)) {
        $this->session->set_flashdata('danger', 'NO SE ENCONTRÓ LA CERTIFICACIÓN POA A MODIFICAR.');
        redirect('ejec/menu_cpoa');
        return;
    }

    $cert    = $certificacion[0];
    $prod_id = intval($cert['prod_id']);

    // 2. Obtener los ítems que pertenecen a esta Certificación POA
    $items_certificados = $this->model_certificacion->lista_items_certificados($cpoa_id);

    // 3. Obtener los meses ya certificados en ESTA certificación ($cpoa_id) para marcarlos
    $mis_meses_query = $this->db->select('ti.ins_id, ti.mes_id, ti.tins_id')
        ->from('public.cert_temporalidad_prog_insumo cti')
        ->join('public.temporalidad_prog_insumo ti', 'ti.tins_id = cti.tins_id', 'inner')
        ->join('public.certificacionpoadetalle cp', 'cp.cpoad_id = cti.cpoad_id', 'inner')
        ->where('cp.cpoa_id', $cpoa_id)
        ->get()
        ->result_array();

    $mis_meses = array();
    foreach ($mis_meses_query as $mm) {
        $mis_meses[intval($mm['ins_id'])][intval($mm['mes_id'])] = true;
    }

    // 4. Obtener toda la programación mensual (montos y estados) de los insumos involucrados
    $ins_ids = array_column($items_certificados, 'ins_id');
    $prog_por_insumo = array();

    if (!empty($ins_ids)) {
        $prog_query = $this->db->where_in('ins_id', $ins_ids)
            ->where('g_id', intval($this->gestion))
            ->get('public.vista_temporalidad_insumo_estado_cert')
            ->result_array();

        foreach ($prog_query as $pq) {
            $prog_por_insumo[intval($pq['ins_id'])] = $pq;
        }
    }

    $meses_cortos = array(
        1 => 'ENE', 2 => 'FEB', 3 => 'MAR', 4 => 'ABR',
        5 => 'MAY', 6 => 'JUN', 7 => 'JUL', 8 => 'AGO',
        9 => 'SEP', 10 => 'OCT', 11 => 'NOV', 12 => 'DIC'
    );

    // 5. Construir vista del formulario de modificación
    $data['menu']   = $this->certificacionpoa->menu(4);
    $data['titulo'] = '
        <h1 style="margin: 0; font-size: 18px; color: #1e3a8a;">
            <b>MODIFICACIÓN DE CERTIFICACIÓN POA : </b>
            <small style="color: #d97706; font-weight: bold;">' . htmlspecialchars($cert['cpoa_codigo']) . '</small>
        </h1>';

    $html = '
    <input name="base" type="hidden" value="' . base_url() . '">
    <input type="hidden" id="edit_cpoa_id_activo" value="' . $cpoa_id . '">
    <input type="hidden" id="edit_prod_id_activo" value="' . $prod_id . '">

    <div class="well" style="background: #ffffff; border: 1px solid #cbd5e1; border-top: 4px solid #d97706; border-radius: 5px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
        
        <!-- CABECERA DE RESPALDO DE MODIFICACIÓN -->
        <div style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 4px; padding: 12px 16px; margin-bottom: 15px;">
            <div style="font-size: 11.5px; font-weight: bold; color: #b45309; text-transform: uppercase; border-bottom: 1px solid #fcd34d; padding-bottom: 6px; margin-bottom: 8px;">
                <i class="fa fa-edit"></i> Comprobante de Modificación &mdash; Código: ' . htmlspecialchars($cert['cpoa_codigo']) . '
            </div>
            <div class="row" style="font-size: 11.5px; color: #1e293b;">
                <div class="col-sm-3"><b>CITE RESPALDO:</b> <span id="lbl_edit_cite" class="label label-warning" style="font-size: 10.5px;">' . htmlspecialchars($cert['cpoa_cite']) . '</span></div>
                <div class="col-sm-3"><b>FECHA CITE:</b> <span id="lbl_edit_fecha">' . (!empty($cert['cite_fecha']) ? date('d/m/Y', strtotime($cert['cite_fecha'])) : date('d/m/Y')) . '</span></div>
                <div class="col-sm-6"><b>JUSTIFICACIÓN:</b> <span id="lbl_edit_justif">' . htmlspecialchars($cert['cpoa_observacion']) . '</span></div>
            </div>
        </div>

        <!-- BARRA DE RESUMEN Y BOTONES -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; padding: 10px 14px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 4px;">
            <div style="font-size: 12px; color: #1e3a8a;">
                Ítems Activos: <b id="lbl_contador_seleccionados" style="font-size: 14px;">' . count($items_certificados) . '</b> &nbsp;&nbsp;|&nbsp;&nbsp;
                Nuevo Monto Total Certificado: <b id="lbl_monto_seleccionado" style="color: #15803d; font-size: 14px;">0.00 Bs.</b>
            </div>

            <div>
                <button type="button" id="btn_guardar_edicion_items" class="btn btn-warning btn-sm" style="background-color: #d97706; border: none; font-weight: bold; padding: 7px 18px; color: #ffffff;">
                    <i class="fa fa-save"></i> GUARDAR CAMBIOS DE CERTIFICACIÓN
                </button>
                <a href="' . site_url('ejecucion/ccertificacion_poa/reporte_certificacion_poa/' . $cpoa_id) . '" class="btn btn-default btn-sm" style="font-weight: bold; margin-left: 6px;">
                    <i class="fa fa-arrow-left"></i> VOLVER AL REPORTE
                </a>
            </div>
        </div>

        <!-- TABLA EDITABLE DE ÍTEMS CERTIFICADOS -->
        <div class="table-responsive">
            <table id="tabla_edicion_items_cpoa" class="table table-bordered table-hover" style="width: 100%; font-size: 11px; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #1e3a8a; color: #ffffff; height: 36px; text-transform: uppercase; font-size: 9.5px;">
                        <th style="width: 3%; text-align: center; vertical-align: middle;">#</th>
                        <th style="width: 7%; text-align: center; vertical-align: middle;">PARTIDA</th>
                        <th style="width: 28%; text-align: left; vertical-align: middle;">DETALLE DEL REQUERIMIENTO (EDITABLE)</th>
                        <th style="width: 12%; text-align: center; vertical-align: middle;">UNIDAD MEDIDA (EDITABLE)</th>
                        <th style="width: 18%; text-align: left; vertical-align: middle;">OBSERVACIÓN (EDITABLE)</th>
                        <th style="width: 9%; text-align: right; vertical-align: middle;">P. UNIT.</th>
                        <th style="width: 23%; text-align: left; vertical-align: middle;">SELECCIÓN DE MESES</th>
                    </tr>
                </thead>
                <tbody>';

    $nro = 0;
    foreach ($items_certificados as $row) {
        $nro++;
        $ins_id   = intval($row['ins_id']);
        $cpoad_id = intval($row['cpoad_id']);
        $prog     = isset($prog_por_insumo[$ins_id]) ? $prog_por_insumo[$ins_id] : array();

        // Construir selector de meses (1..12)
        $badges_meses = '<div class="contenedor-meses-item" style="display: flex; flex-wrap: wrap; gap: 4px;">';
        for ($m = 1; $m <= 12; $m++) {
            $monto_m   = isset($prog['mes' . $m]) ? floatval($prog['mes' . $m]) : 0;
            $ya_cert_m = isset($prog['est_' . $m]) ? intval($prog['est_' . $m]) : 0;
            $es_mio    = isset($mis_meses[$ins_id][$m]);

            if ($monto_m > 0) {
                if ($ya_cert_m == 1 && !$es_mio) {
                    // Mes ocupado en OTRA certificación -> Bloqueado
                    $badges_meses .= '
                    <span title="' . $meses_cortos[$m] . ': CERTIFICADO EN OTRO FORMULARIO" style="display: inline-flex; align-items: center; background: #e2e8f0; color: #64748b; border: 1px solid #cbd5e1; font-size: 8.5px; font-weight: bold; padding: 2px 5px; border-radius: 3px; text-decoration: line-through; opacity: 0.7;">
                        <i class="fa fa-lock" style="margin-right: 2px; font-size: 8px;"></i> ' . $meses_cortos[$m] . '
                    </span>';
                } else {
                    // Mes disponible o perteneciente a esta certificación -> Editable
                    $checked_attr = $es_mio ? 'checked' : '';
                    $bg_label     = $es_mio ? '#dcfce7' : '#f1f5f9';
                    $col_label    = $es_mio ? '#15803d' : '#334155';
                    $brd_label    = $es_mio ? '#16a34a' : '#cbd5e1';

                    $badges_meses .= '
                    <label class="badge-mes-selectable" title="' . $meses_cortos[$m] . ': ' . number_format($monto_m, 2) . ' Bs." 
                           style="display: inline-flex; align-items: center; background: ' . $bg_label . '; color: ' . $col_label . '; border: 1px solid ' . $brd_label . '; font-size: 8.5px; font-weight: bold; padding: 2px 5px; border-radius: 3px; cursor: pointer; margin: 0;">
                        <input type="checkbox" class="chk_mes_edit" data-cpoad-id="' . $cpoad_id . '" data-ins-id="' . $ins_id . '" data-mes="' . $m . '" data-monto="' . $monto_m . '" ' . $checked_attr . ' style="margin: 0 3px 0 0; width: 11px; height: 11px;">
                        <span>' . $meses_cortos[$m] . ' <small>(' . number_format($monto_m, 0) . ')</small></span>
                    </label>';
                }
            }
        }
        $badges_meses .= '</div>';

        $detalle_val = !empty($row['cpoad_detalle']) ? $row['cpoad_detalle'] : $row['ins_detalle'];

        $html .= '
                    <tr class="fila-item-edicion" data-cpoad-id="' . $cpoad_id . '" data-ins-id="' . $ins_id . '">
                        <td style="text-align: center; vertical-align: middle; font-weight: bold;">' . $nro . '</td>
                        <td style="text-align: center; vertical-align: middle; font-weight: bold; color: #1e3a8a;">' . htmlspecialchars($row['par_codigo']) . '</td>
                        <td style="vertical-align: middle; padding: 5px;">
                            <textarea class="form-control input-sm edit-detalle" rows="2" maxlength="1000" style="font-size: 11px; text-transform: uppercase;">' . htmlspecialchars($detalle_val) . '</textarea>
                        </td>
                        <td style="text-align: center; vertical-align: middle; padding: 5px;">
                            <input type="text" class="form-control input-sm edit-unidad" maxlength="300" value="' . htmlspecialchars($row['ins_unidad_medida']) . '" style="font-size: 11px; text-align: center; text-transform: uppercase;">
                        </td>
                        <td style="vertical-align: middle; padding: 5px;">
                            <textarea class="form-control input-sm edit-observacion" rows="2" maxlength="1000" placeholder="Observación opcional..." style="font-size: 11px; text-transform: uppercase;">' . htmlspecialchars($row['ins_observacion']) . '</textarea>
                        </td>
                        <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #334155;">' . number_format(floatval($row['ins_costo_unitario']), 2) . '</td>
                        <td style="vertical-align: middle; padding: 6px;">' . $badges_meses . '</td>
                    </tr>';
    }

    $html .= '
                </tbody>
            </table>
        </div>
    </div>';

    $data['formulario'] = $html;
    $this->load->view('admin/certificacion_poa/form_cert_poa', $data);
  }


    /*---- VER CERTIFICACION POA ANULADO ----*/
    public function ver_certificacion_poa_anulado($cpoa_id){
    $data['menu']=$this->certificacionpoa->menu(4);
    $cert_edit=$this->model_certificacion->get_datos_certificacion_poa_anulados($cpoa_id);
    $data['titulo']='<h1><b>RESPONSABLE : '.$this->session->userdata('funcionario').' -> </b><small>'.$this->certificacionpoa->tp_resp().'</small>';
    $data['cuerpo'] = '
          <input name="base" type="hidden" value="' . base_url() . '">
          <div style="background: #ffffff; border: 1px solid #cbd5e1; border-top: 4px solid #1e3a8a; border-radius: 5px; padding: 12px 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);">
              
              <!-- BARRA SUPERIOR DE INFORMACIÓN Y ACCIONES -->
              <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0;">
                  <div>
                      <a class="btn btn-default btn-sm" href="' . site_url('ejec/menu_cpoa') . '" title="Volver al Menú Principal" style="font-weight: bold;">
                          <i class="fa fa-arrow-left"></i> SALIR
                      </a>
                  </div>
              </div>

              <!-- CONTENEDOR DINÁMICO DONDE SE DESPLIEGA EL LISTADO DE ÍTEMS AL EDITAR -->
              <div id="contenedor_edicion_cpoa" style="display: none; margin-bottom: 15px;"></div>

              <!-- VISOR PDF -->
              <div id="contenedor_visor_pdf">
                  <iframe id="ipdf" width="100%"  height="1000px;" src="'.site_url().'/ejecucion/ccertificacion_poa/reporte_cpoa_anulado/'.$cpoa_id.'"></iframe>
              </div>
          </div>';
    
      $this->load->view('admin/certificacion_poa/ver_certificado_poa', $data);
    }


    //// Reporte Certificacion POA Anulado
    public function reporte_cpoa_anulado($cpoa_id){
        ini_set('memory_limit', '2048M'); 
        set_time_limit(1800); // 30 minutos de procesamiento máximo institucional
        $cert_edit=$this->model_certificacion->get_datos_certificacion_poa_anulados($cpoa_id);

        // Limpieza preliminar del búfer de salida para proteger el binario del PDF
        if (ob_get_length()) ob_clean();
            if(count($cert_edit)!=0){
              $cabecera_cpoa=$this->certificacionpoa->cabecera_certpoa($cert_edit,$cert_edit[0]['cpoa_codigo']); /// Cabecera Certificacion POA Original
              $items_certificados=$this->certificacionpoa->items_certificados_original_guardados($cpoa_id,1); /// Lista de items certificados Original
              $pie_certpoa=$this->certificacionpoa->pie_certificacion_poa($cert_edit,1); /// Pie Certificacion POA
              $pie_report='Certificacion_Poa_anulado'.$cert_edit[0]['tipo_subactividad'].' '.$cert_edit[0]['serv_descripcion'].' '.$cert_edit[0]['abrev'];
              
              $data['lista'] = '
                    <page orientation="portrait" backtop="115mm" backbottom="60mm" backleft="2.6mm" backright="2.6mm" pagegroup="new">
          
                      <page_header>
                          <br><div class="verde"></div>
                          '.$cabecera_cpoa.'
                      </page_header>
                      
                   
                      <page_footer>
                          <div style="width: 100%; display: block;">
                          '.$pie_certpoa.'
                          </div>
                      </page_footer>
                          '.$items_certificados.'
                          <br>
                          <div style="font-size: 20px;font-family: Arial; color: red; text-align: center;"  ><b>CERTIFICACIÓN ANULADA, EL PRESENTE DOCUMENTO NO TIENE VALIDES PARA PROCESOS ADMINISTRATIVOS !!!</b></div>
                    </page>';

                // 1. Capturamos el HTML estructurado de la vista en una variable
                $html_reporte = $this->load->view('admin/certificacion_poa/reporte_certificacionpoa', $data, true); 
                // 2. Limpieza radical del búfer de CodeIgniter para que Chrome no rechace el PDF
                if (ob_get_length()) ob_clean();
                // 3. Importación segura del motor conversor usando la ruta física del servidor
                require_once(FCPATH . 'assets/html2pdf-4.4.0/html2pdf.class.php');
                try {
                    // Inicializamos en orientación horizontal ('L' de Landscape / Paysage) para que coincida con tu diseño
                    $html2pdf = new HTML2PDF('L', 'Letter', 'es', true, 'UTF-8', array(0, 0, 0, 0));
                    $html2pdf->pdf->SetDisplayMode('fullpage');
                    $html2pdf->writeHTML($html_reporte);
                    
                    // 4. Enviamos el flujo binario limpio directo al visor de Chrome
                    $html2pdf->Output($pie_report. '.pdf', 'I');
                }
                catch(HTML2PDF_exception $e) {
                    echo "Error al compilar el reporte: " . $e;
                }
                exit;
            }
            else{
              echo "Error !!!";
            }

    }



    //// Pdf Certificacion POA 2027
    public function reporte_certificacionpoa($cpoa_id){
        // 1. Ampliación y control de recursos de hardware en el servidor
        ini_set('memory_limit', '2048M'); 
        set_time_limit(1800); // 30 minutos de procesamiento máximo institucional
        $certificacion=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos Certificacion

        // Limpieza preliminar del búfer de salida para proteger el binario del PDF
        if (ob_get_length()) ob_clean();
            if(count($certificacion)!=0){
              $cabecera_cpoa=$this->certificacionpoa->cabecera_certpoa($certificacion,$certificacion[0]['cpoa_codigo']); /// Cabecera Certificacion POA
              $items_certificados=$this->certificacionpoa->items_certificados($cpoa_id); /// Lista de items certificados
              $pie_certpoa=$this->certificacionpoa->pie_certificacion_poa($certificacion,1); /// Pie Certificacion POA
              $pie_report='Certificacion_Poa'.$certificacion[0]['tipo_subactividad'].' '.$certificacion[0]['serv_descripcion'].' '.$certificacion[0]['abrev'];
              
              $data['lista'] = '
                    <page orientation="portrait" backtop="115mm" backbottom="60mm" backleft="2.6mm" backright="2.6mm" pagegroup="new">
          
                      <page_header>
                          <br><div class="verde"></div>
                          '.$cabecera_cpoa.'
                      </page_header>
                      
                   
                      <page_footer>
                          <div style="width: 100%; display: block;">
                          '.$pie_certpoa.'
                          </div>
                      </page_footer>
                          '.$items_certificados.'
                    </page>';

                // 1. Capturamos el HTML estructurado de la vista en una variable
                $html_reporte = $this->load->view('admin/certificacion_poa/reporte_certificacionpoa', $data, true); 
                // 2. Limpieza radical del búfer de CodeIgniter para que Chrome no rechace el PDF
                if (ob_get_length()) ob_clean();
                // 3. Importación segura del motor conversor usando la ruta física del servidor
                require_once(FCPATH . 'assets/html2pdf-4.4.0/html2pdf.class.php');
                try {
                    // Inicializamos en orientación horizontal ('L' de Landscape / Paysage) para que coincida con tu diseño
                    $html2pdf = new HTML2PDF('L', 'Letter', 'es', true, 'UTF-8', array(0, 0, 0, 0));
                    $html2pdf->pdf->SetDisplayMode('fullpage');
                    $html2pdf->writeHTML($html_reporte);
                    
                    // 4. Enviamos el flujo binario limpio directo al visor de Chrome
                    $html2pdf->Output($pie_report. '.pdf', 'I');
                }
                catch(HTML2PDF_exception $e) {
                    echo "Error al compilar el reporte: " . $e;
                }
                exit;
            }
            else{
              echo "Error !!!";
            }
    }



























  /// valida datos CIte
  public function valida_datos_citesssss(){
    if ($this->input->post()) {
      $post = $this->input->post();
      $prod_id = $this->security->xss_clean($post['prod_id']);
      $tp_id = $this->security->xss_clean($post['tp_id']);
      $cite_poa = $this->security->xss_clean($post['cite_cpoa']);
      $cite_fecha = $this->security->xss_clean($post['cite_fecha']);
      $dep_id = $this->security->xss_clean($post['dep_id']);

      if($tp_id==1){
        $datos=$this->model_certificacion->get_datos_pi_prod($prod_id); /// Gasto Proyecto de Inversión
      }
      else{
        $datos=$this->model_certificacion->get_datos_unidad_prod($prod_id); /// Gasto Corriente
      }

      $jef_id=0;
      if($dep_id==10){ /// of nacional
        $jefatura=$this->model_funcionario->get_jefe_DNP();
        $jef_id=$jefatura[0]['jef_id'];
      }
      /*------ INSERTANDO CERTIFICADO ------*/
      $data_to_store = array( 
        'proy_id' => $datos[0]['proy_id'],
        'aper_id' => $datos[0]['aper_id'], /// aper del programa padre
        'cpoa_fecha' => date("d/m/Y H:i:s"), /// fecha de registro (por defecto)
        'cpoa_gestion' => $this->gestion,
        'cpoa_estado' => 0, /// 0 : en proceso, 1 elaborado, 2, modificado, 3 Eliminado
        'fun_id' => $this->fun_id,
        'com_id' => $datos[0]['com_id'],
        'cpoa_cite' => $cite_poa,
        'cite_fecha' => $cite_fecha, /// fecha del Cite
        'prod_id' => $prod_id,
        'jef_id' => $jef_id,
      );
      $this->db->insert('certificacionpoa', $data_to_store);
      $cpoa_id=$this->db->insert_id();
      
      $get_cpoa=$this->model_certificacion->get_certificado_poa($cpoa_id);
      if(count($get_cpoa)!=0){
        redirect('cert/lista_requerimientos/'.$cpoa_id.'');
      }
      else{
        $this->session->set_flashdata('error','ERROR ... ');
        redirect('cert/form_items/'.$prod_id);
      }

    }
    else{
      echo "Error !!!";
    }
  }

  /// valida Certificacion POA
  public function valida_form_cpoa(){
    if ($this->input->post()) {
      $post = $this->input->post();
      $cpoa_id = $this->security->xss_clean($post['cpoa_id']);
      $recomendacion = $this->security->xss_clean($post['recomendacion']);
      
      $this->certificacionpoa->generar_certificacion_poa($cpoa_id);

      $update_cpoa= array(
        'cpoa_recomendacion' => $recomendacion,
      );
      $this->db->where('cpoa_id', $cpoa_id);
      $this->db->update('certificacionpoa', $this->security->xss_clean($update_cpoa));

      /*--- Redirecciona Vista a Certificacion POA ---*/
      redirect('cert/ver_cpoa/'.$cpoa_id.'');
    }
    else{
      echo "Error !!!";
    }
  }

  //// redirecciona a la vista para Certificacion POA
  public function lista_requerimientos_cpoa($cpoa_id){
    if($this->fun_id==399 || $this->fun_id==401){
      //$this->lista_requerimientos_cpoa2($cpoa_id); //// Generacion normal de Certificacion POA
      $this->lista_requerimientos_cpoa_cert_rapida($cpoa_id); //// manera rapida
    }
    else{
      $this->lista_requerimientos_cpoa2($cpoa_id); //// Generacion normal de Certificacion POA
    }
    
  }

  //// lista de Requerimientos a Certificar de Manera Rapida
  public function lista_requerimientos_cpoa_cert_rapida($cpoa_id){
    $cpoa=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id);
    if(count($cpoa)!=0){
        $proyecto = $this->model_proyecto->get_UnidadOrganizacional($cpoa[0]['proy_id']); /// PROYECTO
        //$data['base']='<input name="base" type="text" value="'.base_url().'">';
        $data['menu']=$this->certificacionpoa->menu(4);
        $data['titulo']='
            <div role="alert">
              <h1><b>CERTIFICACION POA N° CITE </b> : <small><font color="#000">'.strtoupper($cpoa[0]['cpoa_cite']).'</font> | </small>'.strtoupper($cpoa[0]['proy_nombre'].' - '.$cpoa[0]['tipo_subactividad'].' '.$cpoa[0]['serv_descripcion']).'</h1>
            </div> ';

        $requerimientos = $this->certificacionpoa->items_disponibles_a_certificar_select_rapido($cpoa); /// Items Disponibles (Seleccion Rapida)

        if($cpoa[0]['cpoa_estado']==1){
          redirect('cert/ver_cpoa/'.$cpoa_id.''); /// redireccionando al reporte de certificacion poa
        }
        else{
          $data['formulario']='
            <div class=row>
            <input name="base" type="hidden" value="'.base_url().'">
            <div class="col-sm-12">
            
            <div class="well">
              <h1 class="semi-bold"><b>REQUERIMIENTOS DISPONIBLES PARA SU CERTIFICACION POA</b></h1>
              '.$requerimientos.'
              </div>
            </div>

          </div>';
        }

        $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/form_items_prevista', $data);

    }
    else{
      echo "Error !!!";
    }
  }

  //// lista de Requerimientos a Certificar
  public function lista_requerimientos_cpoa2($cpoa_id){
    $cpoa=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id);
    if(count($cpoa)!=0){
        $proyecto = $this->model_proyecto->get_UnidadOrganizacional($cpoa[0]['proy_id']); /// PROYECTO
        //$data['base']='<input name="base" type="text" value="'.base_url().'">';
        $data['menu']=$this->certificacionpoa->menu(4);
        $data['titulo']='
            <div role="alert">
              <h1><b>CERTIFICACION POA N° CITE </b> : <small><font color="#000">'.strtoupper($cpoa[0]['cpoa_cite']).'</font> | </small>'.strtoupper($cpoa[0]['proy_nombre'].' - '.$cpoa[0]['tipo_subactividad'].' '.$cpoa[0]['serv_descripcion']).'</h1>
            </div> ';

        $requerimientos = $this->certificacionpoa->items_disponibles_a_certificar($cpoa); /// Items Disponibles item por item
        //$requerimientos = $this->certificacionpoa->items_disponibles_a_certificar_select_rapido($cpoa); /// Items Disponibles (Seleccion Rapida)

        if($cpoa[0]['cpoa_estado']==1){
          redirect('cert/ver_cpoa/'.$cpoa_id.''); /// redireccionando al reporte de certificacion poa
        }
        else{
          $data['formulario']='
            <div class=row>
            <input name="base" type="hidden" value="'.base_url().'">
            <article class="col-sm-12 col-md-12 col-lg-12">
              <!-- Widget ID (each widget will need unique ID)-->
              <div class="jarviswidget" id="wid-id-0" data-widget-colorbutton="false" data-widget-editbutton="false" data-widget-custombutton="false" data-widget-sortable="false">
                <header>
                  <span class="widget-icon"> <i class="fa fa-hand-o-up"></i> </span>
                  <h2><b>VISTA PREVIA - CERTIFICACION POA </b></h2>
                </header>
                <div>
                  <div class="jarviswidget-editbox">
                  </div>
                  <div class="widget-body">
                    <div class="alert alert-block alert-success">
                      <a class="close" data-dismiss="alert" href="#">×</a>
                      <h4 class="alert-heading"><i class="fa fa-check-square-o"></i> REQUERIMIENTOS SELECCIONADOS! ('.$cpoa[0]['prod_id'].')</h4>
                      <p>
                        Antes de Generar la Certificacion POA Verifique los datos completos de los items seleccionados!!
                      </p>
                    </div>
                    <div id="vista_previa">'.$this->certificacionpoa->vista_previa_items_certificados($cpoa_id).'</div>
                  </div>
                </div>
              </div>
            </article>

            <div class="col-sm-12">
            
            <div class="well">
              <h1 class="semi-bold"><b>REQUERIMIENTOS DISPONIBLES PARA SU CERTIFICACION POA</b></h1>
              '.$requerimientos.'
              </div>
            </div>

          </div>';
        }

        $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/form_items_prevista', $data);

    }
    else{
      echo "Error !!!";
    }
  }




    /*--- GET ADICIONA O ANULA 1 ITEM SELECCIONADO---*/
    public function adiciona_cancela_items(){
      if($this->input->is_ajax_request() && $this->input->post()){
        $post = $this->input->post();
        $ins_id = $this->security->xss_clean($post['ins_id']);
        $cpoa_id = $this->security->xss_clean($post['cpoa_id']);
        $check = $this->security->xss_clean($post['check']); /// 1: adiciona, 0: elimina
        
        $get_cert_detalle=$this->model_certificacion->get_certificado_poa_detalle($cpoa_id,$ins_id);
        $lista_temporalidad=$this->model_insumo->lista_prog_fin($ins_id);
       
          if($check==1){ /// adiciona requerimiento

            if(count($get_cert_detalle)==0){ /// ingresa siempre y cuando no haya registro del item

              $update_ins = array(
                'ins_monto_certificado' => $lista_temporalidad[0]['ipm_fis'],
                'ins_ejec_cpoa' => 1
              );
              $this->db->where('ins_id', $ins_id);
              $this->db->update('insumos', $update_ins);

              $data_to_store = array( 
                'cpoa_id' => $cpoa_id,
                'ins_id' => $ins_id,
                'ifin_id' => 0,
                'fun_id' => $this->fun_id,
              );
              $this->db->insert('certificacionpoadetalle', $data_to_store);
              $cpoad_id=$this->db->insert_id();

              /*-------- GUARDANDO ITEMS PROGRAMADOS -------*/
                $data_to_store = array(
                  'cpoad_id' => $cpoad_id,
                  'tins_id' => $lista_temporalidad[0]['tins_id'],
                );
                $this->db->insert('cert_temporalidad_prog_insumo', $data_to_store);
              /*--------------------------------------------*/

              /// Actualizando el estado de la temporalidad a 1
                $update_proyect = array(
                  'estado_cert' => 1
                );
                $this->db->where('tins_id', $lista_temporalidad[0]['tins_id']);
                $this->db->where('ins_id', $ins_id);
                $this->db->update('temporalidad_prog_insumo', $update_proyect);
            }
            
          }
          else{ /// quita requerimiento a certificar
            if(count($get_cert_detalle)==1){ /// ingresa siempre y cuando no haya registro del item

              $update_ins = array(
                'ins_monto_certificado' => 0,
                'ins_ejec_cpoa' => 0
              );
              $this->db->where('ins_id', $ins_id);
              $this->db->update('insumos', $update_ins);


              /// Actualizando el estado de la temporalidad a 1
              $update_proyect = array(
                'estado_cert' => 0
              );
              $this->db->where('tins_id', $lista_temporalidad[0]['tins_id']);
              $this->db->where('ins_id', $ins_id);
              $this->db->update('temporalidad_prog_insumo', $update_proyect);

              ///-----------------------------------------
              $this->db->where('tins_id',$lista_temporalidad[0]['tins_id']);
              $this->db->delete('cert_temporalidad_prog_insumo');

              ///-----------------------------------------
              $this->db->where('cpoad_id',$get_cert_detalle[0]['cpoad_id']);
              $this->db->delete('certificacionpoadetalle');
            }
            
          }
          
          $lista='';
          $requerimientos=$this->model_certificacion->lista_items_certificados($cpoa_id); /// lista de items certificados  
          if(count($requerimientos)!=0){
            $lista.=$this->certificacionpoa->vista_previa_items_certificados($cpoa_id);
          }

        //$lista='<iframe id="ipdf" width="100%"  height="1000px;" src="'.base_url().'index.php/reporte_solicitud_poa_aprobado/'.$cpoa_id.'"></iframe>';
        $result = array(
          'respuesta' => 'correcto',
          'vista_previa' => $lista,
        );
          
        echo json_encode($result);
      }else{
          show_404();
      }
    }



    /*--- GET ADICIONA O ANULA ITEM SELECCIONADO POR MESES ---*/
    public function adiciona_cancela_meses_items(){
      if($this->input->is_ajax_request() && $this->input->post()){
        $post = $this->input->post();
        $tins_id = $this->security->xss_clean($post['tins_id']);
        $cpoa_id = $this->security->xss_clean($post['cpoa_id']);
        $check = $this->security->xss_clean($post['check']); /// 1: adiciona, 0: elimina

        $get_temp_ins=$this->model_certificacion->get_id_insumo_programado_mes($tins_id); /// get mes seleccionado
        $get_insumo=$this->model_insumo->get_insumo_producto($get_temp_ins[0]['ins_id']); /// get datos insumo

          if($check==1){ /// adiciona requerimiento

            //if(count($get_temp_ins)==0){ /// ingresa siempre y cuando no haya registro del item

              $get_cert_detalle=$this->model_certificacion->get_certificado_poa_detalle($cpoa_id,$get_temp_ins[0]['ins_id']); // verificando el registro del detalle de certificacion poa
              if(count($get_cert_detalle)==0){

                $data_to_store = array( 
                  'cpoa_id' => $cpoa_id,
                  'ins_id' => $get_temp_ins[0]['ins_id'],
                  'ifin_id' => 0,
                  'fun_id' => $this->fun_id,
                );
                $this->db->insert('certificacionpoadetalle', $data_to_store);
                $cpoad_id=$this->db->insert_id();
              }
              else{
                $cpoad_id=$get_cert_detalle[0]['cpoad_id'];
              }


              /*-------- GUARDANDO ITEMS MES PROGRAMADOS -------*/
                $data_to_store = array(
                  'cpoad_id' => $cpoad_id,
                  'tins_id' => $tins_id,
                );
                $this->db->insert('cert_temporalidad_prog_insumo', $data_to_store);
              /*--------------------------------------------*/

              /// Actualizando el estado de la temporalidad a 1
                $update_proyect = array(
                  'estado_cert' => 1
                );
                $this->db->where('tins_id', $tins_id);
                $this->db->where('ins_id', $get_temp_ins[0]['ins_id']);
                $this->db->update('temporalidad_prog_insumo', $update_proyect);

              /// Actualizando el monto total certificado
                $update_ins = array(
                  'ins_monto_certificado' => $get_insumo[0]['ins_monto_certificado']+$get_temp_ins[0]['ipm_fis']
                );
                $this->db->where('ins_id', $get_temp_ins[0]['ins_id']);
                $this->db->update('insumos', $update_ins);

                $get_insumo=$this->model_insumo->get_insumo_producto($get_temp_ins[0]['ins_id']); /// get datos insumo
                $ejec=0;
                if($get_insumo[0]['ins_costo_total']==$get_insumo[0]['ins_monto_certificado']){
                  $ejec=1;
                }

                $update_ins = array(
                  'ins_ejec_cpoa' => $ejec
                );
                $this->db->where('ins_id', $get_temp_ins[0]['ins_id']);
                $this->db->update('insumos', $update_ins);
            //}
            
          }
          else{ /// quita requerimiento a certificar
            //if(count($get_temp_ins)==1){ /// ingresa siempre y cuando no haya registro del item

              $update_ins = array(
                'ins_monto_certificado' => $get_insumo[0]['ins_monto_certificado']-$get_temp_ins[0]['ipm_fis'],
                'ins_ejec_cpoa' => 0
              );
              $this->db->where('ins_id', $get_temp_ins[0]['ins_id']);
              $this->db->update('insumos', $update_ins);


              /// Actualizando el estado de la temporalidad a 1
              $update_proyect = array(
                'estado_cert' => 0
              );
              $this->db->where('tins_id', $tins_id);
              $this->db->where('ins_id', $get_temp_ins[0]['ins_id']);
              $this->db->update('temporalidad_prog_insumo', $update_proyect);

              ///-----------------------------------------
              $this->db->where('tins_id',$tins_id);
              $this->db->delete('cert_temporalidad_prog_insumo');

              ///-----------------------------------------

              $get_cert_detalle=$this->model_certificacion->get_certificado_poa_detalle($cpoa_id,$get_temp_ins[0]['ins_id']); // verificando el registro del detalle de certificacion poa

              if(count($this->model_certificacion->get_list_cert_temporalidad_prog_insumo($get_cert_detalle[0]['cpoad_id']))==0){
                $this->db->where('cpoad_id',$get_cert_detalle[0]['cpoad_id']);
                $this->db->delete('certificacionpoadetalle');
              }


               /// Actualizando el monto total certificado
                $update_ins = array(
                  'ins_monto_certificado' => $get_insumo[0]['ins_monto_certificado']-$get_temp_ins[0]['ipm_fis']
                );
                $this->db->where('ins_id', $get_temp_ins[0]['ins_id']);
                $this->db->update('insumos', $update_ins);

                
                $update_ins = array(
                  'ins_ejec_cpoa' => 0
                );
                $this->db->where('ins_id', $get_temp_ins[0]['ins_id']);
                $this->db->update('insumos', $update_ins);
              
            //}
            
          }
          
          $lista='';
          $requerimientos=$this->model_certificacion->lista_items_certificados($cpoa_id); /// lista de items certificados  
          if(count($requerimientos)!=0){
            $lista.=$this->certificacionpoa->vista_previa_items_certificados($cpoa_id);
          }

       
        $result = array(
          'respuesta' => 'correcto',
          'vista_previa' => $lista,
        );
          
        echo json_encode($result);

      }else{
          show_404();
      }
    }



    /*-------- GET INSUMOS CON TEMPORALIDAD DISTRIBUIDA --------*/
    public function get_insumos(){
      if($this->input->is_ajax_request() && $this->input->post()){
        $post = $this->input->post();
        $prod_id = $this->security->xss_clean($post['prod_id']);
        $cpoa_id = $this->security->xss_clean($post['cpoa_id']);
       
        $result = array(
          'respuesta' => 'correcto',
          'lista' => $this->certificacionpoa->list_requerimientos_temporalidad_variada($prod_id,$cpoa_id),
        );

        echo json_encode($result);
      }else{
          show_404();
      }
    }



/// ACTUALIZA CERTIFICACION POA (para reportes sin Codigo)
  // public function generar_codigo($cpoa_id){
  //   $get_cpoa=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id);
  //   if(count($get_cpoa)!=0){
  //       if($get_cpoa[0]['cpoa_estado']==0){
         
  //         $verificando=$this->model_modrequerimiento->verif_modificaciones_distrital($get_cpoa[0]['dist_id']);
  //         $nro_cpoa=$verificando[0]['cert_poa']+2;
  //         $nro_cdep='';
  //         if($nro_cpoa<10){
  //           $nro_cdep='000';
  //         }
  //         elseif($nro_cpoa<100) {
  //           $nro_cdep='00';
  //         }
  //         elseif($nro_cpoa<1000){
  //           $nro_cdep='0';
  //         }

  //         //$codigo='CPOA.'.$get_cpoa[0]['adm'].'-'.$get_cpoa[0]['abrev'].'-'.$nro_cdep.''.$nro_cpoa;
          
  //         if($this->gestion>2026){
  //           $codigo='DNP.'.$get_cpoa[0]['adm'].'/'.$get_cpoa[0]['abrev'].''.$nro_cdep.''.$nro_cpoa; /// 2027
  //         }
  //         else{
  //           $codigo='DNP.'.$get_cpoa[0]['adm'].'.'.$get_cpoa[0]['abrev'].''.$nro_cdep.''.$nro_cpoa; /// 2026
  //           //$codigo='CPOA.'.$nro_cdep.''.$nro_cpoa.'-'.$get_cpoa[0]['adm'].'-'.$get_cpoa[0]['abrev']; /// 2024
  //         }
          
  //         if(count($this->model_certificacion->get_codigo_certpoa($codigo))==0){
  //             /*---- Update Estado Certificacion POA ----*/
  //             $update_cpoa= array(
  //               'cpoa_codigo' => $codigo,
  //               'cpoa_estado' => 1,
  //               'fun_id'=>$get_cpoa[0]['fun_id']
  //             );
  //             $this->db->where('cpoa_id', $cpoa_id);
  //             $this->db->update('certificacionpoa', $this->security->xss_clean($update_cpoa));
  //             /*-----------------------------------------*/

  //             /*----- Update Configuracion Cert distrital -----*/
  //             $update_conf= array(
  //               'cert_poa' => $nro_cpoa
  //             );
  //             $this->db->where('mod_id', $verificando[0]['mod_id']);
  //             $this->db->update('conf_modificaciones_distrital', $this->security->xss_clean($update_conf));
  //             /*----------------------------------------------*/
  //         }

  //         $this->session->set_flashdata('danger','EL CÓDIGO SE GENERO CORRECTAMENTE');
  //         redirect('cert/ver_cpoa/'.$cpoa_id.'');
  //       }
  //   }
  //   else{
  //     $this->session->set_flashdata('danger','ERROR AL GENERAR CÓDIGO');
  //     redirect('ejec/menu_cpoa');
  //   }

  // }


  /*------- ACTUALIZA GESTION EN LA TEMPORALIDAD 2021 ------*/
  public function update_gestion_temporalidad($requerimientos){
    foreach($requerimientos as $row){
      $update_poa = array(
        'g_id' => $this->gestion,
      );
      $this->db->where('ins_id', $row['ins_id']);
      $this->db->update('temporalidad_prog_insumo', $update_poa);
    }
  }



  //// Valida CPOA Normal
  public function valida_cpoas(){
    if ($this->input->post()) {
      $post = $this->input->post();
      $cpoa_id = $this->security->xss_clean($post['cpoa_id']);
     // $datos=$this->model_certificacion->get_datos_unidad_prod($prod_id); /// Gasto Corriente
     
      if (!empty($_POST["ins"]) && is_array($_POST["ins"]) ) {
        foreach ( array_keys($_POST["ins"]) as $como){

        $data_to_store = array( 
          'cpoa_id' => $cpoa_id,
          'ins_id' => $_POST["ins"][$como],
          'ifin_id' => 0,
          'fun_id' => $this->fun_id,
        );
        $this->db->insert('certificacionpoadetalle', $data_to_store);
        $cpoad_id=$this->db->insert_id();

         $lista_temporalidad=$this->model_insumo->lista_prog_fin($_POST["ins"][$como]);
          /*-------- GUARDANDO ITEMS PROGRAMADOS -------*/
            $data_to_store = array(
              'cpoad_id' => $cpoad_id,
              'tins_id' => $lista_temporalidad[0]['tins_id'],
            );
            $this->db->insert('cert_temporalidad_prog_insumo', $data_to_store);
          /*--------------------------------------------*/

          /// Actualizando el estado de la temporalidad
            $update_proyect = array(
              'estado_cert' => 1
            );
            $this->db->where('tins_id', $lista_temporalidad[0]['tins_id']);
            $this->db->where('ins_id', $_POST["ins"][$como]);
            $this->db->update('temporalidad_prog_insumo', $update_proyect);

           // echo "ins_id : ".$_POST["ins"][$como]." -----uno tins_id ".$lista_temporalidad[0]['tins_id']."<br>";
          

          $get_cert_insumo=$this->model_insumo->lista_prog_fin_certificado($_POST["ins"][$como]);
          if(count($get_cert_insumo)!=0){
            /// Actualizando monto certificado por insumo
              $update_insumo = array(
                'ins_monto_certificado' => $get_cert_insumo[0]['monto_certificado'],
                'ins_ejec_cpoa' => 1
              );
              $this->db->where('ins_id', $_POST["ins"][$como]);
              $this->db->update('insumos', $update_insumo);
          }
        }

          if(count($this->model_certificacion->get_lista_detalle_cert_poa($cpoa_id)!=0)) {
            $this->session->set_flashdata('success','LA CERTIFICACIÓN POA SE GENERO EXITOSAMENTE ... ');
          }
          else{
            $this->session->set_flashdata('default','LA CERTIFICACIÓN POA SE GENERO EXITOSAMENTE ... ');
          }

          /*----- Update Codigo Certificacion POA ---*/
          $this->certificacionpoa->generar_certificacion_poa($cpoa_id);
          /*----------------------------------*/
          /*--- Redirecciona Vista a Certificacion POA ---*/
          redirect('cert/ver_cpoa/'.$cpoa_id.'');
      }
      else{
        echo "No ingresa";
      }

    }
    else{
      echo "Error !!!";
    }
  }




/// valida a corregir
// public function valida_cpoas(){
//     if ($this->input->post()) {
//       $post = $this->input->post();
//       $prod_id = $this->security->xss_clean($post['prod_id']);
//       $tp_id = $this->security->xss_clean($post['tp_id']);
//       $cite_poa = $this->security->xss_clean($post['cite_cpoa']);
//       $cite_fecha = $this->security->xss_clean($post['cite_fecha']);
//       $cite_recomendacion = $this->security->xss_clean($post['rec']);
//       $total = $this->security->xss_clean($post['tot']);

//       if($tp_id==1){
//         $datos=$this->model_certificacion->get_datos_pi_prod($prod_id); /// Gasto Proyecto de Inversión
//       }
//       else{
//         $datos=$this->model_certificacion->get_datos_unidad_prod($prod_id); /// Gasto Corriente
//       }
      
//       /*------ INSERTANDO CERTIFICADO ------*/
//         $data_to_store = array( 
//           'proy_id' => $datos[0]['proy_id'],
//           'aper_id' => $datos[0]['aper_id'], /// aper del programa padre
//           'cpoa_fecha' => date("d/m/Y H:i:s"),
//           'cpoa_gestion' => $this->gestion,
//           'cpoa_estado' => 0, /// 0 : en proceso, 1 elaborado, 2, modificado, 3 Eliminado
//           'fun_id' => $this->fun_id,
//           'com_id' => $datos[0]['com_id'],
//           'cpoa_cite' => strtoupper($cite_poa),
//           'cite_fecha' => $cite_fecha,
//           'cpoa_recomendacion' => strtoupper($cite_recomendacion),
//           'prod_id' => $prod_id,
//         );
//         $this->db->insert('certificacionpoa', $data_to_store);
//         $cpoa_id=$this->db->insert_id();
//       /*-------------------------------------*/
//       /*----- DETALLE CERTIFICACION POA -----*/
//       if (!empty($_POST["ins"]) && is_array($_POST["ins"]) ) {
//         foreach ( array_keys($_POST["ins"]) as $como){
//         $data_to_store = array( 
//           'cpoa_id' => $cpoa_id,
//           'ins_id' => $_POST["ins"][$como],
//           'ifin_id' => 0,
//           'fun_id' => $this->fun_id,
//         );
//         $this->db->insert('certificacionpoadetalle', $data_to_store);
//         $cpoad_id=$this->db->insert_id();

//          $lista_temporalidad=$this->model_insumo->lista_prog_fin($_POST["ins"][$como]);
//           /*-------- GUARDANDO ITEMS PROGRAMADOS -------*/
//             $data_to_store = array(
//               'cpoad_id' => $cpoad_id,
//               'tins_id' => $lista_temporalidad[0]['tins_id'],
//             );
//             $this->db->insert('cert_temporalidad_prog_insumo', $data_to_store);
//           /*--------------------------------------------*/

//           /// Actualizando el estado de la temporalidad
//             $update_proyect = array(
//               'estado_cert' => 1
//             );
//             $this->db->where('tins_id', $lista_temporalidad[0]['tins_id']);
//             $this->db->where('ins_id', $_POST["ins"][$como]);
//             $this->db->update('temporalidad_prog_insumo', $update_proyect);

//            // echo "ins_id : ".$_POST["ins"][$como]." -----uno tins_id ".$lista_temporalidad[0]['tins_id']."<br>";
          

//           $get_cert_insumo=$this->model_insumo->lista_prog_fin_certificado($_POST["ins"][$como]);
//           if(count($get_cert_insumo)!=0){
//             /// Actualizando monto certificado por insumo
//               $update_insumo = array(
//                 'ins_monto_certificado' => $get_cert_insumo[0]['monto_certificado']
//               );
//               $this->db->where('ins_id', $_POST["ins"][$como]);
//               $this->db->update('insumos', $update_insumo);
//           }
          

//         }

//           if(count($this->model_certificacion->get_lista_detalle_cert_poa($cpoa_id)==$total)){
//             $this->session->set_flashdata('success','LA CERTIFICACIÓN POA SE GENERO EXITOSAMENTE ... ');
//           }
//           else{
//             $this->session->set_flashdata('default','LA CERTIFICACIÓN POA SE GENERO EXITOSAMENTE ... ');
//           }

//           /*----- Update Codigo Certificacion POA ---*/
//           if($datos[0]['dist_id']!=0){
//             $this->certificacionpoa->generar_certificacion_poa($cpoa_id);
//           }
//           /*----------------------------------*/
//           /*--- Redirecciona Vista a Certificacion POA ---*/
//           redirect('cert/ver_cpoa/'.$cpoa_id.'');
//       }
//       else{
//         echo "No ingresa";
//       }

//     }
//     else{
//       echo "Error !!!";
//     }
//   }


  /*--- ACTUALIZA EL MONTO CERTIFICADO A CADA REQUERIMIENTO (NUEVO 2021) ---*/
  public function actualizar_monto_certificado_por_insumo($proy_id){
    $proyecto = $this->model_proyecto->get_UnidadOrganizacional($proy_id);
    if(count($proyecto)!=0){
        $insumos=$this->model_insumo->insumos_por_unidad($proyecto[0]['aper_id']);
        foreach ($insumos as $ins){
          echo $ins['ins_id'].' '.$ins['ins_detalle']."<br>";
          $temp=$this->model_insumo->lista_prog_fin($ins['ins_id']);
          foreach ($temp as $row){
            $cert=''; $estado=0;
            if(count($this->model_certificacion->get_mes_certificado($row['tins_id']))==1){
              $estado=1;
              $cert='CERTIFICADO';
            }

            /// Actualizando el estado de la temporalidad
            $update_temp = array(
              'estado_cert' => $estado
            );
            $this->db->where('tins_id', $row['tins_id']);
            $this->db->update('temporalidad_prog_insumo', $update_temp);

            echo "temp : ".$row['tins_id']." - ".$row['mes_id']." - ".$row['estado_cert']." - ".$cert."<br>";
          }

          echo "------------------------<br>";
            
            $m_cert=$this->model_insumo->lista_prog_fin_certificado($ins['ins_id']); /// Monto Certificado
            if(count($m_cert)!=0){
              /// Actualizando el estado de la temporalidad
              $update_ins = array(
                'ins_monto_certificado' => $m_cert[0]['monto_certificado']
              );
              $this->db->where('ins_id', $ins['ins_id']);
              $this->db->update('insumos', $update_ins);
            }
          echo "------------------------<br>";
        }
    }
    else{
      redirect('cert/list_poas');
    }
  }






  /*--- VALIDA MODIFICACION DE CERTIFICACION POA (2020) ---*/
  public function valida_reformulado_cpoa(){
    if ($this->input->post()) {
      $post = $this->input->post();
      $cpoaa_id = $this->security->xss_clean($post['cpoaa_id']); /// Id Certificación poa Anulado
      $tp_id = $this->security->xss_clean($post['tp_id']); /// Tipo de Anulacion
      $total = $this->security->xss_clean($post['tot']); /// Total Items

      $cert_anulado=$this->model_certificacion->get_cert_poa_editado($cpoaa_id); /// Datos de la Certificación Anulado
      $cpoa=$this->model_certificacion->get_datos_certificacion_poa($cert_anulado[0]['cpoa_id']); /// Datos de la Certificación POA
      $cite_mod_req = $this->model_modrequerimiento->get_cite_insumo($cert_anulado[0]['cite_id']); // Datos Cite Modificación de requerimiento

        $this->delete_certificacion_item($cert_anulado[0]['cpoa_id']); // Eliminando anterior Registro Certificación POA
        if (!empty($_POST["ins"]) && is_array($_POST["ins"])) {
          foreach ( array_keys($_POST["ins"]) as $como){
            $data_to_store = array( 
              'cpoa_id' => $cert_anulado[0]['cpoa_id'],
              'ins_id' => $_POST["ins"][$como],
              'fun_id' => $this->fun_id,
            );
            $this->db->insert('certificacionpoadetalle', $data_to_store);
            $cpoad_id=$this->db->insert_id();


            $temp=$this->model_insumo->lista_prog_fin($_POST["ins"][$como]);
            if(count($temp)==1){
              /*-------- GUARDANDO ITEMS PROGRAMADOS -------*/
              $data_to_store = array(
                'cpoad_id' => $cpoad_id,
                'tins_id' => $temp[0]['tins_id'],
              );
              $this->db->insert('cert_temporalidad_prog_insumo', $data_to_store);
              /*--------------------------------------------*/

              /// Actualizando el estado de la temporalidad
              $update_proyect = array(
                'estado_cert' => 1
              );
              $this->db->where('tins_id', $temp[0]['tins_id']);
              $this->db->where('ins_id', $_POST["ins"][$como]);
              $this->db->update('temporalidad_prog_insumo', $update_proyect);
            }
            else{

                for ($i=1; $i <=12 ; $i++) {
                  if(!empty($_POST["ipm".$i."".$_POST["ins"][$como]])){

                //    echo $_POST["ins"][$como].'------'.$_POST["ipm".$i."".$_POST["ins"][$como]]."<br>";
                    if(count($this->model_certificacion->get_mes_certificado($_POST["ipm".$i."".$_POST["ins"][$como]]))==0){

                      $data_to_store = array(
                        'cpoad_id' => $cpoad_id,
                        'tins_id' => $_POST["ipm".$i."".$_POST["ins"][$como]],
                      );
                      $this->db->insert('cert_temporalidad_prog_insumo', $data_to_store);
                     

                      /// Actualizando el estado de la temporalidad
                      $update_proyect = array(
                        'estado_cert' => 1
                      );
                      $this->db->where('tins_id', $_POST["ipm".$i."".$_POST["ins"][$como]]);
                      $this->db->where('ins_id', $_POST["ins"][$como]);
                      $this->db->update('temporalidad_prog_insumo', $update_proyect);

                    }
                  } 
                }

            }
           
            $get_cert_insumo=$this->model_insumo->lista_prog_fin_certificado($_POST["ins"][$como]);
            if(count($get_cert_insumo)!=0){
              /// Actualizando monto certificado por insumo
                $update_insumo = array(
                  'ins_monto_certificado' => $get_cert_insumo[0]['monto_certificado']
                );
                $this->db->where('ins_id', $_POST["ins"][$como]);
                $this->db->update('insumos', $update_insumo);
            }

          }



          /// Actualizando el estado de la certificacion a reformulado
            $update_cerpoa = array(
              'cpoa_ref' => 1
            );
            $this->db->where('cpoa_id', $cert_anulado[0]['cpoa_id']);
            $this->db->update('certificacionpoa', $update_cerpoa);
          ////-------------------------------------------------------

          if(count($this->model_modrequerimiento->get_cite_insumo($cite_mod_req[0]['cite_id']))!=0){
            $this->genera_codigo_modreq($cite_mod_req,$cert_anulado[0]['justificacion']);
          }
          
          redirect('cert/ver_cpoa/'.$cert_anulado[0]['cpoa_id'].''); /// redireccionar al reporte
        }
        else{
          redirect('ejec/menu_cpoa'); /// Error al Reformular
        }
    }
    else{
      redirect('ejec/menu_cpoa'); /// Error al Reformular
    }
  }



  /*--- ELIMINA ITEMS CERTIFICADOS ---*/
  public function delete_certificacion_item($cpoa_id){
    $list_cpoas_anterior=$this->model_certificacion->requerimientos_modificar_cpoa($cpoa_id);

    foreach ($list_cpoas_anterior as $row){
      $temp_cert=$this->model_certificacion->get_meses_certificacion_items($row['cpoad_id']);
      $sum_cert=0;
      foreach ($temp_cert as $row_temp){
        $sum_cert=$sum_cert+$row_temp['ipm_fis'];
        $update_temp = array(
          'estado_cert' => 0,
        );
        $this->db->where('tins_id', $row_temp['tins_id']);
        $this->db->update('temporalidad_prog_insumo', $update_temp);
        /*----------------------------------*/
      }

      ///-----------------------------------------------------------
        $update_ins = array(
          'ins_monto_certificado' => ($row['ins_monto_certificado']-$sum_cert),
        );
        $this->db->where('ins_id', $row['ins_id']);
        $this->db->update('insumos', $update_ins);
      ///-----------------------------------------------------------
        
      $this->db->where('cpoad_id',$row['cpoad_id']);
      $this->db->delete('cert_temporalidad_prog_insumo');

      $this->db->where('cpoad_id',$row['cpoad_id']);
      $this->db->delete('certificacionpoadetalle');
    }
  }


  /*--- GENERA CODIGO DE MODIFICACIÓN REQUERIMIENTO ---*/
  public function genera_codigo_modreq($cite,$justificacion){
      if($cite[0]['cite_estado']==0){ /// Pendiente, Insert Codigo
      $verificando=$this->model_modrequerimiento->verif_modificaciones_distrital($cite[0]['dist_id']);
      $nro_mod=$verificando[0]['mod_req']+1;
      $nro_cdep='';
      if($nro_mod<10){
        $nro_cdep='000';
      }
      elseif($nro_mod<100) {
        $nro_cdep='00';
      }
      elseif($nro_mod<1000){
        $nro_cdep='0';
      }

      /*--------------- Update cite ---------------*/
      $update_cite= array(
        'cite_codigo' => 'R_'.$cite[0]['adm'].'-'.$cite[0]['abrev'].'-'.$nro_cdep.''.$nro_mod,
        'cite_observacion' => strtoupper($justificacion),
        'cite_estado' => 1,
        'fun_id'=>$this->fun_id
      );
      $this->db->where('cite_id', $cite[0]['cite_id']);
      $this->db->update('cite_mod_requerimientos', $this->security->xss_clean($update_cite));
      /*------------------------------------------*/

      /*----- Update Configuracion mod distrital -----*/
      $update_conf= array(
        'mod_req' => $nro_mod
      );
      $this->db->where('mod_id', $verificando[0]['mod_id']);
      $this->db->update('conf_modificaciones_distrital', $this->security->xss_clean($update_conf));
      /*----------------------------------------------*/
    }
    else{ /// Cerrado, Update Observacion
      $update_cite= array(
        'cite_observacion' => strtoupper($justificacion),
        'fun_id'=>$this->fun_id
      );
      $this->db->where('cite_id', $cite[0]['cite_id']);
      $this->db->update('cite_mod_requerimientos', $this->security->xss_clean($update_cite));
    }
  }


  /*---- VER CERTIFICACION POA MODIFICADO ----*/
  // public function ver_certificacion_poa($cpoa_id){
  //   $certificacion=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos de Certificacion POa 

  //   if(count($certificacion)!=0){
  //     $data['menu']=$this->certificacionpoa->menu(4);
  //     $data['titulo']='<h1><b>RESPONSABLE : '.$this->session->userdata('funcionario').' -> </b><small>'.$this->certificacionpoa->tp_resp().'</small>';
  //     $data['opciones']=' 
  //               <a class="btn btn-default" href="'.base_url().'index.php/cert/form_items/'.$certificacion[0]['prod_id'].'" target="_blank" title="NUEVA CERTIFICACI&Oacute;N"><i class="fa fa-rotate-left"></i> NUEVA CERTIFICACI&Oacute;N</a>
  //               <a class="btn btn-success" href="'.base_url().'index.php/cert/ajustar_cpoa_rev/'.$cpoa_id.'" target="_blank" title="AJUSTAR CERTIFICACION POA X REVERSION"><i class="fa fa-rotate-left"></i> AJUSTAR POR REVERSION</a>
  //               <a class="btn btn-default" href="'.base_url().'index.php/ejec/menu_cpoa" title="SALIR"><i class="fa fa-caret-square-o-left"></i> SALIR</a>';

  //     $data['cuerpo']='<iframe id="ipdf" width="100%"  height="1000px;" src="'.base_url().'index.php/cert/rep_cert_poa/'.$certificacion[0]['cpoa_id'].'"></iframe>'; /// Antiguo
  //     /*if(strtotime($certificacion[0]['cpoa_fecha'])>$this->fecha_entrada){
  //       $data['cuerpo']='<iframe id="ipdf" width="100%"  height="1000px;" src="'.base_url().'index.php/cert/rep_cert_poa_editado/'.$certificacion[0]['cpoa_id'].'"></iframe>'; /// nuevo
  //     }
  //     else{
  //       $data['cuerpo']='<iframe id="ipdf" width="100%"  height="1000px;" src="'.base_url().'index.php/cert/rep_cert_poa/'.$certificacion[0]['cpoa_id'].'"></iframe>'; /// Antiguo
  //     }*/

  //     $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/ver_certificado_poa', $data);
  //   }
  //   else{
  //     echo "Error !!!";
  //   }
  // }

    /*----- REPORTE CERTIFICADO POA EDITADO/MODIFICADO PDF -------*/
    public function reporte_cpoa_editado($cpoa_id){
      $certificacion=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos Certificacion
      if (count($certificacion)!=0) {
        $data['verif_certificacion_final']=true;
        $data['cabecera_cpoa']=$this->certificacionpoa->cabecera_certpoa($certificacion,$certificacion[0]['cpoa_codigo']); /// Cabecera Certificacion POA
        $data['items_certificados_final']=$this->certificacionpoa->items_certificados($cpoa_id); /// Lista de items certificados Editado
        $data['pie_certpoa']=$this->certificacionpoa->pie_certificacion_poa($certificacion,2); /// Pie Certificacion POA
        $data['pie_reporte']='Certificacion_Poa_editado'.$certificacion[0]['tipo_subactividad'].' '.$certificacion[0]['serv_descripcion'].' '.$certificacion[0]['abrev'];
        $data['verif_certificacion_original']=false; /// Certificado original editado
        $data['verif_modificacion']=false; //// modificacion poa
        $data['verif_solicitud']=false; /// Solicitud POA

        $cert_edit=$this->model_certificacion->get_datos_certificado_anulado($cpoa_id);
        
        if(count($cert_edit)!=0){
          $cite = $this->model_modrequerimiento->get_cite_insumo($cert_edit[0]['cite_id']); /// cite modificacion poa
          $datos_modificacion=$this->model_modrequerimiento->get_cite_insumo($cert_edit[0]['cite_id']);
          $data['cabecera_modpoa']=$this->certificacionpoa->cabecera_modpoa($datos_modificacion);
          $data['pie_mod']=$this->certificacionpoa->pie_modpoa($datos_modificacion,$certificacion[0]['cpoa_codigo']);

          if($cite[0]['tp_reporte']==0){ /// anterior formato 2022
            if(count($this->model_modrequerimiento->list_requerimientos_modificados($cert_edit[0]['cite_id']))!=0){
              /*------------ Modificación POA ------------*/
              $data['verif_modificacion']=true; //// modificacion poa
              $data['items_modificados']=$this->certificacionpoa->items_modificados_edicionpoa($cert_edit[0]['cite_id']); /// items modificados 2022
            }
          }
          else{ /// Nuevo formato de modificacion 2023
            if(count($this->model_modrequerimiento->list_form5_historial_modificados($cert_edit[0]['cite_id'],2))!=0){
              /*------------ Modificación POA ------------*/
              $data['verif_modificacion']=true; //// modificacion poa
              $data['items_modificados']=$this->certificacionpoa->items_form5_historial($cert_edit[0]['cite_id']); /// items modificados 2023
              
            }
          }


          /*------------ Certificacion POA Original ------------*/
          $data['verif_certificacion_original']=true; /// Certificado original editado
          $data['cabecera_cpoa_original']=$this->certificacionpoa->cabecera_certpoa($certificacion,$cert_edit[0]['codigo_cert_anterior']); /// Cabecera Certificacion POA Original
          $data['items_certificados_original']=$this->certificacionpoa->items_certificados_original_guardados($cpoa_id,1); /// Lista de items certificados Original
          $data['pie_certpoa_original']=$this->certificacionpoa->pie_certificacion_poa($certificacion,1); /// Pie Certificacion POA
        }


        if($certificacion[0]['sol_id']!=0){
          $data['verif_solicitud']=true;
          $data['solicitud'] = $this->model_certificacion->get_solicitud_cpoa($certificacion[0]['sol_id']);
          $data['cabecera']=$this->certificacionpoa->cabecera_solicitudpoa($data['solicitud']);
          $data['datos_unidad_articulacion']=$this->certificacionpoa->datos_unidad_organizacional($data['solicitud']); /// Datos de Articulacion POa
           $data['items']=$this->certificacionpoa->items_certificados_original_guardados($cpoa_id,0); /// Lista de items certificados Original
          //$data['items']=$this->certificacionpoa->lista_solicitud_requerimientos($certificacion[0]['sol_id']); /// Requerimientos solicitados
          $data['conformidad']=$this->certificacionpoa->conformidad_solicitud($data['solicitud']); /// firma unidad
          $data['pie_reporte']='Certificacion_Poa_Aprobado '.$data['solicitud'][0]['tipo_subactividad'].' '.$data['solicitud'][0]['serv_descripcion'].' '.$data['solicitud'][0]['abrev'];
        }

      /*  echo $data['items_certificados_final'];
        echo '<br>';
        echo $data['items_modificados'];
        echo '<br>';
        echo $data['items_certificados_original'];*/

        $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/reporte_solicitud_cpoa_editado', $data);   
      }
      else{
        echo "Error !!!";
      }
    }




  
    /*----- REPORTE CERTIFICADO POA ELIMINADO PDF -------*/
    // public function reporte_cpoa_anulado($cpoa_id){
    //   $cert_edit=$this->model_certificacion->get_datos_certificacion_poa_anulados($cpoa_id);

    //   if(count($cert_edit)!=0){
    //     $data['verif_certificacion_final']=false;
    //     $data['verif_certificacion_original']=true; /// Certificado original editado
    //     $data['verif_modificacion']=false; //// modificacion poa
    //     $data['verif_solicitud']=false; /// Solicitud POA

    //     $data['cabecera_cpoa_original']=$this->certificacionpoa->cabecera_certpoa($cert_edit,$cert_edit[0]['cpoa_codigo']); /// Cabecera Certificacion POA Original
    //     $data['items_certificados_original']=$this->certificacionpoa->items_certificados_original_guardados($cpoa_id,1); /// Lista de items certificados Original
    //     $data['pie_certpoa_original']=$this->certificacionpoa->pie_certificacion_poa($cert_edit,1); /// Pie Certificacion POA
    //     $data['pie_reporte']='Certificacion_Poa_anulado'.$cert_edit[0]['tipo_subactividad'].' '.$cert_edit[0]['serv_descripcion'].' '.$cert_edit[0]['abrev'];

    //     $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/reporte_solicitud_cpoa_editado', $data); 
    //   }
    //   else{
    //     echo "Error !!!";
    //   }
      
    // }




    /*----- REPORTE CERTIFICADO POA PDF -------*/
    // public function reporte_cpoa($cpoa_id){
    //   $data['cpoa']=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos Certificacion
    //   if (count($data['cpoa'])!=0) {
    //       $data['programa'] = $this->model_certificacion->get_apertura_programatica($data['cpoa'][0]['aper_id']);
    //       $data['datos']=$this->model_certificacion->get_datos_unidad_prod($data['cpoa'][0]['prod_id']); // Datos completos hasta apertura
    //       $data['items']=$this->mis_items_certificados($cpoa_id);
    //       $data['nro']=count($this->model_certificacion->lista_items_certificados($cpoa_id));
    //        redirect('reporte_solicitud_poa_aprobado/'.$cpoa_id); /// Reporte nuevo
    //       // if(strtotime($data['cpoa'][0]['cpoa_fecha'])>$this->fecha_entrada){
    //       //     redirect('reporte_solicitud_poa_aprobado/'.$cpoa_id); /// Reporte nuevo
    //       // }
    //       // else{
    //       //     $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/reporte_cert_poa', $data);  
    //       // }
    //   }
    //   else{
    //     echo "Error !!!";
    //   }
    // }


     /*-------- LISTA DE ITEMS CERTIFICADOS 2020 -------*/
    public function mis_items_certificados($cpoa_id){
      $tabla='';
      $cpoa=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos Certificacion
      if($cpoa[0]['cpoa_estado']==3){
        $requerimientos=$this->model_certificacion->lista_items_certificados_anulados($cpoa_id); /// lista de items certificados Eliminados
      }
      else{
        $requerimientos=$this->model_certificacion->lista_items_certificados($cpoa_id); /// lista de items certificados  
      }

      $tabla.='<table border="0.2" cellpadding="0" cellspacing="0" class="tabla" style="width:100%;" align="left">
                <thead>
                <tr class="modo1" align="center">
                  <th style="width:2%;background-color: #1c7368; color: #FFFFFF;height:15px;">#</th>
                  <th style="width:10%;background-color: #1c7368; color: #FFFFFF">PARTIDA</th>
                  <th style="width:50%;background-color: #1c7368; color: #FFFFFF">DETALLE REQUERIMIENTO</th>
                  <th style="width:10%;background-color: #1c7368; color: #FFFFFF">MONTO TOTAL PROGRAMADO</th>
                </tr>
                </thead>
                <tbody>';
                $nro=0;$suma_monto=0;
                foreach($requerimientos as $row){
                  $nro++;
                  $suma_monto=$suma_monto+$row['ins_costo_total'];
                  $bgcolor='';
                  if(count($this->model_certificacion->get_verif_modreq_certpoa($cpoa_id,$row['ins_id']))!=0){
                    $bgcolor='#ecebea';
                  }
                  
                  $tabla.=
                  '<tr class="modo1" bgcolor='.$bgcolor.'>
                    <td style="width: 2%;" style="height:10px;" align="center">'.$nro.'</td>
                    <td style="width: 10%; font-size: 9.5px;" align="center"><b>'.$row['par_codigo'].'</b></td>
                    <td style="width: 50%;">'.$row['ins_detalle'].'</td>
                    <td style="width: 10%;"align="right">'.number_format($row['ins_costo_total'], 2, ',', '.').'</td>
                  </tr>';
                }
      $tabla.=' </tbody>
                <tr>
                  <td colspan=3 style="height:10px;">TOTAL PROGRAMADO</td>
                  <td align=right><b>'.number_format($suma_monto, 2, ',', '.').'</b></td>
                </tr>
              </table><br>';

      $rango=$this->model_certificacion->datos_complementarios_cpoa($cpoa_id);
      if(count($rango)!=0){
        $tabla.='
        <table border="0.2" cellpadding="0" cellspacing="0" class="tabla" style="width:100%;" align="right">
          <tr class="modo1" align="center">
            <td style="width:10%;background-color: #ece9e9;height:10px;">MES INICIO</td>
            <td style="width:10%;background-color: #ece9e9;">MES FINAL</td>
            <td style="width:20%;background-color: #ece9e9;">MONTO TOTAL CERTIFICADO</td>
          </tr>
          <tr class="modo1">
            <td style="height:10px;">'.$rango[0]['inicio_mes'].'</td>
            <td>'.$rango[0]['final_mes'].'</td>
            <td align=right><b>'.number_format($rango[0]['monto_total_certificado'], 2, ',', '.').'</b></td>
          </tr>
        </table>';
      }

      return $tabla;
    }


    /*-------- FORMULARIO MODIFICACION DE CERTIFICACIÓN POA 2023 -------*/
    public function modificar_cpoa($cpoaa_id){
      $data['cert_editado']=$this->model_certificacion->get_cert_poa_editado($cpoaa_id);
      if(count($data['cert_editado'])!=0 & $data['cert_editado'][0]['cpoa_estado']!=3){
        $data['cpoa']=$this->model_certificacion->get_datos_certificacion_poa($data['cert_editado'][0]['cpoa_id']); /// Datos Certificacion
          $data['datos']=$this->model_certificacion->get_datos_unidad_prod($data['cert_editado'][0]['prod_id']); /// Datos completos de la Unidad/ Proyectos de Inversión
          $data['menu']=$this->certificacionpoa->menu(4);
          $data['titulo']=$this->certificacionpoa->titulo_cabecera($data['datos']);
          $data['lista']=$this->model_certificacion->requerimientos_modificar_cpoa($data['cert_editado'][0]['cpoa_id']); /// Lista Requerimientos
          $data['requerimientos'] = $this->certificacionpoa->list_requerimientos_certificados($data['lista'],$data['cert_editado'][0]['cpoa_id']); /// Lista de Items Certificados
         // $data['nro_cert'] = count($this->model_certificacion->lista_items_certificados($data['cert_editado'][0]['cpoa_id'])); // Nro de Items Certificados
          $data['nro_meses'] = $this->model_certificacion->get_nro_mes_certificado_cpoa($data['cert_editado'][0]['cpoa_id']); // Nro de Meses
          
          $data['display']='';
          if(count($data['lista'])==0){
            $data['display']='style="display: none"';
          }

          $data['opciones_update']='';

          if(count($data['lista'])>100){
            $data['opciones_update']='
            <a href="'.site_url("").'/cert/exportar_items_certificados/'.$data['cert_editado'][0]['cpoa_id'].'" target=_blank class="btn btn-default" title="EXPORTAR ITEMS CERTIFICADOS"><img src="'.base_url().'assets/Iconos/page_excel.png" WIDTH="19" HEIGHT="19"/>&nbsp;<b style="font-size:9px">EXPORTAR INFORMACION (EXCEL)</b></a>
            <a href="#" data-toggle="modal" data-target="#modal_importar_ff" class="btn btn-default importar_ff" title="SUBIR ARCHIVO EXCEL">
              <img src="'.base_url().'assets/Iconos/arrow_up.png" WIDTH="25" HEIGHT="20"/>&nbsp;<b style="font-size:9px">SUBIR ARCHIVO.CSV</b>
            </a>';
          }
          $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/form_items_edit_cert', $data);
      }
      else{
        redirect('ejec/menu_cpoa');
      }
    }

   






 /*---COMBO DE UNIDADES / ESTABLECIMIENTOS SEGUN SU REGIONAL (2020)---*/
    public function get_programado_temporalidad(){
      if($this->input->is_ajax_request() && $this->input->post()){
        $post = $this->input->post();
        
        $ins_id = $this->security->xss_clean($post['ins_id']);  /// ins id
        $cpoa_id = $this->security->xss_clean($post['cpoa_id']); /// cpoa id

        $monto_certificado=$this->model_certificacion->get_insumo_monto_cpoa_certificado($ins_id,$cpoa_id);
        $verif_cert=0;
        if(count($monto_certificado)!=0){
          $verif_cert=1;
        }


        for ($i=1; $i <=12 ; $i++) { 
          $pmes=$this->model_certificacion->get_insumo_programado_mes($ins_id,$i);
          if(count($pmes)!=0){
            if(count($this->model_certificacion->get_mes_certificado_cpoa($cpoa_id,$pmes[0]['tins_id']))!=0){
              $verf['verf_mes'.$i]=1; /// Mes Certificado Actual formulario
            }
            elseif(count($this->model_certificacion->get_mes_certificado($pmes[0]['tins_id']))!=0){
              $verf['verf_mes'.$i]=2; // Mes que ya fue Certificado en otra certificación
            }
            else{
              $verf['verf_mes'.$i]=0; // Mes disponible a certificar
            }
          }
          else{
            $verf['verf_mes'.$i]=3; // Mes no Programado
          }
        }


        $result = array(
          'respuesta' => "correcto",
          'temporalidad' => $verf,
          'verif_cert' => $verif_cert,
        );

        echo json_encode($result);
      }else{
          show_404();
      }
    }


  /*======= FUNCIONES EXTRAS ======*/
    /*-------- GET ACTIVIDADES DE ALINEACION PARA CERTIFICACION --------*/
    public function get_actividades(){
      if($this->input->is_ajax_request() && $this->input->post()){
        $post = $this->input->post();
        $proy_id = $this->security->xss_clean($post['proy_id']);
        $proyecto = $this->model_proyecto->get_UnidadOrganizacional($proy_id); /// PROYECTO
        
        if($proyecto[0]['tp_id']==1){
          $tabla=$this->certificacionpoa->mis_formulariosN4($proy_id); /// Mis operaciones por Unidad Responsable
        }
        else{
          $presupuesto=$this->model_certificacion->saldo_presupuesto_unidad($proy_id);

          if((($presupuesto[0]['saldo']>0 || $presupuesto[0]['saldo']==0) & count($presupuesto)!=0) || $proy_id==4009){
            $tabla=$this->certificacionpoa->mis_formulariosN4($proy_id); /// Mis Formularios n° 4 por Unidad Responsable
          }
          else{
            $tabla='<div class="alert alert-danger" role="alert">
                      SE DEBE AJUSTAR EL PRESUPUESTO POA DEBIDO A QUE EXISTE UN SOBREGIRO NEGATIVO : '.number_format($presupuesto[0]['saldo'], 2, ',', '.').' Bs.
                    </div>';
          }
        }

        $result = array(
          'respuesta' => 'correcto',
          'tabla'=>$tabla,
        );
          
        echo json_encode($result);
      }else{
          show_404();
      }
    }


    /*-------- EXPORTAR ITEMS CERTIFICADOS -------*/
    public function exportar_certificacion($cpoa_id){
      $cpoa=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos Certificacion
      $lista_requerimientos=$this->model_certificacion->requerimientos_modificar_cpoa($cpoa_id); /// Lista Requerimientos
      if(count($lista_requerimientos)!=0){
        
          $tabla='';
          $tabla.='
          <style>
            table{font-size: 9px;
              width: 100%;
              max-width:1550px;
              overflow-x: scroll;
            }
            th{
              padding: 1.4px;
              text-align: center;
              font-size: 10px;
            }
          </style>
          <table table border="1" cellpadding="0" cellspacing="0" class="tabla" style="width:80%;">
            <thead>
            <tr>
              <th bgcolor=green style="color:white">#</th>
              <th bgcolor=green style="color:white">PARTIDA</th>
              <th bgcolor=green style="color:white">DETALLE REQUERIMIENTO</th>
              <th bgcolor=green style="color:white">UNIDAD DE MEDIDA</th>
              <th bgcolor=green style="color:white">CANTIDAD</th>
              <th bgcolor=green style="color:white">COSTO UNITARIO</th>
              <th bgcolor=green style="color:white">COSTO TOTAL</th>
              <th bgcolor=green style="color:white">ENE.</th>
              <th bgcolor=green style="color:white">FEB.</th>
              <th bgcolor=green style="color:white">MAR.</th>
              <th bgcolor=green style="color:white">ABR.</th>
              <th bgcolor=green style="color:white">MAY.</th>
              <th bgcolor=green style="color:white">JUN.</th>
              <th bgcolor=green style="color:white">JUL.</th>
              <th bgcolor=green style="color:white">AGO.</th>
              <th bgcolor=green style="color:white">SEPT.</th>
              <th bgcolor=green style="color:white">OCT.</th>
              <th bgcolor=green style="color:white">NOV.</th>
              <th bgcolor=green style="color:white">DIC.</th>
            </tr>
            </thead>
            <tbody>';
            foreach($lista_requerimientos as $row){
              $temporalidad=$this->model_insumo->list_temporalidad_insumo($row['ins_id']);
              $tabla.='
              <tr>
                <td bgcolor="#fbe3e3">'.$row['ins_id'].'</td>
                <td align=right bgcolor="#fbe3e3">'.$row['par_codigo'].'</td>
                <td>'.mb_convert_encoding(strtoupper($row['ins_detalle']), 'cp1252', 'UTF-8').'</td>
                <td>'.mb_convert_encoding(strtoupper($row['ins_unidad_medida']), 'cp1252', 'UTF-8').'</td>
                <td align=right bgcolor="#fbe3e3">'.round($row['ins_cant_requerida'],2).'</td>
                <td align=right bgcolor="#fbe3e3">'.round($row['ins_costo_unitario'],2).'</td>
                <td align=right bgcolor="#fbe3e3">'.round($row['ins_costo_total'],2).'</td>';

                if(count($temporalidad)!=0){
                  for ($i=1; $i <=12 ; $i++) { 
                    $tabla.='<td align=right bgcolor="#fbe3e3">'.round($temporalidad[0]['mes'.$i],2).'</td>';
                  }
                }
                else{
                  for ($i=1; $i <=12 ; $i++) { 
                    $tabla.='<td bgcolor=red>-</td>';
                  }
                }
                
                $tabla.='
              </tr>';
            }

          $tabla.='
            </tbody>
          </table>';

          header('Content-type: application/vnd.ms-excel');
          header("Content-Disposition: attachment; filename=CERT_POA ".$cpoa[0]['cpoa_codigo']." ".$cpoa[0]['cpoa_fecha'].".xls"); //Indica el nombre del archivo resultante
          header("Pragma: no-cache");
          header("Expires: 0");
          echo "";
          ini_set('max_execution_time', 0); 
          ini_set('memory_limit','3072M');
          echo $tabla;

      }
      else{
        redirect('ejec/menu_cpoa');
      }
    }

































  //// VALIDAR SOLICITUD DE CERTIFICIÓN POA (ADMINISTRADOR)

  /*-- VALIDAR SOLICITUD DE CERTIFICACIÓN POA --*/
  // public function ver_mis_solicitudes_certpoa(){
  //   $data['menu']=$this->certificacionpoa->menu(4);
  //   $data['titulo']='<h1>RESPONSABLE : '.$this->session->userdata('funcionario').' -> <small>'.$this->certificacionpoa->tp_resp().'</small></h1>
  //                   <input type="hidden" name="resp" id="resp" value="'.$this->session->userdata('funcionario').'">';

  //   $data['alert']='<h2 class="alert alert-success"><center>LISTA DE SOLICITUDES DE CERTIFICACIÓN POA '.$this->gestion.'</center></h2>';
  //   $data['opcion']='Hola Mundo';
  //   if($this->tp_adm==1){ /// Nacional
  //     $data['regional']=$this->select_regionales(); /// Lista de regionales
  //     $data['items']='';
  //   }
  //   else{ /// Regional
  //     $data['regional']='';
  //     $data['items']=$this->certificacionpoa->lista_solicitudes_certificacionespoa_regional($this->dep_id);
  //   }

  //   $data['loading']='<div id="loading" style="display:none;" style="width:20%;"><section id="widget-grid" class="well" align="center"><img src="'.base_url().'/assets/img/cargando-loading-039.gif" width="40%" height="30%"></section></div>';

  //   $this->load->view('admin/ejecucion/certificacion_poa/form_cpoa/mis_solicitudes_cpoa', $data);
  // }



  //// Seleccion de Regionales
  // public function select_regionales(){
  //   $regionales=$this->model_proyecto->list_departamentos();
  //   $tabla='';
  //   $tabla='
  //     <form class="form-horizontal">
  //       <input name="base" type="hidden" value="'.base_url().'">
  //       <fieldset>
  //         <div class="form-group">
  //           <label class="col-md-2 control-label">SELECCIONE REGIONAL</label>
  //           <div class="col-md-2">
  //             <select class="form-control" id="dep_id" name="dep_id" title="SELECCIONE REGIONAL">
  //               <option value="0">SELECCIONE REGIONAL</option>';
  //               foreach($regionales as $row){
  //                 if($row['dep_id']!=0){
  //                   $tabla.='<option value="'.$row['dep_id'].'">'.$row['dep_id'].'.- '.strtoupper($row['dep_departamento']).'</option>';
  //                 }
  //               }
  //               $tabla.='
  //             </select>
  //           </div>
  //         </div>
  //       </fieldset>
  //     </form>';
  //   return $tabla;
  // }

  /*-------- GET CUADRO SOLICITUDES DE CERTIFICACION POA --------*/
  // public function get_cuadro_solicitudes_certificacionpoa(){
  //   if($this->input->is_ajax_request() && $this->input->post()){
  //     $post = $this->input->post();
  //     $dep_id = $this->security->xss_clean($post['dep_id']); // dep id

  //     $tabla='<hr>'.$this->certificacionpoa->lista_solicitudes_certificacionespoa_regional($dep_id); /// Lista de Solicitudes POA por Regional

  //     $result = array(
  //       'respuesta' => 'correcto',
  //       'tabla'=>$tabla,
  //     );

  //     echo json_encode($result);
  //   }else{
  //       show_404();
  //   }
  // }




  //// CERTIFICACION POA POR SUBACTIVIDAD (UNIDAD RESPONSABLE)
  /*------ SOLICITAR CERTIFICACION POA  -------*/
  // public function solicitar_certpoa($com_id){

  //   $componente = $this->model_componente->get_componente($com_id,$this->gestion);
  //   if(count($componente)!=0){

  //     $data['menu'] = $this->certificacionpoa->menu_segpoa($com_id,2);
  //     $proyecto = $this->model_proyecto->get_UnidadOrganizacional($componente[0]['proy_id']);
  //     $titulo='<div style="font-family: new times roman;">'.$proyecto[0]['tipo'].' '.$proyecto[0]['act_descripcion'].' '.$proyecto[0]['abrev'].' / '.$componente[0]['tipo_subactividad'].' '.$componente[0]['serv_descripcion'].'</div>';
      
  //     $presupuesto=$this->model_certificacion->saldo_presupuesto_unidad($componente[0]['proy_id']);
  //     if(($presupuesto[0]['saldo']>0 || $presupuesto[0]['saldo']==0) & count($presupuesto)!=0){
  //       $data['select_ope']=$this->certificacionpoa->select_mis_productos($com_id,$titulo,0); /// Seleccion de productos
  //     }
  //     else{
  //       $data['select_ope']='
  //         <div class="alert alert-danger" role="alert">
  //           SE DEBE AJUSTAR EL PRESUPUESTO POA DEBIDO A QUE EXISTE UN SOBREGIRO NEGATIVO : '.number_format($presupuesto[0]['saldo'], 2, ',', '.').' Bs.
  //         </div>';
  //     }

  //     $data['loading']='
  //       <div id="loading" style="display:none;" style="width:20%;"><section id="widget-grid" class="well" align="center"><img src="'.base_url().'/assets/img/cargando-loading-039.gif" width="40%" height="30%"></section></div>';
      
  //     $data['paso3']='
  //       <div class="well" align="Left" id="paso3" style="display: none">
  //         <fieldset>
  //           <span class="badge bg-color-green" style="font-size: 35px;">Paso 3)</span> <span class="badge bg-color-green" style="font-size: 25px;"> Porfavor verifique los datos de los items seleccionados, como:</span><br><br>
  //           <p class="alert alert-info" style="font-size: 20px;">
  //             <strong>
  //             Detalle de Requerimiento, Unidad de medida, Precio unitario, Costo Total y el mes programado a certificar.
  //             </strong>
  //           </p>
  //         </fieldset>

  //         <fieldset class="demo-switcher-1">
  //           <div class="form-group">
  //             <label class="col-md-6 control-label" >
  //              <div style="font-family: new times roman; font-size: 19px;"><b>ESTA SEGURO EN GENERAR LA SOLICITUD DE CERTIFICACIÓN POA ?</b></div>
  //             </label>
  //             <div class="col-md-6">
  //               <label class="radio radio-inline" style="font-family: new times roman; font-size: 18px;">
  //                 <input type="radio" class="paso3" id="check1" name="paso3" style="width: 20px; height: 20px" value="si">
  //                 <span>&nbsp;SI</span>
  //               </label>
  //               <label class="radio radio-inline" style="font-family: new times roman; font-size: 18px;">
  //                 <input type="radio" class="paso3" id="check2" name="paso3" style="width: 20px; height: 20px" value="no">
  //                 <span>&nbsp;NO</span>  
  //               </label>
  //             </div>
  //           </div>
  //         </fieldset>
  //       </div>';

  //     $data['loading_form']='<div id="load" style="display: none" align="center">
  //                             <br><img  src="'.base_url().'/assets/img_v1.1/preloader.gif" width="100"><br><b>GENERANDO SOLICITUD DE CERTIFICACI&Oacute;N POA ....</b>
  //                           </div>';

  //     $this->load->view('admin/ejecucion/certpoa_unidad/formulario_certificacionpoa', $data);
  //   }
  //   else{
  //     echo "Error !!!";
  //   }
  // }


  /*---- SOLICITAR CERTIFICACION POA - PROG. 72 BIENES Y SERVICIOS (2022) ----*/
  // public function solicitar_certpoa_prog72($com_id){

  //   $componente = $this->model_componente->get_componente($com_id,$this->gestion);
  //   if(count($componente)!=0){

  //     $data['menu'] = $this->certificacionpoa->menu_segpoa($com_id,2);
  //     $proyecto = $this->model_proyecto->get_UnidadOrganizacional(2651);/// ID PROG 72 (GESTION 2022)
  //     $titulo='<div style="font-family: new times roman;">PROGRAMA '.$proyecto[0]['aper_programa'].' : '.$proyecto[0]['tipo'].' '.$proyecto[0]['act_descripcion'].' '.$proyecto[0]['abrev'].' / '.$componente[0]['tipo_subactividad'].' '.$componente[0]['serv_descripcion'].'</div>';
      
  //     $presupuesto=$this->model_certificacion->saldo_presupuesto_unidad($componente[0]['proy_id']);
  //     if(($presupuesto[0]['saldo']>0 || $presupuesto[0]['saldo']==0) & count($presupuesto)!=0){
  //       $data['select_ope']=$this->certificacionpoa->select_mis_productos($com_id,$titulo,1); /// Seleccion de productos
  //     }
  //     else{
  //       $data['select_ope']='
  //         <div class="alert alert-danger" role="alert">
  //           SE DEBE AJUSTAR EL PRESUPUESTO POA DEBIDO A QUE EXISTE UN SOBREGIRO NEGATIVO : '.number_format($presupuesto[0]['saldo'], 2, ',', '.').' Bs.
  //         </div>';
  //     }

  //     $data['loading']='
  //       <div id="loading" style="display:none;" style="width:20%;"><section id="widget-grid" class="well" align="center"><img src="'.base_url().'/assets/img/cargando-loading-039.gif" width="40%" height="30%"></section></div>';
      
  //     $data['paso3']='
  //       <div class="well" align="Left" id="paso3" style="display: none">
  //         <fieldset>
  //           <span class="badge bg-color-green" style="font-size: 35px;">Paso 3)</span> <span class="badge bg-color-green" style="font-size: 25px;"> Porfavor verifique los datos de los items seleccionados, como:</span><br><br>
  //           <p class="alert alert-info" style="font-size: 20px;">
  //             <strong>
  //             Detalle de Requerimiento, Unidad de medida, Precio unitario, Costo Total y el mes programado a certificar.
  //             </strong>
  //           </p>
  //         </fieldset>

  //         <fieldset class="demo-switcher-1">
  //           <div class="form-group">
  //             <label class="col-md-6 control-label" >
  //              <div style="font-family: new times roman; font-size: 19px;"><b>ESTA SEGURO EN GENERAR LA SOLICITUD DE CERTIFICACIÓN POA ?</b></div>
  //             </label>
  //             <div class="col-md-6">
  //               <label class="radio radio-inline" style="font-family: new times roman; font-size: 18px;">
  //                 <input type="radio" class="paso3" id="check1" name="paso3" style="width: 20px; height: 20px" value="si">
  //                 <span>&nbsp;SI</span>
  //               </label>
  //               <label class="radio radio-inline" style="font-family: new times roman; font-size: 18px;">
  //                 <input type="radio" class="paso3" id="check2" name="paso3" style="width: 20px; height: 20px" value="no">
  //                 <span>&nbsp;NO</span>  
  //               </label>
  //             </div>
  //           </div>
  //         </fieldset>
  //       </div>';

  //     $data['loading_form']='<div id="load" style="display: none" align="center">
  //                             <br><img  src="'.base_url().'/assets/img_v1.1/preloader.gif" width="100"><br><b>GENERANDO SOLICITUD DE CERTIFICACI&Oacute;N POA ....</b>
  //                           </div>';

  //  // $tabla=$this->formulario_certpoa(66458,1);
  //     $this->load->view('admin/ejecucion/certpoa_unidad/formulario_certificacionpoa', $data);
  //   }
  //   else{
  //     echo "Error !!!";
  //   }
  // }

  /*-------- GET CUADRO CERTIFICACION POA --------*/
  // public function get_cuadro_certificacionpoa(){
  //   if($this->input->is_ajax_request() && $this->input->post()){
  //     $post = $this->input->post();
  //     $prod_id = $this->security->xss_clean($post['prod_id']); // prod id
  //     $tp = $this->security->xss_clean($post['tp']); // tp
  //     if($tp==0){
  //       $producto=$this->model_producto->get_producto_id($prod_id);
  //       $com_id = $producto[0]['com_id']; // filtro normal
  //     }
  //     else{
  //       $com_id = $this->security->xss_clean($post['com_id']); // com id  del servicio a buscar en el programa 72
  //     }

      
  //     $tabla=$this->formulario_certpoa($prod_id,$tp,$com_id);
      
  //     $result = array(
  //       'respuesta' => 'correcto',
  //       'requerimientos'=>$tabla,
  //     );

  //     echo json_encode($result);
  //   }else{
  //       show_404();
  //   }
  // }



  /*------ FORMULARIO CERTIFICACION POA (SOLICITUD) -------*/
  // public function formulario_certpoa($prod_id,$tp,$com_id){
  //    /// para listas mayores a 500
  //   $tabla='';
  //   $tabla.='
  //       <div class="well">
  //       <input type="hidden" name="tot" id="tot" value="0">
  //       <input type="hidden" name="tot_temp" id="tot_temp" value="0">
  //       <input type="hidden" name="prod_id" id="prod_id" value="'.$prod_id.'">
  //       <input type="hidden" name="com_id" id="com_id" value="'.$com_id.'">
  //       <input type="hidden" name="tp" id="tp" value="'.$tp.'">
  //       <fieldset>
  //         <span class="badge bg-color-green" style="font-size: 35px;">Paso 2)</span> <span class="badge bg-color-green" style="font-size: 25px;"> Seleccione Items a certificar </span><hr>
  //       </fieldset>
  //       <fieldset>
  //         <section class="col col-4">
  //           <input id="searchTerm" type="text" onkeyup="doSearch()" style="width:35%;" class="form-control" placeholder="Buscador de Requerimientos...."/><br>
  //         </section>
  //         <div class="row" align="center">
  //           <div class="table-responsive" align="center">
  //             <center>
  //               '.$this->certificacionpoa->list_requerimientos_2022($prod_id,$tp,$com_id).'
  //             </center>
  //           </div>
  //         </div>
  //       </fieldset>
  //       </div>';
  //   return  $tabla;
  // }

    /*--- VERIFICANDO MES CERTIFICADO ---*/
    // function verif_mes_certificado(){
    //   if($this->input->is_ajax_request()){
    //       $post = $this->input->post();
    //       $tins_id = $post['tins_id']; /// tins id

    //       if(count($this->model_certificacion->get_mes_certificado($tins_id))==0){
    //         echo "true"; /////  Se puede certificar el mes
    //       }
    //       else{
    //         echo "false"; //// ya se encuentra certificado
    //       }
 
    //   }else{
    //     show_404();
    //   }
    // }

  /*------ VALIDA SOLICITUD DE CERTIFICACION POA (2020 - 2021) ------*/
  // public function valida_solicitud(){
  //   if ($this->input->post()) {
  //     $post = $this->input->post();
  //     $prod_id = $this->security->xss_clean($post['prod_id']);
  //     $com_id = $this->security->xss_clean($post['com_id']);
  //     $tp = $this->security->xss_clean($post['tp']);
  //     $total = $this->security->xss_clean($post['tot']);
  //     $producto=$this->model_producto->get_producto_id($post['prod_id']);
  //     $verif_nro_cite=$this->model_modrequerimiento->verif_modificaciones_distrital($producto[0]['dist_id']);
  //     $nro_cite='Sin Cite';
  //     if(count($verif_nro_cite)!=0){
  //       $nro_cite=$producto[0]['abrev'].'-'.($verif_nro_cite[0]['cite_certpoa']+1).'/'.$this->gestion;

  //       /*---------------------------------------------*/
  //         $update_mod = array(
  //           'cite_certpoa' => ($verif_nro_cite[0]['cite_certpoa']+1)
  //         );
  //         $this->db->where('g_id', $this->gestion);
  //         $this->db->where('dist_id', $producto[0]['dist_id']);
  //         $this->db->update('conf_modificaciones_distrital', $update_mod);
  //       /*---------------------------------------------*/
  //     }

  //     /*---- insertando solicitud ---*/
  //     $data_to_store = array( 
  //       'com_id' => $com_id,
  //       'prod_id' => $prod_id,
  //       'g_id' => $this->gestion,
  //       'cite' => $nro_cite,
  //       'tp' => $tp, /// normal o prog 72
  //       'num_ip' => $this->input->ip_address(), 
  //       'nom_ip' => gethostbyaddr($_SERVER['REMOTE_ADDR']),
  //     );
  //     $this->db->insert('solicitud_cpoa_subactividad', $data_to_store);
  //     $sol_id=$this->db->insert_id();
  //     /*-----------------------------*/


  //     if (!empty($_POST["ins"])) {
  //       foreach (array_keys($_POST["ins"]) as $como){
  //           $data_to_store = array( 
  //             'sol_id' => $sol_id,
  //             'ins_id' => $_POST["ins"][$como],
  //           );
  //           $this->db->insert('requerimiento_solicitado', $data_to_store);
  //           $req_id=$this->db->insert_id();

  //           $lista_temporalidad=$this->model_insumo->lista_prog_fin($_POST["ins"][$como]);
              
  //             if(count($lista_temporalidad)>1){
  //               $nro=0;
  //               for ($i=1; $i <=12 ; $i++) {
  //                 if(!empty($_POST["ipm".$i."".$_POST["ins"][$como]])){
  //                   /*-------- GUARDANDO ITEMS PROGRAMADOS -------*/
  //                   $data_to_store = array(
  //                     'req_id' => $req_id,
  //                     'tins_id' => $_POST["ipm".$i."".$_POST["ins"][$como]],
  //                   );
  //                   $this->db->insert('temporalidad_req_solicitado', $data_to_store);
  //                   $nro++;
  //                   /*--------------------------------------------*/
  //                 } 
  //               }

  //               if($nro==0){
  //                 $this->db->where('req_id', $req_id);
  //                 $this->db->delete('requerimiento_solicitado');
  //               }
  //             }
  //             else{
  //               /*-------- GUARDANDO ITEMS PROGRAMADOS -------*/
  //                 $data_to_store = array(
  //                   'req_id' => $req_id,
  //                   'tins_id' => $lista_temporalidad[0]['tins_id'],
  //                 );
  //                 $this->db->insert('temporalidad_req_solicitado', $data_to_store);
  //               /*--------------------------------------------*/
  //             }
  //       }

  //       $this->session->set_flashdata('danger','SE GENERO CORRECTAMNETE LA SOLCITUD DE CERTIFICACIÓN POA');
  //       redirect('solicitud_poa/'.$sol_id.'');
      
  //     }
  //     else{
  //       echo "No ingresa";
  //     }

  //   }
  //   else{
  //     echo "Error !!!";
  //   }
  // }

  /*------ SOLICITUD CERTIFICACION POA  -------*/
  // public function solicitud_certpoa($sol_id){
  //   $solicitud = $this->model_certificacion->get_solicitud_cpoa_aux($sol_id);
  //   if(count($solicitud)!=0){
  //       $data['menu'] = $this->certificacionpoa->menu_segpoa($solicitud[0]['com_id'],2);
  //       $data['li']='<li>Solicitar Certificación POA</li><li>Solicitud de Certificación POA</li>';
  //       if(count($solicitud)!=0 & $solicitud[0]['estado']!=3){
          
  //         $data['titulo']='<div style="font-size: 15px; font-family: Arial;"><b>SOLICITUD DE CERTIFICACIÓN POA GENERADO </b>(En menos de 24 horas se tendra aprobado su solicitud)</div>';
  //         $data['opcion']='
  //           <div class="btn-group btn-group-justified">
  //             <a href="'.site_url("").'/solicitar_certpoa/'.$solicitud[0]['com_id'].'" class="btn btn-default" style="width:35%;" title="NUEVA SOLICITUD CERTIFICACION POA"  name="'.$sol_id.'">
  //               <img src="'.base_url().'assets/img/add_icon.png" width="20" height="20"/>&nbsp;&nbsp;<b>NUEVA SOLICITUD</b>
  //             </a>
         
  //             <a href="#" class="btn btn-default del_solicitud" style="width:35%;" title="ELIMINAR SOLICITUD CERTIFICACION POA"  name="'.$sol_id.'">
  //               <img src="'.base_url().'assets/img/delete.png" width="20" height="20"/>&nbsp;&nbsp;<b>ANULAR SOLICITUD</b>
  //             </a>

  //             <a href="'.site_url("").'/dashboar_seguimiento_poa" class="btn btn-success" style="width:30%;" title="SALIR A MENU">
  //               <i class="fa fa-caret-square-o-left"></i>&nbsp;&nbsp;<b>SALIR A MENU</b>
  //             </a>
  //           </div>';
  //         $data['cuerpo']='
  //           <input name="base" type="hidden" value="'.base_url().'">
  //           <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
  //           <span class="badge bg-color-green" style="font-size: 35px;">Paso 5)</span> <span class="badge bg-color-green" style="font-size: 25px;"> Solicitud Generada Exitosamente, comuniquese con el Dpto. o Unidad de Planificación para su aprobación..</span><hr>
  //             <iframe id="ipdf" width="100%"  height="1000px;" src="'.site_url().'/reporte_solicitud_poa/'.$sol_id.'"></iframe>
  //           </article>';
  //       }
  //       else{
  //         $data['titulo']='<div style="font-size: 15px; font-family: Arial;"><b>SOLICITUD DE CERTIFICACIÓN POA GENERADO </b>(En menos de 24 horas se tendra aprobado su solicitud)</div>';
  //         $data['opcion']='<a href="'.base_url().'index.php/solicitar_certpoa/'.$solicitud[0]['com_id'].'" title="VOLVER ATRAS" class="btn btn-default" style="width:100%;"><img src="'.base_url().'assets/Iconos/arrow_turn_left.png" WIDTH="20" HEIGHT="20"/>&nbsp;GENERAR SOLICITUD</a>';
  //         $data['cuerpo']='<article class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
  //                           <div class="alert alert-danger" role="alert">
  //                             LA SOLICITUD DE CERTIFICACION POA FUE ANULADA...
  //                           </div>
  //                         </article>';
  //       }

  //       $this->load->view('admin/ejecucion/certpoa_unidad/ver_solicitudpoa', $data);
  //   }
  //   else{
  //     redirect('seguimiento_poa');
  //   }
  // }


  /*------ REPORTE SOLICITUD CERTIFICACION POA  -------*/
  // public function reporte_solicitud_certpoa($sol_id){
  //   /// solicitud: 0 -> revision
  //   /// Solicitud: 1 -> Aprobado
  //   /// Solicitud: 2 -> Rechazado
  //   $data['solicitud'] = $this->model_certificacion->get_solicitud_cpoa($sol_id);
  //   if($data['solicitud'][0]['estado']==0 || $data['solicitud'][0]['estado']==2){ /// Revision o Rechazado
  //       $data['cabecera']=$this->certificacionpoa->cabecera_solicitudpoa($data['solicitud']);
  //       $data['datos_unidad_articulacion']=$this->certificacionpoa->datos_unidad_organizacional($data['solicitud']); /// Datos de Articulacion POa
  //       $data['items']=$this->certificacionpoa->lista_solicitud_requerimientos($sol_id); /// Requerimientos solicitados
  //       $data['conformidad']=$this->certificacionpoa->conformidad_solicitud($data['solicitud']); /// firma unidad
        
  //       $data['verif_solicitud']=true;
  //       $data['verif_certificacion']=false;
  //       $data['pie_reporte']='Solicitud_Certificacion_Poa '.$data['solicitud'][0]['tipo_subactividad'].' '.$data['solicitud'][0]['serv_descripcion'].' '.$data['solicitud'][0]['abrev'];
  //   }
  //   else{ /// Aprobado
  //       $certpoa=$this->model_certificacion->get_solicitud_certificado($sol_id);
  //       $certificacion=$this->model_certificacion->get_datos_certificacion_poa($certpoa[0]['cpoa_id']); /// Datos Certificacion
  //       if(count($certificacion)!=0){
  //           $data['verif_solicitud']=false;
  //           $data['verif_certificacion']=true;
            
  //           $data['cabecera_cpoa']=$this->certificacionpoa->cabecera_certpoa($certificacion,$certificacion[0]['cpoa_codigo']); /// Cabecera Certificacion POA
  //           $data['items_certificados']=$this->certificacionpoa->items_certificados($certpoa[0]['cpoa_id']); /// Lista de items certificados
  //           $data['pie_certpoa']=$this->certificacionpoa->pie_certificacion_poa($certificacion,1); /// Pie Certificacion POA
  //           $data['pie_reporte']='Certificacion_Poa'.$certificacion[0]['tipo_subactividad'].' '.$certificacion[0]['serv_descripcion'].' '.$certificacion[0]['abrev'];
  //       }
  //       else{ /// No aparece la certificacion poa
  //           $data['verif_solicitud']=false;
  //           $data['verif_certificacion']=false;
  //           $data['pie_reporte']='Certificacion_Poa no encontrada !!!';
  //       }
  //   }
    
   
  //   $this->load->view('admin/ejecucion/certpoa_unidad/reporte_solicitud_cpoa', $data);
  // }

    // //// 2027
    // public function reporte_solicitud_probado_certpoa($cpoa_id){
    //     // 1. Ampliación y control de recursos de hardware en el servidor
    //     ini_set('memory_limit', '2048M'); 
    //     set_time_limit(1800); // 30 minutos de procesamiento máximo institucional
    //     $certificacion=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos Certificacion

    //     // Limpieza preliminar del búfer de salida para proteger el binario del PDF
    //     if (ob_get_length()) ob_clean();
    //         if(count($certificacion)!=0){
    //           if($certificacion[0]['cpoa_ref']==0){ /// Certificacion Normal
    //               $verif_certificacion=true;
    //               $cabecera_cpoa=$this->certificacionpoa->cabecera_certpoa($certificacion,$certificacion[0]['cpoa_codigo']); /// Cabecera Certificacion POA
    //               $items_certificados=$this->certificacionpoa->items_certificados($cpoa_id); /// Lista de items certificados
    //               $pie_certpoa=$this->certificacionpoa->pie_certificacion_poa($certificacion,1); /// Pie Certificacion POA
    //               $pie_report='Certificacion_Poa'.$certificacion[0]['tipo_subactividad'].' '.$certificacion[0]['serv_descripcion'].' '.$certificacion[0]['abrev'];
                  
    //               $data['lista'] = '
    //                     <page orientation="portrait" backtop="115mm" backbottom="60mm" backleft="2.6mm" backright="2.6mm" pagegroup="new">
              
    //                       <page_header>
    //                           <br><div class="verde"></div>
    //                           '.$cabecera_cpoa.'
    //                       </page_header>
                          
                       
    //                       <page_footer>
    //                           <div style="width: 100%; display: block;">
    //                           '.$pie_certpoa.'
    //                           </div>
    //                       </page_footer>
    //                           '.$items_certificados.'
    //                     </page>';

    //                 // 1. Capturamos el HTML estructurado de la vista en una variable
    //                 $html_reporte = $this->load->view('admin/ejecucion/certpoa_unidad/reporte_solicitud_cpoa', $data, true); 
    //                 // 2. Limpieza radical del búfer de CodeIgniter para que Chrome no rechace el PDF
    //                 if (ob_get_length()) ob_clean();
    //                 // 3. Importación segura del motor conversor usando la ruta física del servidor
    //                 require_once(FCPATH . 'assets/html2pdf-4.4.0/html2pdf.class.php');
    //                 try {
    //                     // Inicializamos en orientación horizontal ('L' de Landscape / Paysage) para que coincida con tu diseño
    //                     $html2pdf = new HTML2PDF('L', 'Letter', 'es', true, 'UTF-8', array(0, 0, 0, 0));
    //                     $html2pdf->pdf->SetDisplayMode('fullpage');
    //                     $html2pdf->writeHTML($html_reporte);
                        
    //                     // 4. Enviamos el flujo binario limpio directo al visor de Chrome
    //                     $html2pdf->Output($pie_report. '.pdf', 'I');
    //                 }
    //                 catch(HTML2PDF_exception $e) {
    //                     echo "Error al compilar el reporte: " . $e;
    //                 }
    //                 exit;
    //           }
    //           else{ //// Certificado Editado
    //             redirect('cert/rep_cert_poa_editado/'.$cpoa_id.''); /// redireccionar al reporte
    //           } 
    //         }
    //         else{
    //           echo "Error !!!";
    //         }
    // }




  /*------ REPORTE SOLICITUD CERTIFICACION POA APROBADO -------*/
  // public function reporte_solicitud_probado_certpoa2($cpoa_id){
  //   $certificacion=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos Certificacion
  //   // cpoa_ref: 0 (Certificacion normal)
  //   // cpoa_ref: 1 (Certfiicacion editado)

  //   if(count($certificacion)!=0){
  //     if($certificacion[0]['cpoa_ref']==0){ /// Certificacion Normal
  //         $data['verif_certificacion']=true;
  //         $data['cabecera_cpoa']=$this->certificacionpoa->cabecera_certpoa($certificacion,$certificacion[0]['cpoa_codigo']); /// Cabecera Certificacion POA
  //         $data['items_certificados']=$this->certificacionpoa->items_certificados($cpoa_id); /// Lista de items certificados
  //         $data['pie_certpoa']=$this->certificacionpoa->pie_certificacion_poa($certificacion,1); /// Pie Certificacion POA
  //         $data['pie_reporte']='Certificacion_Poa'.$certificacion[0]['tipo_subactividad'].' '.$certificacion[0]['serv_descripcion'].' '.$certificacion[0]['abrev'];
  //         $data['verif_solicitud']=false;

  //         if($certificacion[0]['sol_id']!=0){
  //           $data['verif_solicitud']=true;
  //           $data['solicitud'] = $this->model_certificacion->get_solicitud_cpoa($certificacion[0]['sol_id']);
  //           $data['cabecera']=$this->certificacionpoa->cabecera_solicitudpoa($data['solicitud']);
  //           $data['datos_unidad_articulacion']=$this->certificacionpoa->datos_unidad_organizacional($data['solicitud']); /// Datos de Articulacion POa
  //           $data['items']=$this->certificacionpoa->lista_solicitud_requerimientos($certificacion[0]['sol_id']); /// Requerimientos solicitados
  //           $data['conformidad']=$this->certificacionpoa->conformidad_solicitud($data['solicitud']); /// firma unidad
  //           $data['pie_reporte']='Certificacion_Poa_Aprobado '.$data['solicitud'][0]['tipo_subactividad'].' '.$data['solicitud'][0]['serv_descripcion'].' '.$data['solicitud'][0]['abrev'];
  //         }

  //         $this->load->view('admin/ejecucion/certpoa_unidad/reporte_solicitud_cpoa', $data);
  //     }
  //     else{ //// Certificado Editado
  //       redirect('cert/rep_cert_poa_editado/'.$cpoa_id.''); /// redireccionar al reporte
  //     } 
  //   }
  //   else{
  //     echo "Error !!!";
  //   }
  // }



  //   public function reporte_solicitud_probado_certpoa($cpoa_id){
  //   $certificacion=$this->model_certificacion->get_datos_certificacion_poa($cpoa_id); /// Datos Certificacion
  //   // cpoa_ref: 0 (Certificacion normal)
  //   // cpoa_ref: 1 (Certfiicacion editado)

  //   if(count($certificacion)!=0){
  //     if($certificacion[0]['cpoa_ref']==0){ /// Certificacion Normal
  //         $data['verif_certificacion']=true;
  //         $data['cabecera_cpoa']=$this->certificacionpoa->cabecera_certpoa($certificacion,$certificacion[0]['cpoa_codigo']); /// Cabecera Certificacion POA
  //         $data['items_certificados']=$this->certificacionpoa->items_certificados($cpoa_id); /// Lista de items certificados
  //         $data['pie_certpoa']=$this->certificacionpoa->pie_certificacion_poa($certificacion,1); /// Pie Certificacion POA
  //         $data['pie_reporte']='Certificacion_Poa'.$certificacion[0]['tipo_subactividad'].' '.$certificacion[0]['serv_descripcion'].' '.$certificacion[0]['abrev'];
  //         $data['verif_solicitud']=false;

  //         if($certificacion[0]['sol_id']!=0){
  //           $data['verif_solicitud']=true;
  //           $data['solicitud'] = $this->model_certificacion->get_solicitud_cpoa($certificacion[0]['sol_id']);
  //           $data['cabecera']=$this->certificacionpoa->cabecera_solicitudpoa($data['solicitud']);
  //           $data['datos_unidad_articulacion']=$this->certificacionpoa->datos_unidad_organizacional($data['solicitud']); /// Datos de Articulacion POa
  //           $data['items']=$this->certificacionpoa->lista_solicitud_requerimientos($certificacion[0]['sol_id']); /// Requerimientos solicitados
  //           $data['conformidad']=$this->certificacionpoa->conformidad_solicitud($data['solicitud']); /// firma unidad
  //           $data['pie_reporte']='Certificacion_Poa_Aprobado '.$data['solicitud'][0]['tipo_subactividad'].' '.$data['solicitud'][0]['serv_descripcion'].' '.$data['solicitud'][0]['abrev'];
  //         }

  //         $this->load->view('admin/ejecucion/certpoa_unidad/reporte_solicitud_cpoa', $data);
  //     }
  //     else{ //// Certificado Editado
  //       redirect('cert/rep_cert_poa_editado/'.$cpoa_id.''); /// redireccionar al reporte
  //     } 
  //   }
  //   else{
  //     echo "Error !!!";
  //   }
  // }








  /*--- ANULA LA SOLICITUD DE CERTIFCACION POA ---*/
  // function anula_solicitud_cpoa(){
  //   if ($this->input->is_ajax_request() && $this->input->post()) {
  //     $post = $this->input->post();
  //     $sol_id = $post['sol_id']; /// Solicitud Id
  //     $solicitud=$this->model_certificacion->get_solicitud_cpoa($sol_id); // solicitud
  //     $requerimientos=$this->model_certificacion->get_lista_requerimientos_solicitados($sol_id); // Requerimientos

  //     foreach($requerimientos as $row){
  //       $this->db->where('req_id', $row['req_id']);
  //       $this->db->delete('temporalidad_req_solicitado');

  //       $this->db->where('req_id', $row['req_id']);
  //       $this->db->delete('requerimiento_solicitado');
  //     }

  //     $update_proy = array(
  //       'estado' => 3,
  //       'fecha_proceso' => date("d/m/Y H:i:s"),
  //       'num_ip' => $this->input->ip_address(), 
  //       'nom_ip' => gethostbyaddr($_SERVER['REMOTE_ADDR'])
  //     );
  //     $this->db->where('sol_id', $sol_id);
  //     $this->db->update('solicitud_cpoa_subactividad', $update_proy);


  //     $result = array(
  //       'respuesta' => 'correcto'
  //     );

  //     echo json_encode($result);
  //   }
  // }


  /*------ MIS SOLICITUDES CERTIFICACION POA  -------*/
  // public function mis_solicitudes_certificacionespoa($com_id){
  //   $componente = $this->model_componente->get_componente($com_id,$this->gestion);
  //   if(count($componente)!=0){
  //     $data['menu'] = $this->certificacionpoa->menu_segpoa($com_id,2);
  //     $data['li']='<li>Mis Solicitudes de Certificación POA</li>';
  //     $data['titulo']='<div style="font-size: x-large; font-variant: small-caps;"><b>MIS SOLICITUDES </b>(En menos de 24 horas se tendra aprobado su solicitud)</div>';
  //     $data['opcion']='
  //       <a href="'.base_url().'index.php/solicitar_certpoa/'.$com_id.'" title="GENERAR NUEVA SOLICITUD" class="btn btn-default" style="width:45%;"><img src="'.base_url().'assets/Iconos/add.png" WIDTH="20" HEIGHT="20"/>&nbsp;GENERAR SOLICITUD</a>
  //       <a href="'.site_url().'/dashboar_seguimiento_poa" class="btn btn-success" style="width:45%;" title="SALIR A MENU">
  //         <i class="fa fa-caret-square-o-left"></i>&nbsp;&nbsp;<b>SALIR A MENU</b>
  //       </a>';
      
  //     $data['cuerpo']='<article class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
  //                       '.$this->certificacionpoa->lista_solicitudes_certificacionespoa($com_id).'<br>
  //                     </article>
  //                     <article class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
  //                       <div class="well" id="ver"></div>
  //                     </article>';

  //   // echo $com_id;
  //     $this->load->view('admin/ejecucion/certpoa_unidad/ver_solicitudpoa', $data);
  //   }
  //   else{
  //     echo "Error !!!";
  //   }
  // }


  /*-------- GET VER REPORTE DE SOLICITUD DE CERTIFICACION POA --------*/
  // public function get_ver_solicitudcpoa(){
  //   if($this->input->is_ajax_request() && $this->input->post()){
  //     $post = $this->input->post();
  //     $sol_id = $this->security->xss_clean($post['sol_id']); // sol id
  //     $solicitud=$this->model_certificacion->get_solicitud_cpoa($sol_id); // solicitud
  //     $resp='error';

  //     if(count($solicitud)!=0){
  //       $resp='correcto';
  //       if($solicitud[0]['estado']==0){
  //         $tabla='
  //         <div class="alert alert-warning alert-block">
  //               <a class="close" data-dismiss="alert" href="#">×</a>
  //               <h4 class="alert-heading">Solicitud de Certificación POA en proceso de Revisión</h4>
  //             </div>
  //         <iframe id="ipdf" width="100%"  height="1000px;" src="'.site_url().'/reporte_solicitud_poa/'.$sol_id.'"></iframe>';
  //       }
  //       elseif($solicitud[0]['estado']==1){
  //         $tabla='
  //         <div class="alert alert-success alert-block">
  //               <a class="close" data-dismiss="alert" href="#">×</a>
  //               <h4 class="alert-heading">Solicitud e Certificación POA aprobado !!!</h4>
  //             </div>
  //         <iframe id="ipdf" width="100%"  height="1000px;" src="'.site_url().'/reporte_solicitud_poa/'.$sol_id.'"></iframe>';
  //       }
  //       elseif($solicitud[0]['estado']==2){
  //         $tabla='
  //         <div class="alert alert-warning alert-block">
  //               <a class="close" data-dismiss="alert" href="#">×</a>
  //               <h4 class="alert-heading">la Solicitud fue rechazado !!!</h4>
  //             </div>
  //         <iframe id="ipdf" width="100%"  height="1000px;" src="'.site_url().'/reporte_solicitud_poa/'.$sol_id.'"></iframe>';
  //       }
  //       else{
  //         $tabla='
  //             <div class="alert alert-danger alert-block">
  //               <a class="close" data-dismiss="alert" href="#">×</a>
  //               <h4 class="alert-heading">Solicitud e Certificación POA no encontrado !!!</h4>
  //             </div>';
  //       }
  //     }


  //     $result = array(
  //       'respuesta' => $resp,
  //       'tabla'=> $tabla,
  //     );

  //     echo json_encode($result);
  //   }else{
  //       show_404();
  //   }
  // }


  /*---- Obtiene Datos la solicitud de Certificacion POA ---*/
  // public function get_datos_solicitud(){
  //   if($this->input->is_ajax_request() && $this->input->post()){
  //       $post = $this->input->post();
  //       $sol_id = $this->security->xss_clean($post['sol_id']);

  //       $sol_poa=$this->model_certificacion->get_solicitud_cpoa($sol_id);

  //       if(count($sol_poa)!=0){
  //         $result = array(
  //           'respuesta' => 'correcto',
  //           'solicitud' => $sol_poa
  //         );
  //       }
  //       else{
  //         $result = array(
  //             'respuesta' => 'error'
  //         );
  //       }

  //       echo json_encode($result);
  //   }else{
  //       show_404();
  //   }
  // }



  /*--- APROBAR LA SOLICITUD DE CERTIFCACION POA ---*/
  // function aprobar_solicitud_cpoa(){
  //   if ($this->input->is_ajax_request() && $this->input->post()) {
  //     $post = $this->input->post();
  //     $sol_id = $this->security->xss_clean($post['sol_id']); /// Solicitud Id
  //     $recomendacion = $this->security->xss_clean($post['recomendacion']); /// Recomendacion
  //     $sello = $this->security->xss_clean($post['sello']); /// sello
  //     $solicitud=$this->model_certificacion->get_solicitud_cpoa($sol_id); // solicitud
  //     $requerimientos=$this->model_certificacion->get_lista_requerimientos_solicitados($sol_id); // Requerimientos

  //     /*------ GUARDANDO CERTIFICADO POA ------*/
  //       $data_to_store = array( 
  //         'proy_id' => $solicitud[0]['proy_id'],
  //         'aper_id' => $solicitud[0]['aper_id'], /// aper del programa padre
  //         'cpoa_fecha' => date("d/m/Y H:i:s"),
  //         'cpoa_gestion' => $this->gestion,
  //         'cpoa_estado' => 0, /// 0 : en proceso, 1 elaborado, 2, modificado, 3 Eliminado
  //         'fun_id' => $this->fun_id,
  //         'com_id' => $solicitud[0]['com_id'],
  //         'cpoa_cite' => $solicitud[0]['cite'],
  //         'cite_fecha' => $solicitud[0]['fecha'],
  //         'prod_id' => $solicitud[0]['prod_id'],
  //         'sol_id' => $solicitud[0]['sol_id'],
  //         'cpoa_recomendacion' => $recomendacion,
  //         'cpoa_sello' => $sello,
  //       );
  //       $this->db->insert('certificacionpoa', $data_to_store);
  //       $cpoa_id=$this->db->insert_id();
  //     /*-------------------------------------*/

  //     foreach($requerimientos as $row){
  //       $data_to_store = array( 
  //         'cpoa_id' => $cpoa_id,
  //         'ins_id' => $row['ins_id'],
  //         'ifin_id' => 0,
  //         'fun_id' => $this->fun_id,
  //       );
  //       $this->db->insert('certificacionpoadetalle', $data_to_store);
  //       $cpoad_id=$this->db->insert_id();

  //         /*---- Temporalidad ----*/
  //         $temporalidad=$this->model_certificacion->get_lista_temporalidad_solicitados($row['req_id']);
  //         foreach($temporalidad as $rowt){
  //           $data_to_store = array(
  //             'cpoad_id' => $cpoad_id,
  //             'tins_id' => $rowt['tins_id'],
  //           );
  //           $this->db->insert('cert_temporalidad_prog_insumo', $data_to_store);
  //         }
  //         /*----------------------*/
      
  //         /*--------- Update Req. estado -------*/
  //         $update_solreq = array(
  //           'req_estado' => 1
  //         );
  //         $this->db->where('req_id', $row['req_id']);
  //         $this->db->update('requerimiento_solicitado', $update_solreq);
  //         /*------------------------------------*/
  //     }

  //     /*--------- Update Solicitud -------*/
  //       $update_solicitud = array(
  //         'estado' => 1,
  //         'fecha_proceso' => date("d/m/Y H:i:s")
  //       );
  //       $this->db->where('sol_id', $sol_id);
  //       $this->db->update('solicitud_cpoa_subactividad', $update_solicitud);
  //     /*------------------------------------*/

  //     $this->certificacionpoa->generar_certificacion_poa($cpoa_id);


  //     $cert='<hr><iframe id="ipdf" width="100%"  height="1000px;" src="'.site_url().'/reporte_solicitud_poa_aprobado/'.$cpoa_id.'"></iframe>';

  //     $result = array(
  //       'respuesta' => 'correcto',
  //       'certpoa' => $cert
  //     );

  //     echo json_encode($result);
  //   }
  // }


  /*--- RECHAZAR LA SOLICITUD DE CERTIFCACION POA (Administrador)---*/
  // function rechazar_solicitud_cpoa(){
  //   if ($this->input->is_ajax_request() && $this->input->post()) {
  //     $post = $this->input->post();
  //     $sol_id = $post['sol_id']; /// Solicitud Id
  //     $observacion = $post['observacion']; /// Observacion
  //     $solicitud=$this->model_certificacion->get_solicitud_cpoa($sol_id); // solicitud

  //     /*--------- Update Solicitud (Rechazar) -------*/
  //       // estado : 0 (Solicitud)
  //       // estado : 1 (Aprobado)
  //       // estado : 2 (Rechazado)
  //       // estado : 3 (Eliminado)

  //       $update_solicitud = array(
  //         'estado' => 2,
  //         'aclaracion' => $observacion,
  //       //  'fun_id' => $this->fun_id,
  //         'fecha_proceso' => date("d/m/Y H:i:s")
  //       );
  //       $this->db->where('sol_id', $sol_id);
  //       $this->db->update('solicitud_cpoa_subactividad', $update_solicitud);
  //     /*------------------------------------*/
  //     $cert='<hr><iframe id="ipdf" width="100%"  height="1000px;" src="'.site_url().'/reporte_solicitud_poa/'.$sol_id.'"></iframe>';

  //    // $cert='Hola';
  //     $result = array(
  //       'respuesta' => 'correcto',
  //       'certpoa' => $cert
  //     );

  //     echo json_encode($result);

  //   }
  // }

////================== CERTIFICACION POA POR PARTIDAS

  /*--- lista de partidas globales ---*/
//   public function certificar_partidas($proy_id){
//   $proyecto = $this->model_proyecto->get_datos_proyecto_unidad($proy_id); /// Datos Proyecto

// /*    if(count($proyecto)!=0){
//         $insumos=$this->model_insumo->insumos_por_unidad($proyecto[0]['aper_id']);
//         foreach ($insumos as $ins){
//           echo $ins['ins_id'].' '.$ins['ins_detalle']."<br>";
//           $temp=$this->model_insumo->lista_prog_fin($ins['ins_id']);
//           foreach ($temp as $row){
//             $cert=''; $estado=0;
//             if(count($this->model_certificacion->get_mes_certificado($row['tins_id']))==1){
//               $estado=1;
//               $cert='CERTIFICADO';
//             }

//             /// Actualizando el estado de la temporalidad
//             $update_temp = array(
//               'estado_cert' => $estado
//             );
//             $this->db->where('tins_id', $row['tins_id']);
//             $this->db->update('temporalidad_prog_insumo', $update_temp);

//             echo "temp : ".$row['tins_id']." - ".$row['mes_id']." - ".$row['estado_cert']." - ".$cert."<br>";
//           }

//           echo "------------------------<br>";
            
//             $m_cert=$this->model_insumo->lista_prog_fin_certificado($ins['ins_id']); /// Monto Certificado
//             if(count($m_cert)!=0){
//               /// Actualizando el estado de la temporalidad
//               $update_ins = array(
//                 'ins_monto_certificado' => $m_cert[0]['monto_certificado']
//               );
//               $this->db->where('ins_id', $ins['ins_id']);
//               $this->db->update('insumos', $update_ins);
//             }
//           echo "------------------------<br>";
//         }
//     }
//     else{
//       redirect('cert/list_poas');
//     }*/
//   }




    /*------ NOMBRE MES -------*/
    function mes_nombre(){
        $mes[1] = 'ENE.';
        $mes[2] = 'FEB.';
        $mes[3] = 'MAR.';
        $mes[4] = 'ABR.';
        $mes[5] = 'MAY.';
        $mes[6] = 'JUN.';
        $mes[7] = 'JUL.';
        $mes[8] = 'AGOS.';
        $mes[9] = 'SEPT.';
        $mes[10] = 'OCT.';
        $mes[11] = 'NOV.';
        $mes[12] = 'DIC.';
        return $mes;
    }

    /*--------- rol funcionario ----------*/
    function rolfun($rol){
      $valor=false;
      for ($i=1; $i <=count($rol) ; $i++) { 
        $data = $this->Users_model->get_datos_usuario_roles($this->session->userdata('fun_id'),$rol[$i]);
        if(count($data)!=0){
          $valor=true;
          break;
        }
      }
      return $valor;
    }

    function rolfunn($tp_rol){
      $valor=false;
      $data = $this->Users_model->get_datos_usuario_roles($this->session->userdata('fun_id'),$tp_rol);
      if(count($data)!=0){
        $valor=true;
      }
      return $valor;
    }
}