<?php

namespace Dominio;

class Multimedia
{
    private int $IDmultimedia;
    private string $URL;
    private int $Tipo;
    private ?string $Descripcion = null;
    private bool $Estado;

    //GET-SET ID MULTIMEDIA
    public function getIDmultimedia():int
    {
        return $this->IDmultimedia;
    }
    public function setIDmultimedia(int $IDmultimedia):void
    {
        $this->IDmultimedia = $IDmultimedia;
    }

    //GET-SET URL
    public function getURL():string
    {
        return $this->URL;
    }
    public function setURL(string $URL):void
    {
        $this->URL=$URL;
    }

    //GET-SET TIPO
    public function getTipo():int
    {
        return $this->Tipo;
    }
    public function setTipo(int $Tipo):void
    {
        $this->Tipo = $Tipo;
    }
    //GET-SET DESCRIPCION
    public function getDescripcion():?string
    {
        return $this->Descripcion;
    }
    public function setDescripcion(?string $Descripcion):void
    {
        $this->Descripcion = $Descripcion;
    }

    //GET-SET ESTADO
    public function getEstado():bool
    {
        return $this->Estado;
    }
    public function setEstado(bool $Estado):void
    {
        $this->Estado = $Estado;
    }
}