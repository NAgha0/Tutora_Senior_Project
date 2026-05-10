<?php

namespace App\Console\Commands;

use App\Services\GamificationService;
use Illuminate\Console\Command;

class CompleteFinishedSessions extends Command
{
    protected $signature = 'sessions:complete-finished';

    protected $description = 'Mark past scheduled tutoring sessions as completed and run completion rewards';

    public function handle(GamificationService $gamification): int
    {
        $n = $gamification->processDueCompletedSessions();
        $this->info("Processed {$n} session(s).");

        return self::SUCCESS;
    }
}

