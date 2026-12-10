<?php


/**
 * Register server-side cart plugins.
 * The registry is shared for the current PHP request.
 */
class PluginLibrary {

    private static $plugins = array();

    /**
     * Create and register a plugin. Lower priorities run first; equal priorities
     * retain registration order. Shipping method IDs are stored as metadata.
     *
     * @param string $name The plugin name
     * @param callable $pluginFactory A factory accepting no arguments and returning an object
     * @param int $priority The execution priority
     * @param string $shippingMethodId The associated shipping method ID
     * @return object The registered plugin
     */
    public static function registerPlugin($name, $pluginFactory, $priority, $shippingMethodId) {
        $plugin = call_user_func($pluginFactory);
        $pluginData = array(
            'name' => $name,
            'plugin' => $plugin,
            'priority' => $priority,
            'shippingMethodId' => $shippingMethodId
        );

        $index = count(self::$plugins);
        for ($i = 0; $i < count(self::$plugins); $i++) {
            if (self::$plugins[$i]['priority'] > $priority) {
                $index = $i;
                break;
            }
        }
        array_splice(self::$plugins, $index, 0, array($pluginData));

        return $plugin;
    }

    /**
     * Ask active plugins whether an order can be evaded, stopping at the first
     * failure. isActive($order) receives the same order to check applicability.
     * Plugin evadeOrder($order) methods must return
     * array('success' => bool, 'error' => string), with an empty error on success.
     * Invalid results are treated as failures. No applicable plugins means success.
     *
     * @param array $order The complete order returned by ImCart::getOrder
     * @return array An array containing boolean success and string error entries
     */
    public static function evadeOrder($order) {
        foreach (self::$plugins as $pluginData) {
            $plugin = $pluginData['plugin'];
            if (is_object($plugin) && is_callable(array($plugin, 'isActive')) && is_callable(array($plugin, 'evadeOrder')) && $plugin->isActive($order)) {
                $result = $plugin->evadeOrder($order);
                if (!is_array($result) || !isset($result['success'], $result['error']) || !is_bool($result['success']) || !is_string($result['error'])) {
                    return array('success' => false, 'error' => 'Plugin error: invalid order evasion result.');
                }
                if (!$result['success']) {
                    return array('success' => false, 'error' => $result['error']);
                }
            }
        }

        return array('success' => true, 'error' => '');
    }
}


