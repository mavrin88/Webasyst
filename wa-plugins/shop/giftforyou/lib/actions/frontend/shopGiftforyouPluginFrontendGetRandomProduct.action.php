<?php

class shopGiftforyouPluginFrontendGetRandomProductAction extends waJsonController
{
    public function execute()
    {
        $plugin = wa()->getPlugin('giftforyou');
        $product = $plugin->getRandomProduct();

        if (!$product) {
            $this->errors = 'Не удалось получить товар. Проверьте настройки плагина.';
            return;
        }

        // Формируем URL товара
        $product_url = '';
        if (!empty($product['url'])) {
            $product_url = wa()->getRouteUrl('shop/frontend/product', array('product_url' => $product['url']), true);
        } else {
            $product_url = wa()->getRouteUrl('shop/frontend/product', array('id' => $product['id']), true);
        }

        // Формируем URL изображения
        $image_url = '';
        if (!empty($product['image']) && is_array($product['image'])) {
            try {
                $image_url = shopImage::getUrl($product['image'], '200x200');
            } catch (Exception $e) {
                // Если не удалось получить URL изображения
            }
        }
        
        if (empty($image_url)) {
            // Используем заглушку, если нет изображения
            $image_url = wa()->getAppStaticUrl('shop') . 'img/image-dummy.png';
        }

        $this->response = array(
            'product_id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'url' => $product_url,
            'image_url' => $image_url,
        );
    }
}

