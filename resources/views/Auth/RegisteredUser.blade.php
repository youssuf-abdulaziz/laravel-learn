<x-layout>
    <form action="/register/store" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs mx-auto border p-4">
            <legend class="fieldset-legend">Register</legend>

            <label class="label" for="name">Username</label>
            <input type="text" id="name" class="input" name="name"  value="{{ old('name') }}" placeholder="Username" />
            <x-form.error field="name">
                
            </x-form.error>

            <label class="label" for="email">Email</label>
            <input type="email" id="email" class="input" name="email" value="{{ old('email') }}" placeholder="Email" />
            <x-form.error field="email"></x-form.error>

            <label class="label">Password</label>
            <input type="password" class="input" name="password" value="{{ old('password') }}" placeholder="Password" />
            <x-form.error field="password"></x-form.error>

            <button class="btn btn-neutral mt-4">Register</button>
        </fieldset>
    </form>
</x-layout>
