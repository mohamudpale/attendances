<div>
    {{-- Search --}}
    <div class="flex justify-between items-center mb-4">
        <input type="text" wire:model.debounce.500ms="search"
               placeholder="Search by name or department..."
               class="w-full sm:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
    </div>

    <!-- Table Section -->
    <div class="max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">
        <div class="flex flex-col">
            <div class="overflow-x-auto">
                <div class="min-w-full inline-block align-middle">
                    <div class="bg-white border border-gray-200 rounded-xl shadow-2xs overflow-hidden dark:bg-neutral-800 dark:border-neutral-700">

                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead class="bg-gray-50 dark:bg-neutral-800">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">First Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">Last Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">Department</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">Time In</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">Lunch</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">Time Out</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">Working Hours</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-800 dark:text-neutral-200">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                                @foreach($records as $record)
                                    <tr>
                                        <td class="px-6 py-3">{{ $record->first_name }}</td>
                                        <td class="px-6 py-3">{{ $record->last_name }}</td>
                                        <td class="px-6 py-3">{{ $record->department->name ?? 'N/A' }}</td>

                                        <td class="px-6 py-3">
                                            <input type="date" wire:model.defer="attendances.{{ $record->id }}.date"
                                                   value="{{ $attendances[$record->id]['date'] ?? now()->format('Y-m-d') }}"
                                                   class="px-2 py-1 border rounded">
                                        </td>

                                        <td class="px-6 py-3">
                                            <input type="time" wire:model.defer="attendances.{{ $record->id }}.time_in"
                                                   value="{{ $attendances[$record->id]['time_in'] ?? '08:00' }}"
                                                   class="px-2 py-1 border rounded">
                                        </td>

                                        <td class="px-6 py-3">
                                            <input type="time" wire:model.defer="attendances.{{ $record->id }}.lunch"
                                                   value="{{ $attendances[$record->id]['lunch'] ?? '01:00' }}"
                                                   class="px-2 py-1 border rounded">
                                        </td>

                                        <td class="px-6 py-3">
                                            <input type="time" wire:model.defer="attendances.{{ $record->id }}.time_out"
                                                   value="{{ $attendances[$record->id]['time_out'] ?? '17:00' }}"
                                                   class="px-2 py-1 border rounded">
                                        </td>

                                        <td class="px-6 py-3">
                                            <input type="time" wire:model.defer="attendances.{{ $record->id }}.working_hours"
                                                   value="{{ $attendances[$record->id]['working_hours'] ?? '08:00' }}"
                                                   class="px-2 py-1 border rounded">
                                        </td>

                                        <td class="px-6 py-3 text-right">
                                            <input type="checkbox" wire:model="selectedRecords" value="{{ $record->id }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="px-6 py-4 border-t">
                            {{ $records->links() }}
                        </div>

                        <div class="px-6 py-4 mt-4">
                            <button wire:click="save" class="bg-green-500 text-white px-4 py-2 rounded">
                                <div wire:loading class="animate-spin inline-block border-2 border-current border-t-transparent rounded-full text-white"></div>
                                Save Attendance
                            </button>

                            @if(session()->has('message'))
                                <div class="mt-2 text-green-600">
                                    {{ session('message') }}
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
