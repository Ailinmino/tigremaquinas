<?php

namespace Dominio;

require_once __DIR__ . '/Enum/EstadoPublicacion.php';

use Dominio\Enum\EstadoPublicacion;

class Maquina
{
    private int $IDmaquina;
    private string $Modelo;
    private Categoria $Categoria;
    private string $Descripcion;
    private EstadoPublicacion $Estado;

    //GET-SET IDMAQUINA
    public function getIDmaquina():int
    {
        return $this->IDmaquina;
    }
    public function setIDmaquina(int $IDmaquina):void
    {
        $this->IDmaquina = $IDmaquina;
    }

    //GET-SET MODELO
    public function getModelo():string
    {
        return $this->Modelo;
    }
    public function setModelo(string $Modelo):void
    {
        $this->Modelo = $Modelo;
    }

    //GET-SET CATEGORIA
    public function getCategoria():Categoria
    {
        return $this->Categoria;
    }
    public function setCategoria(Categoria $Categoria):void
    {
        $this->Categoria = $Categoria;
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