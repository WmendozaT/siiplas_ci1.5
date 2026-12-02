<?php
class Crep_evalform4 extends CI_Controller {  
    public function __construct (){
        parent::__construct();
        if($this->session->userdata('fun_id')!=null){
            $this->load->model('Users_model','',true);
            $this->load->model('menu_modelo');
            $this->load->model('programacion/model_proyecto');
            //$this->load->model('programacion/model_faseetapa');
            $this->load->model('programacion/model_producto');
            $this->load->model('programacion/model_componente');
            $this->load->model('mantenimiento/model_estructura_org');
            $this->load->model('mevaluacion_poa/model_evaluacionpoa');
            //$this->load->model('ejecucion/model_seguimientopoa');

            //$this->load->model('reporte_eval/model_evalunidad'); /// Model Evaluacion Unidad
            //$this->load->model('reporte_eval/model_evalinstitucional'); /// Model Evaluacion Institucional
            $this->load->model('mantenimiento/model_ptto_sigep');
            $this->load->model('ejecucion/model_evaluacion');
            $this->load->model('ejecucion/model_certificacion');
            $this->load->model('reporte_eval/model_evalprograma'); /// Model Evaluacion Programas

            $this->pcion = $this->session->userData('pcion');
            $this->gestion = $this->session->userData('gestion');
            $this->adm = $this->session->userData('adm');
            $this->rol = $this->session->userData('rol_id');
            $this->dist = $this->session->userData('dist');
            $this->dist_tp = $this->session->userData('dist_tp');
            $this->tmes = $this->session->userData('trimestre');
            $this->fun_id = $this->session->userData('fun_id');
            $this->tr_id = $this->session->userData('tr_id'); /// Trimestre Eficacia
            $this->tp_adm = $this->session->userData('tp_adm');
            $this->trimestre=$this->model_evaluacion->trimestre(); /// Datos del Trimestre
            $this->load->library('lib_repform4');
        }
        else{
            redirect('/','refresh');
        }
    }

    /// MENU EVALUACIÓN POA 
    public function menu_eval_poa() {
        $data['menu'] = $this->menu(7); // Genera menú
        $regionales   = $this->model_proyecto->list_departamentos();
        $trimestre    = $this->model_evaluacion->trimestre();
        $desc_trm     = !empty($trimestre) ? $trimestre[0]['trm_descripcion'] : 'TRIMESTRE';

        $tabla = '
        <section id="widget-grid">
            <div class="row">
                <input name="base" type="hidden" value="' . base_url() . '">
                <article class="col-sm-12">
                    <div class="well" style="margin-bottom: 15px;">
                        <form class="smart-form">
                            <header><b>CONSOLIDADO EVALUACI&Oacute;N POA - ' . $desc_trm . ' / ' . $this->gestion . '</b></header>
                            <fieldset>
                                <div class="row">
                                    <section class="col col-4">
                                        <label class="label"><b>DIRECCI&Oacute;N ADMINISTRATIVA (REGIONAL)</b></label>
                                        <select class="form-control" id="dep_id" name="dep_id" title="SELECCIONE REGIONAL">
                                            <option value="">-- SELECCIONE REGIONAL --</option>
                                            <option value="0">0.- INSTITUCIONAL C.N.S. (NACIONAL)</option>';
                                            foreach ($regionales as $row) {
                                                if ($row['dep_id'] != 0) {
                                                    $tabla .= '<option value="' . $row['dep_id'] . '">' . $row['dep_id'] . '.- ' . strtoupper($row['dep_departamento']) . '</option>';
                                                }
                                            }
                                        $tabla .= '
                                        </select>
                                    </section>

                                    <section class="col col-4" id="ue" style="display: none;">
                                        <label class="label"><b>UNIDAD EJECUTORA (DISTRITAL)</b></label>
                                        <select class="form-control" id="dist_id" name="dist_id" title="SELECCIONE DISTRITAL">
                                            <option value="">-- SELECCIONE DISTRITAL --</option>
                                        </select>
                                    </section>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                </article>
            </div>

            <!-- Portada inicial con ID para ocultarla cuando se cargue un reporte -->
            <div class="well" id="portada_eval_poa">
                <div class="jumbotron" style="margin-bottom: 0;">
                    <h1>Evaluaci&oacute;n Form. N° 4 - POA ' . $this->gestion . '</h1>
                    <p>
                        Reporte consolidado de evaluaci&oacute;n POA acumulado al <b>' . $desc_trm . '</b> de <b>' . $this->gestion . '</b> a nivel Institucional, Regional y Distrital.
                    </p>
                </div>
            </div>

            <!-- Contenedor dinámico del reporte -->
            <div id="lista_consolidado"></div>
        </section>';

        $data['listado'] = $tabla;
        $this->load->view('admin/reportes_cns/repevaluacion_form4/rep_menu', $data);
    }


