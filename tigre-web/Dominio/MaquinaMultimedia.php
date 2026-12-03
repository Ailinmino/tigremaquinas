<?php

namespace Dominio;

class MaquinaMultimedia
{
    private Maquina $Maquina;
    private Multimedia $Multimedia;
    private int $Orden;

    //GET-SET MAQUINA
    public function getMaquina():Maquina
    {
        return $this->Maquina;
    }
    public function setMaquina(Maquina $Maquina):void
    {
        $this->Maquina = $Maquina;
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