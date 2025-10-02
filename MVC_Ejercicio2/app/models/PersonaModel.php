<?php
    namespace app\models;

    use DateTime;
    use lib\Database;
    use PDO;

    class PersonaModel{

        public string $nombre;
        public int $teléfono;
        public string $fecha_de_nacimiento; 
        public string $dirección;

        public static function getPersonas(){
            $con = Database::getConnection();
            
            $stmt = $con->query("SELECT * FROM estudiante");
            $personas = [];
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                $persona = new PersonaModel();
                $persona->nombre = $row["nombre"];
                $persona->teléfono = (int)$row["teléfono"]; 
                $persona->fecha_de_nacimiento = $row["fecha de nacimiento"]; 
                $persona->dirección = $row["dirección"];

                $personas[] = $persona;
            }

            return $personas;
        }


        public static function addPersona(array $persona){
            $conn = Database::getConnection();
            
            $stmt = $conn->prepare("INSERT INTO estudiante (nombre, teléfono, `fecha de nacimiento`, dirección) VALUES (?, ?, ?, ?)");
            
            $stmt->bindParam(1, $persona["nombre"]);
            $stmt->bindParam(2, $persona["teléfono"]);
            $stmt->bindParam(3, $persona["fecha de nacimiento"]); 
            $stmt->bindParam(4, $persona["dirección"]);

            return $stmt->execute();
        }

        public static function deletePersona($id){
            $conn = Database::getConnection();
            $stmt = $conn->prepare("DELETE FROM estudiante WHERE nombre = ?");
            $stmt->bindParam(1, $id);

            return $stmt->execute();
        }


        public static function editPersona($id, array $persona){
            $conn = Database::getConnection();
           
            $stmt = $conn->prepare("UPDATE estudiante SET nombre = ? ,teléfono = ? ,`fecha de nacimiento` = ? ,dirección = ? WHERE nombre = ?");

            $stmt->bindParam(1, $persona["nombre"]);
            $stmt->bindParam(2, $persona["teléfono"]);
            $stmt->bindParam(3, $persona["fecha de nacimiento"]);
            $stmt->bindParam(4, $persona["dirección"]);
            $stmt->bindParam(5, $id);

            return $stmt->execute();
        }

        public static function getPersonaById($id){
            $conn = Database::getConnection();

            $stmt = $conn->prepare("SELECT * FROM estudiante WHERE nombre = ?");
            $stmt->execute([$id]);

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $persona = new PersonaModel();
                $persona->nombre = $row["nombre"];
                $persona->teléfono = (int)$row["teléfono"];
                $persona->fecha_de_nacimiento = $row["fecha de nacimiento"];
                $persona->dirección = $row["dirección"];
                return $persona;
            }
            
            return null; 
        }
    }