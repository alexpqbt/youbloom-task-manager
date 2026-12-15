<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderTasksRequest;
use App\Models\Task;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class TaskReorderController extends Controller
{
    public function __invoke(ReorderTasksRequest $request): Response
    {
        /** @var array<int, int> $ids */
        $ids = $request->validated('ids');

        DB::transaction(function () use ($ids): void {
            $positions = Task::whereKey($ids)->lockForUpdate()->pluck('position')->sortDesc()->values();

            foreach ($ids as $index => $id) {
                Task::whereKey($id)->update(['position' => $positions[$index]]);
            }
        });

        return response()->noContent();
    }
}
