<?php

namespace App\Livewire\Admin;

use App\Http\Requests\UserRequest;
use App\Models\City;
use App\Models\Country;
use App\Models\DocumentType;
use App\Models\Image;
use App\Models\State;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

/**
 * Componente Livewire para la gestión CRUD (Create, Read, Update, Delete) de usuarios.
 * Maneja la lógica de negocio, validación y comunicación con la base de datos.
 */
class Users extends Component
{
    // Trait para manejar la paginación de resultados sin recargar la página completa.
    use WithFileUploads, WithPagination;

    // Propiedades públicas: Están sincronizadas automáticamente con el formulario en la vista (Two-way binding).
    public $user_id = null, $first_name = '', $last_name = '', $username = '';
    public $image = '', $imageEdit = '', $documents = [], $document_type_id = '';
    public $document_number = '', $countries = [], $country_id = '', $states = [];
    public $state_id = '', $cities = [], $city_id = '', $address = '';
    public $phone_codes = [], $phone_code_id = '', $phone = '', $email = '';
    public $status = '', $password = '', $password_confirmation = '';
    public $availableRoles = [], $roles = [];

    // Controla la visibilidad del modal desde el lado del servidor.
    public $addUser = false, $showModal = false, $deleteUser = false;

    /**
     * Define las reglas de validación dinámicamente.
     * * @return array Reglas de validación de Laravel.
     */
    protected function rules()
    {
        return UserRequest::rules($this->user_id);
    }

    /**
     * Helper para limpiar todas las variables del formulario.
     */
    private function resetInputFields()
    {
        $this->reset([
            'user_id', 'first_name', 'last_name', 'username', 'image',
            'imageEdit', 'documents', 'document_type_id', 'document_number',
            'countries', 'country_id', 'states', 'state_id', 'cities', 'city_id',
            'address', 'phone_codes', 'phone_code_id', 'phone', 'email',
            'status', 'password', 'password_confirmation', 'roles', 'availableRoles'
        ]);
        $this->addUser = false;
        $this->showModal = false;
        $this->deleteUser = false;
        $this->resetErrorBag(); // Limpia los mensajes de error rojos.
    }

    /**
     * Renderiza la vista Blade asociada.
     */
    public function render()
    {
        // Verifica si el usuario autenticado tiene permiso explícito.
        // Si no, lanza un error 403 (Prohibido).
        $this->authorize('user_index');

        $users = User::with('roles')->orderBy('first_name', 'asc')->paginate(10);
        return view('livewire.admin.user.index', compact('users'));
    }

    /**
     * Prepara el formulario para crear un nuevo usuario.
     */
    public function create()
    {
        $this->authorize('user_add');

        $this->resetInputFields();
        $this->showModal   = true;
        $this->phone_codes = Country::orderBy('name', 'asc')->get();
        $this->countries   = $this->phone_codes;
        $this->documents   = DocumentType::orderBy('name', 'asc')->get();
        $this->availableRoles = Role::orderBy('title', 'asc')->get();

        // Dispara evento al navegador para que AlpineJS abra el modal visualmente.
        $this->dispatch('open-modal', 'user-manager-modal');
        // return view('user.create');
    }

    public function countryChange($country_id)
    {
        if ($country_id != '') {
            $this->states = State::where('country_id', $country_id)->get();
        } else {
            $this->states = [];
            $this->state_id = '';
            $this->cities = [];
            $this->city_id = '';
        }
    }

    public function stateChange($state_id)
    {
        if ($state_id != '') {
            $this->cities = City::where('state_id', $state_id)->get();
        } else {
            $this->cities = [];
            $this->city_id = '';
        }
    }

    /**
     * Guarda un usuario en la base de datos.
     */
    public function store()
    {
        $this->authorize('user_add');

        $this->validate($this->rules());

        $data = [
            'firstname' => $this->firstname,
            'lastname'  => $this->lastname,
            'username'  => $this->username,
            'phone'     => $this->phone,
            'email'     => $this->email,
        ];

        // 2. Encriptado de contraseña: Solo si el campo no está vacío.
        // NUNCA guardar contraseñas en texto plano. 'bcrypt' es el algoritmo estándar.
        if (!empty($this->password)) {
            $data['password'] = bcrypt($this->password);
        }

        // 3. UpdateOrCreate: Busca por ID. Si existe, actualiza. Si no (null), crea uno nuevo.
        // Es un patrón eficiente para no duplicar lógica de create/update.
        $user = User::updateOrCreate(['id' => $this->user_id], $data);

        // 4. Asignación de Roles (Paquete Spatie).
        // Sincroniza los roles seleccionados con la tabla intermedia model_has_roles.
        $user->syncRoles($this->roles);

        // 5. Limpieza y cierre de UI.
        $this->showModal = false;
        $this->dispatch('close-modal');
        $this->resetInputFields();
    }

    /**
     * Hook de ciclo de vida de Livewire.
     * Se ejecuta automáticamente cuando la propiedad $showModal cambia.
     * Sirve para sincronizar el estado del modal con AlpineJS en el frontend.
     */
    public function updatedShowModal($value)
    {
        $this->dispatch('show-modal-changed', $value);
    }

    /**
     * Carga los datos de un usuario existente para editarlo.
     * @param int $id ID del usuario a editar.
     */
    public function edit($id)
    {
        abort_unless(auth()->user()->hasAnyPermission(['users.view', 'users.edit']), 403);

        $user = User::findOrFail($id); // Si no encuentra el ID, lanza error 404.

        // Rellenamos las propiedades públicas con los datos de la BD.
        $this->user_id = $id;
        $this->first_name = $user->first_name;
        $this->last_name  = $user->last_name;
        $this->username  = $user->username;
        $this->phone     = $user->phone;
        $this->email     = $user->email;

        // Extraemos solo los nombres de los roles para el checkbox.
        $this->roles     = $user->roles->pluck('name')->toArray();

        $this->password = ''; // Limpiamos password por seguridad (no se debe mostrar el hash).

        $this->showModal = true;
        $this->dispatch('open-modal', 'user-manager-modal');
    }

    /**
     * Elimina un usuario (Soft delete o hard delete según configuración del modelo).
     */
    public function delete($id)
    {
        abort_unless(auth()->user()->hasPermissionTo('users.delete'), 403);

        if($id) {
            // Validación lógica de negocio: Evitar suicidio digital (borrarse a uno mismo).
            if($id === auth()->id()) {
                $this->dispatch('app-error', 'No puedes eliminar tu propia cuenta');
                return;
            }
            User::find($id)->delete();
        }
    }
}
