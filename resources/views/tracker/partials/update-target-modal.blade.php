<x-modal id="updateTargetModal" title="Update Target Hours">
    <form action="{{ route('tracker.update', $session->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Current Target: <span
                    class="font-bold text-blue-600">{{ number_format($session->target_seconds / 3600, 1) }} hours</span>
            </label>
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Already Worked: <span
                    class="font-bold text-green-600">{{ number_format($session->worked_seconds / 3600, 1) }} hours</span>
            </label>
        </div>

        <div class="mb-6">
            <label class="mb-2 block text-sm font-medium text-gray-700">New Target Hours</label>
            <input type="number" name="target_hours" step="0.1" min="0.5" max="24"
                value="{{ number_format($session->target_seconds / 3600, 1) }}" required
                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-blue-500">
            <p class="mt-1 text-xs text-gray-500">Enter the new target duration for today</p>
        </div>

        <div class="flex gap-3">
            <button type="button" onclick="document.getElementById('updateTargetModal').classList.add('hidden')"
                class="flex-1 rounded-lg bg-gray-300 px-4 py-2 font-medium text-gray-800 hover:bg-gray-400">
                Cancel
            </button>
            <button type="submit"
                class="flex-1 rounded-lg bg-blue-500 px-4 py-2 font-medium text-white hover:bg-blue-600">
                Update Target
            </button>
        </div>
    </form>
</x-modal>
