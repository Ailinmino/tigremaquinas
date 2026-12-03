<?php

namespace Dominio;

class AccesorioMultimedia
{
    private Accesorio $Accesorio;
    private Multimedia $Multimedia;
    private int $Orden;

    //GET-SET ACCESORIO
    public function getAccesorio():Accesorio
    {
        return $this->Accesorio;
    }
    public function setAccesorio(Accesorio $Accesorio):void
    {
        $this->Accesorio = $Accesorio;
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