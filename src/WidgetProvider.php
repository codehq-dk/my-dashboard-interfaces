<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetProvider
{
    /**
     * @return class-string
     */
    public function returnWidgetType(): string;

    /**
     * @return class-string
     */
    public function returnWidgetView(): string;

    /**
     * @return class-string
     */
    public function returnWidgetSettings(): string;

    /**
     * @return class-string
     */
    public function returnWidgetFormView(): string;
}