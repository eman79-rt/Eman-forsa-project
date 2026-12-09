<?php

namespace App\Observers;

use App\Models\Job;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class JobObserver
{
    public function saving(Job $job): void
    {
        if (!$job->slug || $job->isDirty('title')) {
            $job->slug = Str::slug($job->title).'-'.Str::lower(Str::random(6));
        }
    }

    public function saved(Job $job): void
    {
        Cache::flush();
    }

    public function deleted(Job $job): void
    {
        Cache::flush();
    }
}