    /// Detalle de Evaluacion POA formulario N° 4 Institucional/Regional/distrital
    public function get_cuadro_evaluacion_form4() {
        if ($this->input->is_ajax_request() && $this->input->post()) {
            $post    = $this->input->post();
            $dep_id  = intval($this->security->xss_clean($post['dep_id']));
            $dist_id = intval($this->security->xss_clean($post['dist_id']));
            $tp_id   = intval($this->security->xss_clean($post['tp_id']));

            if ($dep_id == 0) {
                $lista_form4 = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Institucional();
                $titulo_ambito = 'INSTITUCIONAL C.N.S.';
            } elseif ($dist_id == 0) {
                $lista_form4 = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Regional($dep_id);
                $titulo_ambito = 'regionl';
               // $reg = $this->model_proyecto->get_departamento($dep_id);
               // $titulo_ambito = !empty($reg) ? 'REGIONAL ' . strtoupper($reg[0]['dep_departamento']) : 'REGIONAL';
            } else {
                $lista_form4 = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Distrital($dist_id);
                $titulo_ambito = 'Distrital';
                // $dist = $this->model_proyecto->get_distrital($dist_id);
                // $titulo_ambito = !empty($dist) ? strtoupper($dist[0]['dist_distrital']) : 'DISTRITAL';
            }

            // 1. Obtener el total programado anual (poa_prog del trm_id = 4) como base 100%
            $total_prog_anual = 0;
            foreach ($lista_form4 as $fila) {
                if (intval($fila['trm_id']) == 4) {
                    $total_prog_anual = floatval($fila['poa_prog']);
                    break;
                }
            }

            // 2. Preparar arreglos para Highcharts (iniciando en 0)
            $prog_abs  = array(0);
            $cump_abs  = array(0);
            $prog_porc = array(0);
            $cump_porc = array(0);

            foreach ($lista_form4 as $fila) {
                $prog = floatval($fila['poa_prog']);
                $cump = floatval($fila['poa_cumplidos']);

                $prog_abs[]  = $prog;
                $cump_abs[]  = $cump;
                $prog_porc[] = ($total_prog_anual > 0) ? round(($prog * 100) / $total_prog_anual, 2) : 0;
                $cump_porc[] = ($total_prog_anual > 0) ? round(($cump * 100) / $total_prog_anual, 2) : 0;
            }

            // 3. Armar vista con ambos gráficos y ambas tablas
            $tabla = $this->get_cuadro_evaluacion_trimestral($lista_form4, $titulo_ambito, $total_prog_anual);

            echo json_encode(array(
                'respuesta' => 'correcto',
                'gestion'   => $this->gestion,
                'prog_abs'  => $prog_abs,
                'cump_abs'  => $cump_abs,
                'prog_porc' => $prog_porc,
                'cump_porc' => $cump_porc,
                'tabla'     => $tabla
            ));
        } else {
            show_404();
        }
    }


    public function get_cuadro_evaluacion_trimestral($lista_evaluacion_poa, $titulo_ambito = '', $total_prog_anual = 0) {
        return '
        <div class="jarviswidget well" id="wid-id-3" data-widget-colorbutton="false" data-widget-editbutton="false" data-widget-togglebutton="false" data-widget-deletebutton="false" data-widget-fullscreenbutton="false" data-widget-custombutton="false" data-widget-sortable="false">
            <header><div id="cabecera" style="display: none">cabecera</div></header>
            <div>
                <h2 style="margin-top: 0; font-weight: bold; color: #1e3a8a;">Evaluación del Formulario N° 4 (Actividades) - ' . $titulo_ambito . '</h2>
                <ul id="myTab1" class="nav nav-tabs bordered">
                    <li class="active"><a href="#sA" data-toggle="tab"><b>(%) Cumplimiento POA</b></a></li>
                    <li><a href="#sC" data-toggle="tab"><b>Detalle de Cumplimiento</b></a></li>
                </ul>

                <div id="myTabContent1" class="tab-content padding-10">
                    <div class="tab-pane fade in active" id="sA">
                        <div class="row">
                            <!-- COLUMNA 1: ACUMULADO ABSOLUTO -->
                            <article class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                <div style="border: 1px solid #e2e8f0; border-radius: 5px; padding: 8px; background: #fff;">
                                    <div id="grafico_trimestral" style="width: 100%; height: 360px;"></div>
                                </div>
                                ' . $this->cuadro_eval_form4($lista_evaluacion_poa) . '
                            </article>

                            <!-- COLUMNA 2: PROPORCIÓN ANUAL (%) -->
                            <article class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                <div style="border: 1px solid #e2e8f0; border-radius: 5px; padding: 8px; background: #fff;">
                                    <div id="grafico_anual" style="width: 100%; height: 360px;"></div>
                                </div>
                                ' . $this->cuadro_eval_form4_anual($lista_evaluacion_poa, $total_prog_anual) . '
                            </article>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="sC">
                        <div class="row">Otros graficos</div>
                    </div>
                </div>
            </div>
        </div>';
    }

