<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function get(Request $request)
    {
        $keys = $request->query('keys', []);
        $table = $request->query('table');
        $noRawat = $request->query('no_rawat');
        $module = $request->query('module');

        $query = AuditLog::query();

        if ($table) {
            if (is_array($table)) {
                $query->whereIn('table_name', $table);
            } else {
                $query->where('table_name', $table);
            }
        }

        if ($noRawat) {
            $query->where('no_rawat', $noRawat);
        }

        if ($module) {
            if (is_array($module)) {
                $query->whereIn('module', $module);
            } else {
                $query->where('module', $module);
            }
        }

        if (!empty($keys) && is_array($keys)) {
            $filteredKeys = array_filter($keys, fn($v) => !is_null($v) && $v !== '');
            if (!empty($filteredKeys)) {
                if (isset($filteredKeys['no_rawat']) && count($filteredKeys) === 1 && !$noRawat) {
                    $query->where('no_rawat', $filteredKeys['no_rawat']);
                } elseif (isset($filteredKeys['id']) && is_numeric($filteredKeys['id']) && count($filteredKeys) === 1) {
                    $idVal = (int) $filteredKeys['id'];
                    $query->where(function ($q) use ($idVal) {
                        $q->where('entity_keys', json_encode(['id' => $idVal]))
                          ->orWhere('entity_keys', json_encode(['id' => (string) $idVal]))
                          ->orWhere('entity_keys', 'like', '%"id":' . $idVal . '%')
                          ->orWhere('entity_keys', 'like', '%"id":"' . $idVal . '"%');
                    });
                } else {
                    $query->where('entity_keys', json_encode($filteredKeys));
                }
            }
        }

        return $query->with('details')->orderBy('id', 'desc')->get();
    }
}
