<?php

namespace Dominio\Enum;

enum AccionAuditoria: int
{
    case Alta = 1;
    case Modificacion = 2;
    case Baja = 3;
}