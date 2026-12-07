<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

class AuditableEloquentBuilder extends Builder
{
    /**
     * Tangkap query-builder UPDATE (Model::where(...)->update($values)) yang
     * secara default tidak memicu Eloquent event updated().
     */
    public function update(array $values)
    {
        $model = $this->model;
        if (!$model || !method_exists($model, 'isInsideAuditEloquentSave') || $model->isInsideAuditEloquentSave()) {
            return parent::update($values);
        }

        $beforeRows = collect();
        try {
            $snapshotQuery = clone $this;
            if (empty($snapshotQuery->getQuery()->columns)) {
                $snapshotQuery->select($model->getTable() . '.*');
            }
            $beforeRows = $snapshotQuery->limit(200)->get();
        } catch (\Throwable $e) {
            report($e);
        }

        $affected = parent::update($values);

        if ($affected > 0 && $beforeRows->isNotEmpty()) {
            foreach ($beforeRows as $oldRow) {
                try {
                    $oldRow->recordAuditBuilderUpdate($values);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        return $affected;
    }

    /**
     * Tangkap query-builder DELETE (Model::where(...)->delete()) yang
     * secara default tidak memicu Eloquent event deleted().
     */
    public function delete()
    {
        $model = $this->model;
        if (!$model || !method_exists($model, 'isInsideAuditEloquentSave') || $model->isInsideAuditEloquentSave()) {
            return parent::delete();
        }

        $beforeRows = collect();
        try {
            $snapshotQuery = clone $this;
            if (empty($snapshotQuery->getQuery()->columns)) {
                $snapshotQuery->select($model->getTable() . '.*');
            }
            $beforeRows = $snapshotQuery->limit(200)->get();
        } catch (\Throwable $e) {
            report($e);
        }

        $affected = parent::delete();

        if ($affected > 0 && $beforeRows->isNotEmpty()) {
            foreach ($beforeRows as $oldRow) {
                try {
                    $oldRow->recordAuditBuilderDelete();
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }

        return $affected;
    }

    /**
     * Tangkap bulk/raw Model::insert($values) yang tidak memicu Eloquent event created().
     */
    public function insert(array $values)
    {
        $model = $this->model;
        if (!$model || !method_exists($model, 'isInsideAuditEloquentSave') || $model->isInsideAuditEloquentSave()) {
            return $this->toBase()->insert($values);
        }

        $result = $this->toBase()->insert($values);

        if ($result && !empty($values)) {
            try {
                $rows = is_array(reset($values)) ? $values : [$values];
                $count = 0;
                foreach ($rows as $row) {
                    if ($count >= 200 || !is_array($row)) {
                        break;
                    }
                    $instance = $model->newInstance([], false);
                    $instance->setRawAttributes($row, true);
                    $instance->recordAuditBuilderInsert();
                    $count++;
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $result;
    }
}
