<x-layout title="Ideas">
    <div class="flex justify-between items-center">
        <h1 class="text-4xl font-bold">Ideas List</h1>
        
        @can('create',App\Models\Idea::class)
        <a href="/ideas/create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i>
            Add Idea
        </a>
        @endcan
    </div>

    @if ($ideas->isEmpty())
        <div class="card bg-base-200 mt-6">
            <div class="card-body items-center text-center">
                <h3 class="card-title">No Ideas yet</h3>
                <p class="text-base-content/70">Add some ideas to get started.</p>
            @can('create',App\Models\Idea::class)
                <a href="/ideas/create" class="btn btn-primary btn-sm mt-2">Add Idea</a>
            @endcan
            </div>
        </div>
    @else
        <ul class="mt-6 grid grid-cols-2 gap-4">
            @foreach ($ideas as $idea)
                <x-idea-card :idea="$idea" />
            @endforeach
        </ul>
    @endif
</x-layout>
