<?php

namespace Dominio;

class Maquina
{
    public int $IDmaquina;
    public string $Modelo;
    public Categoria $Categoria;
    public string $Descripcion;
    public int $Estado;
}