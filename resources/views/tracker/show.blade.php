@extends('layouts.app')

@section('title', 'Session Details - Work Hours Tracker')

@section('content')
    <div class="mb-6">
        <a href="{{ route('tracker.index') }}" class="font-medium text-blue-500 hover:text-blue-700">
            ← Back to Dashboard
        </a>
    </div>

    <div class="mb-8 rounded-lg bg-white p-8 shadow-lg">
        <!-- Session Header -->
        <div class="mb-6 flex items-start justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $session->date->format('l, F j, Y') }}</h1>
                <p class="mt-2 text-gray-600">Session Details</p>
            </div>
            <span
                class="{{ $session->status === 'active'
                    ? 'bg-green-100 text-green-800'
                    : ($session->status === 'completed'
                        ? 'bg-blue-100 text-blue-800'
                        : 'bg-yellow-100 text-yellow-800') }} rounded-full px-4 py-2 text-sm font-medium">
                {{ ucfirst($session->status) }}
            </span>
        </div>

        <!-- Stats Grid -->
        <div class="mb-8 grid grid-cols-2 gap-4 md:grid-cols-4">
            <x-stat-card label="Target" :value="\App\Models\WorkSession::formatSeconds($session->target_seconds)" color="gray" />

            <x-stat-card label="Worked" :value="\App\Models\WorkSession::formatSeconds($session->worked_seconds)" color="green" />

            {{-- USING: getRemainingSecondsAttribute() --}}
            <x-stat-card label="Remaining" :value="\App\Models\WorkSession::formatSeconds($session->remaining_seconds)" color="purple" />

            <x-stat-card label="Breaks" :value="\App\Models\WorkSession::formatSeconds($breakSeconds)" color="orange" />
        </div>

        <!-- Progress -->
        <div class="mb-8">
            <div class="mb-2 flex justify-between text-sm text-gray-600">
                <span>Overall Progress</span>
                {{-- USING: getProgressPercentageAttribute() --}}
                <span class="font-medium">{{ $session->progress_percentage }}%</span>
            </div>
            <div class="h-6 w-full rounded-full bg-gray-200">
                {{-- USING: getProgressPercentageAttribute() --}}
                <div class="flex h-6 items-center justify-end rounded-full bg-gradient-to-r from-blue-500 to-green-500 pr-2 transition-all duration-300"
                    style="width: {{ min(100, $session->progress_percentage) }}%">
                    @if ($session->progress_percentage > 10)
                        <span class="text-xs font-bold text-white">{{ $session->progress_percentage }}%</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Detailed Time Logs -->
        {{-- USING: timeLogs() relationship --}}
        @if ($session->timeLogs->count() > 0)
            @include('tracker.partials.detailed-time-logs', [
                'session' => $session,
                'breakSeconds' => $breakSeconds,
            ])
        @else
            <p class="py-8 text-center text-gray-500">No time logs yet for this session.</p>
        @endif
    </div>

    <div class="text-center">
        <a href="{{ route('tracker.index') }}"
            class="inline-block rounded-lg bg-blue-500 px-6 py-3 font-medium text-white hover:bg-blue-600">
            Back to Dashboard
        </a>
    </div>
@endsection
