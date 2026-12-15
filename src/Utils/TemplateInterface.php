<?php

namespace App\Utils;

interface TemplateInterface
{
    public function render(string $name, array $context = []): string;
}