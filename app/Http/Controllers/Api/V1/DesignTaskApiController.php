<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\DesignFile;
use App\Models\DesignFileVersion;
use App\Models\DesignTask;
use App\Models\OrderItem;
use App\Support\TenantContext;
use Illuminate\Http\Request;

class DesignTaskApiController
{
    private function pid(): int { return TenantContext::id() ?? abort(401); }

    private function assertOwnership(DesignTask $task): void
    {
        abort_unless((int) $task->printing_press_id === $this->pid(), 404);
    }

    private function assertFileOwnership(DesignFile $file): void
    {
        abort_unless((int) $file->printing_press_id === $this->pid(), 404);
    }

    public function index()
    {
        abort_unless(auth()->user()->can('design.view'), 403);

        return response()->json([
            'data' => DesignTask::withoutGlobalScope('press')
                ->where('printing_press_id', $this->pid())
                ->with('orderItem.service:id,name', 'designers:id,name')
                ->latest()->paginate(25),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('design.update'), 403);

        $pid  = $this->pid();

        $data = $request->validate([
            'order_item_id' => ['required', 'integer', 'exists:order_items,id'],
            'title'         => ['required', 'string', 'max:255'],
            'brief'         => ['nullable', 'string'],
            'due_date'      => ['nullable', 'date'],
            'priority'      => ['nullable', 'in:low,normal,high,urgent'],
            'assignees'     => ['array'],
            'assignees.*'   => ['integer', 'exists:users,id'],
        ]);

        // Verify the order item belongs to this press
        $orderItem = \App\Models\OrderItem::findOrFail($data['order_item_id']);
        abort_unless(
            (int) optional($orderItem->order)->printing_press_id === $pid,
            404,
            'Order item does not belong to this press.'
        );

        $task = DesignTask::create([
            'order_item_id' => $data['order_item_id'],
            'title'         => $data['title'],
            'brief'         => $data['brief'] ?? null,
            'status'        => ! empty($data['assignees']) ? 'assigned' : 'waiting',
            'due_date'      => $data['due_date'] ?? null,
            'priority'      => $data['priority'] ?? 'normal',
        ]);

        foreach ($data['assignees'] ?? [] as $userId) {
            \App\Models\DesignTaskAssignment::create([
                'design_task_id' => $task->id,
                'user_id'        => $userId,
            ]);
        }

        return response()->json(['data' => $task->load('designers:id,name')], 201);
    }

    public function uploadVersion(Request $request, DesignTask $task)
    {
        abort_unless(auth()->user()->can('design.upload'), 403);
        $this->assertOwnership($task);

        $data = $request->validate([
            'title'       => ['nullable', 'string', 'max:255'],
            'file'        => ['required', 'file', 'max:51200'],
            'description' => ['nullable', 'string'],
        ]);

        $file = $task->files()->first();
        if (! $file) {
            $file = DesignFile::create([
                'design_task_id' => $task->id,
                'title'          => $data['title'] ?? $task->title,
            ]);
            $file->refresh();
        }

        $upload  = $request->file('file');
        $allowed = ['pdf', 'ai', 'psd', 'cdr', 'png', 'jpg', 'jpeg', 'svg', 'tif', 'tiff', 'zip'];
        abort_unless(
            in_array(strtolower($upload->getClientOriginalExtension()), $allowed),
            422,
            'Unsupported file type.'
        );

        $path = $upload->store("designs/press-{$this->pid()}/task-{$task->id}", 'private');

        $version                  = new DesignFileVersion([
            'path'          => $path,
            'original_name' => $upload->getClientOriginalName(),
            'mime_type'     => $upload->getMimeType(),
            'size'          => $upload->getSize(),
            'checksum'      => hash_file('sha256', $upload->getRealPath()),
            'description'   => $data['description'] ?? null,
            'uploaded_by'   => auth()->id(),
        ]);
        $version->design_file_id  = $file->id;
        $file->addVersion($version);

        $task->update(['status' => 'internal_review']);

        return response()->json(['data' => $version], 201);
    }

    public function approval(Request $request, DesignFile $file, DesignFileVersion $version)
    {
        abort_unless(auth()->user()->can('design.approve'), 403);
        $this->assertFileOwnership($file);
        abort_unless($version->design_file_id === $file->id, 404);

        $data = $request->validate([
            'decision' => ['required', 'in:approved,revision_requested,rejected'],
            'note'     => ['nullable', 'string'],
        ]);

        $approval = $file->recordApproval($version, $data['decision'], auth()->user(), $data['note'] ?? null);

        return response()->json(['data' => $approval]);
    }
}
