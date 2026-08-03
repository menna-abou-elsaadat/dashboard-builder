<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Projects</h1>
    <ul class="space-y-2">
        @foreach ($projects as $project)
            <li>
                <a href="{{ route('show-project', ['projectId' => $project->id]) }}"
                    class="block p-3 rounded-lg bg-gray-100 hover:bg-blue-500 hover:text-white transition">
                    {{ $project->name }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
