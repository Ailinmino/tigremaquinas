<?php

namespace Negocio;

require_once __DIR__ . '/../Dominio/Multimedia.php';
require_once __DIR__ . '/../Dominio/Enum/TipoMultimedia.php';
require_once __DIR__ . '/../Servicio/AccesoDatos.php';

use Dominio\Multimedia;
use Dominio\Enum\TipoMultimedia;
use Servicio\AccesoDatos;

class MultimediaNegocio
{
    //ALTA
    public function agregarMultimedia(Multimedia $nuevo):void
    {
        $this->validarMultimedia($nuevo);

        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();
            $datos->setConsulta("INSERT INTO Multimedia (URL, Tipo, Descripcion, Estado) VALUES (:URL, :Tipo, :Descripcion, :Estado)");

            $datos->setParametro(":URL", $nuevo->getURL());
            $datos->setParametro(":Tipo", $nuevo->getTipo()->value);
            $datos->setParametro(":Descripcion", $nuevo->getDescripcion());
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
    public function eliminarMultimedia(int $IDmultimedia):void
    {
        if($IDmultimedia <= 0)
        {
            throw new \Exception ("El ID del archivo no es valido.");
        }
        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();

            $datos->setConsulta("UPDATE Multimedia SET Estado = 0 WHERE IDmultimedia = :IDmultimedia");
            $datos->setParametro(":IDmultimedia", $IDmultimedia);

            $datos->ejecutarAccion();

            $datos->confirmarTransaccion();
        }
        catch(\Throwable $ex)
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
    public function modificarMultimedia(Multimedia $multimedia):void
    {
        $this->validarMultimedia($multimedia);

        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();
            $datos->setConsulta("UPDATE Multimedia SET URL = :URL, Tipo = :Tipo, Descripcion = :Descripcion, Estado = :Estado WHERE IDmultimedia = :IDmultimedia");

            $datos->setParametro(":URL", $multimedia->getURL());
            $datos->setParametro(":Tipo", $multimedia->getTipo()->value);
            $datos->setParametro(":Descripcion", $multimedia->getDescripcion());
            $datos->setParametro(":Estado", (int)$multimedia->getEstado());
            $datos->setParametro(":IDmultimedia", $multimedia->getIDmultimedia());

            $datos->ejecutarAccion();

            $datos->confirmarTransaccion();
        }
        catch(\Throwable $ex)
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
            $datos->setConsulta("SELECT IDmultimedia, URL, Tipo, Descripcion, Estado FROM Multimedia");
            $datos->ejecutarLectura();

            while($fila = $datos->getLector()->fetch())
            {
                $multimedia = new Multimedia();

                $multimedia->setIDmultimedia((int)$fila["IDmultimedia"]);
                $multimedia->setURL((string)$fila["URL"]);
                $multimedia->setTipo(TipoMultimedia::from((int)$fila["Tipo"]));
                $multimedia->setDescripcion($fila["Descripcion"]);
                $multimedia->setEstado((bool)$fila["Estado"]);

                $lista[] = $multimedia;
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
    public function reactivarMultimedia(int $IDmultimedia):void
    {
       if($IDmultimedia <= 0)
        {
            throw new \Exception ("El ID del archivo no es valido.");
        }
        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();

            $datos->setConsulta("UPDATE Multimedia SET Estado = 1 WHERE IDmultimedia = :IDmultimedia");
            $datos->setParametro(":IDmultimedia", $IDmultimedia);

            $datos->ejecutarAccion();

            $datos->confirmarTransaccion();
        }
        catch(\Throwable $ex)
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
    public function obtenerPorId(int $IDmultimedia):?Multimedia
    {
        $datos = new AccesoDatos();

        try
        {
            $datos->setConsulta("SELECT IDmultimedia, URL, Tipo, Descripcion, Estado FROM Multimedia WHERE IDmultimedia = :IDmultimedia");

            $datos->setParametro(":IDmultimedia", $IDmultimedia);

            $datos->ejecutarLectura();

            if($fila = $datos->getLector()->fetch())
            {
                $multimedia = new Multimedia();

                $multimedia->setIDmultimedia((int)$fila["IDmultimedia"]);
                $multimedia->setURL((string)$fila["URL"]);
                $multimedia->setTipo(TipoMultimedia::from((int)$fila["Tipo"]));
                $multimedia->setDescripcion($fila["Descripcion"]);
                $multimedia->setEstado((bool)$fila["Estado"]);

                return $multimedia;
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
    private function validarMultimedia(Multimedia $multimedia):void
    {
        if(trim($multimedia->getURL()) === "")
        {
            throw new \Exception("La URL es obligatoria.");
        }
        if(mb_strlen($multimedia->getURL()) > 500)
        {
            throw new \Exception("La URL no puede superar los 500 caracteres.");
        }
        if($multimedia->getDescripcion() !== null && mb_strlen($multimedia->getDescripcion()) > 255)
        {
            throw new \Exception("La descripcion no puede superar los 255 caracteres.");
        }
    }
}