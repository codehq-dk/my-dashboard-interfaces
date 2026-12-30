<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetTypeFormHelperInterface
{
    public function insertCommonHiddenFormElements(): string;

    public function insertCommonSettingsFormElements(): string;

    public function insertPredefinedSettingsDropdown(): string;

    public function getSetupPageHead(): string;

    public function getDesignHeader(): string;

    public function getTypeSpecificSettings(): ?WidgetTypeSettings;

    public function getWidgetFormPostUrl(): string;

    public function setReferrer(string $referrer): void;

    public function getWidgetTypeIconUrl(WidgetType $widget_type): string;
}