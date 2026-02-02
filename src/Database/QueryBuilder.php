<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

class QueryBuilder
{
    private string $query;

    public function __construct(
        private PDO $database
    ) {
    }

    public function select(array $columns = ['*']): static
    {
        $this->query = sprintf('SELECT %s', implode(', ', $columns));

        return $this;
    }

    public function from(string $table): static
    {
        $this->query = sprintf('%s FROM %s', $this->query, $table);

        return $this;
    }

    public function where(string $column, string $operator, string $value): static
    {
        $keyword = str_contains($this->query, 'WHERE') ? 'AND' : 'WHERE';

        $this->query = sprintf('%s %s %s %s %s', $this->query, $keyword, $column, $operator, $value);

        return $this;
    }

    public function groupBy(string $column): static
    {
        $this->query = sprintf('%s GROUP BY %s', $this->query, $column);

        return $this;
    }

    public function orderBy(string $column, string $direction): static
    {
        $this->query = sprintf('%s ORDER BY %s %s', $this->query, $column, $direction);

        return $this;
    }

    public function limit(int $count): static 
    {
        $this->query = sprintf('%s LIMIT %d', $this->query, $count);

        return $this;    
    }

    public function first(): ?object
    {
        $this->limit(1);

        $results = $this->get();

        return $results[0] ?? null;
    }

    public function count(): int
    {
        $sql = preg_replace('/SELECT (.*?) FROM/', 'SELECT COUNT(*) FROM', $this->query);
        
        $statement = $this->database->prepare($sql);
        $statement->execute();
        
        return (int) $statement->fetchColumn();
    }

    public function get(): array
    {
        $statement = $this->database->prepare($this->query);

        $statement->execute();

        if ($result = $statement->fetchAll(PDO::FETCH_CLASS)) {
            return $result;
        }

        return [];
    }

}