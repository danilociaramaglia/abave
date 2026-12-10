<?php
$shippingAddress = !empty($orderData['shipping']) 
                 ? $orderData['shipping']
                 : ((!empty($orderData['invoice'])) ? $orderData['invoice'] : false);
$rtl = Configuration::getSettings()['general']['rtl'];

if ($rtl)
    echo $orderData['order']['id'] . " :" . $l10n->get('cart_order_no') . "\n\n";
else
    echo $l10n->get('cart_order_no') . ": " . $orderData['order']['id'] . "\n\n";

echo html_entity_decode(strip_tags(str_replace(array("<br />", "<br>", "<br/>", "</div>", "</p>"), "\n", $opening)), ENT_QUOTES, "UTF-8") . "\n\n";

echo $l10n->get('cart_product_list') . "\n\n";

foreach ($products as $value) {
    $url = $baseurl . "cart/x5cart.php?download=" . $value['download_hash'];
    if ($rtl)
        echo "\t" . $value['name'] . " " . $value['quantity'] . "\n";
    else
        echo "\t" . $value['quantity'] . " " . $value['name'] . "\n";
}
echo "\n";

// Additional costs saved with the order, without recalculating current plugin prices.
foreach (isset($orderData['costItems']) ? $orderData['costItems'] : array() as $item) {
    $costLabel = str_replace(array("\r", "\n"), ' ', $item['name']);
    echo $costLabel . ': ' . ($orderData['order']['vat_type'] === 'excluded' ? $item['formattedPrice'] : $item['formattedPricePlusVat']);
    if ($orderData['order']['vat_type'] !== 'none') {
        echo ' (' . $orderData['order']['vat_name'] . ': ' . $item['formattedVAT'] . ')';
    }
    echo "\n";
}
if (!empty($orderData['costItems'])) echo "\n";

// Shipping Data
if ($shippingAddress && is_array($shippingAddress)) {
    echo str_replace("<br />", "\n", $l10n->get('cart_shipping_address')) . "\n\n";
    $i = 0;
    foreach ($shippingAddress as $key => $value) {
        if (trim($value['value']) != "") {
            if ($rtl)
                echo "\t" . $value['value'] . " :" . $value['label'] . "\n";
            else
                echo "\t" . $value['label'] . ": " . $value['value'] . "\n";
            $i++;
        }
    }
    echo "\n";
}

// Shipping Text
if (isset($shippingData) && is_array($shippingData)) {
    echo str_replace("\\n", "\n", $l10n->get('cart_shipping') . "\n" . $shippingData['name'] . "\n" . $shippingData['email_text']) . "\n\n";
    // Tracking Info 
    if (isset($shippingData['tracking_type']) && isset($orderData['order']['tracking_code']) && $shippingData['tracking_type'] === 'url' && $orderData['order']['tracking_code'] !== null) {
        echo $l10n->get('email_tracking_info');
        echo "\n";
        if ($shippingData['tracking_url'] !== '') {
            echo "" . str_replace('[TRACKING_CODE]', $orderData['order']['tracking_code'], $shippingData['tracking_url']) . "\n";
        }
        if ($rtl)
            echo "" . $orderData['order']['tracking_code'] . " " . $l10n->get('email_tracking_code');
        else
            echo "" . $l10n->get('email_tracking_code') . " " . $orderData['order']['tracking_code'];
        echo "\n\n";
    }
}
    
echo html_entity_decode(strip_tags(str_replace(array("<br />", "<br>", "<br/>", "</div>", "</p>"), "\n", $closing)), ENT_QUOTES, "UTF-8");

