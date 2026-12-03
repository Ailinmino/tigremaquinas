<?php

namespace Dominio;

require_once __DIR__ . '/Enum/EstadoPublicacion.php';

use Dominio\Enum\EstadoPublicacion;

class Accesorio
{
    private int $IDaccesorio;
    private string $Accesorio;
    private string $Descripcion;
    private EstadoPublicacion $Estado;

    //GET-SET ID ACCESORIO
    public function getIDaccesorio(): int
    {
        return $this->IDaccesorio;
    }
    public function setIDaccesorio(int $IDaccesorio):void
    {
        $this->IDaccesorio = $IDaccesorio;
    }

    //GET-SET ACCESORIO
    public function getAccesorio():string
    {
        return $this->Accesorio;
    }
    public function setAccesorio(string $Accesorio):void
    {
        $this->Accesorio = $Accesorio;
    }

    //GET-SET DESCRIPCION
    public function getDescripcion():string
    {
        return $this->Descripcion;
    }
    public function setDescripcion(string $Descripcion):void
    {
        $this->Descripcion = $Descripcion;
    }

    //GET-SET ESTADO
    public function getEstado():EstadoPublicacion
    {
        return $this->Estado;
    }

    public function setEstado(EstadoPublicacion $Estado):void
    {
        $this->Estado = $Estado;
    }
}