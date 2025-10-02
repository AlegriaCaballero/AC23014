<?php
    namespace app\controllers;
    use app\models\PersonaModel;
    
    class CrudController{
      
        public function index(){
            
            $personas = PersonaModel::getPersonas();
            return $this->view("InicioView", ["titulo" => "Listado de Personas", "personas" => $personas]);
        }

        
        public function add(){

            $persona = array(
                "nombre" => $_POST['nombre'],
                "teléfono" => (int)$_POST['teléfono'], 
                
                "fecha de nacimiento" => $_POST['fecha_de_nacimiento'], 
                "dirección" => $_POST['dirección']
            );
            
            if(PersonaModel::addPersona($persona)){
                
                header("Location: /MVC_Ejercicio2/public"); 
                exit(); 
            }
            
            return $this->view("InicioView", ["titulo" => "Error", "error" => "Ocurrió un error al añadir a la persona"]);
        }

        /**
         * Elimina una persona por su identificador (nombre).
         * @param string $id El identificador (nombre) de la persona a eliminar.
         */
        public function delete($id){
            if(PersonaModel::deletePersona($id)){
                header("Location: /MVC_Ejercicio2/public");
                exit();
            }
            return $this->view("InicioView", ["titulo" => "Error", "error" => "Ocurrió un error al eliminar la persona"]);
        }

        /**
         * Muestra la persona para su edición.
         * @param string $id El identificador (nombre) de la persona a editar.
         */
        public function edit($id){
            $persona = PersonaModel::getPersonaById($id);
            if($persona !== null){
                
                return $this->view("InicioView", ["titulo" => "Editar Persona", "persona" => $persona]);
            }
           
            return $this->view("InicioView", ["titulo" => "Error", "error" => "Ocurrió un error al obtener la persona para edición o no fue encontrada"]);
        }


        public function editSendchanges(){
            
            $id = $_POST['id_original']; 
            
            
            $persona = array(
                'nombre' => $_POST['nombre'],
                'teléfono' => (int)$_POST['teléfono'],
                
                'fecha de nacimiento' => $_POST['fecha_de_nacimiento'], 
                'dirección' => $_POST['dirección']
            );
            
            
            if(PersonaModel::editPersona($id, $persona)){
                header('Location: /MVC_Ejercicio2/public');
                exit();
            }
            return $this->view("InicioView", ["titulo" => 'Error', "error" => 'Error al editar la persona']);
        }


        public function view($vista, $data = []){
            if(file_exists("../app/views/".$vista.".php")){
                extract($data);
                ob_start();
                include("../app/views/".$vista.".php");
                $content = ob_get_clean();
                return $content;
            }
            else{
                echo "Archivo de vista no encontrado... (../views/$vista.php)";
            }
        }
    }
?>