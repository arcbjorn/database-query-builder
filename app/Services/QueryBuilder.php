<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class QueryBuilder
{
    protected $table;
    protected $selects = ['*'];
    protected $joins = [];
    protected $wheres = [];
    protected $groupBy = [];
    protected $having = [];
    protected $orderBy = [];

    public static function table($table)
    {
        $instance = new self();
        $instance->table = $table;
        return $instance;
    }

    public function select(array $columns)
    {
        $this->selects = $columns;
        return $this;
    }

    public function join($table, $first, $operator, $second, $type = 'inner')
    {
        $this->joins[] = compact('table', 'first', 'operator', 'second', 'type');
        return $this;
    }

    public function where($column, $operator, $value = null)
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        $this->wheres[] = compact('column', 'operator', 'value');
        return $this;
    }

    public function groupBy($column)
    {
        $this->groupBy[] = $column;
        return $this;
    }

    public function having($column, $operator, $value)
    {
        $this->having[] = compact('column', 'operator', 'value');
        return $this;
    }

    public function orderBy($column, $direction = 'asc')
    {
        $this->orderBy[] = compact('column', 'direction');
        return $this;
    }

    public function toSql()
    {
        $sql = "SELECT " . implode(', ', $this->selects);
        $sql .= " FROM {$this->table}";

        foreach ($this->joins as $join) {
            $sql .= " {$join['type']} JOIN {$join['table']} ON {$join['first']} {$join['operator']} {$join['second']}";
        }

        if (count($this->wheres) > 0) {
            $conditions = array_map(function($where) {
                return "{$where['column']} {$where['operator']} '{$where['value']}'";
            }, $this->wheres);
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        if (count($this->groupBy) > 0) {
            $sql .= " GROUP BY " . implode(', ', $this->groupBy);
        }

        if (count($this->having) > 0) {
            $conditions = array_map(function($h) {
                return "{$h['column']} {$h['operator']} '{$h['value']}'";
            }, $this->having);
            $sql .= " HAVING " . implode(' AND ', $conditions);
        }

        if (count($this->orderBy) > 0) {
            $orders = array_map(function($o) {
                return "{$o['column']} {$o['direction']}";
            }, $this->orderBy);
            $sql .= " ORDER BY " . implode(', ', $orders);
        }

        return $sql;
    }

    public static function execute($sql)
    {
        return DB::select($sql);
    }

    public function get()
    {
        return self::execute($this->toSql());
    }
}
