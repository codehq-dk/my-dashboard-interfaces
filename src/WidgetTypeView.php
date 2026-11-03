<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetTypeView
{
    public function getSettings(): ?WidgetTypeSettings;

    /**
     * Extend WidgetTypeBaseView to get default implementation of this method
     */
    public function getHelper(): WidgetTypeViewHelperInterface;

    /**
     * Extend WidgetTypeBaseView to get default implementation of this method
     */
    public function setHelper(WidgetTypeViewHelperInterface $helper): void;
}