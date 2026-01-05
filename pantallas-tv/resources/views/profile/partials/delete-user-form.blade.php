<section class="space-y-4">
    <div class="rounded-xl border border-red-200/70 bg-red-50 p-4 text-red-800">
        <div class="font-semibold">Eliminar cuenta</div>
        <div class="mt-1 text-sm">
            Esto borra tu usuario. Esta acción no se puede deshacer.
        </div>
    </div>

    <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
        @csrf
        @method('delete')

        <div>
            <label class="ui-label" for="password_delete">Confirma tu contraseña</label>
            <input id="password_delete" name="password" type="password" class="ui-input" autocomplete="current-password" placeholder="••••••••">
            <x-input-error :messages="$errors->userDeletion->get('password')" />
        </div>

        <div class="flex items-center justify-end gap-2">
            <button type="submit" class="ui-btn-danger">Eliminar cuenta</button>
        </div>
    </form>
</section>
