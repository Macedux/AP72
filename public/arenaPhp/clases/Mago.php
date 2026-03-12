
    <?php
    class Mago extends Personaje
    {
        protected $mana;

        public function setMana($mana)
        {
            if ($mana < 0) { //por si acaso se apunta mal y pone mana negativo
                $mana = 0;
            }
            $this->mana = $mana;
        }

        public function getMana()
        {
            return $this->mana;
        }

        public function __construct($nombre, $fuerza, $mana = 3)
        {
            parent::__construct($nombre, $fuerza);
            $this->setMana($mana);
        }

        public function atacar(Personaje $objetivo)
        {
            $logDeBatalla = [];
            if ($this->mana > 0) {

                $logDeBatalla[] = "{$this->nombre} lanza Hechizo de Fuego con maná: {$this->mana})";
                for ($i = 0; $i < $this->mana; $i++) {            // Para conseguir hacer un daño proporcional al mana, se puede hacer mediante un for
                    $logDeBatalla[] = parent::atacar($objetivo); //este for se repite en bucle hasta que iguala el mana disponible del mago y por tanto si tiene 3 de mana, golpea 3 veces  
                }                                                // que es lo mismo que hacer a+a+a = 3*a              

                $this->setMana($this->mana - 1);
                $logDeBatalla[] = "Maná restante de {$this->nombre}: {$this->mana}";
            } else {

                $logDeBatalla[] = "{$this->nombre} golpea con el bastón ya que no tiene maná";
                $logDeBatalla[] = parent::atacar($objetivo);
            }
            return implode("<br>", $logDeBatalla);
        }
    }

    ?>