    public function cuadro_eval_form4_anual($lista_evaluacion, $total_prog_anual) {
        $cump_anual_actual = 0;
        foreach ($lista_evaluacion as $fila) {
            if ($fila['trm_id'] == $this->tmes && $total_prog_anual > 0) {
                $cump_anual_actual = round((floatval($fila['poa_cumplidos']) * 100) / $total_prog_anual, 2);
            }
        }

        $tabla = '
        <div style="margin-top: 12px; font-size: 11px; font-weight: bold; color: #1e3a8a; font-family: sans-serif;">
            <i class="fa fa-line-chart"></i> ' . $cump_anual_actual . '% CUMPLIMIENTO RESPECTO A LA GESTIÓN ' . $this->gestion . '
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" style="width: 100%; font-size: 11.5px; margin-top: 5px; font-family: sans-serif;">
                <thead>
                    <tr style="background: #475569; color: #ffffff; height: 32px;">
                        <th style="vertical-align: middle; width: 28%; text-align:left; padding-left: 10px;">AVANCE ANUAL</th>';
                        foreach ($lista_evaluacion as $fila) {
                            $tabla .= '<th style="vertical-align: middle; text-align:center;">' . strtoupper($fila['trimestre']) . '</th>';
                        }
        $tabla .= '
                    </tr>
                </thead>
                <tbody>
                    <tr><td style="padding: 6px; padding-left: 10px;"><strong>Total Programado</strong></td>';
                    foreach ($lista_evaluacion as $fila) {
                        $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                        $tabla .= '<td style="text-align: center; font-weight: bold; color: #0284c7; ' . $bg . '">' . $fila['poa_prog'] . '</td>';
                    }
        $tabla .= '</tr>
                    <tr><td style="padding: 6px; padding-left: 10px;"><strong>Actividades Cumplidas</strong></td>';
                    foreach ($lista_evaluacion as $fila) {
                        $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                        $tabla .= '<td style="text-align: center; font-weight: bold; color: #16a34a; ' . $bg . '">' . $fila['poa_cumplidos'] . '</td>';
                    }
        $tabla .= '</tr>
                    <tr style="background: #f8fafc;"><td style="padding: 6px; padding-left: 10px;"><strong>(%) Act. Programadas</strong></td>';
                    foreach ($lista_evaluacion as $fila) {
                        $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                        $pct_prog = ($total_prog_anual > 0) ? round((floatval($fila['poa_prog']) * 100) / $total_prog_anual, 2) : 0;
                        $tabla .= '<td style="text-align: center; font-weight: bold; color: #0284c7; ' . $bg . '">' . $pct_prog . '%</td>';
                    }
        $tabla .= '</tr>
                    <tr style="background: #f8fafc;"><td style="padding: 6px; padding-left: 10px;"><strong>(%) Act. Cumplidas</strong></td>';
                    foreach ($lista_evaluacion as $fila) {
                        $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                        $pct_cump = ($total_prog_anual > 0) ? round((floatval($fila['poa_cumplidos']) * 100) / $total_prog_anual, 2) : 0;
                        $tabla .= '<td style="text-align: center; font-weight: bold; color: #16a34a; ' . $bg . '">' . $pct_cump . '%</td>';
                    }
        $tabla .= '</tr>
                </tbody>
            </table>
        </div>';

        return $tabla;
    }




    // public function get_cuadro_evaluacion_form4(){
    //   if($this->input->is_ajax_request() && $this->input->post()){
    //     $post = $this->input->post();
    //     $dep_id=$this->security->xss_clean($post['dep_id']); // dep id
    //     $dist_id = $this->security->xss_clean($post['dist_id']); // dist id
    //     $tp_id = $this->security->xss_clean($post['tp_id']); // 4 Gasto Corriente
    //     $tabla='';

