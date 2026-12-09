@extends('layouts.app')

@section('title', 'Dashboard - Work Hours Tracker')

@section('content')
    @if (!$session)
        {{-- Create New Session --}}
        <div class="mb-8 rounded-lg bg-white p-6 shadow-lg">
            <h2 class="mb-4 text-2xl font-semibold">Set Today's Target</h2>
            <form action="{{ route('tracker.store') }}" method="POST" class="flex gap-4">
                @csrf
                <div class="flex-1">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Target Hours</label>
                    <input type="number" name="target_hours" step="0.1" min="0.5" max="24" value="8"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex items-end">
                    <button type="submit"
                        class="cursor-pointer rounded-lg bg-blue-500 px-6 py-2 font-medium text-white hover:bg-blue-600">
                        Create Session
                    </button>
                </div>
            </form>
        </div>
    @else
        {{-- Active Session --}}
        <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
            <div class="mb-6 flex items-start justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-gray-800">Today's Session</h2>
                    <p class="text-gray-600">{{ now()->format('l, F j, Y') }}</p>
                </div>
                <span
                    class="{{ $session->status === 'active' ? 'bg-green-100 text-green-800' : ($session->status === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }} rounded-full px-4 py-2 text-sm font-medium">
                    {{ ucfirst($session->status) }}
                </span>
            </div>

            {{-- Progress Bar Component --}}
            {{-- USING: getProgressPercentageAttribute() --}}
            <x-progress-bar :percentage="$session->progress_percentage" />

            {{-- Time Stats using Components --}}
            <div class="mb-6 grid grid-cols-3 gap-4">
                <x-stat-card label="Target" :value="\App\Models\WorkSession::formatSeconds($session->target_seconds)" :detail="gmdate('H:i:s', $session->target_seconds)" color="gray" />

                <x-stat-card label="Worked" :value="\App\Models\WorkSession::formatSeconds($session->worked_seconds)" :detail="gmdate('H:i:s', $session->worked_seconds)" color="blue" id="worked-time-card" />

                <x-stat-card label="Remaining" :value="\App\Models\WorkSession::formatSeconds($session->remaining_seconds)" :detail="gmdate('H:i:s', $session->remaining_seconds)" color="green"
                    id="remaining-time-card" />
            </div>

            {{-- Active Timer Display --}}
            @if ($session->status === 'active')
                @include('tracker.partials.active-timer')
            @endif

            {{-- Control Buttons --}}
            @include('tracker.partials.control-buttons', ['session' => $session])

            {{-- Update Target Modal --}}
            @include('tracker.partials.update-target-modal', ['session' => $session])
        </div>

        {{-- Time Logs Section --}}
        {{-- USING: timeLogs() relationship --}}
        @if ($session->timeLogs->count() > 0)
            @include('tracker.partials.time-logs', ['session' => $session])
        @endif
    @endif

    {{-- Recent Sessions --}}
    @if ($recentSessions->count() > 0)
        @include('tracker.partials.recent-sessions', ['recentSessions' => $recentSessions])
    @endif
@endsection

@if ($session && $session->status === 'active')
    @push('scripts')
        <script>
            //get initial value from server
            const startTime = {{ $session->current_start_time->timestamp * 1000 }};
            const initialWorkedSeconds = {{ $session->worked_seconds }};
            const targetSeconds = {{ $session->target_seconds }};

            function formatTime(seconds) {
                const hours = Math.floor(seconds / 3600);
                const minutes = Math.floor((seconds % 3600) / 60);
                const secs = seconds % 60;
                return String(hours).padStart(2, '0') + ':' +
                    String(minutes).padStart(2, '0') + ':' +
                    String(secs).padStart(2, '0');
            }

            function formatTimeSmart(seconds) {
                if (seconds < 60) {
                    return Math.round(seconds) + ' seconds';
                } else if (seconds < 3600) {
                    return (seconds / 60).toFixed(1) + ' minutes';
                } else {
                    return formatTime(seconds);
                }
            }

            function updateTimer() {
                const now = new Date().getTime();
                const elapsedSeconds = Math.floor((now - startTime) / 1000);

                //update current session timer (count up from 00:00:00)
                document.getElementById('current-timer').textContent = formatTime(elapsedSeconds);

                //calculate total worked time
                const totalWorkedSeconds = initialWorkedSeconds + elapsedSeconds;

                //update worked time display
                const workedTimeEl = document.querySelector('#worked-time-card .text-2xl');
                const workedTimeDetailEl = document.querySelector('#worked-time-card .text-xs');
                if (workedTimeEl) {
                    workedTimeEl.textContent = formatTimeSmart(totalWorkedSeconds);
                }
                if (workedTimeDetailEl) {
                    workedTimeDetailEl.textContent = formatTime(totalWorkedSeconds);
                }

                //calculate remaining time
                const remainingSeconds = Math.max(0, targetSeconds - totalWorkedSeconds);

                //update remaining time display
                const remainingTimeEl = document.querySelector('#remaining-time-card .text-2xl');
                const remainingTimeDetailEl = document.querySelector('#remaining-time-card .text-xs');
                if (remainingTimeEl) {
                    remainingTimeEl.textContent = formatTimeSmart(remainingSeconds);
                }
                if (remainingTimeDetailEl) {
                    remainingTimeDetailEl.textContent = formatTime(remainingSeconds);
                }

                //update countdown timer (time until goal)
                document.getElementById('countdown-timer').textContent = formatTime(remainingSeconds);

                //update progress bar
                const progressPercentage = Math.min(100, (totalWorkedSeconds / targetSeconds) * 100);
                const progressBar = document.getElementById('progress-bar');
                if (progressBar) {
                    progressBar.style.width = progressPercentage.toFixed(2) + '%';
                }

                //update progress percentage text
                const progressText = document.getElementById('progress-bar').parentElement.previousElementSibling.querySelector(
                    'span:last-child');
                if (progressText) {
                    progressText.textContent = progressPercentage.toFixed(0) + '%';
                }

                //change countdown color when close to completion
                const countdownElement = document.getElementById('countdown-timer');
                if (remainingSeconds <= 1800) {
                    countdownElement.classList.remove('text-orange-600');
                    countdownElement.classList.add('text-red-600');
                }

                //celebrate when goal is reached
                if (remainingSeconds === 0 && !window.goalReached) {
                    window.goalReached = true;
                    countdownElement.textContent = '🎉 GOAL REACHED!';
                    countdownElement.classList.add('animate-pulse');
                }
            }

            //update every second
            setInterval(updateTimer, 1000);

            //run immediately
            updateTimer();
        </script>
    @endpush
@endif
