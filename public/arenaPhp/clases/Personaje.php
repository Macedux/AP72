
    <?php
    class Personaje
    {
        protected $nombre; // Propiedad protegida de tipo string
        protected $vida; // Propiedad protegida de tipo int
        protected $fuerza; // Propiedad protegida de tipo int, valor entre 1 y 3

        public function setNombre($nombre)
        {
            $this->nombre = $nombre;
        }
        public function getNombre()
        {
            return $this->nombre;
        }
        public function setVida($vida)
        {
            if ($vida < 0) { //Esto hace que la vida no sea negativa (nota de diseño : no queremos aplastarlo)
                $vida = 0;
            }
            $this->vida = $vida;
        }
        public function getVida()
        {
            return $this->vida;
        }
        public function setFuerza($fuerza)
        {
            if ($fuerza < 1) { //Aqui nos aseguramos que el valor entre 1 y 3
                $fuerza = 1;
            } elseif ($fuerza > 3) {
                $fuerza = 3;
            }
            $this->fuerza = $fuerza;
        }
        public function getFuerza()
        {
            return $this->fuerza;
        }
        public function __construct($nombre, $fuerza)
        { 
            $this->nombre = $nombre;
            $this->setVida(100); //Establecemos la vida en 100 no hace falta pasarla por el constructor ya que TODOS tienen vida 100
            $this->setFuerza($fuerza); //Al pasarlo por set aseguramos que la funcion del set se active
        }
        public function atacar(Personaje $objetivo)
        {
           
            $vidaActual = $objetivo->getVida();
            $danyoBase = $this->fuerza * 10;
            $vidaNueva = $vidaActual - $danyoBase;
            $objetivo->setVida($vidaNueva);
            return "{$this->nombre} ataca a {$objetivo->getNombre()} y hace {$danyoBase} daño. "
                . "Vida de {$objetivo->getNombre()}: {$objetivo->getVida()}";
        }
        public function curarse() //Aqui el objetivo es uno mismo por tanto esta vacío
        {

            $vidaActual =  $this->getVida();
            $curacion = $this->fuerza * 5;
            $vidaNueva = $vidaActual + $curacion;
            if ($vidaNueva > 100) { //Revisamos que la nueva vida no supere los 100 puntos
                $vidaNueva = 100;
            }
            $this->setVida($vidaNueva); //Hacemos un set para la vida nueva es this para que el objetivo sea uno mismo
            return " {$this->nombre} se cura {$curacion} puntos de vida en un acto de cobardía.";
        }
    }
    ?>

