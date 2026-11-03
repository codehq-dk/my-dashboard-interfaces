<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetTypeFormView
{
    public function __construct(WidgetTypeFormHelperInterface $helper);

    public function getHelper(): WidgetTypeFormHelperInterface;
}