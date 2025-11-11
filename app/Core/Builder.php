<?php
// app/Core/Builder.php

class QueryBuilder {
    private $table;
    private $wheres = [];
    private $orderBy = [];
    private $limit;
    private $offset;
    private $columns = ['*'];
    private $joins = [];
    private $bindings = [];
    
    public function __construct($table) {
        $this->table = $table;
    }
    
    public function select($columns) {
        $this->columns = is_array($columns) ? $columns : func_get_args();
        return $this;
    }
    
    public function where($column, $operator, $value = null) {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->wheres[] = [
            'type' => 'basic',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'AND'
        ];
        
        $this->bindings[] = $value;
        return $this;
    }
    
    public function orWhere($column, $operator, $value = null) {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->wheres[] = [
            'type' => 'basic',
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
            'boolean' => 'OR'
        ];
        
        $this->bindings[] = $value;
        return $this;
    }
    
    public function whereNull($column) {
        $this->wheres[] = [
            'type' => 'null',
            'column' => $column,
            'boolean' => 'AND'
        ];
        return $this;
    }
    
    public function whereNotNull($column) {
        $this->wheres[] = [
            'type' => 'not_null',
            'column' => $column,
            'boolean' => 'AND'
        ];
        return $this;
    }
    
    public function join($table, $first, $operator, $second) {
        $this->joins[] = [
            'type' => 'inner',
            'table' => $table,
            'first' => $first,
            'operator' => $operator,
            'second' => $second
        ];
        return $this;
    }
    
    public function leftJoin($table, $first, $operator, $second) {
        $this->joins[] = [
            'type' => 'left',
            'table' => $table,
            'first' => $first,
            'operator' => $operator,
            'second' => $second
        ];
        return $this;
    }
    
    public function orderBy($column, $direction = 'ASC') {
        $this->orderBy[] = "$column $direction";
        return $this;
    }
    
    public function limit($limit) {
        $this->limit = $limit;
        return $this;
    }
    
    public function offset($offset) {
        $this->offset = $offset;
        return $this;
    }
    
    public function get() {
        $sql = $this->buildSelectQuery();
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare($sql);
        $stmt->execute($this->bindings);
        return $stmt->fetchAll();
    }
    
    public function first() {
        $this->limit(1);
        $results = $this->get();
        return $results[0] ?? null;
    }
    
    public function count() {
        $this->columns = ['COUNT(*) as count'];
        $result = $this->first();
        return $result['count'] ?? 0;
    }
    
    private function buildSelectQuery() {
        $columns = implode(', ', $this->columns);
        $sql = "SELECT $columns FROM {$this->table}";
        
        // Add joins
        foreach ($this->joins as $join) {
            $type = strtoupper($join['type']);
            $sql .= " $type JOIN {$join['table']} ON {$join['first']} {$join['operator']} {$join['second']}";
        }
        
        // Add where clauses
        if (!empty($this->wheres)) {
            $sql .= " WHERE ";
            $conditions = [];
            
            foreach ($this->wheres as $i => $where) {
                if ($i > 0) {
                    $conditions[] = " {$where['boolean']} ";
                }
                
                if ($where['type'] === 'basic') {
                    $conditions[] = "{$where['column']} {$where['operator']} ?";
                } elseif ($where['type'] === 'null') {
                    $conditions[] = "{$where['column']} IS NULL";
                } elseif ($where['type'] === 'not_null') {
                    $conditions[] = "{$where['column']} IS NOT NULL";
                }
            }
            
            $sql .= implode('', $conditions);
        }
        
        // Add order by
        if (!empty($this->orderBy)) {
            $sql .= " ORDER BY " . implode(', ', $this->orderBy);
        }
        
        // Add limit and offset
        if ($this->limit) {
            $sql .= " LIMIT {$this->limit}";
        }
        
        if ($this->offset) {
            $sql .= " OFFSET {$this->offset}";
        }
        
        return $sql;
    }
}

?>