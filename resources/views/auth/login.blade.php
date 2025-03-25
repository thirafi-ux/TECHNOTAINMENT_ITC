<x-layout>
    <section class="flex justify-center items-center w-full h-screen bg-neutral-800">
        <main class="w-1/3 bg-neutral-700 shadow-lg rounded-lg p-5">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <h3 class="text-sky-400 text-4xl font-bold mb-2">Login</h3>
                    <p class="text-white">
                        Please enter your email and password to login
                    </p>
                </div>
                <div class="mb-4">
                    <label for="email" class="text-white text-md mb-1">Email</label>
                    <input type="email" name="email" id="email" class="w-full p-2 rounded-lg">
                </div>
                <div class="mb-8">
                    <label for="password" class="text-white text-md mb-1">Password</label>
                    <input type="password" name="password" id="password" class="w-full p-2 rounded-lg">
                </div>
                <div class="mb-4">
                    <input type="checkbox" name="remember" id="remember" class="mr-2">
                    <label for="remember" class="text-white">Remember me</label>
                </div>
                <button
                    class="w-full py-2 rounded-lg bg-sky-400 hover:bg-sky-500 active:bg-sky-600 font-semibold text-white mb-4"
                    type="submit">
                    Login
                </button>
                <div class="flex justify-center mb-4">
                    <p class="text-white">
                        Don't have an account?
                        <a href="" class="text-sky-400 hover:text-sky-500">Register</a>
                    </p>
                </div>
            </form>
        </main>
    </section>
</x-layout>
