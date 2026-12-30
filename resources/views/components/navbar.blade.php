<header class="navbar bg-base-100 shadow-sm">
    <div class="navbar-start">
        <div class="dropdown">
            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                <svg aria-label="Menu" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                </svg>
            </div>
            <ul tabindex="-1"
                class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow-xl">
                <li>
                    <a href="/">Home</a>
                </li>

                <li>
                    <a href="/about">About</a>
                </li>

                <li>
                    <a href="/ideas">Ideas</a>
                </li>

                @can('view-admin')
                    <li>
                        <a href="/admin">admin</a>
                    </li>
                @endcan
            </ul>
        </div>
        <a href="/" class="btn btn-ghost text-xl">daisyUI</a>
    </div>
    <div class="navbar-center hidden lg:flex">
        <ul class="menu menu-horizontal px-1">
            <li>
                <a href="/">Home</a>
            </li>

            <li>
                <a href="/about">About</a>
            </li>

            <li>
                <a href="/ideas">Ideas</a>
            </li>

            @can('view-admin')
                <li>
                    <a href="/admin">admin</a>
                </li>
            @endcan
        </ul>
    </div>
    <div class="navbar-end flex gap-3 items-center">
        @guest
            <a href="/register" class="btn btn-primary">Register</a>
            <a href="/login" class="btn">Login</a>
        @endguest

        @auth
            <form action="/logout" method="POST">
                @csrf
                @method('DELETE')
                <button type="button" class="flex items-center gap-2 cursor-pointer" popovertarget="popover-1" style="anchor-name:--anchor-1">
                    <span >{{ auth()->user()->email }}</span>
                    <div class="avatar">
                        <div class="w-10 rounded-full">
                            <img alt="Tailwind-CSS-Avatar-component"
                                src="https://img.daisyui.com/images/profile/demo/yellingcat@192.webp" />
                        </div>
                    </div>
                </button>
                <ul class="dropdown menu w-52 rounded-box bg-base-100 shadow-xl" popover id="popover-1"
                    style="position-anchor:--anchor-1">
                    <li>
                        <button type="submit">Logout</button>
                    </li>
                </ul>
            </form>
        @endauth
    </div>
</header>
