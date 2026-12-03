<?php

namespace Dominio;

class Multimedia
{
    public int $IDmultimedia;
    public string $URL;
    public int $Tipo;
    public ?string $Descripcion = null;
    public bool $Estado;
}