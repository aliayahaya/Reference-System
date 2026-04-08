<?php

namespace App\Livewire\Type\Forms;

use Livewire\Form;
use App\Models\Type;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Storage;

class TypeForm extends Form
{
    use WithFileUploads;

    public ?Type $type;

    #[Validate('required|string|max:255')]
    public $name;

    // #[Validate('nullable|file|mimes:xlsx|max:10240')]
    public $template_file_path;

    public $template_original_name;
    public $remove_file = false;

    public function setType(Type $type)
    {
        $this->type = $type;

        $this->name = $type->name;
        // $this->template_file_path = $type->template_file_path;
        $this->template_file_path = null;
        $this->template_original_name = $type->template_original_name;

    }

    public function store()
    {
        // dd($this->template_file_path);
        $this->validate([
        'name' => 'required|string|max:255',
        'template_file_path' => 'nullable|file|max:10240',
    ]);

        $data = [
            'name' => $this->name,
            'template_file_path' => $this->template_file_path,
            'template_original_name' => $this->template_original_name,
        ];

        // Upload new file if exists
        if ($this->template_file_path) {
            $path = $this->template_file_path->store('templates', 'public');
            $data['template_file_path'] = $path;
            $data['template_original_name'] = $this->template_file_path->getClientOriginalName();
        }

        Type::create($data);

        $this->reset();
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'template_file_path' => 'nullable|file|mimes:xlsx|max:10240', // optional when updating
        ]);

        if (!$this->type) {
            return;
        }

        // Remove old file
    if ($this->remove_file) {
        if ($this->type->template_file_path &&
            Storage::disk('public')->exists($this->type->template_file_path)) {
            Storage::disk('public')->delete($this->type->template_file_path);
        }

        $this->type->template_file_path = null;
        $this->type->template_original_name = null;
    }

    // Upload new file
    if ($this->template_file_path) {
        if ($this->type->template_file_path &&
            Storage::disk('public')->exists($this->type->template_file_path)) {
            Storage::disk('public')->delete($this->type->template_file_path);
        }

        $path = $this->template_file_path->store('templates', 'public');
        $this->type->template_file_path = $path;
        $this->type->template_original_name = $this->template_file_path->getClientOriginalName();
    }

    $this->type->name = $this->name;
    $this->type->save();

    }
}
