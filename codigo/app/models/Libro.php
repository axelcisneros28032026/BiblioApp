<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class Libro
{
    public static function obtenerPorId(int $id): ?array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            'SELECT id_libro, id_editorial, id_categoria, titulo, isbn, publicacion, edicion, activo
             FROM Libros
             WHERE id_libro = :id_libro'
        );
        $stmt->execute([':id_libro' => $id]);

        $libro = $stmt->fetch(PDO::FETCH_ASSOC);

        return $libro !== false ? $libro : null;
    }

    public static function obtenerTodos(): array
    {
        $pdo = Conexion::conectar();

        $sql = 'SELECT l.id_libro, l.titulo, COALESCE(l.isbn, \'\') AS isbn, l.publicacion, l.activo,
                       c.nombre AS categoria, e.nombre AS editorial
                FROM Libros l
                JOIN Categorias c ON l.id_categoria = c.id_categoria
                JOIN Editoriales e ON l.id_editorial = e.id_editorial
                ORDER BY l.titulo';

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

	public static function obtenerCatalogo(): array
    {
        $pdo = Conexion::conectar();

        $sql = 'SELECT id_libro, titulo, isbn, categoria, editorial,
                       COALESCE(NULLIF(autores, \'\'), \'Sin autor\') AS autores,
                       ejemplares_disponibles AS disponibles
                FROM vw_catalogo_inventario
                WHERE activo = 1
                ORDER BY titulo';

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerAutores(int $id): array {
        $s=Conexion::conectar()->prepare('SELECT id_autor FROM Libro_Autor WHERE id_libro=?'); $s->execute([$id]); return $s->fetchAll(PDO::FETCH_COLUMN);
    }
    public static function registrar(array $datos): bool { return self::guardar($datos,0); }
    public static function actualizar(array $datos): bool { return self::guardar($datos,(int)$datos['id_libro']); }
    private static function guardar(array $d,int $id): bool {
        $autores=array_values(array_unique(array_map('intval',(array)($d['autores']??[]))));
        if (trim($d['titulo'])==='' || mb_strlen($d['titulo'])>200 || !$autores || min($autores)<1) throw new InvalidArgumentException('El título y al menos un autor son obligatorios.');
        $p=Conexion::conectar();
        try {
            $p->beginTransaction();
            $values=[$d['id_editorial'],$d['id_categoria'],$d['titulo'],($d['isbn']?:null),$d['publicacion'],($d['edicion']?:null)];
            if ($id) { $q=$p->prepare('UPDATE Libros SET id_editorial=?,id_categoria=?,titulo=?,isbn=?,publicacion=?,edicion=? WHERE id_libro=?'); $q->execute([...$values,$id]); }
            else { $q=$p->prepare('INSERT INTO Libros(id_editorial,id_categoria,titulo,isbn,publicacion,edicion) VALUES(?,?,?,?,?,?)'); $q->execute($values); $id=(int)$p->lastInsertId(); }
            $q=$p->prepare('DELETE FROM Libro_Autor WHERE id_libro=?'); $q->execute([$id]);
            $q=$p->prepare('INSERT INTO Libro_Autor(id_libro,id_autor) VALUES(?,?)');
            foreach($autores as $autor) $q->execute([$id,$autor]);
            $p->commit(); return true;
        } catch(Throwable $e) { if($p->inTransaction()) $p->rollBack(); throw $e; }
    }

    public static function toggleActivo(int $id): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare('UPDATE Libros SET activo = NOT activo WHERE id_libro = :id_libro');
        $stmt->bindValue(':id_libro', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function borrar(int $id): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare('DELETE FROM Libros WHERE id_libro = :id_libro');
        $stmt->bindValue(':id_libro', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}