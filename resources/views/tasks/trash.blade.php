<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                    Trash Bin: {{ $project->title }}
                </h2>
                <p class="text-xs text-gray-500 mt-1">Soft-deleted tasks can be restored or permanently removed.</p>
            </div>
            <a href="{{ route('projects.show', $project) }}" class="px-3 py-1.5 bg-gray-100 rounded-lg text-xs font-semibold text-gray-600 hover:bg-gray-200 transition">
                &larr; Back to Project
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        @if ($trashedTasks->isEmpty())
            <div class="p-12 text-center text-sm text-gray-500">
                No deleted tasks in trash.
            </div>
        @else
            <div class="divide-y divide-gray-100">
                @foreach ($trashedTasks as $task)
                    <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-medium text-sm text-gray-700 line-through">
                                    {{ $task->title }}
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $task->priority->badgeClasses() }}">
                                    {{ $task->priority->label() }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-400 mt-1 block">
                                Deleted on {{ $task->deleted_at->format('M d, Y H:i') }}
                            </span>
                        </div>

                        <div class="flex items-center space-x-2">
                            <!-- Restore -->
                            <form method="POST" action="{{ route('projects.tasks.restore', [$project, $task->id]) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-emerald-50 border border-emerald-300 text-emerald-700 rounded text-xs font-semibold hover:bg-emerald-100">
                                    Restore
                                </button>
                            </form>

                            <!-- Force Delete -->
                            <form method="POST" action="{{ route('projects.tasks.force-delete', [$project, $task->id]) }}" onsubmit="return confirm('Permanently delete this task? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-rose-50 border border-rose-300 text-rose-700 rounded text-xs font-semibold hover:bg-rose-100">
                                    Delete Permanently
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $trashedTasks->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
