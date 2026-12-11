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
            //$this->load->model('reporte_eval/model_evalprograma'); /// Model Evaluacion Programas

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
           // $this->load->library('lib_repform4');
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
            <div class="well" id="lista_consolidado">
                <div class="jumbotron" style="margin-bottom: 0;">
                    <h1>Evaluaci&oacute;n Form. N° 4 - POA ' . $this->gestion . '</h1>
                    <p>
                        Reporte consolidado de evaluaci&oacute;n POA acumulado al <b>' . $desc_trm . '</b> de <b>' . $this->gestion . '</b> a nivel Institucional, Regional y Distrital.
                    </p>
                </div>
            </div>
        </section>';

        $data['listado'] = $tabla;
        $this->load->view('admin/reportes_cns/repevaluacion_form4/rep_menu', $data);


       

                // $consolidado_form4                          = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Institucional();
                // $listado_cumplimiento_unidades_form4        = $this->model_evaluacionpoa->lista_consolidado_evaluacion_lista_trimestral_Institucional($this->tmes);
                // $cuadro_listado_cumplimiento_unidades_form4 = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_lista_trimestral_Institucional($this->tmes);

                // $listado_cumplimiento_programas             = $this->model_evaluacionpoa->lista_consolidado_evaluacion_programas_trimestral_Institucional($this->tmes);
                // $cuadro_listado_cumplimiento_programas      = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_programas_trimestral_Institucional($this->tmes);

                // $titulo_ambito     = 'INSTITUCIONAL C.N.S.';
                // $tit_graf_pastel = 'CUMPLIMIENTO POR DISTRITAL';
        
                // $consolidado_form4                          = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Regional(1);
                // $listado_cumplimiento_unidades_form4        = $this->model_evaluacionpoa->lista_consolidado_evaluacion_lista_trimestral_Regional(1 ,$this->tmes);
                // $cuadro_listado_cumplimiento_unidades_form4 = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_lista_trimestral_Regional(1 ,$this->tmes);
                
                // $listado_cumplimiento_programas             = $this->model_evaluacionpoa->lista_consolidado_evaluacion_programas_trimestral_Regional(1, $this->tmes);
                // $cuadro_listado_cumplimiento_programas      = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_programas_trimestral_Regional(1, $this->tmes);
                
                // $reg           = $this->model_proyecto->get_departamento(1);
                // $titulo_ambito = !empty($reg) ? 'REGIONAL ' . strtoupper($reg[0]['dep_departamento']) : 'REGIONAL';
                // $tit_graf_pastel = 'CUMPLIMIENTO POR UNIDAD ORGANIZACIONAL';
         
                // $consolidado_form4                          = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Distrital(1);
                // $listado_cumplimiento_unidades_form4        = $this->model_evaluacionpoa->lista_consolidado_evaluacion_lista_trimestral_Distrital(1, $this->tmes);
                // $cuadro_listado_cumplimiento_unidades_form4 = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_lista_trimestral_Distrital(1, $this->tmes);
                
                // $listado_cumplimiento_programas             = $this->model_evaluacionpoa->lista_consolidado_evaluacion_programas_trimestral_Distrital(1, $this->tmes);
                // $cuadro_listado_cumplimiento_programas      = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_programas_trimestral_Distrital(1, $this->tmes);

                // $dist          = $this->model_proyecto->dep_dist(1);
                // $titulo_ambito = !empty($dist) ? strtoupper($dist[0]['dist_distrital']) : 'DISTRITAL';
                // $tit_graf_pastel = 'CUMPLIMIENTO POR UNIDAD ORGANIZACIONAL';
         
    }


    /// Detalle de Evaluacion POA formulario N° 4 Institucional/Regional/distrital
    public function get_cuadro_evaluacion_form4() {
        if ($this->input->is_ajax_request() && $this->input->post()) {
            $post      = $this->input->post();
            $dep_id    = intval($this->security->xss_clean($post['dep_id']));
            $dist_id   = intval($this->security->xss_clean($post['dist_id']));
            $tp_id     = intval($this->security->xss_clean($post['tp_id']));
            $trimestre = $this->model_evaluacion->trimestre();
            $desc_trm  = !empty($trimestre) ? $trimestre[0]['trm_descripcion'] : 'TRIMESTRE';

            // Inicializar variables por defecto para evitar errores en nivel Institucional ($dep_id == 0)
            $listado_cumplimiento_unidades_form4        = array();
            $cuadro_listado_cumplimiento_unidades_form4 = array();
            $listado_cumplimiento_programas             = array();
            $cuadro_listado_cumplimiento_programas      = array();

            if ($dep_id == 0) { /// Institucional
                $consolidado_form4                          = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Institucional();
                $listado_cumplimiento_unidades_form4        = $this->model_evaluacionpoa->lista_consolidado_evaluacion_lista_trimestral_Institucional($this->tmes);
                $cuadro_listado_cumplimiento_unidades_form4 = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_lista_trimestral_Institucional($this->tmes);

                $listado_cumplimiento_programas             = $this->model_evaluacionpoa->lista_consolidado_evaluacion_programas_trimestral_Institucional($this->tmes);
                $cuadro_listado_cumplimiento_programas      = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_programas_trimestral_Institucional($this->tmes);

                $titulo_ambito     = 'INSTITUCIONAL C.N.S.';
                $tit_graf_pastel = 'CUMPLIMIENTO POR DISTRITAL';
            } elseif ($dist_id == 0) {
                $consolidado_form4                          = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Regional($dep_id);
                $listado_cumplimiento_unidades_form4        = $this->model_evaluacionpoa->lista_consolidado_evaluacion_lista_trimestral_Regional($dep_id, $this->tmes);
                $cuadro_listado_cumplimiento_unidades_form4 = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_lista_trimestral_Regional($dep_id, $this->tmes);
                
                $listado_cumplimiento_programas             = $this->model_evaluacionpoa->lista_consolidado_evaluacion_programas_trimestral_Regional($dep_id, $this->tmes);
                $cuadro_listado_cumplimiento_programas      = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_programas_trimestral_Regional($dep_id, $this->tmes);
                
                $reg           = $this->model_proyecto->get_departamento($dep_id);
                $titulo_ambito = !empty($reg) ? 'REGIONAL ' . strtoupper($reg[0]['dep_departamento']) : 'REGIONAL';
                $tit_graf_pastel = 'CUMPLIMIENTO POR UNIDAD ORGANIZACIONAL';
            } else {
                $consolidado_form4                          = $this->model_evaluacionpoa->lista_consolidado_evaluacion_trimestral_Distrital($dist_id);
                $listado_cumplimiento_unidades_form4        = $this->model_evaluacionpoa->lista_consolidado_evaluacion_lista_trimestral_Distrital($dist_id, $this->tmes);
                $cuadro_listado_cumplimiento_unidades_form4 = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_lista_trimestral_Distrital($dist_id, $this->tmes);
                
                $listado_cumplimiento_programas             = $this->model_evaluacionpoa->lista_consolidado_evaluacion_programas_trimestral_Distrital($dist_id, $this->tmes);
                $cuadro_listado_cumplimiento_programas      = $this->model_evaluacionpoa->cuadro_consolidado_evaluacion_programas_trimestral_Distrital($dist_id, $this->tmes);

                $dist          = $this->model_proyecto->dep_dist($dist_id);
                $titulo_ambito = !empty($dist) ? strtoupper($dist[0]['dist_distrital']) : 'DISTRITAL';
                $tit_graf_pastel = 'CUMPLIMIENTO POR UNIDAD ORGANIZACIONAL';
            }

            // 1. Obtener el total programado anual (poa_prog del trm_id = 4) como base 100%
            $total_prog_anual = 0;
            foreach ($consolidado_form4 as $fila) {
                if (intval($fila['trm_id']) == 4) {
                    $total_prog_anual = floatval($fila['poa_prog']);
                    break;
                }
            }

            // 2. Preparar arreglos para Highcharts y capturar calificación del trimestre activo ($this->tmes)
            $prog_abs  = array(0);
            $cump_abs  = array(0);
            $prog_porc = array(0);
            $cump_porc = array(0);

            $calificacion_trimestral = '';
            $porc_trm_actual         = 0;
            $parametro_trm_actual    = 'SIN RANGO';
            $color_badge_actual      = '#64748b';

            foreach ($consolidado_form4 as $fila) {
                $prog = floatval($fila['poa_prog']);
                $cump = floatval($fila['poa_cumplidos']);

                $prog_abs[]  = $prog;
                $cump_abs[]  = $cump;
                $prog_porc[] = ($total_prog_anual > 0) ? round(($prog * 100) / $total_prog_anual, 2) : 0;
                $cump_porc[] = ($total_prog_anual > 0) ? round(($cump * 100) / $total_prog_anual, 2) : 0;

                if (intval($fila['trm_id']) == intval($this->tmes)) {
                    $porc_trm_actual      = floatval($fila['porcentaje_cumplimiento']);
                    $parametro_trm_actual = $fila['parametro'];

                    switch ($fila['color_semaforo']) {
                        case 'success': $color_badge_actual = '#10b981'; break;
                        case 'info':    $color_badge_actual = '#0284c7'; break;
                        case 'warning': $color_badge_actual = '#f59e0b'; break;
                        case 'danger':  $color_badge_actual = '#ef4444'; break;
                        default:        $color_badge_actual = '#64748b'; break;
                    }

                    $calificacion_trimestral = '
                    <div id="banner_calificacion_form4" class="text-center" style="padding: 10px 15px; border-radius: 5px; color: #ffffff; margin-bottom: 15px; background-color: ' . $color_badge_actual . '; box-shadow: 0 2px 4px rgba(0,0,0,0.12);">
                        <div style="font-size: 28px; font-weight: bold; line-height: 1.1;">' . $porc_trm_actual . '%</div>
                        <div style="font-size: 11px; font-weight: bold; letter-spacing: 1px; margin-top: 3px; text-transform: uppercase;">
                            CALIFICACIÓN AL ' . strtoupper($desc_trm) . ' : ' . $parametro_trm_actual . '
                        </div>
                    </div>';
                }
            }

            // 3. Armar vista pasando todos los parámetros con el nombre corregido
            $tabla = $this->get_cuadro_evaluacion_trimestral($dep_id,
                $consolidado_form4, 
                $titulo_ambito, 
                $total_prog_anual, 
                $calificacion_trimestral,
                $listado_cumplimiento_unidades_form4,
                $listado_cumplimiento_programas,
                $cuadro_listado_cumplimiento_unidades_form4,
                $cuadro_listado_cumplimiento_programas
            );

            // 4. Extraer datos planos de la primera fila para alimentar los gráficos de Pastel en JS
            $pastel_proyectos = !empty($cuadro_listado_cumplimiento_unidades_form4) ? $cuadro_listado_cumplimiento_unidades_form4[0] : null;
            $pastel_programas = !empty($cuadro_listado_cumplimiento_programas) ? $cuadro_listado_cumplimiento_programas[0] : null;

            echo json_encode(array(
                'respuesta'        => 'correcto',
                'gestion'          => $this->gestion,
                'trimestre'        => $desc_trm,
                'calificacion'     => $calificacion_trimestral,
                'prog_abs'         => $prog_abs,
                'cump_abs'         => $cump_abs,
                'prog_porc'        => $prog_porc,
                'cump_porc'        => $cump_porc,
                'tit_graf_pastel' => $tit_graf_pastel,
                'pastel_proyectos' => $pastel_proyectos,
                'pastel_programas' => $pastel_programas,
                'tabla'            => $tabla
            ));
        } else {
            show_404();
        }
    }



    //// Genera Cuadro de Evaluacion Graficos de Regresion Lineal Trimestral y Anual
   public function get_cuadro_evaluacion_trimestral($dep_id,$lista_evaluacion_poa, $titulo_ambito = '', $total_prog_anual = 0, $calificacion_trimestral = '', $listado_cumplimiento_unidades_form4 = array(), $listado_cumplimiento_programa = array(), $cuadro_listado_cumplimiento_unidades_form4 = array(), $cuadro_listado_cumplimiento_programas = array()) {
        return '
        <div class="jarviswidget well" id="wid-id-3" data-widget-colorbutton="false" data-widget-editbutton="false" data-widget-togglebutton="false" data-widget-deletebutton="false" data-widget-fullscreenbutton="false" data-widget-custombutton="false" data-widget-sortable="false">
            <header><div id="cabecera" style="display: none">cabecera</div></header>
            <div>
                <h2 style="margin-top: 0; font-weight: bold; color: #1e3a8a;">Evaluación del Formulario N° 4 (Actividades) - ' . $titulo_ambito . '</h2>
                <ul id="myTab1" class="nav nav-tabs bordered">
                    <li class="active"><a href="#sA" data-toggle="tab"><b>(%) Cumplimiento POA</b></a></li>
                    <li><a href="#sC" data-toggle="tab"><b>Cump. POA x Unidades</b></a></li>
                    <li><a href="#sB" data-toggle="tab"><b>Cump. POA x Programas</b></a></li>
                </ul>

                <div id="myTabContent1" class="tab-content padding-10">
                    ' . $calificacion_trimestral . '

                    <!-- PESTAÑA 1 (#sA): ÁREA ACUMULADO Y ANUAL -->
                    <div class="tab-pane fade in active" id="sA">
                        <div class="row">
                            <article class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                <div style="text-align: right; margin-bottom: 6px;">
                                    <button type="button" class="btn btn-info btn-sm" onclick="imprimirGraficoYTablaForm4(\'grafico_trimestral\', \'contenedor_tabla_trm\', \'Acumulado_Actividades\');" style="background-color: #0284c7; border: none; font-weight: bold; padding: 6px 12px;">
                                        <i class="fa fa-print"></i> EXPORTAR GRÁF. ACUMULADO PDF
                                    </button>
                                </div>
                                <div style="border: 1px solid #e2e8f0; border-radius: 5px; padding: 8px; background: #fff;">
                                    <div id="grafico_trimestral" style="width: 100%; height: 400px;"></div>
                                </div>
                                <div id="contenedor_tabla_trm">
                                    ' . $this->cuadro_eval_form4_trimestral($lista_evaluacion_poa) . '
                                </div>
                            </article>

                            <article class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                <div style="text-align: right; margin-bottom: 6px;">
                                    <button type="button" class="btn btn-success btn-sm" onclick="imprimirGraficoYTablaForm4(\'grafico_anual\', \'contenedor_tabla_anual\', \'Proporcion_Anual\');" style="background-color: #1c7368; border: none; font-weight: bold; padding: 6px 12px;">
                                        <i class="fa fa-print"></i> EXPORTAR GRÁF. ANUAL (%) PDF
                                    </button>
                                </div>
                                <div style="border: 1px solid #e2e8f0; border-radius: 5px; padding: 8px; background: #fff;">
                                    <div id="grafico_anual" style="width: 100%; height: 400px;"></div>
                                </div>
                                <div id="contenedor_tabla_anual">
                                    ' . $this->cuadro_eval_form4_anual($lista_evaluacion_poa, $total_prog_anual) . '
                                </div>
                            </article>
                        </div>
                    </div>

                    <!-- PESTAÑA 2 (#sC): PASTEL POR UNIDADES ORGANIZACIONALES -->
                    <div class="tab-pane fade" id="sC">
                        <div class="row">
                            <article class="col-xs-12 col-sm-12 col-md-5 col-lg-5">
                                <div style="text-align: right; margin-bottom: 6px;">
                                    <button type="button" class="btn btn-info btn-sm" onclick="imprimirGraficoYTablaForm4(\'grafico_pastel_unidades\', \'contenedor_tabla_pastel_unidades\', \'Cump_Unidades\');" style="background-color: #0284c7; border: none; font-weight: bold; padding: 6px 12px;">
                                        <i class="fa fa-print"></i> EXPORTAR GRÁFICO PDF
                                    </button>
                                </div>
                                <div style="border: 1px solid #e2e8f0; border-radius: 5px; padding: 8px; background: #fff;">
                                    <div id="grafico_pastel_unidades" style="width: 100%; height: 380px;"></div>
                                    <div id="contenedor_tabla_pastel_unidades" style="margin-top: 10px;">
                                        <div style="font-size: 11px; font-weight: bold; color: #1e3a8a; margin-bottom: 4px;">CUADRO TOTAL PARAMETROS:</div>
                                        ' . $this->cuadro_evaluacion_listado_unidades_programas_dependientes($dep_id,$cuadro_listado_cumplimiento_unidades_form4) . '
                                    </div>
                                </div>
                            </article>

                            <article class="col-xs-12 col-sm-12 col-md-7 col-lg-7">
                                ' . $this->evaluacion_listado_unidades_dependientes($dep_id,$listado_cumplimiento_unidades_form4) . '
                            </article>
                        </div>
                    </div>

                    <!-- PESTAÑA 3 (#sB): PASTEL POR PROGRAMAS -->
                    <div class="tab-pane fade" id="sB">
                        <div class="row">
                            <article class="col-xs-12 col-sm-12 col-md-5 col-lg-5">
                                <div style="text-align: right; margin-bottom: 6px;">
                                    <button type="button" class="btn btn-success btn-sm" onclick="imprimirGraficoYTablaForm4(\'grafico_pastel_programas\', \'contenedor_tabla_pastel_programas\', \'Cump_Programas\');" style="background-color: #1c7368; border: none; font-weight: bold; padding: 6px 12px;">
                                        <i class="fa fa-print"></i> EXPORTAR GRÁFICO PDF
                                    </button>
                                </div>
                                <div style="border: 1px solid #e2e8f0; border-radius: 5px; padding: 8px; background: #fff;">
                                    <div id="grafico_pastel_programas" style="width: 100%; height: 380px;"></div>
                                    <div id="contenedor_tabla_pastel_programas" style="margin-top: 10px;">
                                        <div style="font-size: 11px; font-weight: bold; color: #1e3a8a; margin-bottom: 4px;">CUADRO TOTAL POR APERTURA PROGRAMÁTICA :</div>
                                        ' . $this->cuadro_evaluacion_listado_unidades_programas_dependientes($dep_id,$cuadro_listado_cumplimiento_programas) . '
                                    </div>
                                </div>
                            </article>

                            <article class="col-xs-12 col-sm-12 col-md-7 col-lg-7">
                                ' . $this->evaluacion_listado_programas_dependientes($dep_id,$listado_cumplimiento_programa) . '
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </div>';
    }




    //// Segunda Pestaña Listado de ]Unidades Evaluacion POA Regionales/Distritales
    public function evaluacion_listado_unidades_dependientes($dep_id,$lista_unidades) {
        /// dep_id=0 institucional
        $tabla='';
        $tabla .= '
                <div class="table-responsive" style="margin-top: 15px;">
                    <b>DETALLE : </b>
                    <table class="table table-bordered table-hover" style="width: 100%; font-size: 11px; font-family: \'Segoe UI\', Arial, sans-serif; border-collapse: collapse; background-color: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                        <thead>
                            <tr style=" height: 36px; text-transform: uppercase; font-size: 10px; letter-spacing: 0.3px;">
                                <th style="vertical-align: middle; width: 3%; text-align: center;">#</th>';
                                if($dep_id==0){
                                    $tabla.='
                                    <th style="vertical-align: middle; width: 11%; text-align: center;">DISTRITAL</th>';
                                }
                                else{
                                    $tabla.='
                                    <th style="vertical-align: middle; width: 11%; text-align: center;">PROGRAMA</th>
                                    <th style="vertical-align: middle; width: 31%; text-align: center;">GASTO CORRIENTE / PROYECTO</th>';
                                }
                                $tabla.='
                                
                                <th style="vertical-align: middle; width: 7%; text-align: center;">NRO. ACT.</th>
                                <th style="vertical-align: middle; width: 7%; text-align: center;">NRO. CUMP.</th>
                                <th style="vertical-align: middle; width: 7%; text-align: center;">NRO. PROC.</th>
                                <th style="vertical-align: middle; width: 8%; text-align: center;">NRO. NO CUMP.</th>
                                <th style="vertical-align: middle; width: 7%; text-align: center;">(%) CUMP.</th>
                                <th style="vertical-align: middle; width: 7%; text-align: center;">(%) NO CUMP.</th>
                                <th style="vertical-align: middle; width: 12%; text-align: center;">PARÁMETRO</th>
                            </tr>
                        </thead>
                        <tbody>';

                $nro = 0;
                $nro_act = 0; $nro_cump = 0; $nro_proc = 0; $nro_no_cump = 0;

                if (!empty($lista_unidades)) {
                    foreach ($lista_unidades as $fila) {
                        $nro++;
                        $prog    = intval($fila['poa_prog']);
                        $cump    = intval($fila['poa_cumplidos']);
                        $proc    = intval($fila['poa_proceso']);
                        $no_cump = intval($fila['poa_no_cumplidos']);

                        $nro_act     += $prog;
                        $nro_cump    += $cump;
                        $nro_proc    += $proc;
                        $nro_no_cump += $no_cump;

                        $bg_fila = ($nro % 2 == 0) ? '#f8fafc' : '#ffffff';

                        // Mapeo de color de badge según semáforo
                        switch ($fila['color_semaforo']) {
                            case 'success': $color_badge = '#10b981'; break;
                            case 'info':    $color_badge = '#0284c7'; break;
                            case 'warning': $color_badge = '#f59e0b'; break;
                            case 'danger':  $color_badge = '#ef4444'; break;
                            default:        $color_badge = '#64748b'; break;
                        }

                        $tabla .= '
                            <tr style="background-color: ' . $bg_fila . ';">
                                <td style="text-align: center; vertical-align: middle; color: #64748b; font-weight: bold;">' . $nro . '</td>';
                                if($dep_id==0){
                                    $tabla.='
                                    <td style="text-align: left; vertical-align: middle; font-weight: bold; color: #1e3a8a; white-space: nowrap;">' . htmlspecialchars($fila['distrital']) . '</td>';
                                }
                                else{
                                    $tabla.='
                                    <td style="text-align: center; vertical-align: middle; font-weight: bold; color: #1e3a8a; white-space: nowrap;">' . htmlspecialchars($fila['codigo_aper']) . '</td>
                                    <td style="vertical-align: middle; padding: 6px 10px; color: #1e293b;"><b>' . htmlspecialchars($fila['tipo']) . '</b> ' . htmlspecialchars($fila['proy_nombre']) . ' ' . htmlspecialchars($fila['abrev']) . '</td>';
                                }
                                $tabla.='
                                <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #0284c7; padding-right: 8px;">' . number_format($prog) . '</td>
                                <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #16a34a; padding-right: 8px;">' . number_format($cump) . '</td>
                                <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #d97706; padding-right: 8px;">' . number_format($proc) . '</td>
                                <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #dc2626; padding-right: 8px;">' . number_format($no_cump) . '</td>
                                <td style="text-align: right; vertical-align: middle; font-weight: bold; background-color: #f0f9ff; color: #0369a1; padding-right: 8px;">' . number_format($fila['porcentaje_cumplimiento'], 2) . '%</td>
                                <td style="text-align: right; vertical-align: middle; font-weight: bold; background-color: #fef2f2; color: #b91c1c; padding-right: 8px;">' . number_format($fila['porcentaje_no_cumplimiento_total'], 2) . '%</td>
                                <td style="text-align: center; vertical-align: middle; padding: 5px;">
                                    <span style="display: inline-block; padding: 4px 6px; background-color: ' . $color_badge . '; color: #ffffff; font-weight: bold; font-size: 9px; border-radius: 4px; width: 96%; text-transform: uppercase; line-height: 1.2;">
                                        ' . $fila['parametro'] . '
                                    </span>
                                </td>
                            </tr>';
                    }
                } else {
                    $tabla .= '<tr><td colspan="10" style="text-align: center; padding: 15px; color: #64748b;">No se encontraron unidades registradas para este periodo.</td></tr>';
                }

                // Cálculo consolidado para la fila TOTAL (tfoot)
                $total_porc_cump    = ($nro_act > 0) ? round(($nro_cump * 100) / $nro_act, 2) : 0;
                $total_porc_no_cump = ($nro_act > 0) ? round((($nro_proc + $nro_no_cump) * 100) / $nro_act, 2) : 0;

                if ($nro_act == 0) {
                    $tot_param = 'SIN PROGRAMACIÓN (0%)'; $tot_color = '#ef4444';
                } elseif ($total_porc_cump == 0) {
                    $tot_param = 'PENDIENTE (0%)'; $tot_color = '#ef4444';
                } elseif ($total_porc_cump <= 50) {
                    $tot_param = 'INSATISFACTORIO (0% - 50%)'; $tot_color = '#ef4444';
                } elseif ($total_porc_cump <= 75) {
                    $tot_param = 'REGULAR (51% - 75%)'; $tot_color = '#f59e0b';
                } elseif ($total_porc_cump < 100) {
                    $tot_param = 'BUENO (76% - 99%)'; $tot_color = '#0284c7';
                } else {
                    $tot_param = 'ÓPTIMO (100%)'; $tot_color = '#10b981';
                }

                $tabla .= '
                        </tbody>
                        <tfoot>
                            <tr style="background-color: #e2e8f0; border-top: 2px solid #1e3a8a; font-weight: bold; color: #0f172a;">';
                            if($dep_id==0){
                                $tabla.='<td colspan="2" style="text-align: right; padding: 8px 12px; font-size: 11px;">TOTAL CONSOLIDADO:</td>';
                            }
                            else{
                                $tabla.='<td colspan="3" style="text-align: right; padding: 8px 12px; font-size: 11px;">TOTAL CONSOLIDADO:</td>';
                            }
                            $tabla.='
                                
                                <td style="text-align: right; padding-right: 8px; color: #0284c7;">' . number_format($nro_act) . '</td>
                                <td style="text-align: right; padding-right: 8px; color: #16a34a;">' . number_format($nro_cump) . '</td>
                                <td style="text-align: right; padding-right: 8px; color: #d97706;">' . number_format($nro_proc) . '</td>
                                <td style="text-align: right; padding-right: 8px; color: #dc2626;">' . number_format($nro_no_cump) . '</td>
                                <td style="text-align: right; padding-right: 8px; background-color: #dbeafe; color: #1e3a8a;">' . number_format($total_porc_cump, 2) . '%</td>
                                <td style="text-align: right; padding-right: 8px; background-color: #fee2e2; color: #991b1b;">' . number_format($total_porc_no_cump, 2) . '%</td>
                                <td style="text-align: center; padding: 5px;">
                                    <span style="display: inline-block; padding: 4px 6px; background-color: ' . $tot_color . '; color: #ffffff; font-weight: bold; font-size: 9px; border-radius: 4px; width: 96%; text-transform: uppercase;">
                                        ' . $tot_param . '
                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>';

        return $tabla;
    }





    //// Segunda Pestaña Listado de Programas Evaluacion POA 
    public function evaluacion_listado_programas_dependientes($dep_id,$lista_programas) {
        /// dep_id=0 Insitucional
        $tabla='';
        $tabla .= '
            <div class="table-responsive" style="margin-top: 15px;">
                <b>DETALLE POR APERTURA PROGRAMÁTICA : </b>
                <table class="table table-bordered table-hover" style="width: 100%; font-size: 11px; font-family: \'Segoe UI\', Arial, sans-serif; border-collapse: collapse; background-color: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                    <thead>
                        <tr style=" height: 36px; text-transform: uppercase; font-size: 10px; letter-spacing: 0.3px;">
                            <th style="vertical-align: middle; width: 4%; text-align: center; ">#</th>
                            <th style="vertical-align: middle; width: 22%; text-align: center; ">CATEGORÍA PROGRAMÁTICA</th>
                            <th style="vertical-align: middle; width: 9%; text-align: center; ">NRO. ACT.</th>
                            <th style="vertical-align: middle; width: 9%; text-align: center; ">NRO. CUMP.</th>
                            <th style="vertical-align: middle; width: 9%; text-align: center; ">NRO. PROC.</th>
                            <th style="vertical-align: middle; width: 10%; text-align: center; ">NRO. NO CUMP.</th>
                            <th style="vertical-align: middle; width: 9%; text-align: center; ">(%) CUMP.</th>
                            <th style="vertical-align: middle; width: 10%; text-align: center; ">(%) NO CUMP.</th>
                            <th style="vertical-align: middle; width: 18%; text-align: center; ">PARÁMETRO</th>
                        </tr>
                    </thead>
                    <tbody>';

            $nro = 0;
            $nro_act = 0; $nro_cump = 0; $nro_proc = 0; $nro_no_cump = 0;

            if (!empty($lista_programas)) {
                foreach ($lista_programas as $fila) {
                    $nro++;
                    $prog    = intval($fila['poa_prog']);
                    $cump    = intval($fila['poa_cumplidos']);
                    $proc    = intval($fila['poa_proceso']);
                    $no_cump = intval($fila['poa_no_cumplidos']);

                    $nro_act     += $prog;
                    $nro_cump    += $cump;
                    $nro_proc    += $proc;
                    $nro_no_cump += $no_cump;

                    $bg_fila = ($nro % 2 == 0) ? '#f8fafc' : '#ffffff';

                    // Mapeo de color de badge según semáforo
                    switch ($fila['color_semaforo']) {
                        case 'success': $color_badge = '#10b981'; break;
                        case 'info':    $color_badge = '#0284c7'; break;
                        case 'warning': $color_badge = '#f59e0b'; break;
                        case 'danger':  $color_badge = '#ef4444'; break;
                        default:        $color_badge = '#64748b'; break;
                    }

                    // Si la consulta trae descripción del programa (ej. aper_descripcion), la muestra al lado
                    $desc_prog = !empty($fila['aper_descripcion']) ? ' - ' . htmlspecialchars($fila['aper_descripcion']) : '';

                    $tabla .= '
                        <tr style="background-color: ' . $bg_fila . ';">
                            <td style="text-align: center; vertical-align: middle; color: #64748b; font-weight: bold;">' . $nro . '</td>
                            <td style="text-align: center; vertical-align: middle; font-weight: bold; color: #1e3a8a; padding: 6px 8px;">' . htmlspecialchars($fila['aper_programa']) . ' 0000 000' . $desc_prog . '</td>
                            <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #0284c7; padding-right: 10px;">' . number_format($prog) . '</td>
                            <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #16a34a; padding-right: 10px;">' . number_format($cump) . '</td>
                            <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #d97706; padding-right: 10px;">' . number_format($proc) . '</td>
                            <td style="text-align: right; vertical-align: middle; font-weight: bold; color: #dc2626; padding-right: 10px;">' . number_format($no_cump) . '</td>
                            <td style="text-align: right; vertical-align: middle; font-weight: bold; background-color: #f0f9ff; color: #0369a1; padding-right: 10px;">' . number_format($fila['porcentaje_cumplimiento'], 2) . '%</td>
                            <td style="text-align: right; vertical-align: middle; font-weight: bold; background-color: #fef2f2; color: #b91c1c; padding-right: 10px;">' . number_format($fila['porcentaje_no_cumplimiento_total'], 2) . '%</td>
                            <td style="text-align: center; vertical-align: middle; padding: 5px;">
                                <span style="display: inline-block; padding: 4px 8px; background-color: ' . $color_badge . '; color: #ffffff; font-weight: bold; font-size: 9px; border-radius: 4px; width: 94%; text-transform: uppercase; line-height: 1.2;">
                                    ' . $fila['parametro'] . '
                                </span>
                            </td>
                        </tr>';
                }
            } else {
                $tabla .= '<tr><td colspan="9" style="text-align: center; padding: 15px; color: #64748b;">No se encontraron programas registrados para este periodo.</td></tr>';
            }

            // Cálculo consolidado para la fila TOTAL (tfoot)
            $total_porc_cump    = ($nro_act > 0) ? round(($nro_cump * 100) / $nro_act, 2) : 0;
            $total_porc_no_cump = ($nro_act > 0) ? round((($nro_proc + $nro_no_cump) * 100) / $nro_act, 2) : 0;

            if ($nro_act == 0) {
                $tot_param = 'SIN PROGRAMACIÓN (0%)'; $tot_color = '#ef4444';
            } elseif ($total_porc_cump == 0) {
                $tot_param = 'PENDIENTE (0%)'; $tot_color = '#ef4444';
            } elseif ($total_porc_cump <= 50) {
                $tot_param = 'INSATISFACTORIO (0% - 50%)'; $tot_color = '#ef4444';
            } elseif ($total_porc_cump <= 75) {
                $tot_param = 'REGULAR (51% - 75%)'; $tot_color = '#f59e0b';
            } elseif ($total_porc_cump < 100) {
                $tot_param = 'BUENO (76% - 99%)'; $tot_color = '#0284c7';
            } else {
                $tot_param = 'ÓPTIMO (100%)'; $tot_color = '#10b981';
            }

            $tabla .= '
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #e2e8f0; border-top: 2px solid #1e3a8a; font-weight: bold; color: #0f172a;">
                            <td colspan="2" style="text-align: right; padding: 8px 12px; font-size: 11px;">TOTAL CONSOLIDADO:</td>
                            <td style="text-align: right; padding-right: 10px; color: #0284c7;">' . number_format($nro_act) . '</td>
                            <td style="text-align: right; padding-right: 10px; color: #16a34a;">' . number_format($nro_cump) . '</td>
                            <td style="text-align: right; padding-right: 10px; color: #d97706;">' . number_format($nro_proc) . '</td>
                            <td style="text-align: right; padding-right: 10px; color: #dc2626;">' . number_format($nro_no_cump) . '</td>
                            <td style="text-align: right; padding-right: 10px; background-color: #dbeafe; color: #1e3a8a;">' . number_format($total_porc_cump, 2) . '%</td>
                            <td style="text-align: right; padding-right: 10px; background-color: #fee2e2; color: #991b1b;">' . number_format($total_porc_no_cump, 2) . '%</td>
                            <td style="text-align: center; padding: 5px;">
                                <span style="display: inline-block; padding: 4px 8px; background-color: ' . $tot_color . '; color: #ffffff; font-weight: bold; font-size: 9px; border-radius: 4px; width: 94%; text-transform: uppercase;">
                                    ' . $tot_param . '
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>';


        return $tabla;
    }



    //// Segunda y tercera Pestaña cuadro de Listado de Unidades y programas Evaluacion POA 
    public function cuadro_evaluacion_listado_unidades_programas_dependientes($dep_id,$cuadro_lista) {
        /// dep_id=0 Insitucional
        $tabla='';
       $tabla .= '
                <div class="table-responsive" style="margin-top: 15px;">
                    <table class="table table-bordered table-hover" style="width: 100%; font-size: 11px; font-family: \'Segoe UI\', Arial, sans-serif; border-collapse: collapse; background-color: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                        <thead>
                            <tr style=" height: 36px; text-transform: uppercase; font-size: 10px; letter-spacing: 0.3px;">
                                <th style="vertical-align: middle; width: 10%; text-align: center;">TOTAL</th>
                                <th style="vertical-align: middle; width: 10%; text-align: center;">OPTIMO</th>
                                <th style="vertical-align: middle; width: 10%; text-align: center;">BUENO</th>
                                <th style="vertical-align: middle; width: 10%; text-align: center;">REGULAR</th>
                                <th style="vertical-align: middle; width: 10%; text-align: center;">INSATISFACTORIO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="text-align:right;"><b>'.$cuadro_lista[0]['total'].'</b></td>
                                <td style="text-align:right;"><b>'.$cuadro_lista[0]['optimo'].'</b></td>
                                <td style="text-align:right;"><b>'.$cuadro_lista[0]['bueno'].'</b></td>
                                <td style="text-align:right;"><b>'.$cuadro_lista[0]['regular'].'</b></td>
                                <td style="text-align:right;"><b>'.$cuadro_lista[0]['insatisfactorio'].'</b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>';

        return $tabla;
    }









    //// Primera Pestaña Consolidado Evaluacion POA Anual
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



    //// Primera Pestaña Consolidado Evaluacion POA Trimestral
    public function cuadro_eval_form4_trimestral($lista_evaluacion){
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