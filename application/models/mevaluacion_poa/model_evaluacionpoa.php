<?php
///// model a2027
class Model_evaluacionpoa extends CI_Model{
    public function __construct(){
        $this->load->database();
        $this->gestion = $this->session->userData('gestion');
        $this->fun_id = $this->session->userData('fun_id');
        $this->rol = $this->session->userData('rol_id'); /// rol->1 administrador, rol->3 TUE, rol->4 POA
        $this->adm = $this->session->userData('adm'); /// adm->1 Nacional, adm->2 Regional
        $this->dist = $this->session->userData('dist'); /// dist-> id de la distrital
        $this->dist_tp = $this->session->userData('dist_tp'); /// dist_tp->1 Regional, dist_tp->0 Distritales
        $this->tmes = $this->session->userData('trimestre');
    }
    

    /*------- Lista formN4 para Evaluacion POA Trimestral--------*/
    public function list_formN4_para_evaluacion_UnidadResponsable_trimestre($com_id, $trimestre) {
        // 1. Validar el trimestre (si no es 1, 2 o 3, por defecto es 4)
        $t = in_array($trimestre, array(1, 2, 3, 4)) ? intval($trimestre) : 4;

        // 2. Construir dinámicamente los nombres de las columnas
        $prog_trimestre  = 'prog_trm' . $t;
        $saldo_trimestre = 'saldo_acumulado_trm' . $t;
        $saldo_trm = 'saldo_trm' . $t;

        // 3. Crear el molde SQL usando el signo de interrogación '?' para bindings
        $sql = "SELECT *
                FROM vista_formN4_para_evaluacionPoa_x_UniResponsable
                WHERE com_id = ? 
                  AND (" . $prog_trimestre . " != 0 OR " . $saldo_trimestre . " != 0 OR " . $saldo_trm . " != 0)
                  AND estado != 3 
                ORDER BY prod_id, prod_cod ASC";

        // 4. En CI 1.5 pasas los parámetros del WHERE como un arreglo en el segundo argumento
        $query = $this->db->query($sql, array(intval($com_id)));
        
        return $query->result_array();
    }


    //// Consolidado trimestral de las Actividades programados en el trimestre (nro consolidado de arriba)2027
    public function consolidado_list_formN4_para_evaluacion_UnidadResponsable_trimestre($com_id, $trimestre) {
        // 1. Validar el trimestre (si no es 1, 2 o 3, por defecto es 4)
        $t = in_array($trimestre, array(1, 2, 3, 4)) ? intval($trimestre) : 4;

        // 2. Construir dinámicamente los nombres de las columnas
        $prog_trimestre  = 'prog_trm' . $t;
        $saldo_trimestre = 'saldo_acumulado_trm' . $t;
        $cumplimiento = 'cumplimiento_trm' . $t;

        // 3. Crear el molde SQL usando el signo de interrogación '?' para bindings
        $sql = "SELECT 
                    com_id,
                    -- 1. Total de actividades evaluadas en el trimestre seleccionado
                    COUNT(*) AS poa_prog,

                    -- 2. Conteo dinámico utilizando las columnas nativas de tu vista
                    COUNT(CASE WHEN ".$cumplimiento." = 'CUMPLIDO' THEN 1 END) AS poa_cumplidos,
                    COUNT(CASE WHEN ".$cumplimiento." = 'EN PROCESO' THEN 1 END) AS poa_proceso,
                    COUNT(CASE WHEN ".$cumplimiento." = 'NO CUMPLIDO' THEN 1 END) AS poa_no_cumplidos,
                    COUNT(CASE WHEN ".$cumplimiento." = 'PENDIENTE' THEN 1 END) AS poa_pendiente,
                    COUNT(CASE WHEN ".$cumplimiento." = 'NINGUNO' THEN 1 END) AS poa_ninguno
                FROM public.vista_formN4_para_evaluacionPoa_x_UniResponsable
                WHERE com_id = ? 
                  AND " . $prog_trimestre . " != 0
                  AND estado != 3
                GROUP BY com_id";


        // 4. En CI 1.5 pasas los parámetros del WHERE como un arreglo en el segundo argumento
        $query = $this->db->query($sql, array(intval($com_id)));
        
        // Si no encuentra registros, devolvemos una fila inicializada en cero para evitar errores en el controlador
        if ($query->num_rows() == 0) {
            return array(
                'com_id'           => $com_id,
                'poa_prog'         => 0,
                'poa_cumplidos'    => 0,
                'poa_proceso'      => 0,
                'poa_no_cumplidos' => 0,
                'poa_pendiente'    => 0,
                'poa_ninguno'      => 0
            );
        }
        
        // 🌟 OPTIMIZACIÓN: Devolvemos una sola fila (arreglo unidimensional) ideal para procesar e insertar
        return $query->row_array(); 
    }



