<?php

namespace CodehqDk\MyDashboard\Interfaces;

use JsonSerializable;

interface WidgetTypeSettings extends JsonSerializable
{
    public static function fromArray(array $data): self;

    public function getSetupHelperText(): string;
}