    //     if($dep_id==0){
    //       $lista_form4_trimestral = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Institucional(); /// Institucional
    //     }
    //     elseif($dist_id==0){
    //       $lista_form4_trimestral = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Regional($dep_id); /// Regional
    //     }
    //     elseif($dist_id!=0){
    //       $lista_form4_trimestral = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Distrital($dist_id); /// Distrital
    //     }

    //     $tabla.=$this->get_cuadro_evaluacion_trimestral($lista_form4_trimestral); 

    //     $result = array(
    //       'respuesta' => 'correcto',
    //       'tabla'=>$tabla,
    //     );

    //     echo json_encode($result);
    //   }else{
    //       show_404();
    //   }
    // }



    /// Detalle de Evaluacion POA formulario N° 4 Regional
  //   public function get_cuadro_evaluacion_trimestral($lista_evaluacion_poa){
  //     $tabla='';
  //     $tabla .= '
  //       <div class="jarviswidget well" id="wid-id-3" data-widget-colorbutton="false" data-widget-editbutton="false" data-widget-togglebutton="false" data-widget-deletebutton="false" data-widget-fullscreenbutton="false" data-widget-custombutton="false" data-widget-sortable="false">
  //           <header>
  //               <div id="cabecera" style="display: none">cabecera</div>
  //           </header>
  //           <div>
  //               <h2 style="margin-top: 0; font-weight: bold; color: #1e3a8a;">Evaluación del Formulario N° 4 (Actividades) - </h2>
  //               <ul id="myTab1" class="nav nav-tabs bordered">
  //                   <li class="active">
  //                       <a href="#sA" data-toggle="tab"><b>(%) Cumplimiento POA</b></a>
  //                   </li>
  //                   <li>
  //                       <a href="#sC" data-toggle="tab"><b>Detalle de Cumplimiento</b></a>
  //                   </li>
  //               </ul>

  //               <div id="myTabContent1" class="tab-content padding-10">
  //                   <div class="tab-pane fade in active" id="sA">
  //                     <div class="row">
  //                         <!-- COLUMNA 1: TRIMESTRAL -->
  //                         <article class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
  //                             <div style="border: 1px solid #e2e8f0; border-radius: 5px; padding: 8px; background: #fff;">
  //                                 <div id="grafico_trimestral" style="width: 100%; min-height: 550px;"></div>
  //                             </div>
  //                             '.$this->cuadro_eval_form4($lista_evaluacion_poa).'
  //                         </article>

  //                         <!-- COLUMNA 2: ANUAL / GESTIÓN -->
  //                         <article class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
  //                             <div style="border: 1px solid #e2e8f0; border-radius: 5px; padding: 8px; background: #fff;">
  //                                 <div id="grafico_anual" style="width: 100%; min-height: 550px;"></div>
  //                             </div>
  //                         </article>
  //                     </div>
  //                 </div>

                    
  //                   <div class="tab-pane fade" id="sC">
  //                       <div class="row">
  //                         Otros graficos
  //                       </div>
  //                   </div>
  //               </div>
  //           </div>
  //       </div>';

  //     return $tabla;
  //   }


