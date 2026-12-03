<?php

namespace Dominio;

class Categoria
{
    private int $IDcategoria;
    private string $Categoria;
    private bool $Estado;

    //GET-SET ID CATEGORIA
    public function getIDcategoria():int
    {
        return $this->IDcategoria;
    }
    public function setIDcategoria(int $IDcategoria):void
    {
        $this->IDcategoria = $IDcategoria;
    }
    //GET-SET CATEGORIA
    public function getCategoria():string
    {
        return $this->Categoria;
    }    
    public function setCategoria(string $Categoria):void
    {
        $this->Categoria = $Categoria;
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