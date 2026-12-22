<x-layout title="Idea Info">

    @if ($idea)
        <h1 class="text-4xl font-bold">Ideas Info</h1>
        <div class="mt-6">
            <p class="flex items-center justify-between max-w-56.25" data-status={{ $idea->status }}>
                <span>{{ $idea->description }}</span>
                <span @class([
                    'rounded-full w-fit px-4 py-1 border-2 font-medium',
                    'text-emerald-500' => in_array($idea->status, ['completed']),
                    'text-amber-500' => in_array($idea->status, ['pending']),
                ])>{{ $idea->status }}</span>
            </p>
            <form action="/ideas/{{ $idea->id }}" method="POST" class="mt-4">
                @csrf
                @method('DELETE')
                <input type="hidden" name="id" value="{{ $idea->id }}">
                <button class="underline cursor-pointer" type="submit">Delete</button>
            </form>
        </div>
    @else
        <h1 class="text-4xl font-bold text-center">Error 404 Idea Not Found</h1>
    @endif
</x-layout>
