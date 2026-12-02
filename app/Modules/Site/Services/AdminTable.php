<?php

namespace App\Modules\Site\Services;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\IncomingRequest;

final class AdminTable
{
    public static function data(
        IncomingRequest $request,
        BaseBuilder $builder,
        array $columns,
        array $searchable,
        array $defaultOrder,
        string $rowView,
        array $context = []
    ): array {
        $total = (clone $builder)->countAllResults();
        $search = $request->getGet('search');
        $term = is_array($search) && is_string($search['value'] ?? null)
            ? mb_substr(trim($search['value']), 0, 200) : '';
        if ($term !== '') {
            $builder->groupStart();
            foreach ($searchable as $field) {
                $builder->orLike($field, $term);
            }
            $builder->groupEnd();
        }
        $filtered = $term === '' ? $total : (clone $builder)->countAllResults();
        $order = $request->getGet('order');
        $sort = is_array($order) && is_array($order[0] ?? null) ? $order[0] : [];
        $index = filter_var($sort['column'] ?? null, FILTER_VALIDATE_INT);
        if ($index !== false && isset($columns[$index])) {
            $builder->orderBy($columns[$index], ($sort['dir'] ?? '') === 'desc' ? 'DESC' : 'ASC');
        }
        foreach ($defaultOrder as $field => $direction) {
            $builder->orderBy($field, $direction);
        }
        $start = max(0, (int) filter_var($request->getGet('start'), FILTER_VALIDATE_INT));
        $length = min(100, max(1, (int) (filter_var($request->getGet('length'), FILTER_VALIDATE_INT) ?: 25)));
        $rows = $start < $filtered ? $builder->limit($length, $start)->get()->getResultArray() : [];

        return [
            'draw' => (int) filter_var($request->getGet('draw'), FILTER_VALIDATE_INT),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'html' => view($rowView, ['rows' => $rows] + $context, ['saveData' => false]),
        ];
    }
}
