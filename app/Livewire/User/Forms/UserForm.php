<?php

namespace App\Livewire\User\Forms;

use Livewire\Form;
use App\Models\User;
use Livewire\Attributes\Validate;

class UserForm extends Form
{
    public ?User $user;

    #[Validate('required|string|max:255')]
    public $name;

    #[Validate('required|email|max:255|email')]
    public $email;

    public function setUser(User $user)
    {
        $this->user = $user;

        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function store()
    {
        $this->validate();

        User::create($this->only([
            'name', 
            'email', 
        ]));

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        $this->user->update($this->only([
            'name', 
            'email', 
        ]));

        session()->flash('message', 'User updated successfully.');

    }
}
