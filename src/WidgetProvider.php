<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetProvider
{
    public function returnWidgetType(): WidgetType;

    public function returnWidgetView(): WidgetTypeView;

    public function returnWidgetSettings(): WidgetTypeSettings;

    public function returnWidgetFormView(): WidgetTypeFormView;
}