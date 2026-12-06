<?php

namespace App\View\Components;

use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;

class CustomSelect extends Component
{
    public $options;
    public $name;
    public $id;
    public $placeholder;
    public $value;
    public $label;
    public $required;
    public $class;

    /**
     * Create a new component instance.
     *
     * @param array $options
     * @param string $name
     * @param string|null $id
     * @param string $placeholder
     * @param string|null $value
     * @param string|null $label
     * @param bool $required
     * @param string $class
     */
    public function __construct(
        array $options = [],
        string $name = '',
        ?string $id = '',
        string $placeholder = 'Select an option',
        ?string $value = null,
        ?string $label = null,
        bool $required = false,
        string $class = ''
    ) {
        $this->options = $options;
        $this->name = $name;
        $this->id = $id;
        $this->placeholder = $placeholder;
        $this->value = $value ?? '';
        $this->label = $label ?? '';
        $this->required = $required;
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.custom-select');
    }
}
