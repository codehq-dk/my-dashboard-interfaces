<?php

namespace CodeHqDk\MyDashboard\Interfaces;

interface WidgetType
{
    /**
     * The widget's id - set once anc do not modify afterward
     */
    public static function getTypeId(): string;

    /**
     * Short precise name of the widget
     */
    public function getName(): string;

    /**
     * Description of the function / purpose of the wodget
     */
    public function getDescription(): string;

    /**
     * This is used in promotion of the widget
     */
    public function getPromotionHtml(): string;

    /**
     * Icon used to identify the widget everywhere - prefereable svg format
     */
    public function getIcon(): string;

    /**
     * Is the widget restricted to certain users?
     */
    public function requireAuth(): bool;
}