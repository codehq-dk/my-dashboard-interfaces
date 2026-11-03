<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetTypeViewHelperInterface
{
    /**
     * @template T of WidgetTypeSettings
     * @param class-string<T> $widget_type_settings_classname
     * @return T|null
     */
    public function getSettings(string $widget_type_settings_classname): ?WidgetTypeSettings;
}