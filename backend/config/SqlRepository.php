<?php

class SqlRepository
{
    //Consultas para ingredientes
    public static function ingredientesGetAll(): string
    {
        return "SELECT id_ingrediente, nombre, descripcion, fecha_ingreso, fecha_vencimiento 
                FROM ingredientes 
                WHERE estado = 1 
                ORDER BY nombre ASC";
    }

    public static function ingredientesCreate(): string
    {
        return "INSERT INTO ingredientes (nombre, descripcion, fecha_ingreso, fecha_vencimiento) 
                VALUES (:nombre, :descripcion, :fecha_ingreso, :fecha_vencimiento)";
    }

    public static function ingredientesUpdate(): string
    {
        return "UPDATE ingredientes 
                SET nombre = :nombre, descripcion = :descripcion, fecha_ingreso = :fecha_ingreso, fecha_vencimiento = :fecha_vencimiento 
                WHERE id_ingrediente = :id_ingrediente";
    }

    public static function ingredientesDelete(): string
    {
        return "UPDATE ingredientes SET estado = 0 WHERE id_ingrediente = :id";
    }


    //consulta para pasteles    
    public static function pastelesGetReporte(): string
    {
        return "SELECT id_pastel, nombre, descripcion, preparado_por, fecha_creacion, fecha_vencimiento 
                FROM pasteles 
                WHERE estado = 1 
                ORDER BY id_pastel DESC";
    }

    public static function pastelesCreate(): string
    {
        return "INSERT INTO pasteles (nombre, descripcion, preparado_por, fecha_creacion, fecha_vencimiento) 
                VALUES (:nombre, :descripcion, :preparado_por, :fecha_creacion, :fecha_vencimiento)";
    }
    public static function pastelesUpdate(): string
    {
        return "UPDATE pasteles 
                SET nombre = :nombre, descripcion = :descripcion, preparado_por = :preparado_por, fecha_creacion = :fecha_creacion, fecha_vencimiento = :fecha_vencimiento 
                WHERE id_pastel = :id_pastel";
    }

    public static function pastelesDelete(): string
    {
        return "UPDATE pasteles SET estado = 0 WHERE id_pastel = :id";
    }

    public static function pastelesGetDetalle(): string
    {
        return "SELECT i.id_ingrediente, i.nombre, pi.cantidad, pi.unidad_medida 
                FROM pastel_ingredientes pi
                INNER JOIN ingredientes i ON pi.id_ingrediente = i.id_ingrediente
                WHERE pi.id_pastel = :id_pastel";
    }

    public static function pastelIngredientesCreate(): string
    {
        return "INSERT INTO pastel_ingredientes (id_pastel, id_ingrediente, cantidad, unidad_medida) 
                VALUES (:id_pastel, :id_ingrediente, :cantidad, :unidad_medida)";
    }

    public static function pastelIngredientesDeletePorPastel(): string
    {
        return "DELETE FROM pastel_ingredientes WHERE id_pastel = :id_pastel";
    }
}