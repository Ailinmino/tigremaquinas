<?php

namespace Dominio;

class MaquinaAccesorio
{
    private Maquina $Maquina;
    private Accesorio $Accesorio;

    //GET-SET MAQUINA
    public function getMaquina():Maquina
    {
        return $this->Maquina;
    }
    public function setMaquina(Maquina $Maquina):void
    {
        $this->Maquina = $Maquina;
    }

    //GET-SET ACCESORIO
    public function getAccesorio():Accesorio
    {
        return $this->Accesorio;
    }
    public function setAccesorio(Accesorio $Accesorio):void
    {
        $this->Accesorio = $Accesorio;
    }    
}