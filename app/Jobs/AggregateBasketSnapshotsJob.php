<?php

namespace App\Jobs;

use App\Actions\RecalculateBasketSnapshotsAction;
use App\Jobs\Concerns\HandlesParserRunLifecycle;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class AggregateBasketSnapshotsJob implements ShouldQueue
{
    use Dispatchable, HandlesParserRunLifecycle, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;

    public function __construct(public int $parserRunId)
    {
        $this->onConnection('redis');
        $this->onQueue('parser-orchestration');
    }

    public function handle(): void
    {
        $run = DB::table('parser_runs')->where('id', $this->parserRunId)->first();

        app(RecalculateBasketSnapshotsAction::class)->run(
            parserRunId: $this->parserRunId,
            snapshotDate: $run !== null ? $this->parserRunSnapshotDate($run) : null,
        );
    }
}
