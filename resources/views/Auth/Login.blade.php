<x-layout title="Login">
    <div class="flex min-h-[70vh] items-center justify-center">
        <form action="/login" method="POST" class="w-full max-w-sm">
            @csrf
            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-full border p-6">
                <legend class="fieldset-legend text-lg">Login</legend>

                <p class="mb-2 text-sm text-base-content/60">Welcome back! Sign in to your account.</p>

                @if (session('login_success') != false)
                    <div class="alert alert-success mb-2 text-sm">logged in !</div>
                @else
                    <div class="alert alert-danger mb-2 text-sm">Incorrect credentials</div>
                @endif

                <label class="label" for="email">Email</label>
                <input type="email" id="email" name="email" class="input w-full" placeholder="Email"
                    value="{{ old('email') }}" autocomplete="username" required autofocus />
                <x-form.error field="email" />

                <label class="label" for="password">Password</label>
                <input type="password" id="password" name="password" class="input w-full" placeholder="Password"
                    autocomplete="current-password" required />
                <x-form.error field="password" />

                <label class="label mt-2 cursor-pointer justify-start gap-2">
                    <input type="checkbox" name="remember" class="checkbox checkbox-sm" @checked(old('remember')) />
                    <span class="label-text">Remember me</span>
                </label>

                <button type="submit" class="btn btn-neutral mt-4 w-full">Login</button>

                <p class="mt-2 text-center text-sm text-base-content/60">
                    Don't have an account?
                    <a href="/register" class="link link-primary">Register</a>
                </p>
            </fieldset>
        </form>
    </div>
</x-layout>
