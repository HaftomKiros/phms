<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['specification' => 'array', 'pricing_snapshot' => 'array'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function jobTickets()
    {
        return $this->hasMany(JobTicket::class);
    }

    public function productionJobs()
    {
        return $this->hasMany(ProductionJob::class);
    }

    public function designTasks()
    {
        return $this->hasMany(DesignTask::class);
    }

    /** Create the production job (with configured workflow stages) for this item. */
    public function createProductionJob(): ProductionJob
    {
        $service = $this->service;
        $template = $service?->workflowTemplate;

        return \Illuminate\Support\Facades\DB::transaction(function () use ($service, $template) {
            $job = ProductionJob::create([
                'order_item_id' => $this->id,
                'job_ticket_id' => JobTicket::createFor($this)->id,
                'workflow_template_id' => $template?->id,
                'number' => \App\Services\NumberSequenceService::next('job', 'JOB-'),
                'status' => 'pending',
                'planned_quantity' => $this->quantity,
                'branch_id' => $this->order->branch_id,
            ]);

            $stages = $template ? $template->stages()->orderBy('sequence')->get() : collect();
            if ($stages->isEmpty()) {
                $stages = collect([
                    (object) ['name' => 'Production', 'role_required' => null],
                ]);
            }

            foreach ($stages as $index => $stage) {
                ProductionStage::create([
                    'production_job_id' => $job->id,
                    'name' => $stage->name,
                    'sequence' => $index + 1,
                    'status' => $index === 0 ? 'pending' : 'pending',
                ]);
            }

            return $job;
        });
    }
}
