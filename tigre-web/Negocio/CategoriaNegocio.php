<?php

namespace Negocio;

require_once __DIR__ . '/../Dominio/Categoria.php';
require_once __DIR__ . '/../Servicio/AccesoDatos.php';

use Dominio\Categoria;
use Servicio\AccesoDatos;

class CategoriaNegocio
{
    //ALTA
    public function agregarCategoria(Categoria $nuevo):void
    {
        $this->validarCategoria($nuevo);

        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();
            $datos->setConsulta("INSERT INTO Categoria (Categoria, Estado) VALUES (:Categoria, :Estado)");

            $datos->setParametro(":Categoria", $nuevo->getCategoria());
            $datos->setParametro(":Estado", (int)$nuevo->getEstado());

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
    //BAJA
    public function eliminarCategoria(int $IDcategoria):void
    {
        if($IDcategoria <= 0)
        {
            throw new \Exception ("El ID de la categoria no es valido.");
        }
        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();

            $datos->setConsulta("UPDATE Categoria SET Estado = 0 WHERE IDcategoria = :IDcategoria");
            $datos->setParametro(":IDcategoria", $IDcategoria);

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
    public function modificarCategoria(Categoria $categoria):void
    {
        $this->validarCategoria($categoria);

        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();

            $datos->setConsulta("UPDATE Categoria SET Categoria = :Categoria, Estado = :Estado WHERE IDcategoria = :IDcategoria");

            $datos->setParametro(":Categoria", $categoria->getCategoria());
            $datos->setParametro(":Estado", (int)$categoria->getEstado());
            $datos->setParametro(":IDcategoria", $categoria->getIDcategoria());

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
            $datos->setConsulta("SELECT IDcategoria, Categoria, Estado FROM Categoria");
            $datos->ejecutarLectura();

            while($fila = $datos->getLector()->fetch())
            {
                $categoria = new Categoria();

                $categoria->setIDcategoria((int)$fila["IDcategoria"]);
                $categoria->setCategoria((string)$fila["Categoria"]);
                $categoria->setEstado((bool)$fila["Estado"]);

                $lista[] = $categoria;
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
    public function reactivarCategoria(int $IDcategoria):void
    {
        if($IDcategoria <=0)
        {
            throw new \Exception("El ID de la categoria no es valido.");
        }

        $datos = new AccesoDatos();

        try
        {
            $datos->iniciarTransaccion();

            $datos->setConsulta("UPDATE Categoria SET Estado = 1 WHERE IDcategoria = :IDcategoria");
            $datos->setParametro("IDcategoria", $IDcategoria);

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
    public function obtenerPorId(int $IDcategoria):?Categoria
    {
        $datos = new AccesoDatos();

        try
        {
            $datos->setConsulta("SELECT IDcategoria, Categoria, Estado FROM Categoria WHERE IDcategoria = :IDcategoria");

            $datos->setParametro(":IDcategoria", $IDcategoria);

            $datos->ejecutarLectura();

            if($fila = $datos->getLector()->fetch())
            {
                $categoria = new Categoria();

                $categoria->setIDcategoria((int)$fila["IDcategoria"]);
                $categoria->setCategoria((string)$fila["Categoria"]);
                $categoria->setEstado((bool)$fila["Estado"]);

                return $categoria;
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
    private function validarCategoria(Categoria $categoria):void
    {
        if (trim($categoria->getCategoria()) === "")
        {
            throw new \Exception("El nombre de la categoria es obligatorio.");
        }

        if (mb_strlen($categoria->getCategoria()) > 50)
        {
            throw new \Exception("El nombre de la categoria no puede superar los 50 caracteres.");
        }

        if (!preg_match("/\A[\p{L} ]+\z/u", $categoria->getCategoria()))
        {
            throw new \Exception("La categoria solo puede contener letras y espacios.");
        }
    }
}