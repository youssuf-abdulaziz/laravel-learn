<x-layout title="Ideas">
    <div class="flex justify-between items-center">
        <h1 class="text-4xl font-bold">Ideas List</h1>
         <a href="ideas/create">Add some ideas</a>
    </div>

    <div class="mt-6">
        <ul class="grid grid-cols-2 gap-4">
            @forelse ($ideas as $idea)
                <li class="flex items-center justify-between max-w-56.25" data-status={{ $idea->status }}>
                    <a href="/ideas/{{ $idea->id }}">{{ $idea -> description }}</a>
                    <a href="/ideas/{{ $idea->id }}/edit"><i class="bi bi-pencil-square text-red-500 hover:text-red-700"></i></a>

                    <span @class([
                        'rounded-full w-fit px-4 py-1 border-2 font-medium',
                        'text-emerald-500' => in_array($idea->status, ['completed']),
                        'text-amber-500'=> in_array($idea->status,["pending"])
                    ])>{{ $idea -> status }}</span>
                </li>
            @empty
                <h3>No Ideas yet, add some</h3>
            @endforelse
        </ul>
    </div>



</x-layout>
