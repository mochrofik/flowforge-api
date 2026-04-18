<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkflowController extends Controller
{
    public function store(Request $request)
    {

        DB::beginTransaction();
        try {
            $workflow = Workflow::create([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            $version = $workflow->versions()->create([
                'version_number' => 1,
                'status' => 'draft'
            ]);

            foreach ($request->nodes as $node) {
                $version->steps()->create([
                    'id' => $node['id'], // Pakai UUID dari frontend
                    'name' => $node['data']['label'],
                    'type' => $node['type'],
                    'config' => $node['data']['config'] ?? [],
                    'pos_x' => $node['position']['x'],
                    'pos_y' => $node['position']['y'],
                ]);
            }

            foreach ($request->edges as $edge) {
                $version->edges()->create([
                    'source_step_id' => $edge['source'],
                    'target_step_id' => $edge['target'],
                    'condition_value' => $edge['label'] ?? null,
                ]);
            }
            DB::commit();
            return response()->json(['message' => 'Workflow saved!'], 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th], 500);
        }
    }
}
