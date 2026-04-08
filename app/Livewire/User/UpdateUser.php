<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Component;
use App\Livewire\User\Forms\UserForm;
use Filament\Notifications\Notification;

class UpdateUser extends Component
{
    public UserForm $form;

    public function mount(User $user)
    {
        $this->form = new UserForm($this, 'form');

        $this->form->setUser($user);

    }

    public function save()
    {
        $this->form->update();

        Notification::make()
            ->title('User updated successfully')
            ->success()
            ->duration(3000)
            ->send();
          
        return $this->redirectRoute('user.index');

    }

    public function render()
    {
        return view('livewire.user.update-user');
    }
}
