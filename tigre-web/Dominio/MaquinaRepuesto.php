<?php

namespace Dominio;

class MaquinaRepuesto
{
    private Maquina $Maquina;
    private Repuesto $Repuesto;

    //GET-SET MAQUINA
    public function getMaquina():Maquina
    {
        return $this->Maquina;
    }
    public function setMaquina(Maquina $Maquina):void
    {
        $this->Maquina = $Maquina;
    } 

    //GET-SET REPUESTO
    public function getRepuesto():Repuesto
    {
        return $this->Repuesto;
    }
    public function setRepuesto(Repuesto $Repuesto):void
    {
        $this->Repuesto = $Repuesto;
    }
}