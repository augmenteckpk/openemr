<?php

/**
 * Custom main menu hooks – hide specific top-level menu items (e.g. Modules).
 * Loaded from interface/globals.php after the kernel is ready.
 */

use OpenEMR\Core\OEGlobalsBag;
use OpenEMR\Menu\MenuEvent;

$globalsBag = OEGlobalsBag::getInstance();
$kernel = $globalsBag->get('kernel');
if (!$kernel) {
    return;
}

$dispatcher = $kernel->getEventDispatcher();
if (!$dispatcher) {
    return;
}

// Hide the "Modules" top-level menu item
$dispatcher->addListener(MenuEvent::MENU_UPDATE, function (MenuEvent $event) {
    $menu = $event->getMenu();
    $filtered = array_filter($menu, function ($item) {
        $label = $item->label ?? '';
        return $label !== 'Modules';
    });
    $event->setMenu(array_values($filtered));
});
