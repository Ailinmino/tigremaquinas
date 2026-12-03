<?php

namespace Dominio;

require_once __DIR__ . '/Enum/EstadoPublicacion.php';

use Dominio\Enum\EstadoPublicacion;

class Repuesto
{
    private int $IDrepuesto;
    private string $Repuesto;
    private string $Descripcion;
    private EstadoPublicacion $Estado;

    //GET-SET ID REPUESTO
    public function getIDrepuesto():int
    {
        return $this->IDrepuesto;
    }
    public function setIDrepuesto(int $IDrepuesto):void
    {
        $this->IDrepuesto = $IDrepuesto;
    }

    //GET-SET REPUESTO
    public function getRepuesto():string
    {
        return $this->Repuesto;
    } 
    public function setRepuesto(string $Repuesto):void
    {
        $this->Repuesto = $Repuesto;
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