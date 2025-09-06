<?php

namespace Xxx\WidgetsEngine;

use Exception;

class Engine {
  public static function displayWidget($widgetName, $widgetConfig = []) {
    $filename = $widgetName . '.php';
    $filename2 = 'components/' . $widgetName . '.php';

    $config = $currentConfig = $componentConfig = $widgetConfig;
    if (file_exists($filename)) {
      require $filename;
    } else if (file_exists($filename2)) {
      require $filename2;
    } else {
      throw new Exception("Widget $widgetName not found");
    }
  }

  public static function displayComponentToString($widgetName, $widgetConfig = []) {
    ob_start();
    self::displayWidget($widgetName, $widgetConfig);
    return ob_get_clean();
  }

  public static function getCurrentConfig() {
    return self::$_currentConfig;
  }
}
