<?php

namespace CodeHqDk\MyDashboard\Interfaces;

class WidgetTypeBaseView
{
    private WidgetTypeViewHelperInterface $helper;

    public function getHelper(): WidgetTypeViewHelperInterface
    {
        return $this->helper;
    }

    public function setHelper(WidgetTypeViewHelperInterface $helper): void
    {
        $this->helper = $helper;
    }
}