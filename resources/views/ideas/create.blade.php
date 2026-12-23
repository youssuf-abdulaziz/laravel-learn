<x-layout title="Ideas">
    <h1 class="text-4xl font-bold">Ideas Page</h1>

    <form class="mt-4" action="/ideas" method="POST">
        @csrf
        <label for="description" class="mb-1.5 block text-sm font-medium">
            New Idea
        </label>



        <textarea id="description" name="description" rows="4" placeholder="Enter an idea..."
            class="w-full rounded-lg border px-3 py-2 text-sm outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20"></textarea>

        <x-form.error field='description'>
            <p class="mt-1.5 text-xs text-gray-500">
                Whats in ur head?
            </p>
        </x-form.error>

        <button type="submit"
            class="rounded-lg bg-blue-600 px-4 py-2 mt-8 font-medium text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
            Save
        </button>
    </form>



</x-layout>
