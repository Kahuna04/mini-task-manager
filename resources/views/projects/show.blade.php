<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center space-x-3">
                    <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                        {{ $project->title }}
                    </h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $project->status->badgeClasses() }}">
                        {{ $project->status->label() }}
                    </span>
                </div>
                @if ($project->description)
                    <p class="text-sm text-gray-600 mt-1 max-w-3xl">{{ $project->description }}</p>
                @endif
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('projects.edit', $project) }}" class="px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50 shadow-sm transition">
                    Edit Project
                </a>
                <a href="{{ route('projects.tasks.trash', $project) }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 hover:bg-gray-50 shadow-sm transition">
                    <svg class="w-3.5 h-3.5 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Trash ({{ $trashedCount }})
                </a>
                <a href="{{ route('projects.index') }}" class="px-3 py-1.5 bg-gray-100 rounded-lg text-xs font-semibold text-gray-600 hover:bg-gray-200 transition">
                    &larr; Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- New Task Form Card -->
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-4 h-4 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add New Task
            </h3>
            <form method="POST" action="{{ route('projects.tasks.store', $project) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-6">
                        <x-input-label for="title" :value="__('Task Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" placeholder="What needs to be done?" required />
                        <x-input-error class="mt-1" :messages="$errors->get('title')" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="priority" :value="__('Priority')" />
                        <select id="priority" name="priority" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required>
                            @foreach (\App\Enums\TaskPriority::cases() as $priority)
                                <option value="{{ $priority->value }}" {{ old('priority', 'medium') === $priority->value ? 'selected' : '' }}>
                                    {{ $priority->label() }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1" :messages="$errors->get('priority')" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required>
                            @foreach (\App\Enums\TaskStatus::cases() as $status)
                                <option value="{{ $status->value }}" {{ old('status', 'pending') === $status->value ? 'selected' : '' }}>
                                    {{ $status->label() }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1" :messages="$errors->get('status')" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="due_date" :value="__('Due Date')" />
                        <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full text-sm" :value="old('due_date')" />
                        <x-input-error class="mt-1" :messages="$errors->get('due_date')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notes (Optional)')" />
                    <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" placeholder="Additional details...">{{ old('notes') }}</textarea>
                    <x-input-error class="mt-1" :messages="$errors->get('notes')" />
                </div>

                <div class="flex justify-end">
                    <x-primary-button>
                        {{ __('Add Task') }}
                    </x-primary-button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-4">
                <form method="GET" action="{{ route('projects.show', $project) }}" class="flex flex-wrap items-center gap-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Filters:</span>

                    <select name="status" onchange="this.form.submit()" class="text-xs rounded-md border-gray-300 focus:ring-indigo-500 py-1.5">
                        <option value="">All Statuses</option>
                        @foreach (\App\Enums\TaskStatus::cases() as $s)
                            <option value="{{ $s->value }}" {{ request('status') === $s->value ? 'selected' : '' }}>
                                {{ $s->label() }}
                            </option>
                        @endforeach
                    </select>

                    <select name="priority" onchange="this.form.submit()" class="text-xs rounded-md border-gray-300 focus:ring-indigo-500 py-1.5">
                        <option value="">All Priorities</option>
                        @foreach (\App\Enums\TaskPriority::cases() as $p)
                            <option value="{{ $p->value }}" {{ request('priority') === $p->value ? 'selected' : '' }}>
                                {{ $p->label() }}
                            </option>
                        @endforeach
                    </select>

                    @if (request()->hasAny(['status', 'priority']))
                        <a href="{{ route('projects.show', $project) }}" class="text-xs text-rose-600 hover:underline">
                            Clear filters
                        </a>
                    @endif
                </form>

                <div class="text-xs font-medium text-gray-500">
                    Showing {{ $tasks->total() }} tasks
                </div>
            </div>

            @if ($tasks->isEmpty())
                <div class="p-8 text-center text-sm text-gray-500">
                    No tasks found.
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach ($tasks as $task)
                        <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition {{ $task->isOverdue() ? 'bg-rose-50/50' : '' }}">
                            <div class="flex items-start space-x-3.5 min-w-0">
                                <form method="POST" action="{{ route('projects.tasks.toggle', [$project, $task]) }}" class="mt-0.5">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Click to toggle status" class="w-5 h-5 rounded border flex items-center justify-center transition {{ $task->status === \App\Enums\TaskStatus::COMPLETED ? 'bg-emerald-600 border-emerald-600 text-white' : 'border-gray-300 hover:border-gray-400 bg-white' }}">
                                        @if ($task->status === \App\Enums\TaskStatus::COMPLETED)
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </button>
                                </form>

                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span class="font-medium text-sm {{ $task->status === \App\Enums\TaskStatus::COMPLETED ? 'line-through text-gray-400' : 'text-gray-900' }}">
                                            {{ $task->title }}
                                        </span>

                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $task->priority->badgeClasses() }}">
                                            {{ $task->priority->label() }}
                                        </span>

                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $task->status->badgeClasses() }}">
                                            {{ $task->status->label() }}
                                        </span>

                                        @if ($task->isOverdue())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-rose-600 text-white">
                                                OVERDUE
                                            </span>
                                        @endif
                                    </div>

                                    @if ($task->notes)
                                        <p class="text-xs text-gray-500 mt-1">{{ $task->notes }}</p>
                                    @endif

                                    @if ($task->due_date)
                                        <div class="text-xs mt-1.5 flex items-center {{ $task->isOverdue() ? 'text-rose-600 font-semibold' : 'text-gray-500' }}">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            Due {{ $task->due_date->format('M d, Y') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center space-x-2 shrink-0 ml-4">
                                <a href="{{ route('projects.tasks.edit', [$project, $task]) }}" class="text-gray-400 hover:text-gray-600 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <form method="POST" action="{{ route('projects.tasks.destroy', [$project, $task]) }}" onsubmit="return confirm('Move this task to trash?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-rose-600 p-1" title="Move to trash">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 border-t border-gray-100">
                    {{ $tasks->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
