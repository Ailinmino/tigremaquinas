<?php

namespace Dominio\Enum;

enum RolUsuario: int
{
    case Administrador = 1;
    case Colaborador = 2;
}