    /// cuadro Evaluacion Trimestral
    public function cuadro_eval_form4($lista_evaluacion){
      $tabla='';
    
       $tabla = '
        <div class="table-responsive">
          <table class="table table-bordered table-striped" style="width: 100%; font-size: 11.5px; margin-top: 15px; font-family: sans-serif;">
              <thead>
                <tr style="background: #475569; color: #ffffff; height: 32px;">
                  <th style="vertical-align: middle; width: 22%; text-align:left; padding-left: 10px;">DETALLE DE EVALUACIÓN</th>';
                  // 🌟 CORRECTO: Generar los trimestres de forma HORIZONTAL como columnas de la cabecera
                  foreach ($lista_evaluacion as $fila) {
                      $tabla .= '<th style="vertical-align: middle; text-align:center;">' . strtoupper($fila['trimestre']) . '</th>';
                  }
                  
                $tabla .= '
                </tr>
              </thead>
            <tbody>';

            // Fila 1: Programados
            $tabla .= '<tr><td style="padding: 6px; padding-left: 10px;"><strong>Total Programado</strong></td>';
            foreach ($lista_evaluacion as $fila) {
                $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                $tabla .= '<td style="text-align: center; font-weight: bold; color: #0284c7; '.$bg.'">' . $fila['poa_prog'] . '</td>';
            }
            $tabla .= '</tr>';

            // Fila 2: Cumplidos
            $tabla .= '<tr><td style="padding: 6px; padding-left: 10px;"><strong>Actividades Cumplidas</strong></td>';
            foreach ($lista_evaluacion as $fila) {
                $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                $tabla .= '<td style="text-align: center; font-weight: bold; color: #16a34a; '.$bg.'">' . $fila['poa_cumplidos'] . '</td>';
            }
            $tabla .= '</tr>';

            // Fila 3: En Proceso
            $tabla .= '<tr><td style="padding: 6px; padding-left: 10px;"><strong>Actividades En Proceso</strong></td>';
            foreach ($lista_evaluacion as $fila) {
                $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                $tabla .= '<td style="text-align: center; font-weight: bold; color: #f59e0b; '.$bg.'">' . $fila['poa_proceso'] . '</td>';
            }
            $tabla .= '</tr>';

            // Fila 4: No Cumplidos
            $tabla .= '<tr><td style="padding: 6px; padding-left: 10px;"><strong>Actividades No Cumplidas</strong></td>';
            foreach ($lista_evaluacion as $fila) {
                $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                $tabla .= '<td style="text-align: center; font-weight: bold; color: #ef4444; '.$bg.'">' . $fila['poa_no_cumplidos'] . '</td>';
            }
            $tabla .= '</tr>';

            // Fila 5: Porcentaje Cumplimiento
            $tabla .= '<tr style="background: #f8fafc;"><td style="padding: 6px; padding-left: 10px;"><strong>(%) Cumplimiento</strong></td>';
            foreach ($lista_evaluacion as $fila) {
                $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                $tabla .= '<td style="text-align: center; font-weight: bold; color: #1e3a8a; '.$bg.'">' . $fila['porcentaje_cumplimiento'] . '%</td>';
            }
            $tabla .= '</tr>';

            // Fila 6: Porcentaje No Cumplimiento
            $tabla .= '<tr style="background: #f8fafc;"><td style="padding: 6px; padding-left: 10px;"><strong>(%) No Cumplimiento</strong></td>';
            foreach ($lista_evaluacion as $fila) {
                $bg = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4;' : '';
                $tabla .= '<td style="text-align: center; font-weight: bold; color: #475569; '.$bg.'">' . $fila['porcentaje_no_cumplimiento_total'] . '%</td>';
            }
            $tabla .= '</tr>';

            // Fila 7: calificacion
            $tabla .= '<tr style="background: #f1f5f9;">
                        <td style="padding: 6px; padding-left: 10px; vertical-align: middle;"></td>';
                        
                        foreach ($lista_evaluacion as $fila) {
                            // Resaltado de la columna del trimestre activo
                            $bg_columna = ($fila['trm_id'] == $this->tmes) ? 'background-color: #d3f5f4 !important;' : '';
                            
                            // Mapeo dinámico de colores hexadecimales basado en el alias de tu base de datos
                            $color_badge = '#64748b'; // Color gris por defecto (SIN RANGO)
                            
                            switch ($fila['color_semaforo']) {
                                case 'success':
                                    $color_badge = '#10b981'; // Verde (Óptimo)
                                    break;
                                case 'info':
                                    $color_badge = '#0284c7'; // Azul (Bueno)
                                    break;
                                case 'warning':
                                    $color_badge = '#f59e0b'; // Naranja/Amarillo (Regular)
                                    break;
                                case 'danger':
                                    $color_badge = '#ef4444'; // Rojo (Insatisfactorio)
                                    break;
                            }

                            $tabla .= '
                            <td style="text-align: center; vertical-align: middle; ' . $bg_columna . ' padding: 5px;">
                                <!-- 🌟 Insignia/Badge estilizada con el color exacto del semáforo -->
                                <span style="display: inline-block; padding: 4px 10px; background-color: ' . $color_badge . '; color: #ffffff; font-weight: bold; font-size: 10px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.15); width: 90%; text-transform: uppercase; white-space: normal; line-height: 1.2;">
                                    ' . $fila['parametro'] . '
                                </span>
                            </td>';
                        }
                    $tabla .= '</tr>';

        $tabla .= '
      </tbody>
    </table>

  </div>';

      return $tabla;
    }

























    // /*--- GET IFRAME EVALUACION INTITUCIONAL REGIONAL DISTRITAL 2021 ---*/
    // public function get_cuadro_evaluacion_institucional(){
    //   if($this->input->is_ajax_request() && $this->input->post()){
    //     $post = $this->input->post();
    //     $dep_id=$this->security->xss_clean($post['dep_id']); // dep id
    //     $dist_id = $this->security->xss_clean($post['dist_id']); // dist id
    //     $tp_id = $this->security->xss_clean($post['tp_id']); // tipo de operacion

