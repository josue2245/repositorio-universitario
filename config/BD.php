<?php
    class bd{
        private $db;

        public function __construct(){
                $this->db=Conectar::conexion();
        
        if ($this -> db == null) {
            throw new Exception("No se pudo conectar a la baase de datos");
        }
}
        
        public function existeRegistro($sql){
            //funcion utilizada para verificar si los datos existen
            $resultado = $this->db->query($sql);
            //Ejecucion de la consulta SQL
            if($resultado->num_rows > 0){
                $valor= 1; //existen registros
            }else{
                $valor= 0; //no existen registros
            }
            return $valor;
        }

        public function abc($sql){
            $resultado = $this->db->query($sql);
            if($resultado == TRUE){
                return true; // Éxito
            }else{
                return false; // Error
            }
        }

        public function mostrarCampo($sql, $campo){
            $resultado=$this->db->query($sql);
            if($resultado->num_rows > 0){
                while($row=$resultado->fetch_assoc()){
                    $valor = $row[$campo];


                }

            }else{
                $valor="vacio";
            }

            return $valor;

        }
    }

?>
