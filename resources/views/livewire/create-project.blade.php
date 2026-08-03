<div class="h-screen bg-gradient-to-br from-indigo-600 via-blue-500 to-purple-600 flex items-center justify-center p-0">
    <form class="bg-white w-full h-full overflow-hidden flex flex-col" wire:submit.prevent="saveProject">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-8 py-6">
            <h1 class="text-3xl font-bold text-white mb-2">Create Project</h1>
        </div>

        <!-- Form Content -->
        <div class="p-8">
            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:gap-3">
                <div class="flex-1">
                    <input type="text" id="projectName"
                        class="w-full border-2 border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 text-gray-800"
                        placeholder="Enter project name" wire:model="name" />
                    @error('name')
                        <span class="text-red-600 text-sm font-medium mt-2 block">{{ $message }}</span>
                    @enderror
                    @error('tables')
                        <span class="text-red-600 text-sm font-medium mt-2 block">{{ $message }}</span>
                    @enderror
                </div>
                <button type="button"
                    class="bg-blue-500 text-white px-4 py-3 rounded hover:bg-blue-700 transition whitespace-nowrap"
                    wire:click="createTable">
                    + Add Table
                </button>
            </div>
            <div id="schema" class="row overflow-auto max-h-[60vh] p-2">
                @foreach ($tables as $index => $table)
                    <div class="col-md-6 mb-6">
                        <div class="border border-gray-300 rounded-lg shadow-md bg-white text-gray-800">
                            <div class="flex justify-between items-center p-4">
                                <div class="flex items-center gap-3 w-full">
                                    <input type="text" placeholder="Table Name"
                                        class="border border-gray-300 rounded px-3 py-2 w-2/3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                                        wire:model="tables.{{ $index }}.name" wire:change="refresh" />
                                    @error('tables.' . $index . '.name')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                        class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700 transition"
                                        wire:click="removeTable({{ $table['id'] }})">
                                        X
                                    </button>
                                </div>
                            </div>
                            <div class="p-6">

                                <!-- Relationships Section -->
                                <div class="mb-6">
                                    <label class="block text-gray-700 font-semibold mb-3">Relationships</label>
                                    @if (isset($table['relationships']) && is_array($table['relationships']))
                                        @foreach ($table['relationships'] as $relIndex => $relationship)
                                            <div class="flex items-center gap-3 mb-3 p-3 bg-gray-50 rounded">
                                                <select
                                                    class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                                                    wire:model="tables.{{ $index }}.relationships.{{ $relIndex }}.related_table">
                                                    <option value="">Select Table</option>
                                                    @foreach ($tables as $relTable)
                                                        <option value="{{ $relTable['id'] }}">
                                                            {{ $relTable['name'] ?? 'Unnamed Table' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <select
                                                    class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                                                    wire:model="tables.{{ $index }}.relationships.{{ $relIndex }}.relation_type">
                                                    <option value="">Select Relation</option>
                                                    <option value="one-to-one">One to One</option>
                                                    <option value="one-to-many">One to Many</option>
                                                    <option value="many-to-many">Many to Many</option>
                                                </select>
                                                <span class="text-sm text-gray-600">(relation)</span>
                                                <button type="button"
                                                    class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700 transition whitespace-nowrap"
                                                    wire:click.stop="removeRelationship({{ $table['id'] }}, {{ $relationship['id'] }})">
                                                    X
                                                </button>
                                            </div>
                                        @endforeach
                                    @endif
                                    <div class="mt-3 text-right">
                                        <button type="button"
                                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition"
                                            wire:click="addRelationship({{ $table['id'] }})">
                                            + Add Relationship
                                        </button>
                                    </div>
                                </div>

                                <!-- Columns Section -->
                                <div class="mb-4">
                                    <label class="block text-gray-700 font-semibold mb-3">Columns</label>
                                    <div class="space-y-3">
                                        @if (isset($table['columns']) && is_array($table['columns']))
                                            @foreach ($table['columns'] as $colIndex => $column)
                                                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded">
                                                    <!-- Column Name -->
                                                    <input type="text" placeholder="Column Name"
                                                        class="flex-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                                                        wire:model="tables.{{ $index }}.columns.{{ $colIndex }}.name" />
                                                    @error('tables.' . $index . '.columns.' . $colIndex . '.name')
                                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                                    @enderror

                                                    <!-- Data Type -->
                                                    <select
                                                        class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                                                        wire:model="tables.{{ $index }}.columns.{{ $colIndex }}.data_type">
                                                        <option value="">Type</option>
                                                        <option value="string">String</option>
                                                        <option value="integer">Integer</option>
                                                        <option value="boolean">Boolean</option>
                                                        <option value="date">Date</option>
                                                        <option value="float">Float</option>
                                                        <option value="text">Text</option>
                                                        <option value="decimal">Decimal</option>
                                                        <option value="double">Double</option>
                                                        <option value="timestamp">Timestamp</option>
                                                        <option value="datetime">DateTime</option>
                                                        <option value="time">Time</option>
                                                        <option value="json">JSON</option>
                                                        <option value="uuid">UUID</option>
                                                        <option value="bigInteger">Big Integer</option>
                                                        <option value="longText">Long Text</option>
                                                        <option value="enum">Enum</option>
                                                        <option value="binary">Binary</option>
                                                    </select>
                                                    @error('tables.' . $index . '.columns.' . $colIndex . '.data_type')
                                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                                    @enderror

                                                    <!-- Nullable Option -->
                                                    <label class="flex items-center gap-2 whitespace-nowrap">
                                                        <input type="checkbox"
                                                            wire:model="tables.{{ $index }}.columns.{{ $colIndex }}.nullable"
                                                            class="rounded border-gray-300 focus:ring-indigo-500" />
                                                        <span class="text-sm">Nullable</span>
                                                    </label>

                                                    <!-- Delete Column Button -->
                                                    <button type="button"
                                                        class="bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700 transition whitespace-nowrap"
                                                        wire:click="removeColumn({{ $table['id'] }}, {{ $column['id'] }})">
                                                        X
                                                    </button>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>

                                    <!-- Add Column Button -->
                                    <div class="mt-4 text-right">
                                        <button type="button"
                                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition"
                                            wire:click="addColumn({{ $table['id'] }})">
                                            + Add Column
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Form Action Buttons -->
            <div class="sticky bottom-0 z-10 bg-white/95 backdrop-blur border-t border-gray-200 py-4">
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-black text-white px-6 py-2 rounded hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-black transition">
                        Save Project
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
