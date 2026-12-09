<?php
declare(strict_types=1);
function mensajeError(Throwable $e): string {
 error_log($e->getMessage());
 if ($e instanceof PDOException) {
  if (($e->errorInfo[0] ?? '') === '45000') return (string)$e->errorInfo[2];
  if (($e->errorInfo[1] ?? 0) == 1062) return 'Ya existe un registro con ese correo, ISBN o código.';
  if (($e->errorInfo[0] ?? '') === '23000') return 'La operación no es válida: revisa las referencias y los datos obligatorios.';
  return 'No fue posible completar la operación. Revisa la conexión o intenta más tarde.';
 }
 if ($e instanceof InvalidArgumentException || $e instanceof DomainException) return $e->getMessage();
 return 'No fue posible completar la operación. Intenta más tarde.';
}
