<?php

namespace Dominio;

class RepuestoMultimedia
{
    private Repuesto $Repuesto;
    private Multimedia $Multimedia;
    private int $Orden;

    //GET-SET REPUESTO
    public function getRepuesto():Repuesto
    {
        return $this->Repuesto;
    }
    public function setRepuesto(Repuesto $Repuesto):void
    {
        $this->Repuesto = $Repuesto;
    }

    //GET-SET MULTIMEDIA
    public function getMultimedia():Multimedia
    {
        return $this->Multimedia;
    }
    public function setMultimedia(Multimedia $Multimedia):void
    {
        $this->Multimedia = $Multimedia;
    }
    
    //GET-SET ORDEN
    public function getOrden():int
    {
        return $this->Orden;
    }
    public function setOrden(int $Orden):void
    {
        $this->Orden = $Orden;
    }  
}