    //     $tabla='<center><iframe id="ipdf" width="99%" height="1000px;" src="'.base_url().'index.php/rep_eval_poa/iframe_rep_evaluacionpoa/'.$dep_id.'/'.$dist_id.'/'.$tp_id.'"></iframe></center>';
    //     $result = array(
    //       'respuesta' => 'correcto',
    //       'tabla'=>$tabla,
    //     );

    //     echo json_encode($result);
    //   }else{
    //       show_404();
    //   }
    // }


    // //// IFRAME NACIONAL, REGIONAL DISTRITAL - EVAL POA 2021
    // public function iframe_evaluacion_poa($dep_id,$dist_id,$tp_id){

    //     $data['trimestre']=$this->trimestre;

    //      if($dep_id==0){ /// INSTITUCIONAL
        
    //      $data['tabla']=$this->evaluacionpoa->tabla_regresion_lineal_nacional(); /// Tabla para el grafico al trimestre
    //    $data['tabla_gestion']=$this->evaluacionpoa->tabla_regresion_lineal_nacional_total(); /// Tabla para el grafico Total Gestion
        
    //      $data['boton1']='CARGAR % CUMPLIMIENTO POR REGIONAL';
    //      $data['boton2']='CARGAR % CUMPLIMIENTO POR PROGRAMAS';

    //      $data['titulo']=
    //        '<h2><b>CONSOLIDADO INSTITUCIONAL - '.$data['trimestre'][0]['trm_descripcion'].' / '.$this->gestion.'</b></h2>';

    //      $data['cabecera_regresion']=$this->evaluacionpoa->cabecera_evaluacionpoa(2,'',1);
    //      $data['cabecera_pastel']=$this->evaluacionpoa->cabecera_evaluacionpoa(2,'',1);
    //      $data['cabecera_regresion_total']=$this->evaluacionpoa->cabecera_evaluacionpoa(2,'',3);
    //      $data['cabecera_eficacia']=$this->evaluacionpoa->cabecera_evaluacionpoa(2,'',4);
    //      $data['matriz_parametro_unidad']=$this->evaluacionpoa->matriz_eficacia_institucional();
    //      $tit='EVAL_'.$data['trimestre'][0]['trm_descripcion'].'_INSTITUCIONAL';

    //     }
    //     elseif($dep_id!=0 & $dist_id==0){ /// REGIONAL
    //       $data['departamento']=$this->model_proyecto->get_departamento($dep_id);

    //       $data['tabla']=$this->evaluacionpoa->tabla_regresion_lineal_regional($dep_id); /// Tabla para el grafico al trimestre
    //       $data['tabla_gestion']=$this->evaluacionpoa->tabla_regresion_lineal_regional_total($dep_id); /// Tabla para el grafico Total Gestion
          
    //       $data['boton1']='VER DETALLE DE CUMPLIMIENTO POR UNIDADES';
    //       $data['boton2']='CARGAR % CUMPLIMIENTO POR PROGRAMAS';
    //       $data['titulo']=
    //         '<h2><b>CONSOLIDADO REGIONAL '.strtoupper($data['departamento'][0]['dep_departamento']).' - '.$data['trimestre'][0]['trm_descripcion'].' / '.$this->gestion.'</b></h2>';

    //       $data['cabecera_regresion']=$this->evaluacionpoa->cabecera_evaluacionpoa(0,$data['departamento'],1);
    //       //$data['cabecera_pastel']=$this->evaluacionpoa->cabecera_evaluacionpoa(0,$data['departamento'],1);
    //       $data['cabecera_regresion_total']=$this->evaluacionpoa->cabecera_evaluacionpoa(0,$data['departamento'],3);
    //       $data['cabecera_eficacia']=$this->evaluacionpoa->cabecera_evaluacionpoa(0,$data['departamento'],4);
    //       $data['matriz_parametro_unidad']=$this->evaluacionpoa->matriz_eficacia_regional($dep_id); /// matriz de parametros
    //       $tit='EVAL_'.$data['trimestre'][0]['trm_descripcion'].'_'.strtoupper($data['departamento'][0]['dep_departamento']);

    //     }
    //     elseif ($dep_id!=0 & $dist_id!=0) { /// DISTRITAL
    //       $data['distrital']=$this->model_proyecto->dep_dist($dist_id);

    //       $data['tabla']=$this->evaluacionpoa->tabla_regresion_lineal_distrital($dist_id); /// Tabla para el grafico al trimestre
    //       $data['tabla_gestion']=$this->evaluacionpoa->tabla_regresion_lineal_distrital_total($dist_id); /// Tabla para el grafico Total Gestion
    //       $data['boton1']='VER DETALLE DE CUMPLIMIENTO POR UNIDADES';
    //       $data['boton2']='CARGAR % CUMPLIMIENTO POR PROGRAMAS';
    //       $data['titulo']=
    //         '<h2>'.strtoupper($data['distrital'][0]['dist_distrital']).' <b>- '.$data['trimestre'][0]['trm_descripcion'].' / '.$this->gestion.'</b></h2>';

