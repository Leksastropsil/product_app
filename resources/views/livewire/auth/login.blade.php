<?php
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;

new #[Layout('layouts.guest')] class extends Component {
    public $username = '';
    public $password = '';

    public function login()
    {
        $credentials = $this->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        return redirect()->intended('/dashboard');
    }
}; ?>

<div class="flex items-center justify-center min-h-screen bg-zinc-50 dark:bg-zinc-900">
    <flux:card class="w-full max-w-sm">
        <div class="text-center mb-6">
            <flux:heading size="xl">Login</flux:heading>
            <flux:subheading>Masuk ke akun kamu</flux:subheading>
        </div>

        <form wire:submit="login" class="space-y-5">
            <div>
                <flux:input label="Username" wire:model="username" placeholder="Masukkan username" />
                @error('username') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <flux:input label="Password" type="password" wire:model="password" placeholder="Masukkan password" />
            </div>
            <flux:button type="submit" variant="primary" class="w-full">
                Masuk
            </flux:button>
        </form>

        <flux:separator class="my-5" />

        <p class="text-center text-sm text-zinc-500 dark:text-zinc-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Daftar</a>
        </p>
    </flux:card>
</div>