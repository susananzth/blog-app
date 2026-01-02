<?php

namespace App\Livewire\Settings;

use App\Livewire\Actions\Logout;
use App\Mail\AccountDeletedNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class DeleteUserForm extends Component
{
    public $user, $password_delete = '' , $deleteProfile = false, $delete_profile = false;

    public function setDeleteId()
    {
        $this->deleteProfile = true;
    }

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password_delete' => ['required', 'string', 'current_password'],
        ]);

        $user = Auth::user();

        // 1. Envío el correo ANTES de borrar
        // Usamos try-catch para que si falla el correo, igual se borre la cuenta (seguridad primero)
        try {
            Mail::to($user->email)->send(new AccountDeletedNotification($user->firs_tname));
        } catch (\Exception $e) {
            Log::error("Error al enviar correo de eliminar cuenta de usuario: " . $e->getMessage());
        }

        // 2. Proceso de borrado
        if ($user->image && Storage::exists('public/images/'.$user->image->url)) {
            Storage::delete('public/images/'.$user->image->url);
        }
        DB::beginTransaction();
        $user->image()->delete();
        $user->roles()->detach();

        tap($user, $logout(...))->delete();
        DB::commit();

        $this->redirect('/', navigate: true);
    }
}
