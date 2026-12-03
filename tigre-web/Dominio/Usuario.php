<?php

namespace Dominio;

require_once __DIR__ . '/Enum/RolUsuario.php';

use Dominio\Enum\RolUsuario;

class Usuario
{
     private int $IDusuario;
     private string $NombreUsuario;
     private string $EmailUsuario;
     private string $PasswordHash;
     private RolUsuario $Rol;
     private bool $Estado;
     private ?\DateTime $UltimoAcceso = null;

    //GET-SET ID USUARIO
     public function getIDusuario(): int
    {
        return $this->IDusuario;
    }
    public function setIDusuario(int $IDusuario): void
    {
        $this->IDusuario = $IDusuario;
    }

    //GET-SET NOMBRE USUARIO
    public function getNombreUsuario(): string
    {
        return $this->NombreUsuario;
    }
    public function setNombreUsuario(string $NombreUsuario): void
    {
        $this->NombreUsuario = $NombreUsuario;
    }

    //GET-SET EMAIL USUARIO
    public function getEmailUsuario():string
    {
        return $this->EmailUsuario;
    }
    public function setEmailUsuario(string $EmailUsuario):void
    {
        $this->EmailUsuario = $EmailUsuario;
    }

    //GET-SET PASSWORDHASH
    public function getPasswordHash():string
    {
        return $this->PasswordHash;
    }
    public function setPasswordHash(string $PasswordHash):void
    {
        $this->PasswordHash = $PasswordHash;
    }

    //GET-SET ROL
    public function getRol():RolUsuario
    {
        return $this->Rol;
    }
    
    public function setRol(RolUsuario $Rol):void
    {
        $this->Rol = $Rol;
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

    //GET-SET ULTIMOACCESO
    public function getUltimoAcceso():?\DateTime
    {
        return $this->UltimoAcceso;
    }
    public function setUltimoAcceso(?\DateTime $UltimoAcceso):void
    {
        $this->UltimoAcceso = $UltimoAcceso;
    }
}