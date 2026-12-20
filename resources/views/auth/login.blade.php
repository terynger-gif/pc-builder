<x-layout title="Přihlášení | PC Builder">
    <section class="auth">
        <h1>Přihlášení</h1>
        <p class="muted">Pro uložení sestavy se přihlas.</p>

        <form method="POST" action="{{ route('login') }}" class="form">
            @csrf

            <label class="field">
                <span>E-mail</span>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="jan.novak@gapps.zcu.cz" class="input">
                @error('email')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <label class="field">
                <span>Heslo</span>
                <input type="password" name="password" class="input">
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </label>

            <button type="submit" class="button button-full">Přihlásit se</button>
        </form>

        <p class="small">Nemáš účet? <a href="{{ route('register') }}" class="link">Zaregistruj se.</a></p>
        <p class="small muted">Testovací účet: jan.novak@gapps.zcu.cz / heslo123</p>
    </section>
</x-layout>
