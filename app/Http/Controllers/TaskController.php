<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{

    public function index()
    {
        return view('task');
    }

    // this will return task list with filter by project
    public function fetch(Request $req)
    {
        try {
            $pid = (int) $req->input('filter');

            if ($pid) {
                $data = Task::query()
                    ->with(['projects' => function ($q) use ($pid) {
                        if ($pid) $q->whereKey($pid);
                    }])
                    ->when($pid, function ($q) use ($pid) {
                        $q->whereHas('projects', fn ($r) => $r->whereKey($pid));
                    })
                    ->orderBy('priority', 'asc')
                    ->get();
            } else {
                $data = Task::with('projects')->orderBy('priority', 'asc')->get();
            }

            return response()->json([
                'type' => 'ok',
                'data' => $data,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'type' => 'error',
                'msg'  => $e->getMessage(),
            ], 422);
        }
    }

    // process submit add task
    public function add(Request $req) {
        try {   
            $pid = $req->proj;
    
            if (!is_numeric($req->proj)) {
                $project = Project::firstOrCreate(['name' => $req->proj]);
                $pid = $project->id;
            }

            $prio = $req->priority;

            $task = DB::transaction(function () use ($req, $prio) {
                $max = (int) Task::max('priority');
                $pos = $prio > 0 ? min($prio, $max + 1) : $max + 1;

                Task::where('priority', '>=', $pos)->increment('priority');

                return Task::create([
                    'name'     => $req->name,
                    'priority' => $pos,
                ]);
            });

            # pivot 
            DB::table('project_task')->insert([
                'project_id' => $pid,
                'task_id'    => $task->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $res = [
                'type' => 'success',
                'msg'  => 'Task successfully added.',
            ];

            return response()->json($res, 201);
        } catch (\Throwable $e) {
            $res = [
                'type' => 'error',
                'msg'  => $e->getMessage(),
            ];

            return response()->json($res, 422);
        }
    }

    // process submit edit task
    public function edit (Request $req) {
        try {            
            $pid = $req->proj;
    
            if (!is_numeric($req->proj)) {
                $project = Project::firstOrCreate(['name' => $req->proj]);
                $pid = $project->id;
            }

            $task = Task::findOrFail($req->id);
            $current = (int) $task->priority;

            $max = (int) Task::where('id', '!=', $task->id)->max('priority');
            $pos = isset($req->priority)
                ? max(1, min((int) $req->priority, $max + 1))
                : $current;

            if ($pos < $current) {
                Task::whereBetween('priority', [$pos, $current - 1])->increment('priority');
            } elseif ($pos > $current) {
                Task::whereBetween('priority', [$current + 1, $pos])->decrement('priority');
            }

            $task->update(['name' => $req->name, 'priority' => $pos]);

            DB::table('project_task')->where('task_id', $task->id)->delete();
            DB::table('project_task')->insert([
                'project_id' => $pid,
                'task_id'    => $task->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $res = [
                'type' => 'success',
                'msg'  => 'Task successfully updated.',
                'task' => $task
            ];

            return response()->json($res, 201);
        } catch (\Throwable $e) {
            $res = [
                'type' => 'error',
                'msg'  => $e->getMessage(),
            ];

            return response()->json($res, 422);
        }      
    }


    // sort priority on drag on drop
    public function sort_priority(Request $req) {
        try {
            if ($req->type == 'byproject') {
                $items = $req->sort;
        
                $priorities = array_column($items, 'priority');
                sort($priorities, SORT_NUMERIC);
        
                foreach ($items as $i => &$row) {
                    $row['priority'] = $priorities[$i];
                }
        
                unset($row);

                foreach ($items as $item) {
                    Task::whereKey((int) $item['id'])->update(['priority' => (int) $item['priority']]);
                }
            } else {
                $items = $req->sort;

                foreach ($items as $k => $id) {
                    Task::whereKey((int) $id)->update(['priority' => $k + 1]);
                }
            }

            return response()->json([
                'type' => 'success',
                'msg'  => 'Task priority order has been updated successfully.',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'type' => 'error',
                'msg'  => $e->getMessage(),
            ], 422);
        }
    }

    // soft delete to preserve entry
    public function delete(int $id) {
        try {
            DB::transaction(function () use ($id) {
                $task = Task::findOrFail($id);
                $deletedPriority = (int) $task->priority;

                $task->delete();

                Task::whereNull('deleted_at')
                    ->where('priority', '>', $deletedPriority)
                    ->decrement('priority');
            });            

            return response()->json([
                'type' => 'success',
                'msg'  => 'Task successfully deleted.',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'type' => 'error',
                'msg'  => $e->getMessage(),
            ], 422);
        }
    }
}
