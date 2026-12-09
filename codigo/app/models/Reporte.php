<?php
require_once dirname(__DIR__,2).'/config/conexion.php';
class Reporte {
 private static function consulta(string $sql,array $params=[]): array { $s=Conexion::conectar()->prepare($sql);$s->execute($params);return $s->fetchAll(); }
 public static function obtenerLectores() { return self::consulta("SELECT id_lector,nombre,correo_institucional,rol AS tipo_lector FROM vw_usuarios_completo WHERE id_lector IS NOT NULL ORDER BY nombre"); }
 public static function inventario($categoria='',$ubicacion='',$disponibilidad='todos') {
  $sql='SELECT cod_inventario,titulo,categoria,codigo_ubicacion AS ubicacion,estado,disponibilidad FROM vw_ejemplares_detalle WHERE 1=1';$p=[];
  if($categoria!==''){$sql.=' AND id_categoria=?';$p[]=(int)$categoria;}
  if($ubicacion!==''){$sql.=' AND id_ubicacion=?';$p[]=(int)$ubicacion;}
  if($disponibilidad!=='todos'){$sql.=' AND disponibilidad=?';$p[]=$disponibilidad;}
  return self::consulta($sql.' ORDER BY cod_inventario',$p);
 }
 public static function prestamosRealizados($inicio,$fin,$tipo='todos',$lector=null) {
  $sql='SELECT id_prestamo,fecha_prestamo,nombre_lector AS lector,correo_lector AS identificador_institucional,tipo_lector,administrador,titulo,cod_inventario FROM vw_detalle_prestamos WHERE DATE(fecha_prestamo) BETWEEN ? AND ?';$p=[$inicio,$fin];
  if(in_array($tipo,['Alumno','Docente'],true)){$sql.=' AND tipo_lector=?';$p[]=$tipo;}
  if($lector){$sql.=' AND id_lector=?';$p[]=(int)$lector;}
  return self::consulta($sql.' ORDER BY fecha_prestamo DESC,id_prestamo DESC,cod_inventario',$p);
 }
 public static function prestamosVencidos($tipo='todos',$categoria='',$dias=1) {
  $sql='SELECT nombre_lector AS lector,correo_lector AS identificador_institucional,tipo_lector,titulo,cod_inventario,fecha_vencimiento,dias_atraso FROM vw_prestamos_vencidos WHERE dias_atraso>=?';$p=[(int)$dias];
  if(in_array($tipo,['Alumno','Docente'],true)){$sql.=' AND tipo_lector=?';$p[]=$tipo;}
  if($categoria!==''){$sql.=' AND id_categoria=?';$p[]=(int)$categoria;}
  return self::consulta($sql.' ORDER BY dias_atraso DESC,fecha_vencimiento,lector',$p);
 }
 public static function librosMasSolicitados($inicio,$fin,$categoria='',$tipo='todos',$limite=10) {
  $sql='SELECT id_libro,titulo,isbn,COUNT(*) AS cantidad FROM vw_detalle_prestamos WHERE DATE(fecha_prestamo) BETWEEN ? AND ?';$p=[$inicio,$fin];
  if($categoria!==''){$sql.=' AND id_categoria=?';$p[]=(int)$categoria;}
  if(in_array($tipo,['Alumno','Docente'],true)){$sql.=' AND tipo_lector=?';$p[]=$tipo;}
  $sql.=' GROUP BY id_libro,titulo,isbn ORDER BY cantidad DESC,titulo,id_libro LIMIT ?';
  $s=Conexion::conectar()->prepare($sql);foreach($p as $i=>$v)$s->bindValue($i+1,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR);
  $s->bindValue(count($p)+1,in_array((int)$limite,[5,10,20],true)?(int)$limite:10,PDO::PARAM_INT);$s->execute();return $s->fetchAll();
 }
}
