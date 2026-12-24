<?php
class Model_objetivoregion extends CI_Model{
    public function __construct(){
        $this->load->database();
        $this->gestion = $this->session->userData('gestion');
        $this->fun_id = $this->session->userData('fun_id');
        $this->rol = $this->session->userData('rol_id'); /// rol->1 administrador, rol->3 TUE, rol->4 POA
        $this->adm = $this->session->userData('adm'); /// adm->1 Nacional, adm->2 Regional
        $this->dist = $this->session->userData('dist'); /// dist-> id de la distrital
        $this->dist_tp = $this->session->userData('dist_tp'); /// dist_tp->1 Regional, dist_tp->0 Distritales
    }
   
    /* ----- LISTA DE NIEVELES ------*/
    public function list_niveles(){
        $sql = 'select *
                from tipo_nivel
                order by tn_id asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /* ----- LISTA DE UNIDADES,ESTABLECIMIENTOS POR DISTRITAL revisar ------*/
    public function list_unidades($dist_id){
        $sql = 'select *
                from unidad_actividad ua
                Inner Join v_tp_establecimiento as te On te.te_id=ua.te_id
                Inner Join uni_gestion as ug On ug.act_id=ua.act_id
                where ua.dist_id='.$dist_id.' and ua.act_estado!=\'3\' and ug.g_id='.$this->gestion.'
                order by te.tn_id asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }





    /* ----- LISTA DE PROYECTOS DE INVERSION POR REGIONAL (2020) vigente a revisar------*/
    public function list_pinversion($dep_id){
        $sql = 'select p.proy_id,p.proy_codigo,p.proy_nombre,p.proy_estado,p.tp_id,p.proy_sisin,tp.tp_tipo,apg.aper_id,
                        apg.aper_programa,apg.aper_proyecto,apg.aper_actividad,apg.aper_descripcion,apg.tp_obs,aper_observacion,p.proy_pr,p.proy_act,d.dep_departamento
                        from _proyectos as p
                        Inner Join _tipoproyecto as tp On p.tp_id=tp.tp_id
                        Inner Join aperturaproyectos as ap On ap.proy_id=p.proy_id
                        Inner Join aperturaprogramatica as apg On apg.aper_id=ap.aper_id
                        Inner Join _departamentos as d On d.dep_id=p.dep_id
                        where p.estado!=\'3\' and apg.aper_gestion='.$this->gestion.' and p.tp_id=\'1\' and d.dep_id='.$dep_id.'
                        ORDER BY apg.aper_programa,apg.aper_proyecto,apg.aper_actividad asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /* ----- LISTA DE UNIDADES,ESTABLECIMIENTOS POR DISTRITAL Y NIVELES vigente a revisar------*/
    public function list_unidades_distrital_niveles($dist_id,$tn_id){
        if($dist_id==3){ /// la paz
            $sql = 'select *
                from unidad_actividad ua
                Inner Join v_tp_establecimiento as te On te.te_id=ua.te_id
                Inner Join uni_gestion as ug On ug.act_id=ua.act_id
                Inner Join aper_establecimiento as aest On aest.te_id=te.te_id
                Inner Join aperturaprogramatica as apg On apg.aper_id=aest.aper_id

                where (ua.dist_id=3 or ua.dist_id=21) and ua.act_estado!=\'3\' and ug.g_id='.$this->gestion.' and te.tn_id='.$tn_id.' and aest.g_id='.$this->gestion.'
                order by te.tn_id asc';
        }
        else{
            $sql = 'select *
                from unidad_actividad ua
                Inner Join v_tp_establecimiento as te On te.te_id=ua.te_id
                Inner Join uni_gestion as ug On ug.act_id=ua.act_id
                Inner Join aper_establecimiento as aest On aest.te_id=te.te_id
                Inner Join aperturaprogramatica as apg On apg.aper_id=aest.aper_id

                where ua.dist_id='.$dist_id.' and ua.act_estado!=\'3\' and ug.g_id='.$this->gestion.' and te.tn_id='.$tn_id.' and aest.g_id='.$this->gestion.'
                order by te.tn_id asc';
        }

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    /* ----- LISTA TOTALDE DE UNIDADES,ESTABLECIMIENTOS HABILITADOS DE TODOS LOS NIVELES POR REGIONAL------*/
    public function list_unidades_habilitados_regional($dep_id){
        $sql = 'select *
                from unidad_actividad ua
                Inner Join v_tp_establecimiento as te On te.te_id=ua.te_id
                Inner Join uni_gestion as ug On ug.act_id=ua.act_id
                Inner Join _distritales as dist On dist.dist_id=ua.dist_id
                Inner Join aper_establecimiento as aest On aest.te_id=te.te_id
                Inner Join aperturaprogramatica as apg On apg.aper_id=aest.aper_id

                where dist.dep_id='.$dep_id.' and ua.act_estado!=\'3\' and ug.g_id='.$this->gestion.' and aest.g_id='.$this->gestion.'
                order by te.tn_id asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*---------- LISTA DE UNIDADES TOTAL SEGUN REGIONAL --------------*/
    public function list_unidades_total($dep_id){
        $sql = 'select *
                from unidad_actividad ua
                Inner Join v_tp_establecimiento as te On te.te_id=ua.te_id
                Inner Join uni_gestion as ug On ug.act_id=ua.act_id
                Inner Join _distritales as dist On dist.dist_id=ua.dist_id
                where dist.dep_id='.$dep_id.' and ua.act_estado!=\'3\' and ug.g_id='.$this->gestion.' and te.te_id!=\'0\' and te.te_id!=\'21\'
                order by te.tn_id asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /* ----- LISTA DE UNIDADES,ESTABLECIMIENTOS POR DISTRITAL SEGUN EL TIPO DE NIVEL------*/
    public function list_unidades_niveles($dep_id,$tn_id){
        $sql = 'select *
                from unidad_actividad ua
                Inner Join v_tp_establecimiento as te On te.te_id=ua.te_id
                Inner Join uni_gestion as ug On ug.act_id=ua.act_id
                Inner Join _distritales as dist On dist.dist_id=ua.dist_id
                where dist.dep_id='.$dep_id.' and ua.act_estado!=\'3\' and ug.g_id='.$this->gestion.' and te.tn_id='.$tn_id.'
                order by te.te_id,te.tn_id asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }



    /*---------- LISTA OBJETIVOS REGIONALES SEGUN EL OBJETIVO DE GESTION Y REGIONAL (vigente)--------------*/
    public function list_oregional_regional($og_id,$dep_id){
        $sql = 'select *
                from objetivo_programado_mensual opg
                Inner Join objetivo_gestion as og On og.og_id=opg.og_id

                Inner Join objetivos_regionales as oreg On opg.pog_id=oreg.pog_id
                Inner Join indicador as tp On oreg.indi_id=tp.indi_id
                where opg.og_id='.$og_id.' and opg.dep_id='.$dep_id.' and oreg.estado!=\'3\'
                order by oreg.or_codigo,oreg.or_id asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Lista de Form2 x form1 por Regional con su temporalidad 2027 (Vista)
    public function list_form2_regional_x_form1($og_id,$dep_id){
        /*$sql = 'SELECT 
                    oreg.*, 
                    opg.*,
                    og.*,
                    tp.*,
                    
                    -- Selección condicional de campos basada en oreg.or_tp (0 para regular, 1 para pi)
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.nro          ELSE f2_pi.nro          END, 0) AS nro,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm1         ELSE f2_pi.trm1         END, 0) AS trm1,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm2         ELSE f2_pi.trm2         END, 0) AS trm2,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm3         ELSE f2_pi.trm3         END, 0) AS trm3,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm4         ELSE f2_pi.trm4         END, 0) AS trm4,
                    
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm1       ELSE f2_pi.e_trm1       END, 0) AS e_trm1,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm2       ELSE f2_pi.e_trm2       END, 0) AS e_trm2,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm3       ELSE f2_pi.e_trm3       END, 0) AS e_trm3,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm4       ELSE f2_pi.e_trm4       END, 0) AS e_trm4,
                    
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_1  ELSE f2_pi.porc_cump_1  END, 0) AS porc_cump_1,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_2  ELSE f2_pi.porc_cump_2  END, 0) AS porc_cump_2,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_3  ELSE f2_pi.porc_cump_3  END, 0) AS porc_cump_3,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_4  ELSE f2_pi.porc_cump_4  END, 0) AS porc_cump_4,

                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc1    ELSE f2_pi.trm_porc1    END, 0) AS trm_porc1,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc2    ELSE f2_pi.trm_porc2    END, 0) AS trm_porc2,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc3    ELSE f2_pi.trm_porc3    END, 0) AS trm_porc3,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc4    ELSE f2_pi.trm_porc4    END, 0) AS trm_porc4,

                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec1 ELSE f2_pi.trm_porc_ejec1 END, 0) AS trm_porc_ejec1,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec2 ELSE f2_pi.trm_porc_ejec2 END, 0) AS trm_porc_ejec2,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec3 ELSE f2_pi.trm_porc_ejec3 END, 0) AS trm_porc_ejec3,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec4 ELSE f2_pi.trm_porc_ejec4 END, 0) AS trm_porc_ejec4

                FROM objetivo_programado_mensual opg
                INNER JOIN objetivo_gestion og ON og.og_id = opg.og_id
                INNER JOIN objetivos_regionales oreg ON opg.pog_id = oreg.pog_id
                INNER JOIN indicador tp ON oreg.indi_id = tp.indi_id

                -- FUNCIÓN 1: Se activa de manera limpia solo si or_tp = 0
                LEFT JOIN v_trm_cumplimiento_consolidado_form2('.$this->gestion.') f2_reg 
                    ON f2_reg.or_id = oreg.or_id AND f2_reg.prod_priori = 1 AND oreg.or_tp = 0

                -- FUNCIÓN 2: Se activa de manera limpia solo si or_tp = 1
                LEFT JOIN v_trm_cumplimiento_pi_consolidado_form2('.$this->gestion.') f2_pi 
                    ON f2_pi.or_id = oreg.or_id AND f2_pi.prod_priori = 1 AND oreg.or_tp = 1

                WHERE opg.og_id = '.$og_id.' 
                      AND opg.dep_id = '.$dep_id.' 
                      AND oreg.estado != 3
                      AND oreg.or_meta!=0
                ORDER BY oreg.or_codigo ASC, oreg.or_id ASC;';*/

        $sql = 'SELECT * FROM public.f_detalle_operaciones_form2_x_regionales('.$this->gestion.')
                where og_id='.$og_id.' and dep_id='.$dep_id.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


     //// Lista de Form2 x Regional 2027
    public function list_form2_regional_nacional(){
        $sql = 'SELECT * FROM public.f_detalle_operaciones_form2_x_regionales('.$this->gestion.')';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    //// Lista de Form2 x Regional 2027
    public function list_form2_regional_x_regional($dep_id){
        // SELECT opg.dep_id,dep.dep_departamento,
        //             og.og_codigo, 
        //             oreg.*,
        //             tp.*,
                    
        //             -- Selección condicional de campos basada en oreg.or_tp (0 para regular, 1 para pi)
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.nro          ELSE f2_pi.nro          END, 0) AS nro,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm1         ELSE f2_pi.trm1         END, 0) AS trm1,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm2         ELSE f2_pi.trm2         END, 0) AS trm2,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm3         ELSE f2_pi.trm3         END, 0) AS trm3,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm4         ELSE f2_pi.trm4         END, 0) AS trm4,
                    
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm1       ELSE f2_pi.e_trm1       END, 0) AS e_trm1,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm2       ELSE f2_pi.e_trm2       END, 0) AS e_trm2,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm3       ELSE f2_pi.e_trm3       END, 0) AS e_trm3,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm4       ELSE f2_pi.e_trm4       END, 0) AS e_trm4,
                    
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_1  ELSE f2_pi.porc_cump_1  END, 0) AS porc_cump_1,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_2  ELSE f2_pi.porc_cump_2  END, 0) AS porc_cump_2,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_3  ELSE f2_pi.porc_cump_3  END, 0) AS porc_cump_3,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_4  ELSE f2_pi.porc_cump_4  END, 0) AS porc_cump_4,

        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc1    ELSE f2_pi.trm_porc1    END, 0) AS trm_porc1,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc2    ELSE f2_pi.trm_porc2    END, 0) AS trm_porc2,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc3    ELSE f2_pi.trm_porc3    END, 0) AS trm_porc3,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc4    ELSE f2_pi.trm_porc4    END, 0) AS trm_porc4,

        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec1 ELSE f2_pi.trm_porc_ejec1 END, 0) AS trm_porc_ejec1,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec2 ELSE f2_pi.trm_porc_ejec2 END, 0) AS trm_porc_ejec2,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec3 ELSE f2_pi.trm_porc_ejec3 END, 0) AS trm_porc_ejec3,
        //             COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec4 ELSE f2_pi.trm_porc_ejec4 END, 0) AS trm_porc_ejec4

        //         FROM objetivo_programado_mensual opg
        //         INNER JOIN _departamentos dep ON dep.dep_id = opg.dep_id
        //         INNER JOIN objetivo_gestion og ON og.og_id = opg.og_id
        //         INNER JOIN objetivos_regionales oreg ON opg.pog_id = oreg.pog_id
        //         INNER JOIN indicador tp ON oreg.indi_id = tp.indi_id

        //         -- FUNCIÓN 1: Se activa de manera limpia solo si or_tp = 0
        //         LEFT JOIN v_trm_cumplimiento_consolidado_form2(2026) f2_reg 
        //             ON f2_reg.or_id = oreg.or_id AND f2_reg.prod_priori = 1 AND oreg.or_tp = 0

        //         -- FUNCIÓN 2: Se activa de manera limpia solo si or_tp = 1
        //         LEFT JOIN v_trm_cumplimiento_pi_consolidado_form2(2026) f2_pi 
        //             ON f2_pi.or_id = oreg.or_id AND f2_pi.prod_priori = 1 AND oreg.or_tp = 1

        //         WHERE 
                      
        //               og.g_id=2026
        //               AND oreg.estado != 3
        //               AND oreg.or_meta!=0
        //         ORDER BY opg.dep_id,og.og_codigo,oreg.or_codigo ASC, oreg.or_id ASC;


        $sql = 'SELECT * FROM public.f_detalle_operaciones_form2_x_regionales('.$this->gestion.')
                where dep_id='.$dep_id.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }




    /*---- get unidades responsables alineados a Form2 2027 ----*/
    public function get_urep_oregional($or_id){
        $sql = '    
            SELECT p.or_id,poa.proy_id,poa.proy_nombre, poa.tipo,poa.abrev
            from _productos p
            Inner Join _componentes as c On c.com_id=p.com_id
            Inner Join fn_lista_poa_nacional_sp('.$this->gestion.') as poa On c.pfec_id=poa.pfec_id
            where p.or_id='.$or_id.' and p.estado!=3 and p.prod_priori=1
            group by p.or_id,poa.proy_id,poa.proy_nombre, poa.tipo,poa.abrev
            order by poa.proy_id asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cumplimiento Form 2 de todas las regionales 2027 para el reporte Evaluacion form 2 Institucional
    public function consolidado_cumplimiento_formN2_institucional(){
        $sql = '
            SELECT *
            FROM f_cumplimiento_form2_regionales('.$this->gestion.')';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cumplimiento Form 2 (barras) |cod og, cod or| consolidado reporte Evaluacion form 2 Institucional
    public function consolidado_formN2_og_or_institucional(){
        $sql = '
            WITH detalle_operacion_nacional AS (
                SELECT 
                    og.og_id,
                    og.og_codigo,
                    oreg.or_codigo,
                    oreg.or_objetivo,

                    -- Metas Programada y Ejecutada Anual (4to Trimestre)
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm4   ELSE f2_pi.trm4   END, 0)::numeric AS meta_prog_anual,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm4 ELSE f2_pi.e_trm4 END, 0)::numeric AS meta_ejec_anual,

                    -- 1. Porcentajes Trimestrales por regional (redondeados a 2 decimales y con tope 100)
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_1 ELSE f2_pi.porc_cump_1 END, 0)::numeric, 2), 100) AS p_trm1,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_2 ELSE f2_pi.porc_cump_2 END, 0)::numeric, 2), 100) AS p_trm2,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_3 ELSE f2_pi.porc_cump_3 END, 0)::numeric, 2), 100) AS p_trm3,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_4 ELSE f2_pi.porc_cump_4 END, 0)::numeric, 2), 100) AS p_trm4,

                    -- 2. Porcentajes Anuales / Gestión acumulados por regional (redondeados a 2 decimales y con tope 100)
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec1 ELSE f2_pi.trm_porc_ejec1 END, 0)::numeric, 2), 100) AS p_ges1,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec2 ELSE f2_pi.trm_porc_ejec2 END, 0)::numeric, 2), 100) AS p_ges2,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec3 ELSE f2_pi.trm_porc_ejec3 END, 0)::numeric, 2), 100) AS p_ges3,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec4 ELSE f2_pi.trm_porc_ejec4 END, 0)::numeric, 2), 100) AS p_ges4

                FROM objetivo_gestion og
                INNER JOIN objetivo_programado_mensual opg ON opg.og_id = og.og_id
                INNER JOIN objetivos_regionales oreg ON oreg.pog_id = opg.pog_id
                LEFT JOIN v_trm_cumplimiento_consolidado_form2('.$this->gestion.') f2_reg 
                    ON f2_reg.or_id = oreg.or_id AND f2_reg.prod_priori = 1 AND oreg.or_tp = 0
                LEFT JOIN v_trm_cumplimiento_pi_consolidado_form2('.$this->gestion.') f2_pi 
                    ON f2_pi.or_id = oreg.or_id AND f2_pi.prod_priori = 1 AND oreg.or_tp = 1
                WHERE og.g_id = '.$this->gestion.'
                  AND oreg.estado != 3
                  AND oreg.or_meta != 0
            )
            SELECT 
                og_id,
                og_codigo,
                or_codigo,
                MAX(or_objetivo) AS or_objetivo,
                COUNT(*) AS total_regionales,

                -- Sumatoria total nacional de metas programadas y ejecutadas anuales
                ROUND(SUM(meta_prog_anual), 2) AS total_meta_programada,
                ROUND(SUM(meta_ejec_anual), 2) AS total_meta_ejecutada,

                -- Promedio Trimestral consolidado por operación (og_codigo + or_codigo)
                ROUND(COALESCE(AVG(p_trm1), 0), 1) AS cump_trm1,
                ROUND(COALESCE(AVG(p_trm2), 0), 1) AS cump_trm2,
                ROUND(COALESCE(AVG(p_trm3), 0), 1) AS cump_trm3,
                ROUND(COALESCE(AVG(p_trm4), 0), 1) AS cump_trm4,

                -- Promedio Anual / Gestión consolidado por operación (og_codigo + or_codigo)
                ROUND(COALESCE(AVG(p_ges1), 0), 1) AS cump_anual1,
                ROUND(COALESCE(AVG(p_ges2), 0), 1) AS cump_anual2,
                ROUND(COALESCE(AVG(p_ges3), 0), 1) AS cump_anual3,
                ROUND(COALESCE(AVG(p_ges4), 0), 1) AS cump_anual4

            FROM detalle_operacion_nacional
            GROUP BY og_id, og_codigo, or_codigo
            ORDER BY og_codigo ASC, or_codigo ASC;';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    //// Cumplimiento Form 2 (barras) |cod og, cod or| consolidado reporte Evaluacion form 2 Institucional
    public function consolidado_formN2_og_or_institucional_priorizado(){
        $sql = '
            WITH detalle_operacion_nacional AS (
                SELECT 
                    og.og_id,
                    og.og_codigo,
                    oreg.or_codigo,
                    oreg.or_objetivo,

                    -- Metas Programada y Ejecutada Anual (4to Trimestre)
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm4   ELSE f2_pi.trm4   END, 0)::numeric AS meta_prog_anual,
                    COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.e_trm4 ELSE f2_pi.e_trm4 END, 0)::numeric AS meta_ejec_anual,

                    -- 1. Porcentajes Trimestrales por regional (redondeados a 2 decimales y con tope 100)
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_1 ELSE f2_pi.porc_cump_1 END, 0)::numeric, 2), 100) AS p_trm1,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_2 ELSE f2_pi.porc_cump_2 END, 0)::numeric, 2), 100) AS p_trm2,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_3 ELSE f2_pi.porc_cump_3 END, 0)::numeric, 2), 100) AS p_trm3,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.porc_cump_4 ELSE f2_pi.porc_cump_4 END, 0)::numeric, 2), 100) AS p_trm4,

                    -- 2. Porcentajes Anuales / Gestión acumulados por regional (redondeados a 2 decimales y con tope 100)
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec1 ELSE f2_pi.trm_porc_ejec1 END, 0)::numeric, 2), 100) AS p_ges1,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec2 ELSE f2_pi.trm_porc_ejec2 END, 0)::numeric, 2), 100) AS p_ges2,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec3 ELSE f2_pi.trm_porc_ejec3 END, 0)::numeric, 2), 100) AS p_ges3,
                    LEAST(ROUND(COALESCE(CASE WHEN oreg.or_tp = 0 THEN f2_reg.trm_porc_ejec4 ELSE f2_pi.trm_porc_ejec4 END, 0)::numeric, 2), 100) AS p_ges4

                FROM objetivo_gestion og
                INNER JOIN objetivo_programado_mensual opg ON opg.og_id = og.og_id
                INNER JOIN objetivos_regionales oreg ON oreg.pog_id = opg.pog_id
                LEFT JOIN v_trm_cumplimiento_consolidado_form2('.$this->gestion.') f2_reg 
                    ON f2_reg.or_id = oreg.or_id AND f2_reg.prod_priori = 1 AND oreg.or_tp = 0
                LEFT JOIN v_trm_cumplimiento_pi_consolidado_form2('.$this->gestion.') f2_pi 
                    ON f2_pi.or_id = oreg.or_id AND f2_pi.prod_priori = 1 AND oreg.or_tp = 1
                WHERE og.g_id = '.$this->gestion.'
                  AND oreg.estado != 3
                  AND oreg.or_priorizado = 1
                  AND oreg.or_meta != 0
            )
            SELECT 
                og_id,
                og_codigo,
                or_codigo,
                MAX(or_objetivo) AS or_objetivo,
                COUNT(*) AS total_regionales,

                -- Sumatoria total nacional de metas programadas y ejecutadas anuales
                ROUND(SUM(meta_prog_anual), 2) AS total_meta_programada,
                ROUND(SUM(meta_ejec_anual), 2) AS total_meta_ejecutada,

                -- Promedio Trimestral consolidado por operación (og_codigo + or_codigo)
                ROUND(COALESCE(AVG(p_trm1), 0), 1) AS cump_trm1,
                ROUND(COALESCE(AVG(p_trm2), 0), 1) AS cump_trm2,
                ROUND(COALESCE(AVG(p_trm3), 0), 1) AS cump_trm3,
                ROUND(COALESCE(AVG(p_trm4), 0), 1) AS cump_trm4,

                -- Promedio Anual / Gestión consolidado por operación (og_codigo + or_codigo)
                ROUND(COALESCE(AVG(p_ges1), 0), 1) AS cump_anual1,
                ROUND(COALESCE(AVG(p_ges2), 0), 1) AS cump_anual2,
                ROUND(COALESCE(AVG(p_ges3), 0), 1) AS cump_anual3,
                ROUND(COALESCE(AVG(p_ges4), 0), 1) AS cump_anual4

            FROM detalle_operacion_nacional
            GROUP BY og_id, og_codigo, or_codigo
            ORDER BY og_codigo ASC, or_codigo ASC;';

        $query = $this->db->query($sql);
        return $query->result_array();
    }
    ///////*---- PARA LA TEMPORALIDAD DE OPERACIONES SEGUN LAS ACTIVIDADES PRIORIZADAS----*/
    // public function get_temp_or_x_actividades($or_id){
    //     $sql = '    
    //         select p.or_id,SUM(pm.enero) m1,SUM(pm.febrero) m2,SUM(pm.marzo) m3,SUM(pm.abril) m4,SUM(pm.mayo) m5,SUM(pm.junio) m6,SUM(pm.julio) m7,SUM(pm.agosto) m8,SUM(pm.septiembre) m9,SUM(pm.octubre) m10,SUM(pm.noviembre) m11,SUM(pm.diciembre) m12
    //         from _productos p
    //         Inner Join vista_productos_temporalizacion_programado_dictamen as pm On pm.prod_id=p.prod_id
    //         Inner Join _componentes as c On c.com_id=p.com_id
    //         Inner Join lista_poa_nacional('.$this->gestion.') as poa On c.pfec_id=poa.pfec_id
    //         where p.or_id='.$or_id.' and p.estado!=\'3\' and p.prod_priori!=\'1\'
    //         group by p.or_id';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }


    /*---------- LISTA OBJETIVOS REGIONALES SEGUN EL OBJETIVO DE GESTION Y REGIONAL (GRAFICO)--------------*/
    // public function list_oregional_regional_graf2($og_id,$dep_id){
    //     $sql = 'select *
    //             from objetivo_programado_mensual opg
    //             Inner Join objetivo_gestion as og On og.og_id=opg.og_id

    //             Inner Join objetivos_regionales as oreg On opg.pog_id=oreg.pog_id
    //             Inner Join indicador as tp On oreg.indi_id=tp.indi_id
    //             where opg.og_id='.$og_id.' and opg.dep_id='.$dep_id.' and oreg.estado!=\'3\' and oreg.or_meta!=\'0\'
    //             order by oreg.or_codigo,oreg.or_id asc';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*---------- LISTA TEMPORALIDAD OREGIONALES a borrar ------------*/
    // public function get_temporalidad_oregional($or_id,$tn_id){
    //     $sql = 'select *
    //             from objetivo_regional_programado orp
    //             Inner Join unidad_actividad as ua On ua.act_id=orp.act_id
    //             Inner Join v_tp_establecimiento as te On ua.te_id=te.te_id
    //             Inner Join _distritales as dist On ua.dist_id=dist.dist_id
    //             where orp.or_id='.$or_id.' and orp.g_id='.$this->gestion.' and te.tn_id='.$tn_id.'
    //             order by te.tn_id,orp.por_id asc';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*---------- GET OBJETIVO REGIONAL 2027 --------------*/
    public function get_objetivosregional($or_id){
        $sql = 'SELECT 
                oreg.or_id,
                oreg.or_objetivo,
                oreg.indi_id,
                oreg.or_indicador,
                oreg.or_producto,
                oreg.or_resultado,
                oreg.or_linea_base,
                oreg.or_meta,
                oreg.or_verificacion,
                oreg.g_id,
                oreg.estado,
                oreg.or_codigo,
                oreg.or_meta,
                oreg.or_tp,
                oreg.or_observacion,
                oreg.tp_meta,
                ogp.pog_id,
                ogp.og_id,
                ogp.dep_id,
                ogp.prog_fis,
                og.og_codigo,
                og.og_objetivo,
                og.og_indicador,
                og.og_producto,
                og.og_resultado,
                og.og_meta,
                og.og_verificacion,
                og.og_unidad,
                og.estado,
                ae.acc_id,
                ae.obj_id,
                ae.acc_descripcion

                from objetivos_regionales oreg
                Inner Join objetivo_programado_mensual as ogp On ogp.pog_id=oreg.pog_id
                Inner Join objetivo_gestion as og On og.og_id=ogp.og_id
                Inner Join _acciones_estrategicas as ae On ae.acc_id=og.acc_id
                where oreg.or_id='.$or_id.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*---------- GET UNIDAD PROGRAMADO aun en uso en el modulo del pei--------------*/
    public function get_unidad_programado($or_id,$act_id){
        $sql = 'select *
                from objetivo_regional_programado
                where or_id='.$or_id.' and act_id='.$act_id.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*----- SUMA METAS POR OBJETIVO DE GESTION Y REGIONAL aun disponible en el modulo del pei-----*/
    public function sum_meta_oregional($og_id,$dep_id){
        $sql = 'select opg.og_id,opg.dep_id,SUM(oreg.or_meta) meta
                from objetivo_programado_mensual opg
                Inner Join objetivos_regionales as oreg On opg.pog_id=oreg.pog_id
                where opg.og_id='.$og_id.' and opg.dep_id='.$dep_id.' and oreg.estado!=\'3\'
                group by opg.og_id,opg.dep_id';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    // /*----- SUMA META OBJETIVO REGIONAL revisar a optimizar asun en uso en el modulo del pei-----*/
    public function sum_oregional($or_id){
        $sql = 'select or_id,SUM(prog_fis) suma_meta
                from objetivo_regional_programado
                where or_id='.$or_id.'
                group by or_id';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*----- LISTA DE ACTIVIDADES EN EL OBJETIVO REGIONAL revisar-----*/
    // public function list_actividades_oregional($or_id){
    //     $sql = 'select *
    //             from objetivo_regional_programado
    //             where or_id='.$or_id.'
    //             order by act_id asc';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*----- GET OBJETIVO REGIONAL PROGRAMADO -----*/
    // public function get_pregional_programado($por_id){
    //     $sql = 'select *
    //             from objetivo_regional_programado orp
    //             Inner Join objetivos_regionales as oreg On oreg.or_id=orp.or_id
    //             Inner Join objetivo_programado_mensual as ogp On ogp.pog_id=oreg.pog_id
    //             Inner Join objetivo_gestion as og On og.og_id=ogp.og_id
    //             where orp.por_id='.$por_id.' and oreg.g_id='.$this->gestion.'';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*----- GET UNIDAD/ESTABLECIMIENTO EN OBJETIVO REGIONAL (GASTO CORRIENTE) aun vigente en programacion poa inversion -----*/
    public function get_unidad_pregional_programado($act_id){
        $sql = ' select *
              from objetivo_regional_programado orp
              Inner Join objetivos_regionales as oreg On oreg.or_id=orp.or_id
              Inner Join objetivo_programado_mensual as ogp On ogp.pog_id=oreg.pog_id
              Inner Join objetivo_gestion as og On og.og_id=ogp.og_id
              Inner Join _objetivos_estrategicos as oe On oe.obj_id=og.oe_id
              Inner Join aperturaprogramatica as apg On apg.aper_id=og.aper_id
              where orp.act_id='.$act_id.' and oreg.g_id='.$this->gestion.'
              order by og.og_codigo,oreg.or_codigo asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*----- GET VINCULO PROYECTO - OBJETIVO REGIONAL -----*/
    public function get_proyecto_oregional($proy_id,$por_id){
        $sql = 'select *
                from proy_oregional
                where proy_id='.$proy_id.' and por_id='.$por_id.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*----- LISTA VINCULO PROYECTO - OBJETIVO REGIONAL revisar -----*/
    public function list_proyecto_oregional($proy_id){
        $sql = 'SELECT *
                from proy_oregional por
                Inner Join objetivo_regional_programado as orp On orp.por_id=por.por_id
                Inner Join objetivos_regionales as obr On obr.or_id=orp.or_id
                Inner Join objetivo_programado_mensual as opm On obr.pog_id=opm.pog_id
                Inner Join objetivo_gestion as og On og.og_id=opm.og_id 
                Inner Join _objetivos_estrategicos as oe On oe.obj_id=og.oe_id
                Inner Join aperturaprogramatica as apg On apg.aper_id=og.aper_id
                where por.proy_id='.$proy_id.' and obr.estado!=\'3\' and og.g_id='.$this->gestion.'
                order by og.og_codigo,obr.or_codigo asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*----- GET VINCULO PROYECTO - OBJETIVO REGIONAL -----*/
    public function get_alineacion_proyecto_oregional($proy_id,$og_codigo,$or_codigo){
        $sql = 'select *
                from proy_oregional por
                Inner Join objetivo_regional_programado as orp On orp.por_id=por.por_id
                Inner Join objetivos_regionales as obr On obr.or_id=orp.or_id
                Inner Join objetivo_programado_mensual as opm On obr.pog_id=opm.pog_id
                Inner Join objetivo_gestion as og On og.og_id=opm.og_id
                Inner Join _objetivos_estrategicos as oe On oe.obj_id=og.oe_id
                Inner Join aperturaprogramatica as apg On apg.aper_id=og.aper_id
                where por.proy_id='.$proy_id.' and og.og_codigo='.$og_codigo.' and obr.or_codigo='.$or_codigo.' and obr.estado!=\'3\' and og.g_id='.$this->gestion.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    /*----- GET DATOS OBJETIVO REGIONAL ATRAVES DE PROG. FIS DE OBJ. GESTION -----*/
     public function get_oregional_por_progfis($pog_id){
        $sql = 'select *
                from objetivo_programado_mensual opg
                Inner Join _departamentos as dep on dep.dep_id = opg.dep_id
                Inner Join objetivos_regionales as obr on obr.pog_id = opg.pog_id
                where opg.pog_id='.$pog_id.'';

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    /*========= CONSOLIDADO POA (2020) =================*/
    /*----- GRUPO DE OBJETIVOS REGIONALES -----*/
    public function grupo_objetivos_regionales(){
        $sql = 'select or_codigo
                from objetivos_regionales
                where estado!=\'3\' and g_id='.$this->gestion.'
                group by or_codigo
                order by or_codigo asc';

        $query = $this->db->query($sql);
        return $query->result_array();
    }




/////// EVALUACION DE OBJETIVOS REGIONALES (OPERACIONES) 2022

    /*---- lista Objetivo Regional General ----*/
    // public function lista_objetivosregionales_general(){
    //     $sql = 'select opge.*,oge.*,ae.*,oe.*,oreg.*
    //             from objetivo_gestion oge
    //             Inner Join objetivo_programado_mensual as opge on opge.og_id = oge.og_id
    //             Inner Join objetivos_regionales as oreg on oreg.pog_id = opge.pog_id

    //             Inner Join _acciones_estrategicas as ae on ae.acc_id = oge.acc_id
    //             Inner Join _objetivos_estrategicos as oe on oe.obj_id = ae.obj_id

    //             where oge.g_id='.$this->gestion.'
    //             order by oge.og_codigo,oreg.or_codigo asc';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*----- Obtiene suma de metas priorizados (meta acumulado) vigente-----*/
    // public function get_suma_meta_form4_x_oregional($or_id){
    //     $sql = '
    //     select p.or_id, SUM(p.prod_meta) as meta_prog_actividades, COUNT(p.or_id) nro
    //     from _productos p
    //     Inner Join _componentes as c On c.com_id=p.com_id
    //     Inner Join _proyectofaseetapacomponente as pfe On pfe.pfec_id=c.pfec_id
    //     Inner Join aperturaprogramatica as apg On apg.aper_id=pfe.aper_id
    //     where p.or_id='.$or_id.' and apg.aper_gestion='.$this->gestion.' and p.estado!=\'3\' and p.prod_priori=\'1\' and apg.aper_estado!=\'3\'
    //     group by p.or_id';

    //     $query = $this->db->query($sql);

    //     return $query->result_array();
    // }

    /*----- Obtiene suma de metas priorizados (meta Recurrentes y trimestral)-----*/
    // public function get_suma_meta_form4_x_oregional_recurrentes($or_id,$tipo_meta){
    //     $sql = '
    //     select pr.or_id, SUM(pr.prod_meta) suma, COUNT(pr.or_id) nro, round((SUM(pr.prod_meta)/COUNT(pr.or_id)),2) meta_prog_actividades
    //     from _productos pr
    //     Inner Join _componentes as c On c.com_id=pr.com_id
    //     Inner Join _proyectofaseetapacomponente as pfe On pfe.pfec_id=c.pfec_id
    //     Inner Join aperturaprogramatica as apg On apg.aper_id=pfe.aper_id
    //     where pr.or_id='.$or_id.' and pr.estado!=\'3\' and pr.prod_priori=\'1\' and pr.indi_id=\'2\' and pr.mt_id='.$tipo_meta.' and apg.aper_gestion='.$this->gestion.' and apg.aper_estado!=\'3\'
    //     group by pr.or_id';

    //     $query = $this->db->query($sql);

    //     return $query->result_array();
    // }


    /*----- verif lista actividades alineados (todos)-----*/
    // public function get_lista_form4_alineado_x_oregional_todos($or_id){
    //     $sql = '
    //     select *
    //     from _productos pr
    //     Inner Join _componentes as c On c.com_id=pr.com_id
    //     Inner Join _proyectofaseetapacomponente as pfe On pfe.pfec_id=c.pfec_id
    //     Inner Join aperturaprogramatica as apg On apg.aper_id=pfe.aper_id
    //     where pr.or_id='.$or_id.' and pr.estado!=\'3\' and pr.prod_priori=\'1\' and apg.aper_gestion='.$this->gestion.' and apg.aper_estado!=\'3\'';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*----- verif lista actividades alineados (todos)-----*/
/*   public function get_lista_form4_alineado_x_oregional_todos__recurrente_trimestral($or_id,$mt_id){
        $sql = '
        select *
        from _productos
        where or_id='.$or_id.' and prod_priori=\'1\' and estado!=\'3\' and mt_id='.$mt_id.'';

        $query = $this->db->query($sql);

        return $query->result_array();
    }*/


    /*----- get suma meta de actividades alineados a operacion (todos)-----*/
    // public function get_suma_meta_form4_alineado_x_oregional_todos($or_id){
    //     $sql = '
    //     select pr.or_id, SUM(pr.prod_meta) suma_meta
    //     from _productos pr
    //     Inner Join _componentes as c On c.com_id=pr.com_id
    //     Inner Join _proyectofaseetapacomponente as pfe On pfe.pfec_id=c.pfec_id
    //     Inner Join aperturaprogramatica as apg On apg.aper_id=pfe.aper_id
    //     where pr.or_id='.$or_id.' and pr.estado!=\'3\' and pr.prod_priori=\'1\' and apg.aper_gestion='.$this->gestion.' and apg.aper_estado!=\'3\'
    //     GROUP BY pr.or_id';

    //     $query = $this->db->query($sql);

    //     return $query->result_array();
    // }

    /*----- get suma meta de actividades alineados a operacion (recurrentes trimestral)-----*/
/*    public function get_suma_meta_form4_alineado_x_oregional_todos_recurrente_trimestral($or_id,$mt_id){
        $sql = '
        select or_id, SUM(prod_meta) suma_meta
        from _productos
        where or_id='.$or_id.' and prod_priori=\'1\' and estado!=\'3\' and mt_id='.$mt_id.'
        group by or_id';
        
        $query = $this->db->query($sql);

        return $query->result_array();
    }*/


    /*-- GET Objetivo Regional --*/
    // public function get_form2_oregional($or_id){
    //     $sql = 'select *
    //             from objetivos_regionales
    //             where or_id='.$or_id.' and g_id='.$this->gestion.'';

    //     $query = $this->db->query($sql);

    //     return $query->result_array();
    // }


    /*-- verifica si existe registro de temporalidad de Objetivos Regionales (revisando)--*/
    // public function verif_temporalidad_oregional($or_id){
    //     $sql = 'select *
    //             from temp_trm_prog_objetivos_regionales
    //             where or_id='.$or_id.' and g_id='.$this->gestion.'';

    //     $query = $this->db->query($sql);

    //     return $query->result_array();
    // }

    /*-- Get valor por trimestre Programado Objetivo Regional revisando --*/
/*    public function get_trm_temporalidad_prog_oregional($or_id,$trm_id){
        $sql = 'select *
                from temp_trm_prog_objetivos_regionales
                where or_id='.$or_id.' and g_id='.$this->gestion.' and trm_id='.$trm_id.'';

        $query = $this->db->query($sql);

        return $query->result_array();
    }*/

    // /*-- Suma meta Total Programado por Operacion (Objetivo Regional) Gasto Corriente revisando--*/
    // public function get_trm_temporalidad_prog_total_oregional($or_id){
    //     $sql = 'select SUM(pg_fis) total_prog
    //             from temp_trm_prog_objetivos_regionales
    //             where or_id='.$or_id.' and g_id='.$this->gestion.'';

    //     $query = $this->db->query($sql);

    //     return $query->result_array();
    // }


    // /*-- Get valor por trimestre Ejecutado Objetivo Regional revisando --*/
    // public function get_trm_temporalidad_ejec_oregional($or_id,$trm_id){
    //     $sql = 'select *
    //             from temp_trm_ejec_objetivos_regionales
    //             where or_id='.$or_id.' and g_id='.$this->gestion.' and trm_id='.$trm_id.'';

    //     $query = $this->db->query($sql);

    //     return $query->result_array();
    // }


    /*-- Get valor por trimestre Ejecutado Objetivo Regional a nivel INSTITUCIONAL (ejecutado a la Gestion)--*/
    // public function get_ejec_form2_institucional($og_codigo,$or_codigo){
    //     if($this->gestion>2024){ /// Gestion 2025
    //         $sql = 'select opge.g_id,og.og_codigo, oreg.or_codigo, SUM(temejec.ejec_fis) ejecutado
    //             from temp_trm_ejec_objetivos_regionales temejec
    //             Inner Join objetivos_regionales as oreg on oreg.or_id = temejec.or_id
    //             Inner Join objetivo_programado_mensual as opge on opge.pog_id = oreg.pog_id
    //             Inner Join objetivo_gestion as og on og.og_id = opge.og_id
    //             where oreg.estado!=\'3\' and opge.g_id='.$this->gestion.' and og.og_codigo='.$og_codigo.' and oreg.or_codigo='.$or_codigo.'  and oreg.or_priorizado=\'1\'
    //             group by opge.g_id,og.og_codigo, oreg.or_codigo
    //             order by opge.g_id,og.og_codigo, oreg.or_codigo asc';
    //     }
    //     else{
    //         $sql = 'select opge.g_id,og.og_codigo, oreg.or_codigo, SUM(temejec.ejec_fis) ejecutado
    //             from temp_trm_ejec_objetivos_regionales temejec
    //             Inner Join objetivos_regionales as oreg on oreg.or_id = temejec.or_id
    //             Inner Join objetivo_programado_mensual as opge on opge.pog_id = oreg.pog_id
    //             Inner Join objetivo_gestion as og on og.og_id = opge.og_id
    //             where oreg.estado!=\'3\' and opge.g_id='.$this->gestion.' and og.og_codigo='.$og_codigo.' and oreg.or_codigo='.$or_codigo.'
    //             group by opge.g_id,og.og_codigo, oreg.or_codigo
    //             order by opge.g_id,og.og_codigo, oreg.or_codigo asc';
    //     }
        

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }


    /*-- Get valor por trimestre Ejecutado Objetivo Regional a nivel INSTITUCIONAL (ejecutado al Trimestre)--*/
    // public function get_ejec_form2_institucional_al_trimestre($og_codigo,$or_codigo,$trimestre){
    //     if($this->gestion>2024){
    //         $sql = 'select opge.g_id,og.og_codigo, oreg.or_codigo, SUM(temejec.ejec_fis) ejecutado
    //             from temp_trm_ejec_objetivos_regionales temejec
    //             Inner Join objetivos_regionales as oreg on oreg.or_id = temejec.or_id
    //             Inner Join objetivo_programado_mensual as opge on opge.pog_id = oreg.pog_id
    //             Inner Join objetivo_gestion as og on og.og_id = opge.og_id
    //             where oreg.estado!=\'3\' and opge.g_id='.$this->gestion.' and og.og_codigo='.$og_codigo.' and oreg.or_codigo='.$or_codigo.' and (temejec.trm_id>\'0\' and temejec.trm_id<='.$trimestre.') and oreg.or_priorizado=\'1\'
    //             group by opge.g_id,og.og_codigo, oreg.or_codigo
    //             order by opge.g_id,og.og_codigo, oreg.or_codigo asc';
    //     }
    //     else{
    //         $sql = 'select opge.g_id,og.og_codigo, oreg.or_codigo, SUM(temejec.ejec_fis) ejecutado
    //             from temp_trm_ejec_objetivos_regionales temejec
    //             Inner Join objetivos_regionales as oreg on oreg.or_id = temejec.or_id
    //             Inner Join objetivo_programado_mensual as opge on opge.pog_id = oreg.pog_id
    //             Inner Join objetivo_gestion as og on og.og_id = opge.og_id
    //             where oreg.estado!=\'3\' and opge.g_id='.$this->gestion.' and og.og_codigo='.$og_codigo.' and oreg.or_codigo='.$or_codigo.' and (temejec.trm_id>\'0\' and temejec.trm_id<='.$trimestre.')
    //             group by opge.g_id,og.og_codigo, oreg.or_codigo
    //             order by opge.g_id,og.og_codigo, oreg.or_codigo asc';
    //     }


    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }


    /*-- Obtiene suma total por trimestre para armar la tenporalidad por Objetivo Regional (Programacion) --*/
    // public function get_suma_trimestre_para_oregional($or_id,$trimestre){
    //     $mes_ini=0; $mes_final=3;

    //     if($trimestre==2) {
    //       $mes_ini=3; $mes_final=6;
    //     }
    //     elseif ($trimestre==3) {
    //       $mes_ini=6; $mes_final=9;
    //     }
    //     elseif ($trimestre==4) {
    //       $mes_ini=9; $mes_final=12;
    //     }


    //     $sql = '
    //     select p.or_id,SUM(pprog.trm) trimestre
    //     from _productos p
    //     Inner Join _componentes as c On c.com_id=p.com_id
    //     Inner Join _proyectofaseetapacomponente as pfe On pfe.pfec_id=c.pfec_id
    //     Inner Join aperturaprogramatica as apg On apg.aper_id=pfe.aper_id
    //     Inner Join (
    //         select prod_id, SUM(pg_fis) trm
    //         from prod_programado_mensual
    //         where g_id='.$this->gestion.' and (m_id>'.$mes_ini.' and m_id<='.$mes_final.') and pg_fis!=\'0\'
    //         group by prod_id
    //     ) as pprog On pprog.prod_id=p.prod_id
    //     where p.or_id='.$or_id.' and apg.aper_gestion='.$this->gestion.' and p.estado!=\'3\' and p.prod_priori=\'1\' and apg.aper_estado!=\'3\'
    //     group by p.or_id';

    //     $query = $this->db->query($sql);

    //     return $query->result_array();
    // }


    /*-- Obtiene suma total por trimestre para armar la tenporalidad por Objetivo Regional (Ejecucion) --*/
    // public function get_suma_trimestre_ejecucion_oregional($or_id,$trimestre){
    //     $mes_ini=0; $mes_final=3;

    //     if($trimestre==2) {
    //       $mes_ini=3; $mes_final=6;
    //     }
    //     elseif ($trimestre==3) {
    //       $mes_ini=6; $mes_final=9;
    //     }
    //     elseif ($trimestre==4) {
    //       $mes_ini=9; $mes_final=12;
    //     }


    //     $sql = '
    //     select p.or_id,SUM(pprog.trm) trimestre
    //     from _productos p
    //     Inner Join _componentes as c On c.com_id=p.com_id
    //     Inner Join _proyectofaseetapacomponente as pfe On pfe.pfec_id=c.pfec_id
    //     Inner Join aperturaprogramatica as apg On apg.aper_id=pfe.aper_id
    //     Inner Join (
    //         select prod_id, SUM(pejec_fis) trm
    //         from prod_ejecutado_mensual
    //         where g_id='.$this->gestion.' and (m_id>'.$mes_ini.' and m_id<='.$mes_final.') and pejec_fis!=\'0\'
    //         group by prod_id
    //     ) as pprog On pprog.prod_id=p.prod_id
    //     where p.or_id='.$or_id.' and apg.aper_gestion='.$this->gestion.' and p.estado!=\'3\' and p.prod_priori=\'1\' and apg.aper_estado!=\'3\'
    //     group by p.or_id';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }


    /*-- Get Lista de Actividades Priorizados --*/
/*    public function get_lista_form_priorizados_x_oregional($or_id){
        $sql = '
        select apg.*,p.*,ua.*,te.*,dist.*,tpsa.*,sa.*,pr.*
        from _productos pr
        Inner Join _componentes as c On c.com_id=pr.com_id
        Inner Join _proyectofaseetapacomponente as pfe On pfe.pfec_id=c.pfec_id
        Inner Join aperturaprogramatica as apg On apg.aper_id=pfe.aper_id
        Inner Join _proyectos as p On p.proy_id=pfe.proy_id
        Inner Join unidad_actividad as ua On ua.act_id=p.act_id
        Inner Join v_tp_establecimiento as te On te.te_id=ua.te_id
        Inner Join _distritales as dist On dist.dist_id=p.dist_id
        Inner Join servicios_actividad as sa On sa.serv_id=c.serv_id
        Inner Join tipo_subactividad as tpsa On tpsa.tp_sact=c.tp_sact
     
        where pr.or_id='.$or_id.' and apg.aper_gestion='.$this->gestion.' and pr.estado!=\'3\' and pr.prod_priori=\'1\' and apg.aper_estado!=\'3\' and pfe.pfec_estado=\'1\'
        order by apg.aper_programa,apg.aper_proyecto,apg.aper_actividad,sa.serv_cod,pr.prod_cod asc';

        $query = $this->db->query($sql);

        return $query->result_array();
    }*/


    //// REPORTE DE EVALUACION POA FORMUALRIO 2 - INSTITUCIONAL -----
    /*-- OBTIENE LA SUMATORIA TOTAL PROGRAMADO FORMULARIO 2 A LA GESTION institucional --*/
    // public function get_suma_total_prog_form2_institucional(){
    //     $sql = '
    //             select opge.g_id,SUM(temprog.pg_fis) programado_total
    //             from temp_trm_prog_objetivos_regionales temprog
    //             Inner Join objetivos_regionales as oreg on oreg.or_id = temprog.or_id
    //             Inner Join objetivo_programado_mensual as opge on opge.pog_id = oreg.pog_id
    //             where oreg.estado!=\'3\' and opge.g_id='.$this->gestion.'
    //             group by opge.g_id';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*-- OBTIENE LA SUMATORIA TOTAL EJECUTADO FORMULARIO 2 A LA GESTION institucional --*/
    // public function get_suma_total_ejec_form2_institucional(){
    //     $sql = '
    //             select opge.g_id,SUM(temejec.ejec_fis) ejecutado_total
    //             from temp_trm_ejec_objetivos_regionales temejec
    //             Inner Join objetivos_regionales as oreg on oreg.or_id = temejec.or_id
    //             Inner Join objetivo_programado_mensual as opge on opge.pog_id = oreg.pog_id
    //             where oreg.estado!=\'3\' and opge.g_id='.$this->gestion.'
    //             group by opge.g_id';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*-- OBTIENE LA SUMATORIA PROGRAMADO FORMULARIO 2 AL TRIMESTRE institucional --*/
    // public function get_suma_trimestre_prog_form2_institucional($trimestre){
    //     $sql = '
    //         select temprog.trm_id,opge.g_id,SUM(temprog.pg_fis) prog
    //         from temp_trm_prog_objetivos_regionales temprog
    //         Inner Join objetivos_regionales as oreg on oreg.or_id = temprog.or_id
    //         Inner Join objetivo_programado_mensual as opge on opge.pog_id = oreg.pog_id
    //         where oreg.estado!=\'3\' and temprog.trm_id='.$trimestre.' and opge.g_id='.$this->gestion.'
    //         group by temprog.trm_id,opge.g_id';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }

    /*-- OBTIENE LA SUMATORIA EJECUTADO FORMULARIO 2 AL TRIMESTRE institucional --*/
    // public function get_suma_trimestre_ejec_form2_institucional($trimestre){
    //     $sql = '
    //         select temejec.trm_id,opge.g_id,SUM(temejec.ejec_fis) ejec
    //         from temp_trm_ejec_objetivos_regionales temejec
    //         Inner Join objetivos_regionales as oreg on oreg.or_id = temejec.or_id
    //         Inner Join objetivo_programado_mensual as opge on opge.pog_id = oreg.pog_id
    //         where oreg.estado!=\'3\' and temejec.trm_id='.$trimestre.' and opge.g_id='.$this->gestion.'
    //         group by temejec.trm_id,opge.g_id';

    //     $query = $this->db->query($sql);
    //     return $query->result_array();
    // }


}