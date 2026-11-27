<?php

class Vehiculo //se crea la clase 
{
    private $marca; //cada uno de los atributos que tiene la clase de tipo privados para protegerlos y que no se pueda acceder tan fácilmente 
    private $tipo;
    private $estado;

    public function __construct($marca, $tipo, $estado) //es el constructor de nuestra clase por medio del cual se accede a los atributos
    {
        $this->marca = $marca;
        $this->tipo = $tipo;
        $this->estado = $estado;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setMarca($marca)
    {
        $this->marca = $marca;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function mostrarInfo()
    {
        return "Marca: {$this->marca} | Tipo: {$this->tipo} | Estado: {$this->estado}";
    }
}
