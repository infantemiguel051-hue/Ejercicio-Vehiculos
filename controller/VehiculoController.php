<?php
// Importación de Modelos
require_once __DIR__ . "/../model/Vehiculo.php";
require_once __DIR__ . "/../model/Auto.php";
require_once __DIR__ . "/../model/Moto.php";

// Importación de Vista
require_once __DIR__ . "/../view/VistaVehiculo.php";

class VehiculoController
{
    private VistaVehiculo $vista;
    /**
     * @param VistaVehiculo $vista
     */
    public function __construct(VistaVehiculo $vista)
    {
        $this->vista = $vista;
    }

    // DEMOSTRACIÓN 

    public function demostrar()
    {
        $this->vista->mostrarTitulo("Demostración de POO - Vehículos MVC ADSO 3314171");
        $vehiculos = array(
            new Vehiculo("Genérica", "Vehículo", "Disponible"),
            new Auto("Ford", "Nuevesitico", 2),
            new Auto("VolksWagen", "Usado", 5),
            new Auto("Yamaha", "Nuevo", 150),
            new Auto("Suzuki", "En Reparación", 250),
        );

        $this->vista->mostrarSeparador();

        foreach ($vehiculos as $vehiculo) {
            $this->vista->mostrarVehiculo($vehiculo);
        }

        $this->vista->mostrarSeparador();
    }
}
