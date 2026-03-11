<?php
use Livewire\Volt\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

new #[Layout('layouts.guest')] class extends Component {
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    public function register()
    {
        $data = $this->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'user', 
        ]);

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }
}; ?>

<div class="flex items-center justify-center min-h-screen bg-zinc-50 dark:bg-zinc-900">
    <flux:card class="w-full max-w-md">
        <div class="text-center mb-6">
            <flux:heading size="xl">Buat Akun Baru</flux:heading>
            <flux:subheading>Daftar untuk mulai menggunakan aplikasi</flux:subheading>
        </div>

        <form wire:submit="register" class="space-y-5">
            <div>
                <flux:input label="Nama Lengkap" wire:model="name" placeholder="Masukkan nama lengkap" />
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <flux:input label="Email" type="email" wire:model="email" placeholder="email@contoh.com" />
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <flux:input label="Password" type="password" wire:model="password" placeholder="Min. 8 karakter" />
                @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <flux:input label="Konfirmasi Password" type="password" wire:model="password_confirmation" placeholder="Ulangi password" />
            </div>

            <flux:button type="submit" variant="primary" class="w-full">
                Daftar Sekarang
            </flux:button>
        </form>

        <flux:separator class="my-5" />

        <p class="text-center text-sm text-zinc-500 dark:text-zinc-400">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
        </p>
    </flux:card>
</div>