# my-dashboard-interfaces
Mydashboard widget required implemented interfaces 

# Purpose
When developing new MyDashboard widgets it is required that you implement the interfaces in this module

# Installation
```bash
composer require-dev codehq-dk/my-dashboard-widget-tester 
```

# Implementation

### Required implementations
The following interfaces are required to be implemented

* WidgetProvider.php
* WidgetType.php
* WidgetTypeBaseView.php
* WidgetTypeFormView.php
* WidgetTypeSettings.php
* WidgetTypeView.php
* WidgetTypeViewHelperInterface.php

### Pre-implemented
The following interfaces are already implemented in the composer package `codehq-dk/my-dashboard-widget-tester`. It is recommended to install that package as a composer require-dev dependecy.

* Provider.php 
* WidgetTypeFormHelperInterface

