<?php

namespace Dominio\Enum;

enum EstadoPublicacion: int
{
    case Inactivo = 0;
    case Activo = 1;
    case Pendiente = 2;
    case Rechazado = 3;
}