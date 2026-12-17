<?php declare(strict_types=1);

namespace DeepCopy\f015;

class VirtualProperty
{
    public object $value;

    public object $alias {
        get => $this->value;
    }
}
