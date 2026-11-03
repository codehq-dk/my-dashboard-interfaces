<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetType
{
    public static function getTypeId(): string;

    public function getName(): string;

    public function getDescription(): string;

    public function getIcon(): string;

    public function requireAuth(): bool;
}