<?php

namespace CodehqDk\MyDashboard\Interfaces;

use CodeHqDk\MyDashboard\Widget\Type\WidgetType;
use CodeHqDk\MyDashboard\Widget\Type\WidgetTypeFormView;
use CodeHqDk\MyDashboard\Widget\Type\WidgetTypeView;

interface WidgetProvider
{
    public function returnWidgetType(): WidgetType;

    public function returnWidgetView(): WidgetTypeView;

    public function returnWidgetSettings(): WidgetTypeSettings;

    public function returnWidgetFormView(): WidgetTypeFormView;
}