    //       $data['cabecera_regresion']=$this->evaluacionpoa->cabecera_evaluacionpoa(1,$data['distrital'],1);
    //       $data['cabecera_pastel']=$this->evaluacionpoa->cabecera_evaluacionpoa(1,$data['distrital'],1);
    //       $data['cabecera_regresion_total']=$this->evaluacionpoa->cabecera_evaluacionpoa(1,$data['distrital'],3);
    //       $data['cabecera_eficacia']=$this->evaluacionpoa->cabecera_evaluacionpoa(1,$data['distrital'],4);
    //       $data['matriz_parametro_unidad']=$this->evaluacionpoa->matriz_eficacia_distrital($dist_id); /// matriz de parametros
    //       $tit='EVAL_'.$data['trimestre'][0]['trm_descripcion'].'_'.strtoupper($data['distrital'][0]['dist_distrital']);

    //     }

    //      $data['tabla_regresion']=$this->evaluacionpoa->tabla_acumulada_evaluacion_regional_distrital($data['tabla'],2,1); /// Tabla que muestra el acumulado por trimestres Regresion
    //      $data['tabla_regresion_impresion']=$this->evaluacionpoa->tabla_acumulada_evaluacion_regional_distrital($data['tabla'],2,0); /// Tabla que muestra el acumulado por trimestres Regresion
          
    //      $data['tabla_regresion_total']=$this->evaluacionpoa->tabla_acumulada_evaluacion_regional_distrital($data['tabla_gestion'],3,1); /// Tabla que muestra el acumulado Gestion 
    //      $data['tabla_regresion_total_impresion']=$this->evaluacionpoa->tabla_acumulada_evaluacion_regional_distrital($data['tabla_gestion'],3,0); /// Tabla que muestra el acumulado Gestion Impresion
          
    //      $data['tabla_pastel_todo']=$this->evaluacionpoa->tabla_acumulada_evaluacion_regional_distrital($data['tabla'],4,1); /// Tabla que muestra el acumulado por trimestres Pastel todo
    //      $data['tabla_pastel_todo_impresion']=$this->evaluacionpoa->tabla_acumulada_evaluacion_regional_distrital($data['tabla'],4,0); /// Tabla que muestra el acumulado por trimestres Pastel todo Impresion

    //      $data['boton_parametros_unidad']='
    //            <a href="javascript:abreVentana_eficiencia(\''.site_url("").'/rep_indicadores_unidad/'.$dep_id.'/'.$dist_id.'/'.$tp_id.'\');" class="btn btn-default" title="IMPRIMIR CUADRO DE PARAMETROS POR PROGRAMAS">
    //            <img src="'.base_url().'assets/Iconos/printer.png" WIDTH="25" HEIGHT="25"/></a>';

    //      $data['boton_parametros_prog']='
    //            <a href="javascript:abreVentana_eficiencia(\''.site_url("").'/rep_indicadores_programa/'.$dep_id.'/'.$dist_id.'/'.$tp_id.'\');" class="btn btn-default" title="IMPRIMIR CUADRO DE PARAMETROS POR PROGRAMAS">
    //            <img src="'.base_url().'assets/Iconos/printer.png" WIDTH="25" HEIGHT="25"/></a>';

    //      $data['base']='
    //      <input name="base" type="hidden" value="'.base_url().'">
    //      <input name="tabla2" type="hidden" value="'.$data['tabla'][2][$this->session->userData('trimestre')].'">
    //      <input name="tabla3" type="hidden" value="'.$data['tabla'][3][$this->session->userData('trimestre')].'">
    //      <input name="tabla4" type="hidden" value="'.$data['tabla'][4][$this->session->userData('trimestre')].'">
    //      <input name="tabla5" type="hidden" value="'.$data['tabla'][5][$this->session->userData('trimestre')].'">
    //      <input name="tabla6" type="hidden" value="'.$data['tabla'][6][$this->session->userData('trimestre')].'">
    //      <input name="tabla7" type="hidden" value="'.$data['tabla'][7][$this->session->userData('trimestre')].'">
    //      <input name="tabla8" type="hidden" value="'.$data['tabla'][8][$this->session->userData('trimestre')].'">