    /*----------- GET FORM 4 + PROG + EJEC ------*/
    public function list_formN4_para_evaluacion_UnidadResponsable_anual($com_id){
        $sql = 'SELECT *
                from vista_formN4_para_evaluacionPoa_x_UniResponsable p
                left JOIN vista_temporalidad_form4_ejecutado_uresp AS ejec ON ejec.prod_id = p.prod_id
                where p.com_id='.$com_id.'
                ORDER BY p.prod_id, p.prod_cod ASC';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    /*----------- GET FORM 4 + PROG + EJEC ------*/
    public function get_form4_seguimiento_poa($prod_id){
        $sql = 'SELECT *
                from vista_formN4_para_evaluacionPoa_x_UniResponsable p
                left JOIN vista_temporalidad_form4_ejecutado_uresp AS ejec ON ejec.prod_id = p.prod_id
                where p.prod_id='.$prod_id.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    /*-- GET SEGUIMIENTO (EJECUTADO) POA MENSUAL (Cumplidas, En proceso) 2027 --*/
    public function get_seguimiento_poa_mes($prod_id,$mes_id){
        $sql = 'SELECT *
                from prod_ejecutado_mensual
                where prod_id='.$prod_id.' and m_id='.$mes_id.' and g_id='.$this->gestion.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*-- GET SEGUIMIENTO POA MENSUAL (No cumplido) 2027 --*/
    public function get_seguimiento_poa_mes_noejec($prod_id,$mes_id){
        $sql = 'SELECT *
                from prod_no_ejecutado_mensual
                where prod_id='.$prod_id.' and m_id='.$mes_id.' and g_id='.$this->gestion.'
                order by ne_id desc  LIMIT 1';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*----- TRIMESTRE VIGENTE 2027-------*/
    public function trimestre(){
        $sql = 'SELECT *
                from trimestre_mes
                where trm_id='.$this->tmes.' and estado!=\'0\'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*----------- GET TRIMESTRE VIGENTE ------*/
    public function get_trimestre($trm_id){
        $sql = 'SELECT *
                from trimestre_mes
                where trm_id='.$trm_id.' and estado!=\'0\'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// cuadro consolidado de Evaluacion por unidad Responsable 2027 ID=0
    public function lista_consolidado_evaluacion_trimestral_Unidadresponsable($com_id){
        $sql = "SELECT *,
                CASE 
                    WHEN trm_id=1 THEN 'PRIMER TRIMESTRE'::text
                    WHEN trm_id=2 THEN 'SEGUNDO TRIMESTRE'::text
                    WHEN trm_id=3 THEN 'TERCER TRIMESTRE'::text
                    WHEN trm_id=4 THEN 'CUARTO TRIMESTRE'::text
                    ELSE 'SIN RANGO'::text
                END AS trimestre,
                CASE 
                    WHEN porcentaje_cumplimiento >= 0 AND porcentaje_cumplimiento <=50 THEN 'INSATISFACTORIO (0% - 50%)'::text
                    WHEN porcentaje_cumplimiento > 51 AND porcentaje_cumplimiento <=75 THEN 'REGULAR (51% - 75%)'::text
                    WHEN porcentaje_cumplimiento > 76 AND porcentaje_cumplimiento <=99 THEN 'BUENO (76% - 99%)'::text
                    WHEN porcentaje_cumplimiento > 99 AND porcentaje_cumplimiento <=100 THEN 'OPTIMO (100%)'::text
                    ELSE 'SIN RANGO'::text
                END AS parametro,

                CASE 
                    WHEN porcentaje_cumplimiento >= 0 AND porcentaje_cumplimiento <=50 THEN 'danger'::text
                    WHEN porcentaje_cumplimiento > 51 AND porcentaje_cumplimiento <=75 THEN 'warning'::text
                    WHEN porcentaje_cumplimiento > 76 AND porcentaje_cumplimiento <=99 THEN 'info'::text
                    WHEN porcentaje_cumplimiento > 99 AND porcentaje_cumplimiento <=100 THEN 'success'::text
                    ELSE 'danger'::text
                END AS color_semaforo
                    
                from detalle_evaluacion_poa_trimestral
                where com_id=".$com_id."
                order by trm_id";

        $query = $this->db->query($sql);
        return $query->result_array();
    }





    //// cuadro consolidado de Evaluacion por unidad Organizacional 2027 ID=1
    public function lista_consolidado_evaluacion_trimestral_UnidadOrganizacional($proy_id){
        $sql = "
        SELECT 
            c.proy_id,
            c.trm_id,
            c.poa_prog,
            c.poa_cumplidos,
            c.poa_proceso,
            c.poa_no_cumplidos,
            
            -- Exponer el porcentaje calculado con control de división por cero
            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_proceso * 100.0) / c.poa_prog, 2)
            END AS porcentaje_proceso,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_no_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND(((c.poa_proceso + c.poa_no_cumplidos) * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE 
                WHEN c.trm_id = 1 THEN 'PRIMER TRIMESTRE'::text
                WHEN c.trm_id = 2 THEN 'SEGUNDO TRIMESTRE'::text
                WHEN c.trm_id = 3 THEN 'TERCER TRIMESTRE'::text
                WHEN c.trm_id = 4 THEN 'CUARTO TRIMESTRE'::text
                ELSE 'SIN RANGO'::text
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Evita errores de división por cero)
            CASE 
                WHEN c.poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) >= 0.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'REGULAR (51% - 75%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'BUENO (76% - 99%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'OPTIMO (100%)'::text
                ELSE 'SIN RANGO'::text
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'danger'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'warning'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'info'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'success'::text
                ELSE 'danger'::text
            END AS color_semaforo

        FROM (
            -- 🚀 PASO 1: Agrupamos y consolidamos las sumatorias físicas primero
            SELECT 
                proy_id,
                trm_id,
                COALESCE(SUM(poa_prog), 0) AS poa_prog,
                COALESCE(SUM(poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral
            WHERE proy_id = ".$proy_id."
            GROUP BY proy_id, trm_id
        ) c
        ORDER BY c.trm_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }



    //// cuadro consolidado de Evaluacion por unidad Responsable 2027 Id=0
    public function get_lista_consolidado_evaluacion_trimestral($com_id,$trimestre){
        $sql = "SELECT *,
                CASE 
                    WHEN trm_id=1 THEN 'PRIMER TRIMESTRE'::text
                    WHEN trm_id=2 THEN 'SEGUNDO TRIMESTRE'::text
                    WHEN trm_id=3 THEN 'TERCER TRIMESTRE'::text
                    WHEN trm_id=4 THEN 'CUARTO TRIMESTRE'::text
                    ELSE 'SIN RANGO'::text
                END AS trimestre,
                CASE 
                    WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <=50 THEN 'INSATISFACTORIO (0% - 50%)'::text
                    WHEN porcentaje_cumplimiento > 51 AND porcentaje_cumplimiento <=75 THEN 'REGULAR (51% - 75%)'::text
                    WHEN porcentaje_cumplimiento > 76 AND porcentaje_cumplimiento <=99 THEN 'BUENO (76% - 99%)'::text
                    WHEN porcentaje_cumplimiento > 99 AND porcentaje_cumplimiento <=100 THEN 'OPTIMO (100%)'::text
                    ELSE 'SIN RANGO'::text
                END AS parametro,

                CASE 
                    WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <=50 THEN 'danger'::text
                    WHEN porcentaje_cumplimiento > 51 AND porcentaje_cumplimiento <=75 THEN 'warning'::text
                    WHEN porcentaje_cumplimiento > 76 AND porcentaje_cumplimiento <=99 THEN 'info'::text
                    WHEN porcentaje_cumplimiento > 99 AND porcentaje_cumplimiento <=100 THEN 'success'::text
                    ELSE 'danger'::text
                END AS color_semaforo
                from detalle_evaluacion_poa_trimestral
                where com_id=".$com_id." and trm_id=".$trimestre." and g_id=".$this->gestion."
                order by trm_id";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// cuadro consolidado de Evaluacion por unidad Organizacional 2027 ID=1
    public function get_lista_consolidado_evaluacion_trimestral_UnidadOrganizacional($proy_id,$trimestre){
        $sql = "
        SELECT 
            c.proy_id,
            c.trm_id,
            c.poa_prog,
            c.poa_cumplidos,
            c.poa_proceso,
            c.poa_no_cumplidos,
            
            -- Exponer el porcentaje calculado con control de división por cero
            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_proceso * 100.0) / c.poa_prog, 2)
            END AS porcentaje_proceso,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_no_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND(((c.poa_proceso + c.poa_no_cumplidos) * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE 
                WHEN c.trm_id = 1 THEN 'PRIMER TRIMESTRE'::text
                WHEN c.trm_id = 2 THEN 'SEGUNDO TRIMESTRE'::text
                WHEN c.trm_id = 3 THEN 'TERCER TRIMESTRE'::text
                WHEN c.trm_id = 4 THEN 'CUARTO TRIMESTRE'::text
                ELSE 'SIN RANGO'::text
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Evita errores de división por cero)
            CASE 
                WHEN c.poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) >= 0.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'REGULAR (51% - 75%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'BUENO (76% - 99%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'OPTIMO (100%)'::text
                ELSE 'SIN RANGO'::text
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'danger'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'warning'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'info'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'success'::text
                ELSE 'danger'::text
            END AS color_semaforo

        FROM (
            -- 🚀 PASO 1: Agrupamos y consolidamos las sumatorias físicas primero
            SELECT 
                proy_id,
                trm_id,
                COALESCE(SUM(poa_prog), 0) AS poa_prog,
                COALESCE(SUM(poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral
            WHERE proy_id = ".$proy_id." and trm_id=".$trimestre." and g_id=".$this->gestion."
            GROUP BY proy_id, trm_id
        ) c
        ORDER BY c.trm_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }



    //// cuadro consolidado de Evaluacion LISTADO DE unidad Responsable por Proyecto
    public function get_lista_consolidado_evaluacion_trimestral_de_UnidadResponsable_x_UnidadOrganizacional($proy_id,$trimestre){
        $sql = "
        SELECT uResp.proy_id,uResp.com_id,uResp.tipo_subactividad,uResp.com_componente,eval.trm_id,eval.poa_prog,eval.poa_cumplidos,eval.poa_proceso,eval.poa_no_cumplidos,eval.porcentaje_cumplimiento,eval.porcentaje_no_cumplimiento_total
        ,CASE 
            WHEN trm_id=1 THEN 'PRIMER TRIMESTRE'::text
            WHEN trm_id=2 THEN 'SEGUNDO TRIMESTRE'::text
            WHEN trm_id=3 THEN 'TERCER TRIMESTRE'::text
            WHEN trm_id=4 THEN 'CUARTO TRIMESTRE'::text
            ELSE 'SIN RANGO'::text
        END AS trimestre,
        CASE 
            WHEN porcentaje_cumplimiento >= 0 AND porcentaje_cumplimiento <=50 THEN 'INSATISFACTORIO (0% - 50%)'::text
            WHEN porcentaje_cumplimiento > 51 AND porcentaje_cumplimiento <=75 THEN 'REGULAR (51% - 75%)'::text
            WHEN porcentaje_cumplimiento > 76 AND porcentaje_cumplimiento <=99 THEN 'BUENO (76% - 99%)'::text
            WHEN porcentaje_cumplimiento > 99 AND porcentaje_cumplimiento <=100 THEN 'OPTIMO (100%)'::text
            ELSE 'SIN RANGO'::text
        END AS parametro,
        CASE 
            WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <=50 THEN 'danger'::text
            WHEN porcentaje_cumplimiento > 51 AND porcentaje_cumplimiento <=75 THEN 'warning'::text
            WHEN porcentaje_cumplimiento > 76 AND porcentaje_cumplimiento <=99 THEN 'info'::text
            WHEN porcentaje_cumplimiento > 99 AND porcentaje_cumplimiento <=100 THEN 'success'::text
            ELSE 'danger'::text
            END AS color_semaforo
                
        from vista_lista_UnidadesResponsables uResp
        INNER JOIN detalle_evaluacion_poa_trimestral eval ON eval.com_id = uResp.com_id
        where uResp.proy_id=".$proy_id." and eval.trm_id=".$trimestre."  and g_id=".$this->gestion."
        order by uResp.com_id, eval.trm_id asc";

        $query = $this->db->query($sql);
        return $query->result_array();
    }




    ////// MODULO EVALUACION POA

    //// INSTITUCIONAL
    //// cuadro consolidado de Evaluacion por Institucional 2027 
    public function lista_consolidado_evaluacion_trimestral_Institucional(){
        $sql = "
        SELECT 
            c.trm_id,
            c.poa_prog,
            c.poa_cumplidos,
            c.poa_proceso,
            c.poa_no_cumplidos,
            
            -- Exponer el porcentaje calculado con control de división por cero
            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_proceso * 100.0) / c.poa_prog, 2)
            END AS porcentaje_proceso,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_no_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND(((c.poa_proceso + c.poa_no_cumplidos) * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE 
                WHEN c.trm_id = 1 THEN 'PRIMER TRIMESTRE'::text
                WHEN c.trm_id = 2 THEN 'SEGUNDO TRIMESTRE'::text
                WHEN c.trm_id = 3 THEN 'TERCER TRIMESTRE'::text
                WHEN c.trm_id = 4 THEN 'CUARTO TRIMESTRE'::text
                ELSE 'SIN RANGO'::text
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Evita errores de división por cero)
            CASE 
                WHEN c.poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) >= 0.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'REGULAR (51% - 75%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'BUENO (76% - 99%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'OPTIMO (100%)'::text
                ELSE 'SIN RANGO'::text
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN c.poa_prog = 0 THEN 'danger'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'danger'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'warning'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'info'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'success'::text
                ELSE 'danger'::text
            END AS color_semaforo

        FROM (
            -- 🚀 PASO 1: Agrupamos y consolidamos las sumatorias físicas primero
            SELECT 
               
                trm_id,
                COALESCE(SUM(poa_prog), 0) AS poa_prog,
                COALESCE(SUM(poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral
            WHERE g_id=".$this->gestion."
            GROUP BY trm_id
        ) c
        ORDER BY c.trm_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    //// Cuadro Nro de cumplimiento Institucional 2027 - lista de Regionales // Mod Evaluacion POA
    public function lista_consolidado_evaluacion_lista_trimestral_Institucional($trm_id){
        $sql = "
        WITH consolidado_proyecto AS (
            SELECT 
                eval.dep_id,
                eval.dist_id,
                poa.dist_distrital,
                eval.trm_id,
                COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(eval.poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(eval.poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral eval
            INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id

              AND eval.g_id = $this->gestion
              AND eval.trm_id = $trm_id
            GROUP BY 
                eval.dep_id,
                eval.dist_id,
                poa.dist_distrital,
                eval.trm_id
        ),
        calculo_porcentajes AS (
            SELECT 
                *,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_proceso * 100.0) / poa_prog, 2) END AS porcentaje_proceso,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_no_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND(((poa_proceso + poa_no_cumplidos) * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento_total
            FROM consolidado_proyecto
        )
        SELECT 
            dep_id,
            dist_id,
            UPPER(dist_distrital) AS distrital,
            trm_id,
            poa_prog,
            poa_cumplidos,
            poa_proceso,
            poa_no_cumplidos,
            porcentaje_cumplimiento,
            porcentaje_proceso,
            porcentaje_no_cumplimiento,
            porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE trm_id
                WHEN 1 THEN 'PRIMER TRIMESTRE'
                WHEN 2 THEN 'SEGUNDO TRIMESTRE'
                WHEN 3 THEN 'TERCER TRIMESTRE'
                WHEN 4 THEN 'CUARTO TRIMESTRE'
                ELSE 'SIN RANGO'
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Rangos continuos sin vacíos decimales)
            CASE 
                WHEN poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'
                WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'REGULAR (51% - 75%)'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'BUENO (76% - 99%)'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'ÓPTIMO (100%)'
                ELSE 'SIN RANGO'
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN poa_prog = 0 OR porcentaje_cumplimiento <= 50.00 THEN 'danger'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'warning'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'info'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'success'
                ELSE 'danger'
            END AS color_semaforo

        FROM calculo_porcentajes
        ORDER BY dep_id ASC, dist_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cuadro Nro de cumplimiento Institucional 2027  // Mod Evaluacion POA
    public function cuadro_consolidado_evaluacion_lista_trimestral_Institucional($trm_id){
        $sql = "
                WITH consolidado_distrital AS (
                    SELECT 
                        eval.dep_id,
                        eval.dist_id,
                        poa.dist_distrital,
                        eval.trm_id,
                        COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                        COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos
                    FROM detalle_evaluacion_poa_trimestral eval
                    INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa 
                        ON poa.proy_id = eval.proy_id
                    WHERE eval.g_id = $this->gestion
                      AND eval.trm_id = $trm_id
                    GROUP BY 
                        eval.dep_id,
                        eval.dist_id,
                        poa.dist_distrital,
                        eval.trm_id
                ),
                porcentajes_distrital AS (
                    SELECT 
                        dist_id,
                        poa_prog,
                        CASE 
                            WHEN poa_prog = 0 THEN 0.00 
                            ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) 
                        END AS porc_cump
                    FROM consolidado_distrital
                ),
                conteos_parametros AS (
                    SELECT 
                        COUNT(dist_id) AS total,

                        -- Conteo exacto por cada parámetro de calificación
                        COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump >= 100.00) AS optimo,
                        COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 75.00 AND porc_cump < 100.00) AS bueno,
                        COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 50.00 AND porc_cump <= 75.00) AS regular,
                        COUNT(*) FILTER (WHERE poa_prog >= 0 AND porc_cump >= 0.00 AND porc_cump <= 50.00) AS insatisfactorio
                    FROM porcentajes_distrital
                )
                SELECT 
                    total,
                    optimo,
                    bueno,
                    regular,
                    insatisfactorio,

                    -- Porcentajes calculados sobre el total
                    CASE WHEN total = 0 THEN 0.00 ELSE ROUND((optimo * 100.0) / total, 2) END AS porc_optimo,
                    CASE WHEN total = 0 THEN 0.00 ELSE ROUND((bueno * 100.0) / total, 2) END AS porc_bueno,
                    CASE WHEN total = 0 THEN 0.00 ELSE ROUND((regular * 100.0) / total, 2) END AS porc_regular,
                    CASE WHEN total = 0 THEN 0.00 ELSE ROUND((insatisfactorio * 100.0) / total, 2) END AS porc_insatisfactorio

                FROM conteos_parametros;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    //// lista consolidado de Evaluacion por Programa Institucional 2027 - lista de programas // Mod Evaluacion POA
    public function lista_consolidado_evaluacion_programas_trimestral_Institucional($trm_id){
        $sql = "
        WITH consolidado_proyecto AS (
            SELECT 
                poa.aper_programa,
                eval.trm_id,
                COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(eval.poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(eval.poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral eval
            INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id
            WHERE eval.g_id = $this->gestion
              AND eval.trm_id = $trm_id
            GROUP BY 
              
                poa.aper_programa,
                eval.trm_id
        ),
        calculo_porcentajes AS (
            SELECT 
                *,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_proceso * 100.0) / poa_prog, 2) END AS porcentaje_proceso,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_no_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND(((poa_proceso + poa_no_cumplidos) * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento_total
            FROM consolidado_proyecto
        )
        SELECT 
            trm_id,
            aper_programa,
            poa_prog,
            poa_cumplidos,
            poa_proceso,
            poa_no_cumplidos,
            porcentaje_cumplimiento,
            porcentaje_proceso,
            porcentaje_no_cumplimiento,
            porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE trm_id
                WHEN 1 THEN 'PRIMER TRIMESTRE'
                WHEN 2 THEN 'SEGUNDO TRIMESTRE'
                WHEN 3 THEN 'TERCER TRIMESTRE'
                WHEN 4 THEN 'CUARTO TRIMESTRE'
                ELSE 'SIN RANGO'
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Rangos continuos sin vacíos decimales)
            CASE 
                WHEN poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'
                WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'REGULAR (51% - 75%)'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'BUENO (76% - 99%)'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'ÓPTIMO (100%)'
                ELSE 'SIN RANGO'
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN poa_prog = 0 OR porcentaje_cumplimiento <= 50.00 THEN 'danger'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'warning'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'info'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'success'
                ELSE 'danger'
            END AS color_semaforo

        FROM calculo_porcentajes
        ORDER BY aper_programa ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cuadro consolidado de Evaluacion por Programas Institucional 2027 - lista de programas // Mod Evaluacion POA
    public function cuadro_consolidado_evaluacion_programas_trimestral_Institucional($trm_id){
        $sql = "
              WITH consolidado_programa AS (
                SELECT 
                    poa.aper_programa,
                    eval.trm_id,
                    COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                    COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos
                FROM detalle_evaluacion_poa_trimestral eval
                INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id
                WHERE eval.g_id = $this->gestion
                  AND eval.trm_id = $trm_id
                GROUP BY 
                    poa.aper_programa,
                    eval.trm_id
            ),
            porcentajes_programa AS (
                SELECT 
                    aper_programa,
                    poa_prog,
                    CASE 
                        WHEN poa_prog = 0 THEN 0.00 
                        ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) 
                    END AS porc_cump
                FROM consolidado_programa
            ),
            conteos_parametros AS (
                SELECT 
                    COUNT(aper_programa) AS total,

                    -- Conteo exacto de programas por cada parámetro de calificación
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump >= 100.00) AS optimo,
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 75.00 AND porc_cump < 100.00) AS bueno,
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 50.00 AND porc_cump <= 75.00) AS regular,
                    COUNT(*) FILTER (WHERE poa_prog >= 0 AND porc_cump >= 0.00 AND porc_cump <= 50.00) AS insatisfactorio
                FROM porcentajes_programa
                
            )
            SELECT 
                total,

                -- Cantidades absolutas
                optimo,
                bueno,
                regular,
                insatisfactorio,

                -- Porcentajes para el gráfico de pastel
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((optimo * 100.0) / total, 2) END AS porc_optimo,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((bueno * 100.0) / total, 2) END AS porc_bueno,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((regular * 100.0) / total, 2) END AS porc_regular,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((insatisfactorio * 100.0) / total, 2) END AS porc_insatisfactorio

            FROM conteos_parametros;";


        $query = $this->db->query($sql);
        return $query->result_array();
    }



















    ////  REGIONAL
    //// Cuadro consolidado de Evaluacion por Regional 2027 // Mod Evaluacion POA
    public function lista_consolidado_evaluacion_trimestral_Regional($dep_id){
        $sql = "
        SELECT 
            c.dep_id,
            c.trm_id,
            c.poa_prog,
            c.poa_cumplidos,
            c.poa_proceso,
            c.poa_no_cumplidos,
            
            -- Exponer el porcentaje calculado con control de división por cero
            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_proceso * 100.0) / c.poa_prog, 2)
            END AS porcentaje_proceso,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_no_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND(((c.poa_proceso + c.poa_no_cumplidos) * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE 
                WHEN c.trm_id = 1 THEN 'PRIMER TRIMESTRE'::text
                WHEN c.trm_id = 2 THEN 'SEGUNDO TRIMESTRE'::text
                WHEN c.trm_id = 3 THEN 'TERCER TRIMESTRE'::text
                WHEN c.trm_id = 4 THEN 'CUARTO TRIMESTRE'::text
                ELSE 'SIN RANGO'::text
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Evita errores de división por cero)
            CASE 
                WHEN c.poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) >= 0.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'REGULAR (51% - 75%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'BUENO (76% - 99%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'OPTIMO (100%)'::text
                ELSE 'SIN RANGO'::text
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'danger'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'warning'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'info'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'success'::text
                ELSE 'danger'::text
            END AS color_semaforo

        FROM (
            -- 🚀 PASO 1: Agrupamos y consolidamos las sumatorias físicas primero
            SELECT 
                dep_id,
                trm_id,
                COALESCE(SUM(poa_prog), 0) AS poa_prog,
                COALESCE(SUM(poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral
            WHERE dep_id = ".$dep_id."  and g_id=".$this->gestion."
            GROUP BY dep_id, trm_id
        ) c
        ORDER BY c.trm_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }



    //// Cuadro consolidado de Evaluacion por Regional 2027 - lista de unidades // Mod Evaluacion POA
    public function lista_consolidado_evaluacion_lista_trimestral_Regional($dep_id,$trm_id){
        $sql = "
        WITH consolidado_proyecto AS (
            SELECT 
                eval.dep_id,
                eval.proy_id,
                poa.aper_programa,
                poa.aper_proyecto,
                poa.aper_actividad,
                (poa.aper_programa || '-' || poa.aper_proyecto || '-' || poa.aper_actividad) AS codigo_aper,
                poa.tipo,
                poa.proy_nombre,
                poa.abrev,
                eval.trm_id,
                COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(eval.poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(eval.poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral eval
            INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id
            WHERE eval.dep_id = $dep_id 
              AND eval.g_id = $this->gestion
              AND eval.trm_id = $trm_id
            GROUP BY 
                eval.dep_id, 
                eval.proy_id, 
                poa.aper_programa, 
                poa.aper_proyecto, 
                poa.aper_actividad,
                poa.tipo,
                poa.proy_nombre,
                poa.abrev, 
                eval.trm_id
        ),
        calculo_porcentajes AS (
            SELECT 
                *,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_proceso * 100.0) / poa_prog, 2) END AS porcentaje_proceso,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_no_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND(((poa_proceso + poa_no_cumplidos) * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento_total
            FROM consolidado_proyecto
        )
        SELECT 
            dep_id,
            trm_id,
            proy_id,
            aper_programa,
            aper_proyecto,
            aper_actividad,
            codigo_aper,
            tipo,
            proy_nombre,
            abrev,
            poa_prog,
            poa_cumplidos,
            poa_proceso,
            poa_no_cumplidos,
            porcentaje_cumplimiento,
            porcentaje_proceso,
            porcentaje_no_cumplimiento,
            porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE trm_id
                WHEN 1 THEN 'PRIMER TRIMESTRE'
                WHEN 2 THEN 'SEGUNDO TRIMESTRE'
                WHEN 3 THEN 'TERCER TRIMESTRE'
                WHEN 4 THEN 'CUARTO TRIMESTRE'
                ELSE 'SIN RANGO'
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Rangos continuos sin vacíos decimales)
            CASE 
                WHEN poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'
                WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'REGULAR (51% - 75%)'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'BUENO (76% - 99%)'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'ÓPTIMO (100%)'
                ELSE 'SIN RANGO'
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN poa_prog = 0 OR porcentaje_cumplimiento <= 50.00 THEN 'danger'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'warning'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'info'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'success'
                ELSE 'danger'
            END AS color_semaforo

        FROM calculo_porcentajes
        ORDER BY aper_programa ASC, aper_proyecto ASC, aper_actividad ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cuadro Nro de cumplimiento por Regional 2027 - lista de unidades // Mod Evaluacion POA
    public function cuadro_consolidado_evaluacion_lista_trimestral_Regional($dep_id,$trm_id){
        $sql = "
        WITH consolidado_proyecto AS (
            SELECT 
                eval.dep_id,
                poa.dep_departamento,
                eval.proy_id,
                eval.trm_id,
                COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos
            FROM detalle_evaluacion_poa_trimestral eval
            INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id
            WHERE eval.g_id = $this->gestion
              AND eval.trm_id = $trm_id
              AND eval.dep_id = $dep_id
            GROUP BY 
                eval.dep_id, 
                poa.dep_departamento, 
                eval.proy_id, 
                eval.trm_id
        ),
        porcentajes_proyecto AS (
            SELECT 
                dep_id,
                dep_departamento,
                proy_id,
                poa_prog,
                CASE 
                    WHEN poa_prog = 0 THEN 0.00 
                    ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) 
                END AS porc_cump
            FROM consolidado_proyecto
        ),
        conteos_parametros AS (
            SELECT 
                dep_id,
                UPPER(dep_departamento) AS regional,
                COUNT(proy_id) AS total,

                -- Conteo exacto por cada parámetro de calificación
                COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump >= 100.00) AS optimo,
                COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 75.00 AND porc_cump < 100.00) AS bueno,
                COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 50.00 AND porc_cump <= 75.00) AS regular,
                COUNT(*) FILTER (WHERE poa_prog >= 0 AND porc_cump >= 0.00 AND porc_cump <= 50.00) AS insatisfactorio
            FROM porcentajes_proyecto
            GROUP BY dep_id, dep_departamento
        )
        SELECT 
            dep_id,
            regional,
            total,

            -- Cantidades absolutas
            optimo,
            bueno,
            regular,
            insatisfactorio,

            -- Porcentajes para el gráfico de pastel (con control de división por cero)
            CASE WHEN total = 0 THEN 0.00 ELSE ROUND((optimo * 100.0) / total, 2) END AS porc_optimo,
            CASE WHEN total = 0 THEN 0.00 ELSE ROUND((bueno * 100.0) / total, 2) END AS porc_bueno,
            CASE WHEN total = 0 THEN 0.00 ELSE ROUND((regular * 100.0) / total, 2) END AS porc_regular,
            CASE WHEN total = 0 THEN 0.00 ELSE ROUND((insatisfactorio * 100.0) / total, 2) END AS porc_insatisfactorio

        FROM conteos_parametros
        ORDER BY dep_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// lista consolidado de Evaluacion por Programa Regional 2027 - lista de programas // Mod Evaluacion POA
    public function lista_consolidado_evaluacion_programas_trimestral_Regional($dep_id,$trm_id){
        $sql = "
        WITH consolidado_proyecto AS (
            SELECT 
                eval.dep_id,
                poa.aper_programa,
                eval.trm_id,
                COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(eval.poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(eval.poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral eval
            INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id
            WHERE eval.dep_id = $dep_id 
              AND eval.g_id = $this->gestion
              AND eval.trm_id = $trm_id
            GROUP BY 
                eval.dep_id, 
                poa.aper_programa,
                eval.trm_id
        ),
        calculo_porcentajes AS (
            SELECT 
                *,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_proceso * 100.0) / poa_prog, 2) END AS porcentaje_proceso,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_no_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND(((poa_proceso + poa_no_cumplidos) * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento_total
            FROM consolidado_proyecto
        )
        SELECT 
            dep_id,
            trm_id,
            aper_programa,
            poa_prog,
            poa_cumplidos,
            poa_proceso,
            poa_no_cumplidos,
            porcentaje_cumplimiento,
            porcentaje_proceso,
            porcentaje_no_cumplimiento,
            porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE trm_id
                WHEN 1 THEN 'PRIMER TRIMESTRE'
                WHEN 2 THEN 'SEGUNDO TRIMESTRE'
                WHEN 3 THEN 'TERCER TRIMESTRE'
                WHEN 4 THEN 'CUARTO TRIMESTRE'
                ELSE 'SIN RANGO'
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Rangos continuos sin vacíos decimales)
            CASE 
                WHEN poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'
                WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'REGULAR (51% - 75%)'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'BUENO (76% - 99%)'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'ÓPTIMO (100%)'
                ELSE 'SIN RANGO'
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN poa_prog = 0 OR porcentaje_cumplimiento <= 50.00 THEN 'danger'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'warning'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'info'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'success'
                ELSE 'danger'
            END AS color_semaforo

        FROM calculo_porcentajes
        ORDER BY aper_programa ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cuadro consolidado de Evaluacion por Programas por Regional 2027 - lista de programas // Mod Evaluacion POA
    public function cuadro_consolidado_evaluacion_programas_trimestral_Regional($dep_id,$trm_id){
        $sql = "
            WITH consolidado_programa AS (
                SELECT 
                    eval.dep_id,
                    poa.dep_departamento,
                    poa.aper_programa,
                    eval.trm_id,
                    COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                    COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos
                FROM detalle_evaluacion_poa_trimestral eval
                INNER JOIN fn_lista_poa_nacional_sp(" . intval($this->gestion) . ") AS poa ON poa.proy_id = eval.proy_id
                WHERE eval.dep_id = " . intval($dep_id) . "
                  AND eval.g_id = " . intval($this->gestion) . "
                  AND eval.trm_id = " . intval($trm_id) . "
                GROUP BY 
                    eval.dep_id, 
                    poa.dep_departamento,
                    poa.aper_programa,
                    eval.trm_id
            ),
            porcentajes_programa AS (
                SELECT 
                    dep_id,
                    dep_departamento,
                    aper_programa,
                    poa_prog,
                    CASE 
                        WHEN poa_prog = 0 THEN 0.00 
                        ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) 
                    END AS porc_cump
                FROM consolidado_programa
            ),
            conteos_parametros AS (
                SELECT 
                    dep_id,
                    UPPER(dep_departamento) AS regional,
                    COUNT(aper_programa) AS total,

                    -- Conteo exacto de programas por cada parámetro de calificación
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump >= 100.00) AS optimo,
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 75.00 AND porc_cump < 100.00) AS bueno,
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 50.00 AND porc_cump <= 75.00) AS regular,
                    COUNT(*) FILTER (WHERE poa_prog >= 0 AND porc_cump >= 0.00 AND porc_cump <= 50.00) AS insatisfactorio
                FROM porcentajes_programa
                GROUP BY dep_id, dep_departamento
            )
            SELECT 
                dep_id,
                regional,
                total,

                -- Cantidades absolutas
                optimo,
                bueno,
                regular,
                insatisfactorio,

                -- Porcentajes para el gráfico de pastel
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((optimo * 100.0) / total, 2) END AS porc_optimo,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((bueno * 100.0) / total, 2) END AS porc_bueno,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((regular * 100.0) / total, 2) END AS porc_regular,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((insatisfactorio * 100.0) / total, 2) END AS porc_insatisfactorio

            FROM conteos_parametros
            ORDER BY dep_id ASC;";


        $query = $this->db->query($sql);
        return $query->result_array();
    }




    ///// DISTRITAL

    //// Cuadro consolidado de Evaluacion por Distrital 2027 /// Mod Evaluacion POA
    public function lista_consolidado_evaluacion_trimestral_Distrital($dist_id){
        $sql = "
        SELECT 
            c.dist_id,
            c.trm_id,
            c.poa_prog,
            c.poa_cumplidos,
            c.poa_proceso,
            c.poa_no_cumplidos,
            
            -- Exponer el porcentaje calculado con control de división por cero
            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_proceso * 100.0) / c.poa_prog, 2)
            END AS porcentaje_proceso,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND((c.poa_no_cumplidos * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento,

            CASE 
                WHEN c.poa_prog = 0 THEN 0.00
                ELSE ROUND(((c.poa_proceso + c.poa_no_cumplidos) * 100.0) / c.poa_prog, 2)
            END AS porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE 
                WHEN c.trm_id = 1 THEN 'PRIMER TRIMESTRE'::text
                WHEN c.trm_id = 2 THEN 'SEGUNDO TRIMESTRE'::text
                WHEN c.trm_id = 3 THEN 'TERCER TRIMESTRE'::text
                WHEN c.trm_id = 4 THEN 'CUARTO TRIMESTRE'::text
                ELSE 'SIN RANGO'::text
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Evita errores de división por cero)
            CASE 
                WHEN c.poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) >= 0.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'REGULAR (51% - 75%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'BUENO (76% - 99%)'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'OPTIMO (100%)'::text
                ELSE 'SIN RANGO'::text
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN c.poa_prog = 0 THEN 'danger'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 50.00 THEN 'danger'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 51.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 75.00 THEN 'warning'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 76.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 99.00 THEN 'info'::text
                WHEN ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) > 99.00 AND ROUND((c.poa_cumplidos * 100.0) / c.poa_prog, 2) <= 100.00 THEN 'success'::text
                ELSE 'danger'::text
            END AS color_semaforo

        FROM (
            -- 🚀 PASO 1: Agrupamos y consolidamos las sumatorias físicas primero
            SELECT 
                dist_id,
                trm_id,
                COALESCE(SUM(poa_prog), 0) AS poa_prog,
                COALESCE(SUM(poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral
            WHERE dist_id = ".$dist_id." and g_id=".$this->gestion."
            GROUP BY dist_id, trm_id
        ) c
        ORDER BY c.trm_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cuadro consolidado de Evaluacion por Distrital 2027 - lista de unidades // Mod Evaluacion POA
    public function lista_consolidado_evaluacion_lista_trimestral_Distrital($dist_id,$trm_id){
        $sql = "
        WITH consolidado_proyecto AS (
            SELECT 
                eval.dist_id,
                eval.proy_id,
                poa.aper_programa,
                poa.aper_proyecto,
                poa.aper_actividad,
                (poa.aper_programa || '-' || poa.aper_proyecto || '-' || poa.aper_actividad) AS codigo_aper,
                poa.tipo,
                poa.proy_nombre,
                poa.abrev,
                eval.trm_id,
                COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(eval.poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(eval.poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral eval
            INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id
            WHERE eval.dist_id = $dist_id 
              AND eval.g_id = $this->gestion
              AND eval.trm_id = $trm_id
            GROUP BY 
                eval.dist_id, 
                eval.proy_id, 
                poa.aper_programa, 
                poa.aper_proyecto, 
                poa.aper_actividad,
                poa.tipo,
                poa.proy_nombre,
                poa.abrev,
                eval.trm_id
        ),
        calculo_porcentajes AS (
            SELECT 
                *,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_proceso * 100.0) / poa_prog, 2) END AS porcentaje_proceso,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_no_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND(((poa_proceso + poa_no_cumplidos) * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento_total
            FROM consolidado_proyecto
        )
        SELECT 
            dist_id,
            trm_id,
            proy_id,
            aper_programa,
            aper_proyecto,
            aper_actividad,
            codigo_aper,
            tipo,
            proy_nombre,
            abrev,
            poa_prog,
            poa_cumplidos,
            poa_proceso,
            poa_no_cumplidos,
            porcentaje_cumplimiento,
            porcentaje_proceso,
            porcentaje_no_cumplimiento,
            porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE trm_id
                WHEN 1 THEN 'PRIMER TRIMESTRE'
                WHEN 2 THEN 'SEGUNDO TRIMESTRE'
                WHEN 3 THEN 'TERCER TRIMESTRE'
                WHEN 4 THEN 'CUARTO TRIMESTRE'
                ELSE 'SIN RANGO'
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Rangos continuos sin vacíos decimales)
            CASE 
                WHEN poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'
                WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'REGULAR (51% - 75%)'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'BUENO (76% - 99%)'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'ÓPTIMO (100%)'
                ELSE 'SIN RANGO'
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN poa_prog = 0 OR porcentaje_cumplimiento <= 50.00 THEN 'danger'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'warning'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'info'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'success'
                ELSE 'danger'
            END AS color_semaforo

        FROM calculo_porcentajes
        ORDER BY aper_programa ASC, aper_proyecto ASC, aper_actividad ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cuadro Nro de cumplimiento por Distrital 2027 - lista de unidades // Mod Evaluacion POA
    public function cuadro_consolidado_evaluacion_lista_trimestral_Distrital($dist_id,$trm_id){
        $sql = "
            WITH consolidado_proyecto AS (
                SELECT 
                    eval.dist_id,
                    poa.dist_distrital,
                    eval.proy_id,
                    eval.trm_id,
                    COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                    COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos
                FROM detalle_evaluacion_poa_trimestral eval
                INNER JOIN fn_lista_poa_nacional_sp(" . intval($this->gestion) . ") AS poa ON poa.proy_id = eval.proy_id
                WHERE eval.g_id = " . intval($this->gestion) . "
                  AND eval.trm_id = " . intval($trm_id) . "
                  AND eval.dist_id = " . intval($dist_id) . "
                GROUP BY 
                    eval.dist_id, 
                    poa.dist_distrital, 
                    eval.proy_id, 
                    eval.trm_id
            ),
            porcentajes_proyecto AS (
                SELECT 
                    dist_id,
                    dist_distrital,
                    proy_id,
                    poa_prog,
                    CASE 
                        WHEN poa_prog = 0 THEN 0.00 
                        ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) 
                    END AS porc_cump
                FROM consolidado_proyecto
            ),
            conteos_parametros AS (
                SELECT 
                    dist_id,
                    UPPER(dist_distrital) AS distrital,
                    COUNT(proy_id) AS total,

                    -- Conteo exacto por cada parámetro de calificación
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump >= 100.00) AS optimo,
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 75.00 AND porc_cump < 100.00) AS bueno,
                    COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 50.00 AND porc_cump <= 75.00) AS regular,
                    COUNT(*) FILTER (WHERE poa_prog >= 0 AND porc_cump >= 0.00 AND porc_cump <= 50.00) AS insatisfactorio
                FROM porcentajes_proyecto
                GROUP BY dist_id, dist_distrital
            )
            SELECT 
                dist_id,
                distrital,
                total,

                -- Cantidades absolutas
                optimo,
                bueno,
                regular,
                insatisfactorio,

                -- Porcentajes para el gráfico de pastel (con control de división por cero)
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((optimo * 100.0) / total, 2) END AS porc_optimo,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((bueno * 100.0) / total, 2) END AS porc_bueno,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((regular * 100.0) / total, 2) END AS porc_regular,
                CASE WHEN total = 0 THEN 0.00 ELSE ROUND((insatisfactorio * 100.0) / total, 2) END AS porc_insatisfactorio

            FROM conteos_parametros
            ORDER BY dist_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cuadro consolidado de Evaluacion por distrital 2027 - lista de programas // Mod Evaluacion POA
    public function lista_consolidado_evaluacion_programas_trimestral_Distrital($dist_id,$trm_id){
        $sql = "
        WITH consolidado_proyecto AS (
            SELECT 
                eval.dist_id,
                poa.aper_programa,
                eval.trm_id,
                COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos,
                COALESCE(SUM(eval.poa_proceso), 0) AS poa_proceso,
                COALESCE(SUM(eval.poa_no_cumplidos), 0) AS poa_no_cumplidos
            FROM detalle_evaluacion_poa_trimestral eval
            INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id
            WHERE eval.dist_id = $dist_id 
              AND eval.g_id = $this->gestion
              AND eval.trm_id = $trm_id
            GROUP BY 
                eval.dist_id, 
                poa.aper_programa,
                eval.trm_id
        ),
        calculo_porcentajes AS (
            SELECT 
                *,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_proceso * 100.0) / poa_prog, 2) END AS porcentaje_proceso,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND((poa_no_cumplidos * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento,
                CASE WHEN poa_prog = 0 THEN 0.00 ELSE ROUND(((poa_proceso + poa_no_cumplidos) * 100.0) / poa_prog, 2) END AS porcentaje_no_cumplimiento_total
            FROM consolidado_proyecto
        )
        SELECT 
            dist_id,
            trm_id,
            aper_programa,
            poa_prog,
            poa_cumplidos,
            poa_proceso,
            poa_no_cumplidos,
            porcentaje_cumplimiento,
            porcentaje_proceso,
            porcentaje_no_cumplimiento,
            porcentaje_no_cumplimiento_total,

            -- Nombre del Trimestre
            CASE trm_id
                WHEN 1 THEN 'PRIMER TRIMESTRE'
                WHEN 2 THEN 'SEGUNDO TRIMESTRE'
                WHEN 3 THEN 'TERCER TRIMESTRE'
                WHEN 4 THEN 'CUARTO TRIMESTRE'
                ELSE 'SIN RANGO'
            END AS trimestre,

            -- Matriz de Parámetros Calibrada (Rangos continuos sin vacíos decimales)
            CASE 
                WHEN poa_prog = 0 THEN 'SIN PROGRAMACIÓN (0%)'
                WHEN porcentaje_cumplimiento >= 0.00 AND porcentaje_cumplimiento <= 50.00 THEN 'INSATISFACTORIO (0% - 50%)'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'REGULAR (51% - 75%)'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'BUENO (76% - 99%)'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'ÓPTIMO (100%)'
                ELSE 'SIN RANGO'
            END AS parametro,

            -- Colores del Semáforo Nativos
            CASE 
                WHEN poa_prog = 0 OR porcentaje_cumplimiento <= 50.00 THEN 'danger'
                WHEN porcentaje_cumplimiento > 50.00 AND porcentaje_cumplimiento <= 75.00 THEN 'warning'
                WHEN porcentaje_cumplimiento > 75.00 AND porcentaje_cumplimiento < 100.00 THEN 'info'
                WHEN porcentaje_cumplimiento >= 100.00 THEN 'success'
                ELSE 'danger'
            END AS color_semaforo

        FROM calculo_porcentajes
        ORDER BY aper_programa ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cuadro consolidado de Evaluacion por Programas por distrital 2027 - lista de programas // Mod Evaluacion POA
    public function cuadro_consolidado_evaluacion_programas_trimestral_Distrital($dist_id,$trm_id){
        $sql = "
        WITH consolidado_programa AS (
            SELECT 
                eval.dist_id,
                poa.dist_distrital,
                poa.aper_programa,
                eval.trm_id,
                COALESCE(SUM(eval.poa_prog), 0) AS poa_prog,
                COALESCE(SUM(eval.poa_cumplidos), 0) AS poa_cumplidos
            FROM detalle_evaluacion_poa_trimestral eval
            INNER JOIN fn_lista_poa_nacional_sp($this->gestion) AS poa ON poa.proy_id = eval.proy_id
            WHERE eval.dist_id = $dist_id
              AND eval.g_id = $this->gestion
              AND eval.trm_id = $trm_id
            GROUP BY 
                eval.dist_id, 
                poa.dist_distrital,
                poa.aper_programa,
                eval.trm_id
        ),
        porcentajes_programa AS (
            SELECT 
                dist_id,
                dist_distrital,
                aper_programa,
                poa_prog,
                CASE 
                    WHEN poa_prog = 0 THEN 0.00 
                    ELSE ROUND((poa_cumplidos * 100.0) / poa_prog, 2) 
                END AS porc_cump
            FROM consolidado_programa
        ),
        conteos_parametros AS (
            SELECT 
                dist_id,
                UPPER(dist_distrital) AS distrital,
                COUNT(aper_programa) AS total,

                -- Conteo exacto de programas por cada parámetro de calificación
                COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump >= 100.00) AS optimo,
                COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 75.00 AND porc_cump < 100.00) AS bueno,
                COUNT(*) FILTER (WHERE poa_prog > 0 AND porc_cump > 50.00 AND porc_cump <= 75.00) AS regular,
                COUNT(*) FILTER (WHERE poa_prog >= 0 AND porc_cump >= 0.00 AND porc_cump <= 50.00) AS insatisfactorio
            FROM porcentajes_programa
            GROUP BY dist_id, dist_distrital
        )
        SELECT 
            dist_id,
            distrital,
            total,

            -- Cantidades absolutas
            optimo,
            bueno,
            regular,
            insatisfactorio,

            -- Porcentajes para el gráfico de pastel
            CASE WHEN total = 0 THEN 0.00 ELSE ROUND((optimo * 100.0) / total, 2) END AS porc_optimo,
            CASE WHEN total = 0 THEN 0.00 ELSE ROUND((bueno * 100.0) / total, 2) END AS porc_bueno,
            CASE WHEN total = 0 THEN 0.00 ELSE ROUND((regular * 100.0) / total, 2) END AS porc_regular,
            CASE WHEN total = 0 THEN 0.00 ELSE ROUND((insatisfactorio * 100.0) / total, 2) END AS porc_insatisfactorio

        FROM conteos_parametros
        ORDER BY dist_id ASC;";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


}
