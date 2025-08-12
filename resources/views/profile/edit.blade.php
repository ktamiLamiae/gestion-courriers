<x-app-layout>
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="profile-update-form">
        @csrf
        @method('PATCH')
    
        <div>
            <label for="name">Nom</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus>
            @error('name') <div>{{ $message }}</div> @enderror
        </div>
    
        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
            @error('email') <div>{{ $message }}</div> @enderror
        </div>
    
        <div>
            <label for="password">Nouveau mot de passe (laisser vide pour garder l'ancien)</label>
            <input id="password" name="password" type="password" autocomplete="new-password">
            @error('password') <div>{{ $message }}</div> @enderror
        </div>
    
        <div>
            <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
        </div>
    
        <div>
            <label for="avatar">Photo de profil</label>
            <input id="avatar" name="avatar" type="file" accept="image/*">
            @if($user->avatar_path)
                <div>
                    <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="Avatar" style="max-width:100px; max-height:100px;">
                </div>
            @endif
            @error('avatar') <div>{{ $message }}</div> @enderror
        </div>
    
        <button type="submit">Mettre à jour le profil</button>
    </form>
    
</x-app-layout>