    //      <input name="tit" type="hidden" value="'.$tit.'">
    //      <input name="dep_id" type="hidden" value="'.$dep_id.'">
    //      <input name="dist_id" type="hidden" value="'.$dist_id.'">
    //      <input name="tp_id" type="hidden" value="'.$tp_id.'">';
    //      $data['calificacion']=$this->evaluacionpoa->calificacion_eficacia($data['tabla'][5][$this->tmes]); /// Parametros de Eficacia
    //      $data['parametro_eficacia']=$this->evaluacionpoa->parametros_eficacia($data['matriz_parametro_unidad'],1);
    //    $this->load->view('admin/reportes_cns/repevaluacion_institucional_poa/reporte_grafico_eval_consolidado_regional_distrital', $data);
    
    // }


    // /*-- GET CUADRO DE EFICIENCIA Y EFICACIA por UNIDAD NACIONA, REGIONAL, DISTRITAL --*/
    // public function get_unidades_eficiencia(){
    //   if($this->input->is_ajax_request() && $this->input->post()){
    //     $post = $this->input->post();
    //     $dep_id = $this->security->xss_clean($post['dep_id']); // dep id
    //     $dist_id = $this->security->xss_clean($post['dist_id']); // dist id
    //     $tp_id = $this->security->xss_clean($post['tp_id']); /// tipo id
        
    //     $matriz='No encontrado !!';
    //     $tabla='No encontrado !!';

    //     if($dep_id==0){ /// Institucional
    //      // $matriz=$this->evaluacionpoa->matriz_eficacia_institucional();
    //       $tabla=$this->evaluacionpoa->eficacia_regionales();
    //     }
    //     elseif($dep_id!=0 & $dist_id==0){ /// Regional
    //      // $matriz=$this->evaluacionpoa->matriz_eficacia_regional($dep_id); /// matriz de parametros
    //       $tabla=$this->evaluacionpoa->unidades_dist_reg(0,$dep_id,$tp_id); //// Lista de Unidades - Regional
    //     }
    //     elseif ($dep_id!=0 & $dist_id!=0) { /// Distrital
    //      // $matriz=$this->evaluacionpoa->matriz_eficacia_distrital($dist_id); /// matriz de parametros
    //       $tabla=$this->evaluacionpoa->unidades_dist_reg(1,$dist_id,$tp_id); //// Lista de Unidades - Distrital
    //     }

    //    // $parametro_eficacia=$this->evaluacionpoa->parametros_eficacia($matriz,1);

    //     $result = array(
    //       'respuesta' => 'correcto',
    //       'tabla'=>$tabla,
    //      // 'parametro_eficacia'=>$parametro_eficacia,
    //     );
          
    //     echo json_encode($result);
    //   }else{
    //       show_404();
    //   }
    // }

    /*------ NOMBRE MES -------*/
    // function mes_nombre(){
    //     $mes[1] = 'ENE.';
    //     $mes[2] = 'FEB.';
    //     $mes[3] = 'MAR.';
    //     $mes[4] = 'ABR.';
    //     $mes[5] = 'MAY.';
    //     $mes[6] = 'JUN.';
    //     $mes[7] = 'JUL.';
    //     $mes[8] = 'AGOS.';
    //     $mes[9] = 'SEPT.';
    //     $mes[10] = 'OCT.';
    //     $mes[11] = 'NOV.';
    //     $mes[12] = 'DIC.';
    //     return $mes;
    // }

    /*
    /*================================= GENERAR MENU ====================================*/
    function menu($mod){
      $enlaces=$this->menu_modelo->get_Modulos($mod);
      for($i=0;$i<count($enlaces);$i++) {
        $subenlaces[$enlaces[$i]['o_child']]=$this->menu_modelo->get_Enlaces($enlaces[$i]['o_child'], $this->session->userdata('user_name'));
      }

      $tabla ='';
      for($i=0;$i<count($enlaces);$i++){
          if(count($subenlaces[$enlaces[$i]['o_child']])>0){
              $tabla .='<li>';
                  $tabla .='<a href="#">';
                      $tabla .='<i class="'.$enlaces[$i]['o_image'].'"></i> <span class="menu-item-parent">'.$enlaces[$i]['o_titulo'].'</span></a>';    
                      $tabla .='<ul>';    
                          foreach ($subenlaces[$enlaces[$i]['o_child']] as $item) {
                          $tabla .='<li><a href="'.base_url($item['o_url']).'">'.$item['o_titulo'].'</a></li>';
                      }
                      $tabla .='</ul>';
              $tabla .='</li>';
          }
      }
      return $tabla;
    }
    /*--------------------------------------------------------------------------------*/
}