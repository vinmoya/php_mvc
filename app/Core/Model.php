<?php

/**
 * Modelo base (la “M” de MVC): acceso a una tabla usando PDO.
 *
 * En cada clase hija defines: protected string $table = 'nombre_tabla';
 * Los métodos find/insert/update/delete usan consultas preparadas (más seguras que juntar strings).
 *
 * Para SQL personalizado usa $this->query('SELECT ... WHERE x = :x', ['x' => $valor]).
 */

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;

abstract class Model
{
    protected PDO $db;

    /** Nombre de la tabla en la base de datos (obligatorio en cada modelo concreto). */
    protected string $table = '';

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        $sql = 'SELECT * FROM ' . $this->tableName();
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|false
     */
    public function find(int|string $id, string $column = 'id'): array|false
    {
        $sql = 'SELECT * FROM ' . $this->tableName() . ' WHERE ' . $this->quoteIdentifier($column) . ' = :id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    /**
     * @param array<string, mixed> $data column => value
     */
    public function insert(array $data): string|false
    {
        $columns = array_keys($data);
        $placeholders = array_map(static fn (string $c): string => ':' . $c, $columns);
        $colsSql = implode(', ', array_map($this->quoteIdentifier(...), $columns));
        $sql = 'INSERT INTO ' . $this->tableName() . ' (' . $colsSql . ') VALUES (' . implode(', ', $placeholders) . ')';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return $this->db->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int|string $id, array $data, string $idColumn = 'id'): int
    {
        if ($data === []) {
            return 0;
        }
        $sets = [];
        foreach (array_keys($data) as $col) {
            $sets[] = $this->quoteIdentifier((string) $col) . ' = :' . $col;
        }
        $sql = 'UPDATE ' . $this->tableName() . ' SET ' . implode(', ', $sets)
            . ' WHERE ' . $this->quoteIdentifier($idColumn) . ' = :__id';
        $data['__id'] = $id;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return $stmt->rowCount();
    }

    public function delete(int|string $id, string $idColumn = 'id'): int
    {
        $sql = 'DELETE FROM ' . $this->tableName() . ' WHERE ' . $this->quoteIdentifier($idColumn) . ' = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount();
    }

    /**
     * Consulta preparada genérica: en $sql usa :nombre y pasa los valores en $params.
     *
     * @param array<string, mixed> $params
     */
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    private function tableName(): string
    {
        if ($this->table === '') {
            throw new \LogicException('Define la propiedad $table en ' . static::class);
        }

        return $this->quoteIdentifier($this->table);
    }

    /** Comillas tipo MySQL (`tabla`). Si usas PostgreSQL, revisa la documentación del driver. */
    private function quoteIdentifier(string $name): string
    {
        return '`' . str_replace('`', '``', $name) . '`';
    }
}
