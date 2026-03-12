<!DOCTYPE html>
<html>

<head>
    <title> ⚔️ Arena Php ⚔️</title> 

    <style>
        .hero {
            height: 300px;
            background:
                linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.25)),
                url("img/hero.jpg");
            background-size: cover;
            background-position: center;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;

            background: linear-gradient(to bottom,
                    #f8f3c7ff,
                    #381d01be);
        }

        h1 {
            text-align: center;
            font-family: 'MedievalSharp', serif;
            font-size: 42px;
            color: #3b2a16;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
            padding: 0px;
        }

        p {
            max-width: 700px;
            margin: 30px auto;
            padding: 0px;
            text-align: center;
            /* Tipografía más “antigua” */
            font-family: 'MedievalSharp', serif;
            color: #3b2a16;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
            font-size: 18px;
            line-height: 1.6;
        }

        .participantes {
            max-width: 700px;
            margin: 30px auto;
            padding: 20px;
            text-align: center;

            /* Color base  */
            background:
                radial-gradient(circle at top left, rgba(0, 0, 0, 0.08), transparent 40%),
                radial-gradient(circle at bottom right, rgba(0, 0, 0, 0.08), transparent 40%),
                #ebd6a6ff;

            /* Bordes  */
            border: 2px solid #c9a86a;
            border-radius: 12px;

            /* Sombra  */
            box-shadow:
                0 4px 10px rgba(0, 0, 0, 0.25),
                inset 0 0 30px rgba(0, 0, 0, 0.08);

            /* Tipografía  */
            font-family: 'MedievalSharp', serif;
            color: #3b2a16;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.4);
            font-size: 18px;
            line-height: 1.6;
            /* Ligera inclinación  */
            transform: rotate(-0.2deg);
        }

        .footer {
            height: 200px;
            background:
                linear-gradient(rgba(0, 0, 0, 0.81), rgba(0, 0, 0, 0.15)),
                url("img/footer.jpg");
            background-size: cover;
            background-position: center;
        }
    </style>
</head>

<body>
    <h1>🏰⚔️ Arena PHP ⚔️🏰</h1>
    <section class="hero">

    </section>

    <?php
    require_once 'autoload.php'; // Con esto invocamos la clase
    $combatientes = [];

    $combatientes[] = new Guerrero("Rufus", 3, 'Espada'); 

    $combatientes[] = new Guerrero("Titus", 1, 'Mandoble'); 

    $combatientes[] = new Guerrero("Belisario", 2, 'Mayal'); 

    $combatientes[] = new Guerrero("Noctivago", 3, 'Garras relámpago'); 

    $combatientes[] = new Mago("Gandolfini", 6);//Aqui la variable esta fuera de rango"adrede" para que la funcion del set lo ajuste

    $combatientes[] = new Mago("Sarumono", 2); 
    
    $combatientes[] = new Mago("Efluvus", 0); //Aqui la variable esta fuera de rango"adrede" para que la funcion del set lo ajuste
    
    $combatientes[] = new Mago("Brujero", 100); //Aqui la variable esta fuera de rango"adrede" para que la funcion del set lo ajuste

    function mostrarParticipantes($combatientes)//funcion1 LISTAR
    {
        $desfile = [];
        foreach ($combatientes as $combatiente) {

            $clase = get_class($combatiente); //Recogemos la clase  y la apuntamos en el array de desfile, el if es para que en caso de ser guerrero darle una espada, no lo pide pero queda más visible con los emojis y el armamento de cada uno.
            if ($combatiente instanceof Guerrero) {
                $desfile[] = $combatiente->getNombre() . " | " . $clase . " ⚔️ 🛡️" . " | Vida: " . $combatiente->getVida() . " | Armamento: " . $combatiente->getEspada();
            } else {
                $desfile[] = $combatiente->getNombre() . " | " . $clase . "🧙‍♂️ 🔥" . " | Vida: " . $combatiente->getVida() . " | Armamento: Bastón de mago";
            }
        }

        return implode("<br>", $desfile);
    }

        //Funcion 2  El combate
    function combatir($combatientes)
    {

        $batalla = [];


        do {
            $personajeA = $combatientes[array_rand($combatientes)]; //  Seleccionamos un personaje distinto del array
            $personajeB = $combatientes[array_rand($combatientes)]; //Para aumentar el numero de peleas crear variable $personajeC
        } while ($personajeA === $personajeB);//Hacemos el do para meter la condicion y asegurarnos que se da, y el while es para que se haga hasta que coincidan en caso de coincidir se corta, asi evitamos que se 
                                              //pegue a uno mismo


        $batalla[] = "Combate entre {$personajeA->getNombre()} y {$personajeB->getNombre()}"; 
        $turnos = 3; //Con esto podemos modificar el numero de turnos en la batalla
        for ($i = 1; $i <= $turnos; $i++) {
            $batalla[] = "<br><strong>Ronda $i</strong>";
            $clasePersonajeA = get_class($personajeA);//Variables  para luego identificar si es guerrero en caso de curarse
            $clasePersonajeB = get_class($personajeB);
            if ($personajeA->getVida() > 0) {
                if($clasePersonajeA === "Guerrero" && $personajeA->getVida() <= 50){ //Aqui no lo pide pero me pareció interesante que se implemente curarse SI el guerrero esta por debajo de 50 puntos de vida.
                    $batalla[] = $personajeA->curarse();
                } else {
                    $batalla[] = $personajeA->atacar($personajeB);
                }
                
            }

            if ($personajeB->getVida() > 0) {// Importante, no se puede poner elseif porque sino no hay simultaneidad y buscamos que B contraataque 
                if($clasePersonajeB === "Guerrero" && $personajeB->getVida() <= 50){
                    $batalla[] = $personajeB->curarse();
                } else {
                    $batalla[] = $personajeB->atacar($personajeA);
                }
            }

            $batalla[] = "Los puntos de vida de {$personajeA->getNombre()} son: {$personajeA->getVida()} ";
            $batalla[] = "Los puntos de vida de {$personajeB->getNombre()} son: {$personajeB->getVida()} ";

            if ($personajeA->getVida() === 0 || $personajeB->getVida() === 0) {
                break; //Hacemos un corte por si lo ha avasallado antes del turno 3 (nota de diseño de juego los magos pueden estar muy fuertes)
            }
        }

       
        if ($personajeA->getVida() > $personajeB->getVida()) {  // Resultado del combate
            $batalla[] = "<br><strong> Gana {$personajeA->getNombre()}</strong>";
        } elseif ($personajeB->getVida() > $personajeA->getVida()) {
            $batalla[] = "<br> <strong>Gana {$personajeB->getNombre()}</strong>";
        } else {
            $batalla[] = "<br> <strong>Empate</strong>";
        }

        return implode("<br>", $batalla);
    }


    ?>
    <div class="participantes">
        <h2>Combatientes</h2>
        <?php echo mostrarParticipantes($combatientes); ?>
    </div>
    <div class="participantes">
        <h2>Campo de batalla</h2>
        <?php

        echo combatir($combatientes); ?>
    </div>
    <footer class="footer"></footer>
</body>

</html>