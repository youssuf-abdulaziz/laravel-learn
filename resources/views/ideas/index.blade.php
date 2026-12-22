<x-layout title="Ideas">
    <h1 class="text-4xl font-bold">Ideas Page</h1>

    <form class="mt-4" action="/ideas" method="POST">
        @csrf
        <label for="description" class="mb-1.5 block text-sm font-medium">
            New Idea
        </label>

        <textarea id="description" name="description" rows="4" placeholder="Enter an idea..."
            class="w-full rounded-lg border px-3 py-2 text-sm outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20"></textarea>

        <p class="mt-1.5 text-xs text-gray-500">
            Whats in ur head?
        </p>

        <button type="submit"
            class="rounded-lg bg-blue-600 px-4 py-2 mt-8 font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
            Save
        </button>
    </form>

    <div class="mt-6">
        <h2 class="mb-4 font-bold text-2xl">Your ideas</h2>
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
                <h3>Add some ideas</h3>
            @endforelse
        </ul>
    </div>



</x-layout>
