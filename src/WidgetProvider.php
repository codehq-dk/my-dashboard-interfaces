<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetProvider
{
    /**
     * E.g. codehq-dk
     */
    public function returnComposerPackageVendorName(): string;

    /**
     * E.g. my-dashboard-interfaces
     */
    public function returnComposerPackageName(): string;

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