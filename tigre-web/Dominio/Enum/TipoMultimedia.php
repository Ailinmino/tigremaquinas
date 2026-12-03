<?php

namespace Dominio\Enum;

enum TipoMultimedia: int
{
    case Imagen = 1;
    case Video = 2;
    case PDF = 3;
}