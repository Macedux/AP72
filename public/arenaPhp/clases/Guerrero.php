
    <?php
    class Guerrero extends Personaje
    {

        protected $espada;

        public function __construct($nombre, $fuerza, $espada)
        {
            parent::__construct($nombre, $fuerza);
            $this->espada = $espada;
        }

        public function setEspada($espada)
        {
            $this->espada = $espada;
        }

        public function getEspada()
        {
            return $this->espada;
        }

        public function atacar(Personaje $objetivo) 
        {

            $logDeBatalla = [];
            if (rand(0, 1) === 1) {
                $logDeBatalla[] = "¡Crítico! {$this->nombre} ataca con su {$this->espada} haciendo doble daño";
                $logDeBatalla[] = parent::atacar($objetivo); 
                $logDeBatalla[] = parent::atacar($objetivo);// asi logramos un x2 
            } else {
                $logDeBatalla[] = "{$this->nombre} falla el ataque con su {$this->espada}";
            }
            return implode("<br>", $logDeBatalla);
        }
        public function curarse() //Aqui el objetivo es uno mismo Y SOLO EL GUERRERO -BALANCE DEL JUEGO - en principio no lo pedía pero me parecía iteresante (pedí permiso por correo)
        {

            $logDeBatalla[] = parent::curarse();


            return implode("<br>", $logDeBatalla);
        }
    }


    ?>

