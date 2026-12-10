<div>
    <h2 class="mb-4 text-xl font-semibold">Detailed Time Logs ({{ $session->timeLogs->count() }} sessions)</h2>

    <div class="space-y-3">
        @foreach ($session->timeLogs as $index => $log)
            <div class="rounded-lg border border-gray-200 p-4 transition hover:border-blue-300">
                <!-- Session Header -->
                <div class="mb-2 flex items-start justify-between">
                    <div>
                        <p class="font-semibold text-gray-800">Session {{ $index + 1 }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $log->start_time->format('g:i A') }}
                            @if ($log->end_time)
                                - {{ $log->end_time->format('g:i A') }}
                            @else
                                - <span class="font-medium text-green-600">Active Now</span>
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        @if ($log->duration_seconds)
                            <p class="text-lg font-bold text-blue-600">
                                {{ gmdate('H:i:s', $log->duration_seconds) }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ \App\Models\WorkSession::formatSeconds($log->duration_seconds) }}
                            </p>
                        @else
                            <p class="text-sm font-medium text-green-600">In Progress...</p>
                        @endif
                    </div>
                </div>

                <!-- Break Duration -->
                @if ($index < $session->timeLogs->count() - 1 && $log->end_time && $session->timeLogs[$index + 1]->start_time)
                    @php
                        $nextLog = $session->timeLogs[$index + 1];
                        $breakDuration = $log->end_time->diffInSeconds($nextLog->start_time);
                    @endphp
                    @if ($breakDuration > 0)
                        <div class="mt-2 border-t border-gray-200 pt-2">
                            <p class="text-xs text-gray-500">
                                ☕ Break: {{ \App\Models\WorkSession::formatSeconds($breakDuration) }}
                                ({{ $log->end_time->format('g:i A') }} - {{ $nextLog->start_time->format('g:i A') }})
                            </p>
                        </div>
                    @endif
                @endif

                <!-- Parent Session Info -->
                {{-- USING: workSession() relationship (reverse) --}}
                <div class="mt-2 border-t border-gray-200 pt-2">
                    <p class="text-xs text-gray-500">
                        Part of session: {{ $log->workSession->date->format('M j, Y') }}
                        ({{ $log->workSession->status }})
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Summary Stats -->
    <div class="mt-6 rounded-lg bg-gray-50 p-4">
        <h3 class="mb-2 font-semibold text-gray-800">Session Summary</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-600">Total Work Sessions:</p>
                <p class="font-semibold">{{ $session->timeLogs->count() }}</p>
            </div>
            <div>
                <p class="text-gray-600">Average Session Length:</p>
                <p class="font-semibold">
                    {{ $session->timeLogs->count() > 0
                        ? \App\Models\WorkSession::formatSeconds($session->worked_seconds / $session->timeLogs->count())
                        : '0 seconds' }}
                </p>
            </div>
            <div>
                <p class="text-gray-600">Total Break Time:</p>
                <p class="font-semibold"> {{ \App\Models\WorkSession::formatSeconds($breakSeconds) }}</p>
            </div>
            <div>
                <p class="text-gray-600">Longest Session:</p>
                <p class="font-semibold">
                    {{ gmdate('H:i:s', $session->timeLogs->max('duration_seconds') ?? 0) }}
                </p>
            </div>
        </div>
    </div>
</div>
