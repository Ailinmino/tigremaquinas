<?php

namespace Negocio;
require_once __DIR__ . '/../Dominio/Usuario.php';
require_once __DIR__ . '/../Dominio/Enum/RolUsuario.php';
require_once __DIR__ . '/../Servicio/AccesoDatos.php';

use Dominio\Usuario;
use Dominio\Enum\RolUsuario;
use Servicio\AccesoDatos;

class UsuarioNegocio
{
    //ALTA
    public function agregarUsuario(Usuario $nuevo, string $password):void
    {
        $this->validarPassword($password);
        $this->validarUsuario($nuevo);
        
        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();
            $datos->setConsulta("INSERT INTO Usuario(NombreUsuario, EmailUsuario, PasswordHash, Rol, Estado) VALUES (:NombreUsuario, :EmailUsuario, :PasswordHash, :Rol, :Estado)");
            
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $nuevo->setPasswordHash($hash);
            
            $datos->setParametro(":NombreUsuario", $nuevo->getNombreUsuario());
            $datos->setParametro(":EmailUsuario", $nuevo->getEmailUsuario());
            $datos->setParametro(":PasswordHash", $nuevo->getPasswordHash());
            $datos->setParametro(":Rol", $nuevo->getRol()->value);
            $datos->setParametro(":Estado", (int)$nuevo->getEstado());
            
            $datos->ejecutarAccion();
            
            $datos->confirmarTransaccion();
            
        }
        catch (\Throwable $ex)
        {
            $datos->cancelarTransaccion();
            throw $ex;
        }
        finally
        {
            $datos->cerrarConexion();
        }
    }
    //BAJA
    public function eliminarUsuario(int $IDusuario):void
    {
        if ($IDusuario <= 0)
        {
            throw new \Exception("El ID del usuario no es valido.");
        }

        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();

            $datos->setConsulta("UPDATE Usuario SET Estado = 0 WHERE IDusuario = :IDusuario");
            $datos->setParametro(":IDusuario", $IDusuario);

            $datos->ejecutarAccion();

            $datos->confirmarTransaccion();

        }
        catch (\Throwable $ex)
        {
            $datos->cancelarTransaccion();
            throw $ex;
        }
        finally
        {
            $datos->cerrarConexion();
        }
    }
    //MODIFICAR
    public function modificarUsuario(Usuario $usuario):void
    {
        $this->validarUsuario($usuario);

        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();

            $datos->setConsulta("UPDATE Usuario SET NombreUsuario = :NombreUsuario, EmailUsuario = :EmailUsuario, Rol = :Rol, Estado = :Estado WHERE IDusuario = :IDusuario");

            $datos->setParametro(":NombreUsuario", $usuario->getNombreUsuario());
            $datos->setParametro(":EmailUsuario", $usuario->getEmailUsuario());
            $datos->setParametro(":Rol", $usuario->getRol()->value);
            $datos->setParametro(":Estado", (int)$usuario->getEstado());
            $datos->setParametro(":IDusuario", $usuario->getIDusuario()); 

            $datos->ejecutarAccion();

            $datos->confirmarTransaccion();
        }
        catch (\Throwable $ex)
        {
            $datos->cancelarTransaccion();
            throw $ex;
        }
        finally
        {
            $datos->cerrarConexion();
        }
    }
    //LISTAR
    public function listar(): array
    {
        $lista = [];
        $datos = new AccesoDatos();

        try
        {
            $datos->setConsulta("SELECT IDusuario, NombreUsuario, EmailUsuario, Rol, Estado, UltimoAcceso FROM Usuario");
            $datos->ejecutarLectura();

            while ($fila = $datos->getLector()->fetch())
            {
                $usuario = new Usuario();

                $usuario->setIDusuario((int)$fila["IDusuario"]);
                $usuario->setNombreUsuario((string)$fila["NombreUsuario"]);
                $usuario->setEmailUsuario((string)$fila["EmailUsuario"]);
                $usuario->setRol(RolUsuario::from((int)$fila["Rol"]));
                $usuario->setEstado((bool)$fila["Estado"]);

                $usuario->setUltimoAcceso(
                    $fila["UltimoAcceso"] !== null
                    ? new \DateTime($fila["UltimoAcceso"])
                    : null
                );

                $lista[] = $usuario;
            }

            return $lista;
        }
        catch (\Exception $ex)
        {
            throw $ex;
        }
        finally
        {
            $datos->cerrarConexion();
        }
    }
    //REACTIVAR
    public function reactivarUsuario(int $IDusuario):void
    {
        if ($IDusuario <= 0)
        {
            throw new \Exception("El ID del usuario no es valido.");
        }

        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();

            $datos->setConsulta("UPDATE Usuario SET Estado = 1 WHERE IDusuario = :IDusuario");
            $datos->setParametro(":IDusuario", $IDusuario);

            $datos->ejecutarAccion();

            $datos->confirmarTransaccion();

        }
        catch (\Throwable $ex)
        {
            $datos->cancelarTransaccion();
            throw $ex;
        }
        finally
        {
            $datos->cerrarConexion();
        }
    }

    //BUSCAR POR ID
    public function obtenerPorId(int $IDusuario):?Usuario
    {
        $datos = new AccesoDatos();

        try
        {
            $datos->setConsulta("SELECT IDusuario, NombreUsuario, EmailUsuario, Rol, Estado, UltimoAcceso FROM Usuario WHERE IDusuario = :IDusuario");

            $datos->setParametro(":IDusuario", $IDusuario);

            $datos->ejecutarLectura();

            if ($fila = $datos->getLector()->fetch())
            {
                $usuario = new Usuario();

                $usuario->setIDusuario((int)$fila["IDusuario"]);
                $usuario->setNombreUsuario((string)$fila["NombreUsuario"]);
                $usuario->setEmailUsuario((string)$fila["EmailUsuario"]);
                $usuario->setRol(RolUsuario::from((int)$fila["Rol"]));
                $usuario->setEstado((bool)$fila["Estado"]);

                $usuario->setUltimoAcceso(
                    $fila["UltimoAcceso"] !== null
                    ? new \DateTime($fila["UltimoAcceso"])
                    : null
                );

                return $usuario;
            }

            return null;
        }
        catch (\Exception $ex)
        {
            throw $ex;
        }
        finally
        {
            $datos->cerrarConexion();
        }
    }

    //VALIDACIONES
    //VALIDAR PASSWORD
    private function validarPassword(string $password):void
    {
        if (mb_strlen($password) < 8)
        {
            throw new \Exception("La contraseña debe tener al menos 8 caracteres.");
        }

        if (strlen($password) > 72)
        {
            throw new \Exception("La contraseña supera el limite de 72 bytes.");
        }

        if (str_contains($password, "\0"))
        {
            throw new \Exception("La contraseña contiene caracteres no permitidos.");
        }
    }
    //VALIDAR USUARIO
    private function validarUsuario(Usuario $usuario):void
    {
        if (trim($usuario->getNombreUsuario()) === "")
        {
            throw new \Exception("El nombre del usuario es obligatorio.");
        }

        if (mb_strlen($usuario->getNombreUsuario()) > 50)
        {
            throw new \Exception("El nombre no puede superar los 50 caracteres.");
        }

        if (!preg_match("/\A[\p{L} ]+\z/u", $usuario->getNombreUsuario()))
        {
            throw new \Exception("El nombre solo puede contener letras.");
        }

        if (!filter_var($usuario->getEmailUsuario(), FILTER_VALIDATE_EMAIL))
        {
            throw new \Exception("El correo electronico no es valido.");
        }

        if (mb_strlen($usuario->getEmailUsuario()) > 100)
        {
            throw new \Exception("El correo no puede superar los 100 caracteres.");
        }
    }
}